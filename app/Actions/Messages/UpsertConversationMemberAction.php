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

    private static function isDuplicateKey(QueryException $e): bool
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
