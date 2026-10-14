<?php

namespace App\Actions\Messages;

use App\Actions\Action;
use Illuminate\Support\Facades\DB;

/**
 * Whether an account manages a channel: its creator (the Lead Admin) or one of its co-admins.
 * A role_access never makes anyone a channel admin.
 */
class IsChannelAdminAction extends Action
{
    /**
     * @param array $params [
     *   'conversation' => Conversation,
     *   'account_id'   => int,
     *   'member'       => object|null  optional: the account's conversation_members row when the caller
     *                                  already loaded it (null means "not a member"); omit to look it up,
     * ]
     * @return bool
     */
    public static function execute($params = [])
    {
        $conversation = $params['conversation'];
        $accountId = (int) ($params['account_id'] ?? 0);

        if (isset($conversation->created_by) && (int) $conversation->created_by === $accountId) {
            return true;
        }

        $member = array_key_exists('member', $params)
            ? $params['member']
            : DB::table('conversation_members')
                ->where('conversation_id', $conversation->id)
                ->where('account_id', $accountId)
                ->first();

        return $member !== null && !empty($member->is_admin);
    }
}
