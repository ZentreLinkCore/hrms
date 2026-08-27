<?php

namespace App\Queries\Ai;

use App\Queries\Query;
use Illuminate\Support\Facades\DB;

/**
 * Aggregates the AI assistant's real failure and latency record over a date
 * range, so "it broke twice last week" becomes an answerable question.
 *
 * Surfacing an error to the one user who hit it is necessary but not
 * sufficient — nobody is watching. This reads the two tables that already
 * exist: `ai_chat_messages` (one row per turn, carrying its outcome) and
 * `ai_audit_logs` (one row per tool attempt, allowed or denied).
 *
 * `recent_failures` deliberately carries no message text. A failed turn is
 * persisted with `text = ''`, so there is no transcript content to expose here
 * — the panel shows which turn failed and why, never what was said.
 */
class GetAiHealthQuery extends Query
{
    /** Failure rows returned to the panel. */
    private const RECENT_FAILURE_LIMIT = 20;

    /**
     * @param  array<string, mixed>  $params  Expects 'start' and 'end' as Y-m-d.
     * @return array<string, mixed>
     */
    public static function execute(array $params = []): array
    {
        $start = ($params['start'] ?? now()->subDays(7)->toDateString()).' 00:00:00';
        $end = ($params['end'] ?? now()->toDateString()).' 23:59:59';

        return [
            'start' => $params['start'] ?? null,
            'end' => $params['end'] ?? null,
            'total_turns' => self::totalTurns($start, $end),
            'failures_by_code' => self::failuresByCode($start, $end),
            'denials_by_tool' => self::denialsByTool($start, $end),
            'p95_duration_ms' => self::p95DurationMs($start, $end),
            'recent_failures' => self::recentFailures($start, $end),
        ];
    }

    /**
     * One "turn" is one assistant reply — successful or not.
     */
    protected static function totalTurns(string $start, string $end): int
    {
        return DB::table('ai_chat_messages')
            ->where('sender', 'ai')
            ->whereBetween('created_at', [$start, $end])
            ->count();
    }

    /**
     * Failed turns grouped by why they failed. 'empty' turns (the model
     * produced nothing) are counted alongside provider errors — both are
     * answers the user never got.
     *
     * @return array<string, int>
     */
    protected static function failuresByCode(string $start, string $end): array
    {
        return DB::table('ai_chat_messages')
            ->select('error_code', DB::raw('COUNT(*) as total'))
            ->where('sender', 'ai')
            ->where('status', '!=', 'ok')
            ->whereBetween('created_at', [$start, $end])
            ->groupBy('error_code')
            ->pluck('total', 'error_code')
            ->map(fn ($total) => (int) $total)
            ->toArray();
    }

    /**
     * RBAC denials per tool. A spike here is either an attack or a policy that
     * is too tight — both are worth seeing.
     *
     * @return array<string, int>
     */
    protected static function denialsByTool(string $start, string $end): array
    {
        return DB::table('ai_audit_logs')
            ->select('tool_name', DB::raw('COUNT(*) as total'))
            ->where('authorized', false)
            ->whereBetween('created_at', [$start, $end])
            ->groupBy('tool_name')
            ->pluck('total', 'tool_name')
            ->map(fn ($total) => (int) $total)
            ->toArray();
    }

    /**
     * 95th-percentile tool wall-clock, by offset rather than a window function,
     * so it runs on the MySQL versions this app already targets.
     */
    protected static function p95DurationMs(string $start, string $end): ?int
    {
        $base = fn () => DB::table('ai_audit_logs')
            ->whereNotNull('duration_ms')
            ->whereBetween('created_at', [$start, $end]);

        $total = $base()->count();
        if ($total === 0) {
            return null;
        }

        $offset = max(0, (int) ceil($total * 0.95) - 1);

        $value = $base()
            ->orderBy('duration_ms', 'asc')
            ->offset($offset)
            ->limit(1)
            ->value('duration_ms');

        return $value === null ? null : (int) $value;
    }

    /**
     * The most recent failed turns. No message text — see the class docblock.
     *
     * @return array<int, array<string, mixed>>
     */
    protected static function recentFailures(string $start, string $end): array
    {
        return DB::table('ai_chat_messages as m')
            ->leftJoin('ai_chat_sessions as s', 's.id', '=', 'm.session_id')
            ->select(
                'm.id',
                'm.session_id',
                'm.status',
                'm.error_code',
                'm.created_at',
                's.user_id',
                's.active_portal',
                's.active_page'
            )
            ->where('m.sender', 'ai')
            ->where('m.status', '!=', 'ok')
            ->whereBetween('m.created_at', [$start, $end])
            ->orderBy('m.id', 'desc')
            ->limit(self::RECENT_FAILURE_LIMIT)
            ->get()
            ->map(fn ($row) => (array) $row)
            ->toArray();
    }
}
