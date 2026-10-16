<?php

namespace App\Actions\Messages;

use App\Actions\Action;
use App\Models\Message;

/**
 * The root of the thread a reply belongs to: the first message up its reply chain that answers nothing.
 *
 * The walk stays inside the reply's own conversation and stops on a loop, so a corrupt chain can neither reach
 * another conversation nor spin. A parent that cannot be found ends the walk on the id that pointed at it.
 */
class ResolveThreadRootAction extends Action
{
    /**
     * @param  Message|null  $message
     * @return int|null  null for a message that is not a reply
     */
    public static function execute($message = null): ?int
    {
        if (!$message instanceof Message || !$message->reply_to_id) {
            return null;
        }

        $conversationId = (int) $message->conversation_id;
        $inConversation = fn ($id) => Message::where('conversation_id', $conversationId)->find($id);

        $current = $message->relationLoaded('parent') && $message->parent
            && (int) $message->parent->conversation_id === $conversationId
                ? $message->parent
                : $inConversation($message->reply_to_id);
        $rootId = (int) $message->reply_to_id;
        $visited = [(int) $message->id];

        while ($current && $current->reply_to_id !== null && !in_array((int) $current->id, $visited, true)) {
            $visited[] = (int) $current->id;
            $rootId = (int) $current->reply_to_id;
            $current = $inConversation($current->reply_to_id);
        }

        return $rootId;
    }
}
