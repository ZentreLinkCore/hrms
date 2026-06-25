<?php

use Illuminate\Support\Facades\Broadcast;
use App\Models\Conversation;

/*
|--------------------------------------------------------------------------
| Broadcast Channels
|--------------------------------------------------------------------------
|
| Here you may register all of the event broadcasting channels that your
| application supports. The given channel authorization callbacks are
| used to check if an authenticated user can listen to the channel.
|
*/

/**
 * Private conversation channel.
 * A user can subscribe if they are a member, OR if the conversation is a
 * public channel/announcement type (visible to all employees).
 */
Broadcast::channel('conversation.{conversationId}', function ($user, $conversationId) {
    $conversation = Conversation::find($conversationId);
    if (!$conversation) return false;

    // Public channels/announcements — all authenticated users may subscribe
    if (in_array($conversation->type, ['channel', 'announcement'])) {
        return ['id' => $user->id, 'name' => $user->fname . ' ' . $user->lname];
    }

    // DM or private — must be a member
    $isMember = $conversation->members()->where('account_id', $user->id)->exists();
    if (!$isMember) return false;

    return ['id' => $user->id, 'name' => $user->fname . ' ' . $user->lname];
});

/**
 * Private per-user channel.
 * Used for global events like unread badge updates, notifications.
 * Only the authenticated user matching {userId} may subscribe.
 */
Broadcast::channel('user.{userId}', function ($user, $userId) {
    return (int) $user->id === (int) $userId;
});
