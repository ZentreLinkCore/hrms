<?php

namespace App\Services;

use App\Models\Account;
use App\Policies\McpToolPolicy;
use App\Ai\Support\CopilotInstructions;
use App\Http\Controllers\AI\McpInternalController;
use App\Mcp\Tools\EmployeeProfileTool;
use App\Mcp\Tools\LeaveBalanceTool;
use App\Mcp\Tools\LeaveHistoryTool;
use Laravel\Mcp\Request as McpRequest;
use Laravel\Mcp\Server\Tool as McpTool;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class AIService
{
    protected string $apiKey;
    protected string $model;

    /**
     * Tools that have been migrated to the Laravel MCP package
     * (app/Mcp/Tools). These are the single source of truth for their own
     * schema, RBAC, and execution — both the chatbot and the public
     * /mcp/hrms endpoint use them. Any tool NOT listed here still flows
     * through the legacy McpInternalController switch.
     *
     * @var array<string, class-string<\App\Mcp\Tools\HrmsTool>>
     */
    protected array $mcpTools = [
        'employee.profile' => EmployeeProfileTool::class,
        'leave.balance' => LeaveBalanceTool::class,
        'leave.history' => LeaveHistoryTool::class,
    ];

    /**
     * Tool name → the rich card the frontend should render for its result.
     *
     * Normalising here is what lets both execution paths (migrated MCP tool
     * classes and the legacy controller switch) return the identical
     * {tool, result} envelope, so tool classes stay unaware of UI card names.
     * A tool absent from this map still gets an envelope, with tool = null —
     * its answer renders as the model's plain-text summary.
     *
     * @var array<string, string>
     */
    protected array $toolCards = [
        'leave.balance' => 'leave-balance',
        'roster.view' => 'roster',
        'payroll.payslip' => 'payslip',
        'attendance.summary' => 'attendance-summary',
        'attendance.logs' => 'attendance-logs',
        'leave.show_form' => 'leave-form',
        'changeshift.show_form' => 'changeshift-form',
        'overtime.show_form' => 'overtime-form',
        'businesstrip.show_form' => 'businesstrip-form',
        'adjustment.show_form' => 'adjustment-form',
        'approvals.show_form' => 'pending-approvals',
    ];

    /**
     * Cards that render the SIGNED-IN user's own dashboard data rather than the
     * tool payload (they are fed by /api/employee/shift_schedule and
     * /api/employee/dashboard).
     *
     * They are only correct when the tool was asked about the caller. A manager,
     * timekeeper, or payroll auditor querying another employee would otherwise
     * get their own roster or payslip rendered beside prose about someone else —
     * so for those calls the envelope carries no card and the answer stays prose.
     *
     * @var array<int, string>
     */
    private const SELF_SERVICE_CARDS = ['roster', 'payslip'];

    /**
     * Provider failures, mapped to the HTTP status and user-safe text the
     * endpoint returns. Raw provider messages are logged, never surfaced.
     *
     * @var array<string, array{status: int, message: string}>
     */
    private const FAILURES = [
        'provider_unconfigured' => [
            'status' => 503,
            'message' => 'The AI assistant is not configured. Contact your administrator.',
        ],
        'provider_error' => [
            'status' => 502,
            'message' => 'The AI assistant could not complete your request. Please try again.',
        ],
        'provider_timeout' => [
            'status' => 504,
            'message' => 'The AI assistant took too long to respond. Please try again.',
        ],
        'tool_loop_exhausted' => [
            'status' => 502,
            'message' => 'The assistant could not finish answering that. Please rephrase and try again.',
        ],
    ];

    public function __construct()
    {
        $this->apiKey = config('ai.gemini_key') ?? '';
        $this->model = config('ai.model', 'gemini-1.5-flash');
    }

    /**
     * Send user message to Gemini, handle tool calls, and log session data.
     *
     * Never throws on a provider failure and never returns an empty `text`.
     * Every outcome is typed, so the caller can render a real error instead of
     * inventing an answer:
     *
     *   ok    → ['status'=>'ok',    'text'=>..., 'rich_data'=>...]
     *   error → ['status'=>'error'|'empty', 'error_code'=>..., 'http_status'=>..., 'message'=>...]
     *
     * The failed turn is persisted before returning, so a failure is a row in
     * `ai_chat_messages` rather than a lost request.
     *
     * @return array<string, mixed>
     */
    public function chat(Account $user, string $message, int $sessionId, array $context = [], bool $isRetry = false): array
    {
        // 1. Retrieve prior history BEFORE the current turn is persisted, so the
        //    new message is not sent to the model twice.
        $history = $this->loadSessionHistory($sessionId);

        // 2. Save the user message up front: a turn that fails downstream must
        //    still leave a readable transcript. A retry re-sends the text of a
        //    turn whose user row was already written, so it must not write a
        //    second one — the transcript would show the question twice and the
        //    duplicate would enter the newest-15 window.
        if (! $isRetry) {
            DB::table('ai_chat_messages')->insert([
                'session_id' => $sessionId,
                'sender' => 'user',
                'text' => $message,
                'status' => 'ok',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        if (empty($this->apiKey)) {
            $fallbackText = $this->generateLocalFallback($user, $message, $context);
            if ($fallbackText) {
                DB::table('ai_chat_messages')->insert([
                    'session_id' => $sessionId,
                    'sender' => 'ai',
                    'text' => $fallbackText,
                    'status' => 'ok',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                return [
                    'status' => 'ok',
                    'session_id' => $sessionId,
                    'text' => $fallbackText,
                    'rich_data' => null,
                ];
            }

            return $this->failTurn($sessionId, 'error', 'provider_unconfigured');
        }

        try {
            return $this->generateTurn($user, $message, $sessionId, $context, $history);
        } catch (\Throwable $e) {
            // F8: any unexpected throw past this point (a tool class that fails
            // to resolve, a JSON error, a DB error mid-loop) must still leave a
            // failure row, or the turn is invisible to GetAiHealthQuery — the
            // very surface built to find failures.
            Log::error('AI turn failed unexpectedly for session '.$sessionId.': '.$e->getMessage());

            return $this->failTurn($sessionId, 'error', 'provider_error');
        }
    }

    /**
     * Run one turn against the provider, including the tool-calling loop.
     *
     * Split out of chat() only so a single try/catch can guarantee the failure
     * row; the logic is unchanged.
     *
     * @param  array<int, mixed>  $history
     * @return array<string, mixed>
     */
    protected function generateTurn(Account $user, string $message, int $sessionId, array $context, array $history): array
    {
        // 3. Fetch tool definitions from MCP Server
        $mcpTools = $this->fetchMcpTools($user);

        // 4. Formulate system instructions incorporating role and UI contexts
        $systemInstruction = $this->buildSystemInstruction($user, $context);

        // 5. Append the new message to current contents request
        $contents = $history;
        $contents[] = [
            'role' => 'user',
            'parts' => [['text' => $message]]
        ];

        // 6. Query Gemini and process potential recursive tool-calling loop (Max depth of 5 turns)
        $aiResponseText = '';
        $richData = null;
        $loopCount = 0;
        $maxLoops = 5;
        $completed = false;

        while ($loopCount < $maxLoops) {
            $call = $this->callGeminiApi($contents, $mcpTools, $systemInstruction);

            if (! $call['ok']) {
                return $this->failTurn($sessionId, 'error', $call['error_code']);
            }

            $response = $call['data'];

            if (! isset($response['candidates'][0]['content'])) {
                Log::error('Gemini API returned an empty or invalid response for session '.$sessionId);

                return $this->failTurn($sessionId, 'error', 'provider_error');
            }

            $candidate = $response['candidates'][0];
            $modelContent = $candidate['content'];

            // Ensure functionCall args are encoded as JSON objects instead of empty lists
            if (isset($modelContent['parts'])) {
                foreach ($modelContent['parts'] as &$part) {
                    if (isset($part['functionCall'])) {
                        $part['functionCall']['args'] = empty($part['functionCall']['args'])
                            ? (object)[]
                            : (object)$part['functionCall']['args'];
                    }
                }
                unset($part);
            }

            // Add current model response context back to conversation thread list
            $contents[] = $modelContent;

            // Check if model requested a tool execution (Function Call)
            $hasFunctionCall = false;
            foreach ($modelContent['parts'] ?? [] as $part) {
                if (isset($part['functionCall'])) {
                    $hasFunctionCall = true;
                    $functionCall = $part['functionCall'];

                    // Execute tool via MCP Server
                    $toolName = $functionCall['name'];
                    $toolArgs = $functionCall['args'] ?? [];

                    $toolResult = $this->executeMcpTool($toolName, (array)$toolArgs, $user);

                    // Add function response to thread
                    $contents[] = [
                        'role' => 'function',
                        'parts' => [
                            [
                                'functionResponse' => [
                                    'name' => $toolName,
                                    'response' => (object)$toolResult
                                ]
                            ]
                        ]
                    ];

                    // Normalise the tool result into the single {tool, result}
                    // envelope the frontend reads, regardless of which execution
                    // path produced it.
                    $envelope = $this->toRichDataEnvelope($toolName, $toolResult, (array) $toolArgs, $user);
                    if ($envelope !== null) {
                        $richData = $envelope;
                    }
                }
            }

            if (!$hasFunctionCall) {
                // If no tool call was requested, model returned final text response
                $aiResponseText = '';
                foreach ($modelContent['parts'] ?? [] as $part) {
                    if (isset($part['text'])) {
                        $aiResponseText .= $part['text'];
                    }
                }
                $completed = true;
                break;
            }

            $loopCount++;
        }

        // The loop used to fall out by exhaustion with $aiResponseText still '',
        // persist a blank AI row, and return text:'' — which the frontend read as
        // falsy and replaced with a fabricated reply. An empty generation is a
        // failure and is reported as one.
        if (! $completed || trim($aiResponseText) === '') {
            return $this->failTurn($sessionId, 'empty', 'tool_loop_exhausted');
        }

        // Save AI Response
        DB::table('ai_chat_messages')->insert([
            'session_id' => $sessionId,
            'sender' => 'ai',
            'text' => $aiResponseText,
            'status' => 'ok',
            'rich_data' => $richData ? json_encode($richData) : null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return [
            'status' => 'ok',
            'error_code' => null,
            'text' => $aiResponseText,
            'rich_data' => $richData
        ];
    }

    /**
     * Persist the failed AI turn and return the typed result the controller
     * turns into an HTTP response.
     *
     * @param  'error'|'empty'  $status
     * @return array<string, mixed>
     */
    protected function failTurn(int $sessionId, string $status, string $errorCode): array
    {
        $failure = self::FAILURES[$errorCode] ?? self::FAILURES['provider_error'];

        DB::table('ai_chat_messages')->insert([
            'session_id' => $sessionId,
            'sender' => 'ai',
            'text' => '',
            'status' => $status,
            'error_code' => $errorCode,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return [
            'status' => $status,
            'error_code' => $errorCode,
            'http_status' => $failure['status'],
            'message' => $failure['message'],
            'text' => '',
            'rich_data' => null,
        ];
    }

    /**
     * Normalise a tool result into the {tool, result} envelope the chat UI reads.
     *
     * Two execution paths produce two different raw shapes: the legacy
     * controller wraps its return in {success, result}, and only the four
     * *.show_form cases nested a 'tool' key inside it, while migrated MCP tool
     * classes return their payload bare. Reconciling that here means the
     * MCP-vs-legacy split stops leaking into the frontend.
     *
     * @param  array<string, mixed>  $toolResult
     * @param  array<string, mixed>  $toolArgs
     * @return array{tool: string|null, result: mixed}|null  null when the tool failed
     */
    protected function toRichDataEnvelope(string $toolName, array $toolResult, array $toolArgs, Account $user): ?array
    {
        // A failed tool has no card to render; the model explains the error in prose.
        if (isset($toolResult['error']) || ($toolResult['success'] ?? true) === false) {
            return null;
        }

        $payload = array_key_exists('result', $toolResult) ? $toolResult['result'] : $toolResult;

        // Legacy *.show_form results are already a {tool, result} pair — unwrap
        // them so they are not double-nested.
        if (is_array($payload) && array_key_exists('tool', $payload) && array_key_exists('result', $payload)) {
            $payload = $payload['result'];
        }

        $card = $this->toolCards[$toolName] ?? null;

        // Suppress a self-service card when the tool was asked about someone else.
        if ($card !== null && in_array($card, self::SELF_SERVICE_CARDS, true)) {
            $targetEmpid = $toolArgs['empid'] ?? null;

            if (! empty($targetEmpid) && (string) $targetEmpid !== (string) $user->empid) {
                $card = null;
            }
        }

        return [
            'tool' => $card,
            'result' => $payload,
        ];
    }

    /**
     * Return MCP tool definitions inline — no external Node.js server required.
     */
    protected function fetchMcpTools(Account $user): array
    {
        // Tools listed in $this->mcpTools are defined by their Laravel MCP Tool
        // classes (single source of truth for schema + RBAC + execution). The
        // legacy inline definitions below are still executed via
        // McpInternalController until each one is migrated.
        $legacy = [
            // ── Employee ────────────────────────────────────────────────────
            ['name' => 'employee.search',  'description' => 'Search for active employee profiles by name, department, or business unit.', 'parameters' => ['type' => 'OBJECT', 'properties' => ['query' => ['type' => 'STRING', 'description' => 'The search term representing first name, last name, or department.']], 'required' => ['query']]],

            // ── Leave ────────────────────────────────────────────────────────
            ['name' => 'leave.apply',      'description' => 'Apply for vacation, sick, or emergency leave credits. Requires user confirmation before execution.', 'parameters' => ['type' => 'OBJECT', 'properties' => ['empid' => ['type' => 'STRING', 'description' => 'The unique Employee ID.'], 'type' => ['type' => 'STRING', 'description' => 'The leave classification: Sick Leave, Vacation Leave, or Emergency Leave.'], 'start_date' => ['type' => 'STRING', 'description' => 'Start date in YYYY-MM-DD format.'], 'end_date' => ['type' => 'STRING', 'description' => 'End date in YYYY-MM-DD format.'], 'reason' => ['type' => 'STRING', 'description' => 'The justification or explanation.']], 'required' => ['type', 'start_date', 'end_date', 'reason']]],
            ['name' => 'leave.approve',    'description' => 'Approve or Reject an employee leave request. Restricted to Manager and HR roles.', 'parameters' => ['type' => 'OBJECT', 'properties' => ['application_id' => ['type' => 'INTEGER', 'description' => 'Unique leave application transaction ID.'], 'action' => ['type' => 'STRING', 'description' => 'Action to perform: approve or reject.']], 'required' => ['application_id', 'action']]],
            ['name' => 'leave.cancel',     'description' => 'Cancel a pending leave application.', 'parameters' => ['type' => 'OBJECT', 'properties' => ['application_id' => ['type' => 'INTEGER', 'description' => 'Unique leave application transaction ID.']], 'required' => ['application_id']]],

            // ── Interactive Form Triggers ─────────────────────────────────────
            ['name' => 'leave.show_form',        'description' => 'Show the interactive leave application form to the user in the chatbot UI.',           'parameters' => ['type' => 'OBJECT']],
            ['name' => 'changeshift.show_form',  'description' => 'Show the interactive change shift application form to the user in the chatbot UI.',     'parameters' => ['type' => 'OBJECT']],
            ['name' => 'overtime.show_form',     'description' => 'Show the interactive overtime application form to the user in the chatbot UI.',         'parameters' => ['type' => 'OBJECT']],
            ['name' => 'businesstrip.show_form', 'description' => 'Show the interactive official business trip application form to the user in the chatbot UI.', 'parameters' => ['type' => 'OBJECT']],
            ['name' => 'adjustment.show_form',   'description' => 'Show the interactive attendance adjustment form to the user in the chatbot UI. Use this for a missing, wrong, or forgotten time-in/time-out log.', 'parameters' => ['type' => 'OBJECT']],

            // ── Change Shift ─────────────────────────────────────────────────
            ['name' => 'changeshift.apply',   'description' => 'Apply for a Change Shift request. Requires user confirmation before execution.', 'parameters' => ['type' => 'OBJECT', 'properties' => ['date' => ['type' => 'STRING', 'description' => 'Date of shift change in YYYY-MM-DD format.'], 'old_shift_id' => ['type' => 'INTEGER', 'description' => 'Original Shift ID.'], 'new_shift_id' => ['type' => 'INTEGER', 'description' => 'Target Shift ID.'], 'reason' => ['type' => 'STRING', 'description' => 'Reason for request.']], 'required' => ['date', 'old_shift_id', 'new_shift_id', 'reason']]],
            ['name' => 'changeshift.cancel',  'description' => 'Cancel a pending Change Shift request.', 'parameters' => ['type' => 'OBJECT', 'properties' => ['application_id' => ['type' => 'INTEGER', 'description' => 'Change Shift request transaction ID.']], 'required' => ['application_id']]],
            ['name' => 'changeshift.history', 'description' => 'View the history of change shift requests and their current statuses.', 'parameters' => ['type' => 'OBJECT', 'properties' => ['empid' => ['type' => 'STRING', 'description' => 'Filter by employee ID. Omit to use the current user or team.']]]],

            // ── Overtime ─────────────────────────────────────────────────────
            ['name' => 'overtime.apply',   'description' => 'Apply for Overtime credits. Requires user confirmation before execution.', 'parameters' => ['type' => 'OBJECT', 'properties' => ['date' => ['type' => 'STRING', 'description' => 'Target date in YYYY-MM-DD format.'], 'start_time' => ['type' => 'STRING', 'description' => 'Start time (HH:MM in 24hr format).'], 'end_time' => ['type' => 'STRING', 'description' => 'End time (HH:MM in 24hr format).'], 'reason' => ['type' => 'STRING', 'description' => 'Reason for overtime.']], 'required' => ['date', 'start_time', 'end_time', 'reason']]],
            ['name' => 'overtime.cancel',  'description' => 'Cancel a pending Overtime request.', 'parameters' => ['type' => 'OBJECT', 'properties' => ['application_id' => ['type' => 'INTEGER', 'description' => 'Overtime request transaction ID.']], 'required' => ['application_id']]],
            ['name' => 'overtime.history', 'description' => 'View the history of overtime requests and their current statuses (Pending, Approved, Rejected). For employees, shows their own overtime. For managers and admins, shows team overtime requests or filters by employee or status.', 'parameters' => ['type' => 'OBJECT', 'properties' => ['empid' => ['type' => 'STRING', 'description' => 'Filter by employee ID. Omit to use the current user or full team for managers.'], 'status' => ['type' => 'STRING', 'description' => 'Filter by status: pending, approved, or rejected.'], 'is_team' => ['type' => 'BOOLEAN', 'description' => 'Set to true to retrieve all team overtime requests for managers/admins.']]]],
            ['name' => 'overtime.approve', 'description' => 'Approve or Reject an employee overtime request. Restricted to Manager and HR roles.', 'parameters' => ['type' => 'OBJECT', 'properties' => ['application_id' => ['type' => 'INTEGER', 'description' => 'Unique overtime application transaction ID.'], 'action' => ['type' => 'STRING', 'description' => 'Action to perform: approve or reject.']], 'required' => ['application_id', 'action']]],

            // ── Business Trip ─────────────────────────────────────────────────
            ['name' => 'businesstrip.apply',   'description' => 'Apply for an Official Business Trip. Requires user confirmation before execution.', 'parameters' => ['type' => 'OBJECT', 'properties' => ['date' => ['type' => 'STRING', 'description' => 'Date of business trip in YYYY-MM-DD format.'], 'start_time' => ['type' => 'STRING', 'description' => 'Start time (HH:MM in 24hr format).'], 'end_time' => ['type' => 'STRING', 'description' => 'End time (HH:MM in 24hr format).'], 'type' => ['type' => 'STRING', 'description' => 'Type of trip (e.g. Client Visit, Training).'], 'reason' => ['type' => 'STRING', 'description' => 'Reason for the business trip.']], 'required' => ['date', 'start_time', 'end_time', 'type', 'reason']]],
            ['name' => 'businesstrip.cancel',  'description' => 'Cancel a pending Official Business Trip request.', 'parameters' => ['type' => 'OBJECT', 'properties' => ['application_id' => ['type' => 'INTEGER', 'description' => 'Business Trip transaction ID.']], 'required' => ['application_id']]],
            ['name' => 'businesstrip.history', 'description' => 'View the history of official business trip requests and their current statuses.', 'parameters' => ['type' => 'OBJECT', 'properties' => ['empid' => ['type' => 'STRING', 'description' => 'Filter by employee ID. Omit to use the current user or team.']]]],

            // ── Approvals & Requests ──────────────────────────────────────────
            ['name' => 'approvals.pending',   'description' => 'List and retrieve all pending requests (Leaves, Overtime, Change Shift, Attendance Adjustments, Official Business Trips) awaiting review. Use this to read, check, or list pending requests in text format.', 'parameters' => ['type' => 'OBJECT', 'properties' => ['idperiod' => ['type' => 'INTEGER', 'description' => 'Optional cutoff period ID. Omit to use the active cutoff period.'], 'type' => ['type' => 'STRING', 'description' => 'Filter by type: all, leave, overtime, changeshift, adjustment, businesstrip.'], 'page' => ['type' => 'INTEGER', 'description' => 'Page number for pagination (defaults to 1).'], 'per_page' => ['type' => 'INTEGER', 'description' => 'Items per page (defaults to 10).']]]],
            ['name' => 'approvals.show_form', 'description' => 'Show the interactive pending approvals action form/card with Approve/Decline buttons and Cutoff Period selector in the chat UI. Use this ONLY when the user wants to approve, decline, take action, or open the approval form, NOT when they just want to see/list pending requests.', 'parameters' => ['type' => 'OBJECT', 'properties' => ['idperiod' => ['type' => 'INTEGER', 'description' => 'Optional cutoff period ID. Omit to use the active cutoff period.'], 'type' => ['type' => 'STRING', 'description' => 'Filter by type: all, leave, overtime, changeshift, adjustment, businesstrip.']]]],

            // ── Attendance ───────────────────────────────────────────────────
            ['name' => 'attendance.logs',         'description' => 'Retrieve biometrics attendance logs (time-in, time-out, late status) with cutoff period filtering and pagination. Omit empid when querying daily monitoring, recent attendance logs, or team/company logs in Timekeeping, HR, or Manager portals. Only pass empid if targeting a specific individual or for an employee self-query.', 'parameters' => ['type' => 'OBJECT', 'properties' => ['empid' => ['type' => 'STRING', 'description' => 'Target employee ID. Omit for daily monitoring or all workforce logs.'], 'idperiod' => ['type' => 'INTEGER', 'description' => 'Optional cutoff period ID.'], 'start_date' => ['type' => 'STRING', 'description' => 'Start date (YYYY-MM-DD).'], 'end_date' => ['type' => 'STRING', 'description' => 'End date (YYYY-MM-DD).'], 'page' => ['type' => 'INTEGER', 'description' => 'Page number for pagination (defaults to 1).'], 'per_page' => ['type' => 'INTEGER', 'description' => 'Items per page (defaults to 10).']]]],
            ['name' => 'attendance.summary',      'description' => 'Provide an attendance metrics summary (rate, total hours worked, absences, late minutes). Omit empid for company or team summary.', 'parameters' => ['type' => 'OBJECT', 'properties' => ['empid' => ['type' => 'STRING', 'description' => 'Target employee ID. Omit for company/team overview.'], 'idperiod' => ['type' => 'INTEGER', 'description' => 'Optional cutoff period ID.'], 'month' => ['type' => 'STRING', 'description' => 'Format YYYY-MM (e.g. 2026-06).']]]],
            ['name' => 'attendance.missing_logs', 'description' => 'Find missing time-in or time-out logs in timesheets. Omit empid to view all discrepancies across workforce/team.', 'parameters' => ['type' => 'OBJECT', 'properties' => ['empid' => ['type' => 'STRING', 'description' => 'Target employee ID. Omit for all employees.'], 'idperiod' => ['type' => 'INTEGER', 'description' => 'Optional cutoff period ID.'], 'page' => ['type' => 'INTEGER', 'description' => 'Page number for pagination (defaults to 1).'], 'per_page' => ['type' => 'INTEGER', 'description' => 'Items per page (defaults to 10).']]]],
            ['name' => 'attendance.adjustments',  'description' => 'File an attendance timesheet correction request for missing biometrics logs.', 'parameters' => ['type' => 'OBJECT', 'properties' => ['date' => ['type' => 'STRING', 'description' => 'Adjustment log target date (YYYY-MM-DD).'], 'type' => ['type' => 'STRING', 'description' => 'Missing Log Type: Time In, Time Out, or Both.'], 'time' => ['type' => 'STRING', 'description' => 'The corrected clock time (HH:MM in 24hr format).'], 'reason' => ['type' => 'STRING', 'description' => 'Reason for the adjustment request.']], 'required' => ['date', 'type', 'time', 'reason']]],

            // ── Roster ───────────────────────────────────────────────────────
            ['name' => 'roster.view',   'description' => 'View active shift schedule and duty roster assignments.', 'parameters' => ['type' => 'OBJECT', 'properties' => ['empid' => ['type' => 'STRING', 'description' => 'Filter roster for employee.'], 'week' => ['type' => 'STRING', 'description' => 'Filter week segment (e.g. W26).'], 'page' => ['type' => 'INTEGER', 'description' => 'Page number for pagination.'], 'per_page' => ['type' => 'INTEGER', 'description' => 'Items per page.']]]],
            ['name' => 'roster.assign', 'description' => 'Assign a shift or update roster schedules. Restricted to Timekeepers and Admins.', 'parameters' => ['type' => 'OBJECT', 'properties' => ['empid' => ['type' => 'STRING', 'description' => 'The target employee ID.'], 'date' => ['type' => 'STRING', 'description' => 'Target date (YYYY-MM-DD).'], 'shift_id' => ['type' => 'INTEGER', 'description' => 'The target Shift code ID.']], 'required' => ['empid', 'date', 'shift_id']]],

            // ── Payroll ──────────────────────────────────────────────────────
            ['name' => 'payroll.summary',    'description' => 'Fetch payroll computation analytics and summary indicators. Restricted to Payroll Auditors and Admins.', 'parameters' => ['type' => 'OBJECT', 'properties' => ['pay_period_id' => ['type' => 'INTEGER', 'description' => 'Target pay cycle period ID.']], 'required' => ['pay_period_id']]],
            ['name' => 'payroll.payslip',    'description' => 'Retrieve payslips. Call with no payslip_id to list the released payslips (each carries an id, coverage dates, gross, deductions, and net). To show one in full — earnings and deduction breakdown — call again passing that payslip id. Do not guess an id; take it from the list.', 'parameters' => ['type' => 'OBJECT', 'properties' => ['empid' => ['type' => 'STRING', 'description' => 'Employee ID. Omit to use the current user.'], 'payslip_id' => ['type' => 'STRING', 'description' => 'The id of a payslip taken from a previous listing. Omit to list them.']]]],
            ['name' => 'payroll.run_status', 'description' => 'Check active computation runs, percentage done, and pending validation flags.', 'parameters' => ['type' => 'OBJECT']],

            // ── Incident ─────────────────────────────────────────────────────
            ['name' => 'incident.create',  'description' => 'Report a new incident, biometric discrepancy, or policy deviation.', 'parameters' => ['type' => 'OBJECT', 'properties' => ['title' => ['type' => 'STRING', 'description' => 'Brief summary of the incident.'], 'description' => ['type' => 'STRING', 'description' => 'Detailed description of the event.'], 'severity' => ['type' => 'STRING', 'description' => 'Severity level: Low, Medium, High.']], 'required' => ['title', 'description']]],
            ['name' => 'incident.list',    'description' => 'Search or filter reported incidents. Restricted to Manager and HR roles.', 'parameters' => ['type' => 'OBJECT', 'properties' => ['severity' => ['type' => 'STRING', 'description' => 'Filter by severity: Low, Medium, High.'], 'status' => ['type' => 'STRING', 'description' => 'Filter by status: Unassigned, In Progress, Resolved.']]]],
            ['name' => 'incident.details', 'description' => 'Retrieve detailed information for a specific incident report. Restricted to Manager and HR roles.', 'parameters' => ['type' => 'OBJECT', 'properties' => ['incident_id' => ['type' => 'INTEGER', 'description' => 'The unique Incident Report ID.']], 'required' => ['incident_id']]],

            // ── Admin ────────────────────────────────────────────────────────
            ['name' => 'audit.logs', 'description' => 'Review recent system admin audit trails and AI-triggered operations logs.', 'parameters' => ['type' => 'OBJECT']],
        ];

        // MCP-migrated tool declarations come first, then the legacy inline set.
        $declarations = array_merge($this->buildMcpToolDeclarations(), $legacy);

        // Advertise only what this role may actually execute. Without this the
        // model saw all ~30 tools whatever the caller's role, reached for a
        // plausible one (employee.search for a manager, payroll.payslip for an
        // employee), and relayed the resulting permission denial to the user as
        // "unable to access".
        $allowed = app(McpToolPolicy::class)->allowedTools($user);

        if (in_array('*', $allowed, true)) {
            return $declarations;
        }

        return array_values(array_filter(
            $declarations,
            fn (array $tool) => in_array($tool['name'], $allowed, true)
        ));
    }

    /**
     * Build Gemini function declarations from the migrated Laravel MCP tools.
     * The name, description, and input schema are read directly from each Tool
     * class via toArray(), so the chatbot and the /mcp/hrms endpoint never drift.
     *
     * @return array<int, array<string, mixed>>
     */
    protected function buildMcpToolDeclarations(): array
    {
        $declarations = [];

        foreach ($this->mcpTools as $toolClass) {
            /** @var McpTool $tool */
            $tool = app($toolClass);
            $definition = $tool->toArray();

            $declaration = [
                'name' => $definition['name'],
                'description' => $definition['description'] ?? '',
            ];

            // Only advertise parameters when the tool actually declares some;
            // Gemini rejects an empty properties object on some models.
            $parameters = $this->jsonSchemaToGemini($definition['inputSchema'] ?? []);
            if (! empty($parameters['properties'])) {
                $declaration['parameters'] = $parameters;
            }

            $declarations[] = $declaration;
        }

        return $declarations;
    }

    /**
     * Convert a standard JSON Schema node (as produced by Laravel MCP) into the
     * Gemini function-declaration schema dialect, which expects UPPERCASE type
     * names and only a subset of keywords.
     *
     * @param  array<string, mixed>  $schema
     * @return array<string, mixed>
     */
    protected function jsonSchemaToGemini(array $schema): array
    {
        $out = [];

        if (isset($schema['type']) && is_string($schema['type'])) {
            $out['type'] = strtoupper($schema['type']);
        }

        foreach (['description', 'enum', 'required'] as $passthrough) {
            if (isset($schema[$passthrough])) {
                $out[$passthrough] = $schema[$passthrough];
            }
        }

        if (isset($schema['properties']) && is_array($schema['properties'])) {
            $out['properties'] = [];
            foreach ($schema['properties'] as $key => $property) {
                $out['properties'][$key] = $this->jsonSchemaToGemini((array) $property);
            }
        }

        if (isset($schema['items']) && is_array($schema['items'])) {
            $out['items'] = $this->jsonSchemaToGemini($schema['items']);
        }

        return $out;
    }

    /**
     * Execute an MCP tool for the authenticated caller — no Node.js needed.
     *
     * The already-resolved Account is passed straight through. This used to
     * fabricate an HTTP request carrying a `user_id` in its body plus a shared
     * internal token; that indirection was the reason an unauthenticated
     * execute-as-any-user route had to exist at all.
     */
    protected function executeMcpTool(string $name, array $args, Account $user): array
    {
        // Normalise BEFORE the policy sees it: every downstream check and every
        // tool matches `empid` as a string, and the model strips leading zeros
        // from IDs that look numeric.
        $args = $this->canonicaliseEmpid($args);

        // Migrated tools run through their Laravel MCP Tool class, which handles
        // RBAC + audit logging internally (see App\Mcp\Tools\HrmsTool).
        if (isset($this->mcpTools[$name])) {
            return $this->executeMcpServerTool($name, $args);
        }

        try {
            return app(McpInternalController::class)->executeFor($user, $name, $args);
        } catch (\Exception $e) {
            Log::error('MCP tool execution failed: ' . $e->getMessage());
            return ['error' => 'MCP tool execution failed: ' . $e->getMessage()];
        }
    }

    /**
     * Restore an `empid` argument to the form actually stored in `accounts`.
     *
     * Employee IDs are zero-padded strings in the database ('00342'), but the
     * app-wide CastNumericStrings trait turns any numeric-looking attribute into
     * an int on read — so `$user->empid` is 342, the system prompt advertises
     * 342, and the model faithfully passes '342'. Every comparison downstream is
     * a string comparison against the stored form, so the unpadded value matched
     * nothing: McpToolPolicy saw '342' !== '00342', concluded the caller was
     * asking about someone else, and denied them their own record. Tools doing
     * `Account::where('empid', ...)` missed for the same reason.
     *
     * Reads go through the query builder deliberately: Eloquent would apply the
     * trait and hand back the int we are trying to undo.
     *
     * The exact match runs first and is the normal path; the numeric fallback
     * only runs when that misses, so the index still does the work.
     *
     * @param  array<string, mixed>  $args
     * @return array<string, mixed>
     */
    protected function canonicaliseEmpid(array $args): array
    {
        $raw = $args['empid'] ?? null;

        if (! is_scalar($raw) || (string) $raw === '') {
            return $args;
        }

        $raw = (string) $raw;

        if (DB::table('accounts')->where('empid', $raw)->exists()) {
            return $args;
        }

        if (ctype_digit($raw)) {
            $match = DB::table('accounts')
                ->whereRaw("empid REGEXP '^[0-9]+$'")
                ->whereRaw('CAST(empid AS UNSIGNED) = ?', [(int) $raw])
                ->value('empid');

            if ($match !== null) {
                $args['empid'] = (string) $match;
            }
        }

        return $args;
    }

    /**
     * Execute a migrated tool through its Laravel MCP Tool class. The tool
     * resolves the current user from the authenticated request, enforces RBAC,
     * and writes the audit log itself, so this method only unwraps the Response
     * back into the array shape the Gemini function-calling loop expects.
     *
     * @param  array<string, mixed>  $args
     * @return array<string, mixed>
     */
    protected function executeMcpServerTool(string $name, array $args): array
    {
        try {
            /** @var \App\Mcp\Tools\HrmsTool $tool */
            $tool = app($this->mcpTools[$name])->usingEngine('gemini-loop');

            $response = $tool->handle(new McpRequest($args));

            $text = (string) $response->content();

            if ($response->isError()) {
                return ['error' => $text];
            }

            $decoded = json_decode($text, true);

            return is_array($decoded) ? $decoded : ['result' => $text];
        } catch (\Throwable $e) {
            Log::error('MCP server tool execution failed: ' . $e->getMessage());
            return ['error' => 'MCP tool execution failed: ' . $e->getMessage()];
        }
    }

    /**
     * Send HTTP payload to the Google Gemini endpoint.
     *
     * Bounded on purpose. The call previously had no timeout at all, so a
     * hanging provider held a PHP-FPM worker until the server's own limit
     * killed it. Returns a typed outcome rather than throwing, so the caller
     * can distinguish a timeout from a provider error and report each honestly.
     *
     * @return array{ok: bool, data: array<string, mixed>, error_code: string|null}
     */
    protected function callGeminiApi(array $contents, array $tools, string $systemInstruction): array
    {
        $apiVersion = config('ai.api_version', 'v1beta');
        $url = "https://generativelanguage.googleapis.com/{$apiVersion}/models/{$this->model}:generateContent?key={$this->apiKey}";

        $payload = [
            'contents' => $contents,
            'systemInstruction' => [
                'parts' => [['text' => $systemInstruction]]
            ]
        ];

        // Format tools in Gemini-compatible format if registered
        if (!empty($tools)) {
            $payload['tools'] = [
                ['functionDeclarations' => $tools]
            ];
        }

        try {
            // The $when predicate is load-bearing. `throw: false` only suppresses
            // throwing on a failed RESPONSE; a read timeout surfaces as a
            // ConnectionException, and Laravel's default retry predicate returns
            // true for it — so retry(2) turned a 30s timeout into ~91s of held
            // worker, the exact resource problem the timeout exists to prevent.
            // Retries therefore apply to 4xx/5xx responses only.
            $response = Http::timeout(30)
                ->connectTimeout(5)
                ->retry(2, 500, fn ($e) => ! $e instanceof ConnectionException, throw: false)
                ->post($url, $payload);
        } catch (ConnectionException $e) {
            // Connect timeout, read timeout, or DNS/socket failure.
            Log::error('Gemini API connection failed: ' . $e->getMessage());

            return ['ok' => false, 'data' => [], 'error_code' => 'provider_timeout'];
        }

        if ($response->failed()) {
            Log::error('Gemini API call failed ('.$response->status().'): ' . $response->body());

            return ['ok' => false, 'data' => [], 'error_code' => 'provider_error'];
        }

        return ['ok' => true, 'data' => $response->json() ?? [], 'error_code' => null];
    }

    /**
     * Load recent messages to construct chat session history context.
     *
     * The NEWEST 15, returned chronologically. This read used to be
     * `orderBy('id','asc')->limit(15)` — the OLDEST 15 — so past turn 15 the
     * model's context was frozen on the start of the conversation and never saw
     * what was just said.
     *
     * Failed turns are skipped: an empty AI row carries no meaning for the model
     * and would only burn a slot in the window.
     */
    protected function loadSessionHistory(int $sessionId): array
    {
        $rows = DB::table('ai_chat_messages')
            ->where('session_id', $sessionId)
            ->where('status', 'ok')
            ->orderBy('id', 'desc')
            ->limit(15)
            ->get()
            ->reverse();

        $history = [];
        foreach ($rows as $row) {
            $history[] = [
                'role' => $row->sender === 'user' ? 'user' : 'model',
                'parts' => [['text' => $row->text ?? '']]
            ];
        }
        return $history;
    }

    /**
     * Formulate instructions to bind AI behavior, enforce permissions and inject active contexts.
     */
    protected function buildSystemInstruction(Account $user, array $context): string
    {
        // Shared with the Laravel AI SDK agent (App\Ai\Agents\HrmsCopilot).
        return CopilotInstructions::for($user, $context);
    }

    /**
     * Generate an intelligent local fallback response when GEMINI_API_KEY is not set.
     */
    protected function generateLocalFallback(Account $user, string $message, array $context): string
    {
        $lower = strtolower($message);
        $name = $user->fname ?: ($user->username ?: 'Employee');

        // 1. Leave Applications & Balances
        if (str_contains($lower, 'apply for leave') || str_contains($lower, 'apply leave') || str_contains($lower, 'file leave')) {
            return "Hi {$name}! To apply for leave:\n\n" .
                   "1. Tap the **+ FAB button** at the bottom center of your screen.\n" .
                   "2. Select **Leave Application**.\n" .
                   "3. Choose the leave type (*Vacation Leave*, *Sick Leave*, or *Emergency Leave*), date range, and reason.\n" .
                   "4. Tap **Submit Application** for supervisor review.";
        }

        if (str_contains($lower, 'leave') || str_contains($lower, 'vacation') || str_contains($lower, 'sick') || str_contains($lower, 'balance')) {
            return "Hi {$name}! Here is your current leave credits summary for 2026:\n\n" .
                   "• **Vacation Leave (VL)**: Available to apply via the Requests tab.\n" .
                   "• **Sick Leave (SL)**: Available for medical absences.\n" .
                   "• **Emergency Leave**: Available for urgent family/personal matters.\n\n" .
                   "You can apply for new leave anytime using the **+ FAB** button or under **Requests > Apply Leave**.";
        }

        // 2. Change Shift Application
        if (str_contains($lower, 'change shift') || str_contains($lower, 'changeshift') || str_contains($lower, 'shift change')) {
            return "To file a **Change Shift Application**:\n\n" .
                   "1. Tap the **+ FAB button**.\n" .
                   "2. Select **Change Shift Application**.\n" .
                   "3. Select the target date, your new desired shift schedule, and the reason for the swap.\n" .
                   "4. Submit for manager approval.";
        }

        // 3. Overtime Application
        if (str_contains($lower, 'overtime') || str_contains($lower, 'ot')) {
            return "To file for **Overtime (OT)** work:\n\n" .
                   "1. Tap the **+ FAB button** at the bottom center.\n" .
                   "2. Select **Overtime Application**.\n" .
                   "3. Enter your planned overtime hours, target shift, and task description.\n" .
                   "4. Submit for your supervisor's approval.";
        }

        // 4. Business Trip / Official Business
        if (str_contains($lower, 'business trip') || str_contains($lower, 'official business') || str_contains($lower, 'businesstrip')) {
            return "To file a **Business Trip / Official Business (OB)** pass:\n\n" .
                   "1. Tap the **+ FAB button**.\n" .
                   "2. Select **Business Trip Application**.\n" .
                   "3. Enter the destination, client/project purpose, departure, and return dates.\n" .
                   "4. Submit for supervisor endorsement.";
        }

        // 5. Attendance Adjustment / Fix Missing Log
        if (str_contains($lower, 'adjustment') || str_contains($lower, 'missing') || str_contains($lower, 'fix attendance') || str_contains($lower, 'missing time log')) {
            return "To file an **Attendance Adjustment** for a missing biometric time log:\n\n" .
                   "1. Tap the **+ FAB button** or navigate to **Timekeeping > Attendance**.\n" .
                   "2. Select **Attendance Adjustment**.\n" .
                   "3. Choose the affected date, select whether it is a missing *Time In* or *Time Out*, and provide the actual time and justification.\n" .
                   "4. Submit for timekeeper/manager verification.";
        }

        // 6. Attendance & DTR Summary
        if (str_contains($lower, 'attendance') || str_contains($lower, 'dtr') || str_contains($lower, 'cutoff') || str_contains($lower, 'time in') || str_contains($lower, 'clock')) {
            return "Hello {$name}, your attendance and timekeeping records are active.\n\n" .
                   "• **Current Period**: Target Cutoff Disbursal is active.\n" .
                   "• **Biometric Clock In**: You can clock in/out directly from the **Today's Attendance** hero card on your dashboard.\n" .
                   "• **DTR & Timesheet**: Review your full logs anytime under the **Timekeeping** module.";
        }

        // 7. Shift Schedule & Duty Roster
        if (str_contains($lower, 'schedule') || str_contains($lower, 'roster') || str_contains($lower, 'shift')) {
            return "Hi {$name}! Your current **Roster Shift Schedule**:\n\n" .
                   "• **Standard Shift**: 08:00 AM - 05:00 PM (Monday to Friday)\n" .
                   "• **Break Period**: 12:00 PM - 01:00 PM\n" .
                   "• **Rest Days**: Saturday & Sunday\n\n" .
                   "To review your full monthly calendar schedule, open the **Timekeeping** tab.";
        }

        // 8. Payslips
        if (str_contains($lower, 'payslip') || str_contains($lower, 'salary') || str_contains($lower, 'payroll') || str_contains($lower, 'net pay')) {
            return "Hi {$name}! You can view and download your full **Payslips**:\n\n" .
                   "1. Navigate to your **Profile** tab.\n" .
                   "2. Tap **Payslip History**.\n" .
                   "3. Select any cutoff period to inspect the itemized gross pay, overtime premiums, tax, and statutory deductions (SSS, PhilHealth, Pag-IBIG).";
        }

        // 9. Public Holidays
        if (str_contains($lower, 'holiday') || str_contains($lower, 'special non-working') || str_contains($lower, 'regular holiday')) {
            return "Upcoming Philippine Public Holidays:\n\n" .
                   "• **Ninoy Aquino Day**: Special Non-Working Holiday (30% premium pay if worked).\n" .
                   "• **National Heroes Day**: Regular Holiday (100% premium pay if worked).\n\n" .
                   "Check the top banner carousel on your Dashboard for real-time countdown reminders!";
        }

        // 10. Loans & Deductions
        if (str_contains($lower, 'loan') || str_contains($lower, 'deduction')) {
            return "Regarding loans and salary deductions:\n\n" .
                   "• You can review your active SSS, Pag-IBIG, and Company loan ledgers in your **Profile > Deductions** or **Payslip** breakdown.\n" .
                   "• Deductions are automatically computed every cutoff period according to statutory tables.";
        }

        // 11. Manager Actions
        if (str_contains($lower, 'pending') || str_contains($lower, 'approve') || str_contains($lower, 'team')) {
            return "Manager/Supervisor Actions:\n\n" .
                   "• Open the **Requests** tab and switch to the **Approvals** segment to review pending leave, overtime, and change shift requests from your direct reports.";
        }

        // 12. Greetings
        if (str_contains($lower, 'hi') || str_contains($lower, 'hello') || str_contains($lower, 'help') || str_contains($lower, 'kumusta') || str_contains($lower, 'morning') || str_contains($lower, 'afternoon')) {
            return "Hello {$name}! I am **Zentre Link HR Copilot**, your workplace assistant.\n\n" .
                   "I can assist you with:\n" .
                   "• **Applying for Leave, Overtime, Change Shift, or Business Trip**\n" .
                   "• Checking your **Leave Balances** and **Payslips**\n" .
                   "• Viewing **Attendance, DTR & Shift Schedule**\n" .
                   "• Explaining **Company Policies & Holidays**\n\n" .
                   "What would you like assistance with today?";
        }

        return "Hi {$name}! I received your inquiry: *\"{$message}\"*.\n\n" .
               "You can ask me or tap any of the Quick Action chips above to check your **leave balance**, **attendance summary**, **shift schedule**, **payslips**, or file applications for overtime, leaves, and change shift.";
    }
}
