<?php

namespace App\Actions\Messages;

use App\Actions\Action;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;

/**
 * Race-safe writes to conversation_members.
 *
 * The table has a unique index on (conversation_id, account_id), but "check, then insert" can still
 * run twice at once (a second device, a reconnect, a double tap). The loser of that race gets a
 * duplicate-key error (MySQL 1062): it is not a failure, so it is absorbed here - and only it:
 * every other database error is rethrown.
 */
class UpsertConversationMemberAction extends Action
{
    private const MYSQL_DUPLICATE_KEY = 1062;

    /**
     * Set a member's conversation read position, creating the row on first read.
     */
    public static function readPosition(int $conversationId, int $accountId, int $messageId): void
    {
        $keys = ['conversation_id' => $conversationId, 'account_id' => $accountId];
        $values = ['last_read_message_id' => $messageId, 'updated_at' => now()];

        try {
            DB::table('conversation_members')->updateOrInsert($keys, $values);
        } catch (QueryException $e) {
            if (!self::isDuplicateKey($e)) {
                throw $e;
            }

            // The other request created the row first: move its position instead.
            DB::table('conversation_members')->where($keys)->update($values);
        }
    }

    /**
     * Advance one account's read position in several conversations with a single UPDATE.
     *
     * A position only moves forward: a row already at or past the given message id (or moved there by a
     * concurrent request) is left as it is. An account with no row yet in one of the conversations gets
     * one, as readPosition() does - callers pass only conversations the account may read.
     *
     * @param  array<int,int>  $positions  conversation id => newest message id the account has seen
     * @return array<int,int>  conversation id => the stored position afterwards
     */
    public static function advanceReadPositions(int $accountId, array $positions): array
    {
        $positions = array_filter(array_map('intval', $positions), fn ($messageId) => $messageId > 0);
        if (empty($positions)) {
            return [];
        }

        // Only integers reach the SQL: the keys and values were cast above.
        $case = 'CASE conversation_id';
        foreach ($positions as $conversationId => $messageId) {
            $case .= ' WHEN ' . (int) $conversationId . ' THEN ' . $messageId;
        }
        $case .= ' END';

        DB::table('conversation_members')
            ->where('account_id', $accountId)
            ->whereIn('conversation_id', array_keys($positions))
            ->where(function ($behind) use ($case) {
                $behind->whereNull('last_read_message_id')
                    ->orWhereRaw("last_read_message_id < {$case}");
            })
            ->update(['last_read_message_id' => DB::raw($case), 'updated_at' => now()]);

        $stored = DB::table('conversation_members')
            ->where('account_id', $accountId)
            ->whereIn('conversation_id', array_keys($positions))
            ->pluck('last_read_message_id', 'conversation_id')
            ->map(fn ($messageId) => (int) $messageId)
            ->all();

        foreach (array_diff_key($positions, $stored) as $conversationId => $messageId) {
            self::readPosition((int) $conversationId, $accountId, $messageId);
            $stored[$conversationId] = $messageId;
        }

        return $stored;
    }

    /**
     * Add a member row; adding someone who is already a member is a no-op.
     *
     * @param array $row conversation_id, account_id, timestamps and optionally is_admin
     */
    public static function insertRow(array $row): void
    {
        try {
            DB::table('conversation_members')->insert($row);
        } catch (QueryException $e) {
            if (!self::isDuplicateKey($e)) {
                throw $e;
            }
        }
    }

    /** Whether a database error is a duplicate-key violation (MySQL 1062), the loser of a race. */
    public static function isDuplicateKey(QueryException $e): bool
    {
        return (int) ($e->errorInfo[1] ?? 0) === self::MYSQL_DUPLICATE_KEY;
    }

    /**
     * Required by the Action base class - not used directly. Use readPosition() or insertRow().
     */
    public static function execute($params = [])
    {
        return null;
    }
}
