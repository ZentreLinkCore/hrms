<?php

namespace App\Actions\Messages;

use App\Actions\Action;
use App\Queries\Messages\GetMessagesQuery;
use Illuminate\Support\Facades\Cache;

/**
 * Moves a user's read position inside one thread forward - never backward.
 *
 * Thread positions are kept in the cache (GetMessagesQuery::threadReadCacheKey),
 * independent of the conversation's last_read_message_id. The lock makes the
 * compare-and-set atomic, so overlapping or out-of-order requests (reconnects, two
 * devices) can neither move a position back nor report the same advance twice.
 */
class AdvanceThreadReadAction extends Action
{
    private const TTL_SECONDS = 86400 * 30;

    /**
     * @param array $params [
     *   'thread_root_id' => int,
     *   'account_id'     => int,
     *   'message_id'     => int  the newest root/reply id the user has seen,
     * ]
     * @return array{advanced: bool, last_read_id: int}
     */
    public static function execute($params = [])
    {
        $threadRootId = (int) ($params['thread_root_id'] ?? 0);
        $accountId = (int) ($params['account_id'] ?? 0);
        $targetId = (int) ($params['message_id'] ?? 0);

        if ($threadRootId <= 0 || $accountId <= 0 || $targetId <= 0) {
            return ['advanced' => false, 'last_read_id' => 0];
        }

        $key = GetMessagesQuery::threadReadCacheKey($threadRootId, $accountId);
        $advanced = false;

        $lastReadId = Cache::lock("lock_{$key}", 5)->block(3, function () use ($key, $targetId, &$advanced) {
            $current = (int) Cache::get($key, 0);
            if ($targetId <= $current) {
                return $current;
            }

            Cache::put($key, $targetId, self::TTL_SECONDS);
            $advanced = true;

            return $targetId;
        });

        return ['advanced' => $advanced, 'last_read_id' => (int) $lastReadId];
    }
}
