<?php

namespace App\Actions\Messages;

use App\Actions\Action;
use App\Models\Conversation;

/**
 * GeneralAccessAction
 *
 * Encapsulates the single access rule for system/default channels (is_system = true).
 *
 * Design principle (spec §14, Decision 5):
 *   General is a company-wide default channel.
 *   Membership is automatic — no conversation_members row is needed.
 *   Access is controlled exclusively by the HRMS account status:
 *     accounts.status = 1 (active)  → allowed
 *     accounts.status = 0 (inactive/resigned) → denied
 *
 * This action is called from MessagesController before any Q/H execution
 * whenever the conversation has is_system = true.  Non-system channels
 * always pass (the guard is a no-op for them).
 */
class GeneralAccessAction extends Action
{
    /**
     * Returns true if the user may interact with this conversation.
     *
     * For system channels: requires accounts.status = 1.
     * For non-system channels: always returns true (not this action's concern).
     *
     * @param  Conversation  $conversation
     * @param  \App\Models\Account  $user
     * @return bool
     */
    public static function check(Conversation $conversation, $user): bool
    {
        if (! $conversation->is_system) {
            return true; // non-system channels bypass this guard
        }

        return (int) $user->status === 1;
    }

    /**
     * Standard 403 rejection payload for inactive accounts attempting
     * to interact with a system channel.
     *
     * Shape matches the project-wide error contract:
     *   { success: false, message: string, code: string }
     *
     * The frontend uses `code === 'ACCOUNT_INACTIVE'` to render the
     * activation banner (AC-35) rather than a generic error.
     *
     * @return array
     */
    public static function denyResponse(): array
    {
        return [
            'success' => false,
            'message' => 'Your account is inactive. Please contact HR to restore access.',
            'code'    => 'ACCOUNT_INACTIVE',
        ];
    }

    /**
     * Convenience: check and return a ready-to-send JSON response on denial.
     *
     * Usage in controller:
     *   if ($denied = GeneralAccessAction::guard($conversation, $user)) {
     *       return $denied;
     *   }
     *
     * @param  Conversation  $conversation
     * @param  \App\Models\Account  $user
     * @return \Illuminate\Http\JsonResponse|null  null when access is allowed
     */
    public static function guard(Conversation $conversation, $user): ?\Illuminate\Http\JsonResponse
    {
        if (static::check($conversation, $user)) {
            return null;
        }

        return response()->json(static::denyResponse(), 403);
    }

    /**
     * Required by Action base class — not used directly.
     * Use check(), denyResponse(), or guard() instead.
     */
    public static function execute($params = [])
    {
        return null;
    }
}
