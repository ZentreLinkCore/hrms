<?php

namespace App\Services;

use App\Models\Account;
use App\Http\Controllers\AI\McpInternalController;
use App\Mcp\Tools\EmployeeProfileTool;
use App\Mcp\Tools\LeaveBalanceTool;
use App\Mcp\Tools\LeaveHistoryTool;
use Laravel\Mcp\Request as McpRequest;
use Laravel\Mcp\Server\Tool as McpTool;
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
     * @var array<string, class-string<McpTool>>
     */
    protected array $mcpTools = [
        'employee.profile' => EmployeeProfileTool::class,
        'leave.balance' => LeaveBalanceTool::class,
        'leave.history' => LeaveHistoryTool::class,
    ];

    public function __construct()
    {
        $this->apiKey = config('ai.gemini_key') ?? '';
        $this->model = config('ai.model', 'gemini-1.5-flash');
    }

    /**
     * Send user message to Gemini, handle tool calls, and log session data.
     */
    public function chat(Account $user, string $message, int $sessionId, array $context = []): array
    {
        if (empty($this->apiKey)) {
            throw new \RuntimeException("Gemini API key is unconfigured.");
        }

        // 1. Retrieve history records from database (limit to 10 messages for token context efficiency)
        $history = $this->loadSessionHistory($sessionId);

        // 2. Fetch tool definitions from MCP Server
        $mcpTools = $this->fetchMcpTools();

        // 3. Formulate system instructions incorporating role and UI contexts
        $systemInstruction = $this->buildSystemInstruction($user, $context);

        // 4. Append the new message to current contents request
        $contents = $history;
        $contents[] = [
            'role' => 'user',
            'parts' => [['text' => $message]]
        ];

        // Save User Message
        DB::table('ai_chat_messages')->insert([
            'session_id' => $sessionId,
            'sender' => 'user',
            'text' => $message,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // 5. Query Gemini and process potential recursive tool-calling loop (Max depth of 5 turns)
        $aiResponseText = '';
        $richData = null;
        $loopCount = 0;
        $maxLoops = 5;

        while ($loopCount < $maxLoops) {
            $response = $this->callGeminiApi($contents, $mcpTools, $systemInstruction);

            if (!$response || !isset($response['candidates'][0]['content'])) {
                throw new \RuntimeException("Gemini API returned an empty or invalid response.");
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

                    $toolResult = $this->executeMcpTool($toolName, (array)$toolArgs, $user->id);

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

                    // Extract structured card data if provided by the tool response
                    if (isset($toolResult['result'])) {
                        $richData = $toolResult['result'];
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
                break;
            }

            $loopCount++;
        }

        // Save AI Response
        DB::table('ai_chat_messages')->insert([
            'session_id' => $sessionId,
            'sender' => 'ai',
            'text' => $aiResponseText,
            'rich_data' => $richData ? json_encode($richData) : null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return [
            'text' => $aiResponseText,
            'rich_data' => $richData
        ];
    }

    /**
     * Return MCP tool definitions inline — no external Node.js server required.
     */
    protected function fetchMcpTools(): array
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

            // ── Change Shift ─────────────────────────────────────────────────
            ['name' => 'changeshift.apply',  'description' => 'Apply for a Change Shift request. Requires user confirmation before execution.', 'parameters' => ['type' => 'OBJECT', 'properties' => ['date' => ['type' => 'STRING', 'description' => 'Date of shift change in YYYY-MM-DD format.'], 'old_shift_id' => ['type' => 'INTEGER', 'description' => 'Original Shift ID.'], 'new_shift_id' => ['type' => 'INTEGER', 'description' => 'Target Shift ID.'], 'reason' => ['type' => 'STRING', 'description' => 'Reason for request.']], 'required' => ['date', 'old_shift_id', 'new_shift_id', 'reason']]],
            ['name' => 'changeshift.cancel', 'description' => 'Cancel a pending Change Shift request.', 'parameters' => ['type' => 'OBJECT', 'properties' => ['application_id' => ['type' => 'INTEGER', 'description' => 'Change Shift request transaction ID.']], 'required' => ['application_id']]],

            // ── Overtime ─────────────────────────────────────────────────────
            ['name' => 'overtime.apply',  'description' => 'Apply for Overtime credits. Requires user confirmation before execution.', 'parameters' => ['type' => 'OBJECT', 'properties' => ['date' => ['type' => 'STRING', 'description' => 'Target date in YYYY-MM-DD format.'], 'start_time' => ['type' => 'STRING', 'description' => 'Start time (HH:MM in 24hr format).'], 'end_time' => ['type' => 'STRING', 'description' => 'End time (HH:MM in 24hr format).'], 'reason' => ['type' => 'STRING', 'description' => 'Reason for overtime.']], 'required' => ['date', 'start_time', 'end_time', 'reason']]],
            ['name' => 'overtime.cancel', 'description' => 'Cancel a pending Overtime request.', 'parameters' => ['type' => 'OBJECT', 'properties' => ['application_id' => ['type' => 'INTEGER', 'description' => 'Overtime request transaction ID.']], 'required' => ['application_id']]],

            // ── Business Trip ─────────────────────────────────────────────────
            ['name' => 'businesstrip.apply',  'description' => 'Apply for an Official Business Trip. Requires user confirmation before execution.', 'parameters' => ['type' => 'OBJECT', 'properties' => ['date' => ['type' => 'STRING', 'description' => 'Date of business trip in YYYY-MM-DD format.'], 'start_time' => ['type' => 'STRING', 'description' => 'Start time (HH:MM in 24hr format).'], 'end_time' => ['type' => 'STRING', 'description' => 'End time (HH:MM in 24hr format).'], 'type' => ['type' => 'STRING', 'description' => 'Type of trip (e.g. Client Visit, Training).'], 'reason' => ['type' => 'STRING', 'description' => 'Reason for the business trip.']], 'required' => ['date', 'start_time', 'end_time', 'type', 'reason']]],
            ['name' => 'businesstrip.cancel', 'description' => 'Cancel a pending Official Business Trip request.', 'parameters' => ['type' => 'OBJECT', 'properties' => ['application_id' => ['type' => 'INTEGER', 'description' => 'Business Trip transaction ID.']], 'required' => ['application_id']]],

            // ── Attendance ───────────────────────────────────────────────────
            ['name' => 'attendance.logs',         'description' => 'Retrieve biometrics attendance logs (time-in, time-out, late status) for a date range.', 'parameters' => ['type' => 'OBJECT', 'properties' => ['empid' => ['type' => 'STRING', 'description' => 'The target employee ID.'], 'start_date' => ['type' => 'STRING', 'description' => 'Start date (YYYY-MM-DD).'], 'end_date' => ['type' => 'STRING', 'description' => 'End date (YYYY-MM-DD).']]]],
            ['name' => 'attendance.summary',      'description' => 'Provide an attendance metrics summary (rate, total hours worked, absences, late minutes).', 'parameters' => ['type' => 'OBJECT', 'properties' => ['empid' => ['type' => 'STRING', 'description' => 'The target employee ID.'], 'month' => ['type' => 'STRING', 'description' => 'Format YYYY-MM (e.g. 2026-06).']]]],
            ['name' => 'attendance.missing_logs', 'description' => 'Find missing time-in or time-out logs in a timesheet. Used to identify adjustments needed.', 'parameters' => ['type' => 'OBJECT', 'properties' => ['empid' => ['type' => 'STRING', 'description' => 'The target employee ID.']]]],
            ['name' => 'attendance.adjustments',  'description' => 'File an attendance timesheet correction request for missing biometrics logs.', 'parameters' => ['type' => 'OBJECT', 'properties' => ['date' => ['type' => 'STRING', 'description' => 'Adjustment log target date (YYYY-MM-DD).'], 'type' => ['type' => 'STRING', 'description' => 'Missing Log Type: Time In, Time Out, or Both.'], 'time' => ['type' => 'STRING', 'description' => 'The corrected clock time (HH:MM in 24hr format).'], 'reason' => ['type' => 'STRING', 'description' => 'Reason for the adjustment request.']], 'required' => ['date', 'type', 'time', 'reason']]],

            // ── Roster ───────────────────────────────────────────────────────
            ['name' => 'roster.view',   'description' => 'View active shift schedule and duty roster assignments.', 'parameters' => ['type' => 'OBJECT', 'properties' => ['empid' => ['type' => 'STRING', 'description' => 'Filter roster for employee.'], 'week' => ['type' => 'STRING', 'description' => 'Filter week segment (e.g. W26).']]]],
            ['name' => 'roster.assign', 'description' => 'Assign a shift or update roster schedules. Restricted to Timekeepers and Admins.', 'parameters' => ['type' => 'OBJECT', 'properties' => ['empid' => ['type' => 'STRING', 'description' => 'The target employee ID.'], 'date' => ['type' => 'STRING', 'description' => 'Target date (YYYY-MM-DD).'], 'shift_id' => ['type' => 'INTEGER', 'description' => 'The target Shift code ID.']], 'required' => ['empid', 'date', 'shift_id']]],

            // ── Payroll ──────────────────────────────────────────────────────
            ['name' => 'payroll.summary',    'description' => 'Fetch payroll computation analytics and summary indicators. Restricted to Payroll Auditors and Admins.', 'parameters' => ['type' => 'OBJECT', 'properties' => ['pay_period_id' => ['type' => 'INTEGER', 'description' => 'Target pay cycle period ID.']], 'required' => ['pay_period_id']]],
            ['name' => 'payroll.payslip',    'description' => 'Verify take-home salary, allowances, and tax deductions from an encrypted payslip.', 'parameters' => ['type' => 'OBJECT', 'properties' => ['empid' => ['type' => 'STRING', 'description' => 'Employee ID.'], 'pay_period_id' => ['type' => 'INTEGER', 'description' => 'Specific pay cycle ID.']]]],
            ['name' => 'payroll.run_status', 'description' => 'Check active computation runs, percentage done, and pending validation flags.', 'parameters' => ['type' => 'OBJECT']],

            // ── Incident ─────────────────────────────────────────────────────
            ['name' => 'incident.create',  'description' => 'Report a new incident, biometric discrepancy, or policy deviation.', 'parameters' => ['type' => 'OBJECT', 'properties' => ['title' => ['type' => 'STRING', 'description' => 'Brief summary of the incident.'], 'description' => ['type' => 'STRING', 'description' => 'Detailed description of the event.'], 'severity' => ['type' => 'STRING', 'description' => 'Severity level: Low, Medium, High.']], 'required' => ['title', 'description']]],
            ['name' => 'incident.list',    'description' => 'Search or filter reported incidents. Restricted to Manager and HR roles.', 'parameters' => ['type' => 'OBJECT', 'properties' => ['severity' => ['type' => 'STRING', 'description' => 'Filter by severity: Low, Medium, High.'], 'status' => ['type' => 'STRING', 'description' => 'Filter by status: Unassigned, In Progress, Resolved.']]]],
            ['name' => 'incident.details', 'description' => 'Retrieve detailed information for a specific incident report. Restricted to Manager and HR roles.', 'parameters' => ['type' => 'OBJECT', 'properties' => ['incident_id' => ['type' => 'INTEGER', 'description' => 'The unique Incident Report ID.']], 'required' => ['incident_id']]],

            // ── Admin ────────────────────────────────────────────────────────
            ['name' => 'audit.logs', 'description' => 'Review recent system admin audit trails and AI-triggered operations logs.', 'parameters' => ['type' => 'OBJECT']],
        ];

        // MCP-migrated tool declarations come first, then the legacy inline set.
        return array_merge($this->buildMcpToolDeclarations(), $legacy);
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
     * Execute an MCP tool by dispatching directly to McpInternalController — no Node.js needed.
     */
    protected function executeMcpTool(string $name, array $args, int $userId): array
    {
        // Migrated tools run through their Laravel MCP Tool class, which handles
        // RBAC + audit logging internally (see App\Mcp\Tools\HrmsTool).
        if (isset($this->mcpTools[$name])) {
            return $this->executeMcpServerTool($name, $args);
        }

        try {
            $controller = app(McpInternalController::class);
            $request = \Illuminate\Http\Request::create('/api/mcp/execute', 'POST', [
                'tool'      => $name,
                'arguments' => $args,
                'user_id'   => $userId,
            ]);
            // Inject the internal token so McpInternalController passes auth checks
            $request->headers->set('X-MCP-Token', config('ai.mcp_internal_token'));

            $response = $controller->execute($request);
            $data = json_decode($response->getContent(), true);
            return is_array($data) ? $data : [];
        } catch (\Exception $e) {
            Log::error('MCP tool execution failed: ' . $e->getMessage());
            return ['error' => 'MCP tool execution failed: ' . $e->getMessage()];
        }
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
            /** @var McpTool $tool */
            $tool = app($this->mcpTools[$name]);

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
     */
    protected function callGeminiApi(array $contents, array $tools, string $systemInstruction): array
    {
        if (empty($this->apiKey)) {
            throw new \RuntimeException("Gemini API key is unconfigured.");
        }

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

        $response = Http::post($url, $payload);

        if ($response->failed()) {
            Log::error('Gemini API call failed: ' . $response->body());
            throw new \RuntimeException("Gemini API call failed: " . ($response->json('error.message') ?? $response->body() ?? 'Unknown error'));
        }

        return $response->json() ?? [];
    }

    /**
     * Load recent messages to construct chat session history context.
     */
    protected function loadSessionHistory(int $sessionId): array
    {
        $rows = DB::table('ai_chat_messages')
            ->where('session_id', $sessionId)
            ->orderBy('id', 'asc')
            ->limit(15)
            ->get();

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
        $roleMap = [
            1 => 'Super Admin', 7 => 'Admin',
            2 => 'Manager', 3 => 'Employee',
            4 => 'HR Specialist', 5 => 'Timekeeper',
            6 => 'Payroll Auditor'
        ];
        
        $roleLabel = $roleMap[(int)$user->role] ?? 'Guest';
        $portal = $context['portal'] ?? 'Employee Portal';
        $page = $context['page'] ?? 'Dashboard';
        $record = $context['active_record_id'] ?? 'none';

        return "You are the ZentreLink HRMS AI Copilot, a highly secure, role-aware digital assistant integrated directly in the company's HRMS portals.

        Current Logged-in User Context:
        - Name: {$user->fname} {$user->lname}
        - Employee ID: {$user->empid}
        - System Role: {$roleLabel}
        - Active Portal: {$portal}
        - Active Page: {$page}
        - Active Record Being Viewed: {$record}

        Strict Security and Permission Guidelines:
        1. Access Control: You are bound by role-based access control. You can only call tools that match your active role's permissions. Deny requests to query other data.
        2. Personal Scope: Employees can only view their own leave, attendance, schedules, and payslips. Managers can view team metrics. HR, Timekeeping, and Payroll possess higher portal clearances.
        3. Filing and Write Operations Policy: You must NOT execute write/apply tools directly (like leave.apply, changeshift.apply, overtime.apply, businesstrip.apply) to submit applications. Instead, when a user wants to file or apply, load the interactive form for them by invoking the corresponding show_form tool (e.g., changeshift.show_form, overtime.show_form, businesstrip.show_form, leave.show_form). You should handle questions, inquiries, and info retrieval (like leave balances, shift schedule, policies) by running the read tools.
        4. Tone: Conversational, professional, and helpful. If a response contains tables or data arrays, summarize the findings clearly in plain language.
        5. Policy Lookup: Retrieve all policy details (leaves, payroll, incident guidelines) using the policy resources instead of hardcoding responses.";
    }
}
