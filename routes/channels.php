<?php

use Illuminate\Support\Facades\Broadcast;
use App\Actions\Messages\GeneralAccessAction;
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
| Broadcast::channel() is a magic __call forward to connection()->channel(),
| which only ever touches the DEFAULT connection (config('broadcasting.default'),
| currently 'pusher') — each named connection resolves and caches its OWN
| Broadcaster instance with its OWN channel registry. Which single connection
| is actually active is a plain kill switch: BROADCAST_CONNECTION here,
| EXPO_PUBLIC_BROADCAST_CONNECTION / VITE_BROADCAST_CONNECTION on the clients
| (see resources/views/mobapp's services/realtime/echo.ts and
| resources/views/web's app/echo.ts) — no auto-detection, no switching. Both
| patterns are still registered on BOTH connections here anyway, so flipping
| the client's switch without remembering to also flip the backend's doesn't
| leave you debugging a bogus "no channel matched" rejection instead of the
| thing you actually meant to test.
|
*/

$conversationChannel = function ($user, $conversationId) {
    // Same rule as the REST API (Conversation::scopeVisibleTo): members, public channels
    // and announcements. Private channels are members-only too - this feed carries their
    // messages and read positions.
    if (!Conversation::isVisibleTo($conversationId, $user)) return false;

    // REST refuses an inactive account on a system channel (GeneralAccessAction), so the live feed must too.
    $conversation = Conversation::find($conversationId);
    if ($conversation && !GeneralAccessAction::check($conversation, $user)) return false;

    return ['id' => $user->id, 'name' => $user->fname . ' ' . $user->lname];
};

/**
 * Private per-user channel.
 * Used for global events like unread badge updates, notifications.
 * Only the authenticated user matching {userId} may subscribe.
 */
$userChannel = function ($user, $userId) {
    return (int) $user->id === (int) $userId;
};

foreach (['pusher', 'reverb'] as $connection) {
    /**
     * Private conversation channel.
     * A user can subscribe if they are a member, OR if the conversation is a
     * public channel/announcement type (visible to all employees).
     */
    Broadcast::connection($connection)->channel('conversation.{conversationId}', $conversationChannel);
    Broadcast::connection($connection)->channel('user.{userId}', $userChannel);
}
