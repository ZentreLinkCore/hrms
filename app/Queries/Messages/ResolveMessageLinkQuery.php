<?php

namespace App\Queries\Messages;

use App\Actions\Messages\ResolveThreadRootAction;
use App\Models\Conversation;
use App\Models\Message;
use App\Queries\Query;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class ResolveMessageLinkQuery extends Query
{
    /**
     * Where a shared message link (`/messages/link/{uuid}`) points, for the viewer.
     *
     * Null when the uuid is malformed or unknown, when the message was deleted, and when the viewer may not read
     * its conversation (`Conversation::visibleTo`, the rule of every message list). One answer for all of them,
     * so a link never confirms that a conversation the viewer cannot see exists. Only ids go back: what the
     * message says is read through the message endpoints, which apply the same rule again.
     *
     * @param  array{uuid?: string, user?: \App\Models\Account|null}  $params
     * @return array{conversation_id: int, message_id: int, thread_root_id: int|null}|null
     *         thread_root_id is set only for a reply that lives inside its thread alone (not also sent to the
     *         conversation), which the main feed does not show
     */
    public static function execute($params = [])
    {
        $user = $params['user'] ?? Auth::user();
        $uuid = (string) ($params['uuid'] ?? '');
        if (!$user || !Str::isUuid($uuid)) {
            return null;
        }

        $message = Message::visible()
            ->where('uuid', strtolower($uuid))
            ->first(['id', 'conversation_id', 'reply_to_id', 'is_thread_broadcast']);
        if (!$message || !Conversation::isVisibleTo($message->conversation_id, $user)) {
            return null;
        }

        $threadOnly = $message->reply_to_id && !$message->is_thread_broadcast;

        return [
            'conversation_id' => (int) $message->conversation_id,
            'message_id'      => (int) $message->id,
            'thread_root_id'  => $threadOnly ? ResolveThreadRootAction::execute($message) : null,
        ];
    }
}
