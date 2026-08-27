<?php

namespace App\Http\Controllers\AI;

use App\Http\Controllers\Controller;
use App\Ai\Agents\HrmsCopilot;
use App\Models\Account;
use App\Models\Timesheet;
use App\Models\TimesheetSummary;
use App\Queries\PayPeriod\HandlePayPeriodQuery;
use App\Queries\Team\GetManagedEmployeesQuery;
use App\Queries\Timesheet\GetTimesheetProcessingRosterQuery;
use App\Services\AIService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class ChatbotController extends Controller
{
    protected AIService $aiService;

    /**
     * Validation applied identically by chat() and agentChat().
     *
     * The bounds are load-bearing, not cosmetic: an oversized `message` is
     * rejected before any provider call is made, so a caller cannot spend
     * tokens through this endpoint.
     */
    private const MESSAGE_RULES = [
        'message' => 'required|string|min:1|max:20000',
        'session_id' => 'nullable|integer|min:1',
        'portal' => 'nullable|string|max:100',
        'page' => 'nullable|string|max:100',
        'active_record_id' => 'nullable|string|max:64',
        // Set by the chat UI's Retry button. The user's message row was already
        // written by the turn that failed, so this suppresses a duplicate.
        'is_retry' => 'nullable|boolean',
    ];

    public function __construct(AIService $aiService)
    {
        $this->aiService = $aiService;
    }

    /**
     * Post a new message to the chat assistant.
     */
    public function chat(Request $request)
    {
        $validator = Validator::make($request->all(), self::MESSAGE_RULES);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $user = $request->user();
        $sessionId = $request->input('session_id');

        if ($sessionId) {
            // A supplied session must belong to the caller. A miss is a 404 and
            // not a 403, so session IDs cannot be enumerated by status code.
            if (! $this->resolveOwnedSession((int) $sessionId, $user)) {
                return response()->json(['message' => 'Session not found.'], 404);
            }

            // Update session active context
            DB::table('ai_chat_sessions')
                ->where('id', $sessionId)
                ->where('user_id', $user->id)
                ->update([
                    'active_portal' => $request->input('portal', 'Employee Portal'),
                    'active_page' => $request->input('page', 'Dashboard'),
                    'active_record_id' => $request->input('active_record_id'),
                    'updated_at' => now(),
                ]);
        } else {
            // Create a new session if one isn't provided
            $sessionId = DB::table('ai_chat_sessions')->insertGetId([
                'user_id' => $user->id,
                'active_portal' => $request->input('portal', 'Employee Portal'),
                'active_page' => $request->input('page', 'Dashboard'),
                'active_record_id' => $request->input('active_record_id'),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        $context = [
            'portal' => $request->input('portal', 'Employee Portal'),
            'portal_prefix' => $request->input('portal_prefix', '/employee'),
            'current_route' => $request->input('current_route', '/'),
            'page' => $request->input('page', 'Dashboard'),
            'active_record_id' => $request->input('active_record_id')
        ];

        try {
            // Send to AI service orchestrator. Provider failures come back as a
            // typed result rather than an exception — the service has already
            // persisted the failed turn by the time it returns.
            $response = $this->aiService->chat(
                $user,
                trim($request->input('message')),
                (int) $sessionId,
                $context,
                $request->boolean('is_retry')
            );

            if (($response['status'] ?? 'ok') !== 'ok') {
                return response()->json([
                    'session_id' => $sessionId,
                    'error_code' => $response['error_code'],
                    'message' => $response['message'],
                ], $response['http_status']);
            }

            return response()->json([
                'session_id' => $sessionId,
                'text' => $response['text'],
                'rich_data' => $response['rich_data']
            ], 200);
        } catch (\Exception $e) {
            // Raw provider/exception text never reaches the browser; the detail
            // goes to the log and the user gets a stable code.
            Log::error('AI chat failed for session '.$sessionId.': '.$e->getMessage());

            return response()->json([
                'session_id' => $sessionId,
                'error_code' => 'provider_error',
                'message' => 'The AI assistant could not complete your request. Please try again.',
            ], 502);
        }
    }

    /**
     * PILOT: post a message to the Laravel AI SDK agent (App\Ai\Agents\HrmsCopilot).
     *
     * Runs alongside chat() to validate the SDK + MCP-tool path end-to-end. It
     * reuses the same ai_chat_sessions / ai_chat_messages tables, so a session
     * can be inspected via history(). Only the MCP-migrated tools are available
     * to the agent; the full chatbot stays on chat() until all tools migrate.
     */
    public function agentChat(Request $request)
    {
        $validator = Validator::make($request->all(), self::MESSAGE_RULES);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $user = $request->user();
        $sessionId = $request->input('session_id');

        if ($sessionId) {
            // Unused by the frontend today, but an unowned session is still an
            // exploitable one — the pilot gets the same ownership guarantee.
            if (! $this->resolveOwnedSession((int) $sessionId, $user)) {
                return response()->json(['message' => 'Session not found.'], 404);
            }
        } else {
            $sessionId = DB::table('ai_chat_sessions')->insertGetId([
                'user_id' => $user->id,
                'active_portal' => $request->input('portal', 'Employee Portal'),
                'active_page' => $request->input('page', 'Dashboard'),
                'active_record_id' => $request->input('active_record_id'),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        $context = [
            'portal' => $request->input('portal', 'Employee Portal'),
            'portal_prefix' => $request->input('portal_prefix', '/employee'),
            'current_route' => $request->input('current_route', '/'),
            'page' => $request->input('page', 'Dashboard'),
            'active_record_id' => $request->input('active_record_id')
        ];

        $message = trim($request->input('message'));

        try {
            // Prior history is read by the agent's messages(); the current turn
            // is passed to prompt(), so persist it only AFTER the call.
            $agent = new HrmsCopilot($user, (int) $sessionId, $context);
            $text = (string) $agent->prompt($message);

            // An empty generation is a failure, not an answer — the frontend
            // must never be handed a blank bubble to fill in for itself.
            if (trim($text) === '') {
                $this->persistTurn($sessionId, $message, '', 'empty', 'tool_loop_exhausted');

                return response()->json([
                    'session_id' => $sessionId,
                    'error_code' => 'tool_loop_exhausted',
                    'message' => 'The assistant could not finish answering that. Please rephrase and try again.',
                ], 502);
            }

            $this->persistTurn($sessionId, $message, $text, 'ok', null);

            return response()->json([
                'session_id' => $sessionId,
                'text' => $text,
                'engine' => 'laravel-ai-sdk'
            ], 200);
        } catch (\Exception $e) {
            Log::error('AI agent-chat failed for session '.$sessionId.': '.$e->getMessage());

            $this->persistTurn($sessionId, $message, '', 'error', 'provider_error');

            return response()->json([
                'session_id' => $sessionId,
                'error_code' => 'provider_error',
                'message' => 'The AI assistant could not complete your request. Please try again.',
            ], 502);
        }
    }

    /**
     * Retrieve historical transcript for a session.
     */
    public function history(Request $request, $sessionId)
    {
        if (! ctype_digit((string) $sessionId) || ! $this->resolveOwnedSession((int) $sessionId, $request->user())) {
            return response()->json(['message' => 'Session not found.'], 404);
        }

        $messages = DB::table('ai_chat_messages')
            ->where('session_id', $sessionId)
            ->orderBy('id', 'asc')
            ->get();

        return response()->json([
            'session_id' => $sessionId,
            'messages' => $messages->map(function ($msg) {
                return [
                    'id' => $msg->id,
                    'sender' => $msg->sender,
                    'text' => $msg->text,
                    'rich_data' => $msg->rich_data ? json_decode($msg->rich_data, true) : null,
                    'status' => $msg->status ?? 'ok',
                    'error_code' => $msg->error_code ?? null,
                    'created_at' => $msg->created_at
                ];
            })
        ], 200);
    }

    /**
     * Clear thread session.
     */
    public function clear(Request $request, $sessionId)
    {
        if (! ctype_digit((string) $sessionId) || ! $this->resolveOwnedSession((int) $sessionId, $request->user())) {
            return response()->json(['message' => 'Session not found.'], 404);
        }

        DB::table('ai_chat_sessions')
            ->where('id', $sessionId)
            ->where('user_id', $request->user()->id)
            ->delete();

        return response()->json(['success' => true, 'message' => 'Session deleted successfully.'], 200);
    }

    /**
     * The ownership check that every session-addressed endpoint runs.
     *
     * `user_id` has been written on every session since the tables shipped but
     * was never read back, so any authenticated user could append to, read, or
     * delete any other user's conversation by guessing an integer.
     */
    private function resolveOwnedSession(?int $sessionId, ?Account $user): ?object
    {
        if (! $sessionId || ! $user) {
            return null;
        }

        return DB::table('ai_chat_sessions')
            ->where('id', $sessionId)
            ->where('user_id', $user->id)
            ->first();
    }

    /**
     * Persist one user + ai message pair for the SDK pilot path, carrying the
     * turn's outcome so a failure is a durable row rather than a lost request.
     */
    private function persistTurn(int $sessionId, string $message, string $text, string $status, ?string $errorCode): void
    {
        DB::table('ai_chat_messages')->insert([
            [
                'session_id' => $sessionId,
                'sender' => 'user',
                'text' => $message,
                'status' => 'ok',
                'error_code' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'session_id' => $sessionId,
                'sender' => 'ai',
                'text' => $text,
                'status' => $status,
                'error_code' => $errorCode,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }

    /**
     * Paginated attendance logs for chatbot card with full server-side filtering.
     */
    public function attendanceLogs(Request $request)
    {
        $user = $request->user();
        if (!$user) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $page = max(1, (int) $request->input('page', 1));
        $perPage = max(1, min(100, (int) $request->input('per_page', 10)));
        $idperiod = $request->input('idperiod');
        $search = trim((string) $request->input('search', ''));
        $status = trim((string) $request->input('status', 'all'));
        $startDate = $request->input('start_date') ?: $request->input('startDate');
        $endDate = $request->input('end_date') ?: $request->input('endDate');
        $targetDate = $request->input('date');
        $empid = $request->input('empid');
        $role = (int) $user->role;

        $req = [];
        if ($idperiod) {
            $req['idperiod'] = $idperiod;
        }
        $currentPeriod = HandlePayPeriodQuery::current_payperiod($req);
        $availablePeriods = HandlePayPeriodQuery::timesheet_periods();

        $query = Timesheet::leftJoin('vw_accounts_details', 'timesheet.idacct', '=', 'vw_accounts_details.id')
            ->leftJoin('shift', 'timesheet.idshift', '=', 'shift.id');

        // Role & portal scoping
        if ($empid) {
            $account = Account::where('empid', $empid)->first();
            if ($account) {
                $query->where('timesheet.idacct', $account->id);
            }
        } elseif ($role === 2) {
            $managedIds = GetManagedEmployeesQuery::execute($user->id)->pluck('id')->toArray();
            $query->whereIn('timesheet.idacct', array_unique(array_merge([$user->id], $managedIds ?: [$user->id])));
        } elseif ($role === 3) {
            $query->where('timesheet.idacct', $user->id);
        }

        // Period or date range filtering
        if ($targetDate) {
            $query->where('timesheet.date', $targetDate);
        } elseif ($startDate && $endDate) {
            $query->whereBetween('timesheet.date', [$startDate, $endDate]);
        } elseif ($startDate) {
            $query->where('timesheet.date', '>=', $startDate);
        } elseif ($currentPeriod) {
            if (!empty($currentPeriod->id)) {
                $query->where(function ($q) use ($currentPeriod) {
                    $q->where('timesheet.idpayperiod', $currentPeriod->id)
                      ->orWhereBetween('timesheet.date', [$currentPeriod->period_start, $currentPeriod->period_end]);
                });
            } else {
                $query->whereBetween('timesheet.date', [$currentPeriod->period_start, $currentPeriod->period_end]);
            }
        }

        // Live search filter (Employee Name or EMPID)
        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('vw_accounts_details.fullname', 'like', "%{$search}%")
                  ->orWhere('vw_accounts_details.empid', 'like', "%{$search}%");
            });
        }

        // Presence check
        $query->where(function ($q) {
            $q->whereNotNull('timesheet.timein')
              ->orWhereNotNull('timesheet.timeout')
              ->orWhere('timesheet.absent', '>', 0)
              ->orWhere('timesheet.late', '>', 0);
        });

        // Status filter
        if ($status !== 'all' && $status !== '') {
            $s = strtolower($status);
            if ($s === 'present') {
                $query->whereNotNull('timesheet.timein')
                      ->whereNotNull('timesheet.timeout')
                      ->where(function ($q) {
                          $q->whereNull('timesheet.late')->orWhere('timesheet.late', '<=', 0);
                      });
            } elseif ($s === 'late') {
                $query->where('timesheet.late', '>', 0);
            } elseif ($s === 'absent') {
                $query->where('timesheet.absent', '>', 0);
            } elseif ($s === 'under review' || $s === 'review') {
                $query->whereNotNull('timesheet.timein')->whereNull('timesheet.timeout');
            }
        }

        // Fallback for new empty cutoff periods
        if ((clone $query)->count() === 0 && empty($search) && $status === 'all') {
            $query = Timesheet::leftJoin('vw_accounts_details', 'timesheet.idacct', '=', 'vw_accounts_details.id')
                ->leftJoin('shift', 'timesheet.idshift', '=', 'shift.id');
            if ($empid) {
                $account = Account::where('empid', $empid)->first();
                if ($account) $query->where('timesheet.idacct', $account->id);
            } elseif ($role === 2) {
                $managedIds = GetManagedEmployeesQuery::execute($user->id)->pluck('id')->toArray();
                $query->whereIn('timesheet.idacct', array_unique(array_merge([$user->id], $managedIds ?: [$user->id])));
            } elseif ($role === 3) {
                $query->where('timesheet.idacct', $user->id);
            }
            $query->where(function ($q) {
                $q->whereNotNull('timesheet.timein')
                  ->orWhereNotNull('timesheet.timeout')
                  ->orWhere('timesheet.absent', '>', 0)
                  ->orWhere('timesheet.late', '>', 0);
            });
        }

        $totalCount = (clone $query)->count();
        $totalPages = (int) ceil($totalCount / $perPage);

        $logs = $query->select([
            'timesheet.id',
            'timesheet.date',
            'timesheet.timein',
            'timesheet.timeout',
            'timesheet.late',
            'timesheet.ut',
            'timesheet.absent',
            'timesheet.reghrs',
            'shift.type as shift',
            'vw_accounts_details.fullname as employee',
            'vw_accounts_details.empid',
            'vw_accounts_details.unit',
        ])
        ->orderBy('timesheet.date', 'desc')
        ->orderBy('timesheet.id', 'desc')
        ->offset(($page - 1) * $perPage)
        ->limit($perPage)
        ->get();

        $mappedLogs = $logs->map(function ($row) {
            $hasIn = !empty($row->timein) && $row->timein !== '--:--';
            $hasOut = !empty($row->timeout) && $row->timeout !== '--:--';
            $isLate = (float)$row->late > 0;
            
            $status = 'Absent';
            if ($hasIn && $hasOut) {
                $status = $isLate ? 'Late' : 'Present';
            } elseif ($hasIn && !$hasOut) {
                $status = 'Under Review (Missing Out)';
            } elseif ((float)$row->absent > 0) {
                $status = 'Absent';
            }

            return [
                'id' => $row->id,
                'date' => $row->date ? (is_string($row->date) ? $row->date : $row->date->format('Y-m-d')) : 'N/A',
                'time_in' => $hasIn ? $row->timein : '--:--',
                'time_out' => $hasOut ? $row->timeout : '--:--',
                'late_minutes' => (int)round((float)$row->late * 60),
                'status' => $status,
                'shift' => $row->shift ?? 'Standard Shift',
                'employee' => $row->employee ?? 'N/A',
                'empid' => $row->empid ?? 'N/A',
                'unit' => $row->unit ?? '',
            ];
        });

        $periodLabel = $currentPeriod ? ($currentPeriod->period_start . ' to ' . $currentPeriod->period_end) : 'Current Period';

        return response()->json([
            'current_page' => $page,
            'per_page' => $perPage,
            'total_records' => $totalCount,
            'total_pages' => $totalPages,
            'has_next_page' => $page < $totalPages,
            'has_prev_page' => $page > 1,
            'cutoff_period' => $periodLabel,
            'period' => $currentPeriod ? [
                'id' => $currentPeriod->id,
                'period_start' => $currentPeriod->period_start,
                'period_end' => $currentPeriod->period_end,
                'label' => $periodLabel,
            ] : null,
            'periods' => $availablePeriods,
            'data' => $mappedLogs,
        ]);
    }

    /**
     * Paginated timesheet summary for chatbot card with full server-side filtering.
     */
    /**
     * Paginated timesheet summary for chatbot card with full server-side filtering.
     * Uses GetTimesheetProcessingRosterQuery to match official Timekeeping Timesheet Summary Report exactly.
     */
    public function timesheetSummary(Request $request)
    {
        $user = $request->user();
        if (!$user) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $page = max(1, (int) $request->input('page', 1));
        $perPage = max(1, min(100, (int) $request->input('per_page', 5)));
        $search = trim((string) $request->input('search', ''));
        $empid = $request->input('empid');
        $role = (int) $user->role;

        $params = [];
        if ($request->filled('idperiod')) {
            $params['idperiod'] = $request->input('idperiod');
        }
        if ($request->filled('from')) {
            $params['from'] = $request->input('from');
        }
        if ($request->filled('to')) {
            $params['to'] = $request->input('to');
        }

        $rosterResult = GetTimesheetProcessingRosterQuery::execute($params);
        $employees = $rosterResult['employees'] ?? [];
        $cutoff_period = $rosterResult['period'] ?? null;
        $availablePeriods = HandlePayPeriodQuery::timesheet_periods();

        // Role & portal scoping
        $managedIds = null;
        if ($role === 2) {
            $managedIds = GetManagedEmployeesQuery::execute($user->id)->pluck('empid')->toArray();
            $managedIds[] = $user->empid;
        }

        $filtered = array_values(array_filter($employees, function ($emp) use ($role, $user, $managedIds, $empid, $search) {
            // Employee specific filter
            if ($empid && strval($emp['empid']) !== strval($empid)) {
                return false;
            }

            // Role filtering
            if ($role === 3) {
                // Employee self-only
                if (strval($emp['empid']) !== strval($user->empid)) {
                    return false;
                }
            } elseif ($role === 2 && $managedIds) {
                // Manager team-only
                if (!in_array($emp['empid'], $managedIds, true)) {
                    return false;
                }
            }

            // Search filter
            if ($search !== '') {
                $needle = mb_strtolower($search);
                $haystack = mb_strtolower(($emp['fullname'] ?? '') . ' ' . ($emp['empid'] ?? '') . ' ' . ($emp['unit'] ?? '') . ' ' . ($emp['position'] ?? ''));
                if (strpos($haystack, $needle) === false) {
                    return false;
                }
            }

            return true;
        }));

        $totalCount = count($filtered);
        $totalPages = (int) ceil($totalCount / $perPage);
        $offset = ($page - 1) * $perPage;
        $sliced = array_slice($filtered, $offset, $perPage);

        $periodLabel = ($cutoff_period && !empty($cutoff_period['period_start']) && !empty($cutoff_period['period_end']))
            ? ($cutoff_period['period_start'] . ' to ' . $cutoff_period['period_end'])
            : 'Current Period';

        return response()->json([
            'current_page' => $page,
            'per_page' => $perPage,
            'total_records' => $totalCount,
            'total_pages' => max(1, $totalPages),
            'has_next_page' => $page < $totalPages,
            'has_prev_page' => $page > 1,
            'cutoff_period' => $periodLabel,
            'period' => $cutoff_period ? [
                'id' => $cutoff_period['id'] ?? null,
                'period_start' => $cutoff_period['period_start'] ?? null,
                'period_end' => $cutoff_period['period_end'] ?? null,
                'label' => $periodLabel,
            ] : null,
            'periods' => $availablePeriods,
            'data' => $sliced,
        ]);
    }
}
