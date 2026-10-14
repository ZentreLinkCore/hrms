<?php

namespace Tests\Feature\Messages;

use Illuminate\Support\Facades\DB;

/**
 * Query counting for the messaging performance regression tests.
 *
 * `captureQueries()` returns the SQL of every query the callback ran, so a test can compare the
 * cost of the same request at two sizes (5 vs 25 messages, 3 vs 30 members) and fail when the cost
 * grows with the data instead of staying constant.
 */
trait CountsQueries
{
    /** @return array<int, string> the SQL text of every query run by $callback, in order */
    protected function captureQueries(callable $callback): array
    {
        return array_column($this->captureQueryLog($callback), 'query');
    }

    /** @return array<int, array{query: string, bindings: array, time: float}> every query run by $callback, in order */
    protected function captureQueryLog(callable $callback): array
    {
        DB::flushQueryLog();
        DB::enableQueryLog();

        try {
            $callback();
            $log = DB::getQueryLog();
        } finally {
            DB::disableQueryLog();
            DB::flushQueryLog();
        }

        return $log;
    }

    /**
     * The queries that read from, join, write to or update the given table (matched on the quoted
     * table name, so `conversations` does not also match `conversation_members`).
     *
     * @param  array<int, string>  $queries
     * @return array<int, string>
     */
    protected function queriesOn(array $queries, string $table): array
    {
        return array_values(array_filter(
            $queries,
            fn (string $sql) => (bool) preg_match('/\b(from|join|into|update)\s+`' . preg_quote($table, '/') . '`/i', $sql)
        ));
    }
}
