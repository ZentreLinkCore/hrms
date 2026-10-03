<?php

namespace App\Actions\Messages;

use App\Actions\Action;
use App\Events\Messages\MessageSent;
use App\Models\Account;
use App\Models\Conversation;
use App\Models\Message;
use App\Queries\Messages\GetMessagesQuery;
use Illuminate\Support\Facades\Log;

class RecordSystemEventAction extends Action
{
    /**
     * Records a channel system event and broadcasts it via real-time messaging.
     *
     * @param array $params [
     *   'conversation_id' => int,
     *   'event_type'      => string, // member_added, member_joined, member_left, member_removed, channel_created, channel_renamed, channel_description_changed, channel_archived, channel_unarchived
     *   'actor_id'        => int,
     *   'target_user_ids' => array|int|null,
     *   'metadata'        => array|null, // e.g. ['old_name' => ..., 'new_name' => ...]
     * ]
     * @return Message|null
     */
    public static function execute($params = [])
    {
        try {
            $conversationId = (int) ($params['conversation_id'] ?? 0);
            $eventType      = trim((string) ($params['event_type'] ?? ''));
            $actorId        = (int) ($params['actor_id'] ?? 0);
            $targetUserIds  = (array) ($params['target_user_ids'] ?? []);
            $metadata       = (array) ($params['metadata'] ?? []);

            if (!$conversationId || !$eventType || !$actorId) {
                return null;
            }

            $conversation = Conversation::find($conversationId);
            if (!$conversation) {
                return null;
            }

            // General / default company channels: do not generate manual membership events
            $isSystemChannel = (bool) (
                ($conversation->is_system ?? false) ||
                (int)$conversation->id === 1 ||
                strtolower(trim($conversation->name)) === 'general'
            );
            $membershipEvents = ['member_added', 'member_joined', 'member_left', 'member_removed'];
            if ($isSystemChannel && in_array($eventType, $membershipEvents)) {
                return null;
            }

            $actor = Account::find($actorId);
            $actorName = $actor ? trim($actor->fname . ' ' . $actor->lname) : 'A team member';

            $targetAccounts = !empty($targetUserIds)
                ? Account::whereIn('id', $targetUserIds)->get()
                : collect();

            $targetNames = $targetAccounts->map(fn($acc) => trim($acc->fname . ' ' . $acc->lname))->values()->all();

            $channelName = $conversation->name ? '#' . ltrim($conversation->name, '#') : '#channel';

            // Generate canonical text based on event_type
            $formattedText = self::generateEventText($eventType, $actorName, $channelName, $targetNames, $metadata);

            if (empty($formattedText)) {
                return null;
            }

            $systemEventPayload = [
                'event_type'      => $eventType,
                'actor_id'        => $actorId,
                'actor_name'      => $actorName,
                'channel_id'      => $conversationId,
                'channel_name'    => $conversation->name,
                'target_user_ids' => array_values(array_map('intval', $targetUserIds)),
                'target_names'    => $targetNames,
                'metadata'        => $metadata,
                'created_at'      => now()->toIso8601String(),
            ];

            $msgData = [
                'conversation_id' => $conversationId,
                'sender_id'       => $actorId,
                'text'            => $formattedText,
                'created_at'      => now(),
            ];

            try {
                if (\Illuminate\Support\Facades\Schema::hasColumn('messages', 'system_event')) {
                    $msgData['system_event'] = $systemEventPayload;
                }
            } catch (\Throwable $e) {}

            $message = Message::create($msgData);

            // Real-time broadcast: MessageSent on conversation.{id}
            try {
                $viewerUser = $actor ?? (object)['id' => $actorId];
                $formattedMessage = GetMessagesQuery::formatMessage($message, $viewerUser, 0);
                // Ensure system_event metadata is present on broadcast payload even if DB column is pending
                $formattedMessage['system_event'] = $systemEventPayload;
                $formattedMessage['isSystemEvent'] = true;
                broadcast(new MessageSent($conversationId, $formattedMessage));
            } catch (\Throwable $e) {
                Log::warning('Failed to broadcast SystemEvent MessageSent: ' . $e->getMessage());
            }

            // Real-time broadcast: UnreadCountUpdated on private-user.{id} to notify all members (e.g. for new channel discovery and sidebar updates)
            try {
                $conversation->touch();
                $timeStr = $message->created_at ? $message->created_at->format('h:i A') : now()->format('h:i A');

                $memberIds = \Illuminate\Support\Facades\DB::table('conversation_members')
                    ->where('conversation_id', $conversationId)
                    ->pluck('account_id')
                    ->merge($targetUserIds)
                    ->push($actorId)
                    ->unique()
                    ->values();

                foreach ($memberIds as $mId) {
                    $mId = (int)$mId;
                    if (!$mId) continue;
                    $isActor = ($mId === $actorId);

                    broadcast(new \App\Events\Messages\UnreadCountUpdated(
                        userId: $mId,
                        conversationId: (int)$conversationId,
                        unreadCount: $isActor ? 0 : 1,
                        lastMessage: $formattedText,
                        lastMessageTime: $timeStr,
                        lastMessageSent: $isActor
                    ));
                }
            } catch (\Throwable $e) {
                Log::warning('Failed to broadcast SystemEvent UnreadCountUpdated: ' . $e->getMessage());
            }

            return $message;
        } catch (\Throwable $e) {
            Log::error('RecordSystemEventAction failed: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Formats multiple user names into standard English with Oxford comma.
     * 1: John Doe
     * 2: John Doe and Mark Smith
     * 3+: John Doe, Mark Smith, and Sarah Lee
     */
    public static function formatNameList(array $names): string
    {
        $count = count($names);
        if ($count === 0) {
            return 'someone';
        }
        if ($count === 1) {
            return $names[0];
        }
        if ($count === 2) {
            return $names[0] . ' and ' . $names[1];
        }

        $last = array_pop($names);
        return implode(', ', $names) . ', and ' . $last;
    }

    protected static function generateEventText(
        string $eventType,
        string $actorName,
        string $channelName,
        array $targetNames,
        array $metadata
    ): string {
        $targetsCount = count($targetNames);
        $targetsText = self::formatNameList($targetNames);
        $verbWasWere = ($targetsCount > 1) ? 'were' : 'was';

        switch ($eventType) {
            case 'member_added':
                return "{$targetsText} {$verbWasWere} added to {$channelName} by {$actorName}.";

            case 'member_joined':
                return "{$actorName} joined {$channelName}.";

            case 'member_left':
                return "{$actorName} left {$channelName}.";

            case 'member_removed':
                return "{$targetsText} {$verbWasWere} removed from {$channelName} by {$actorName}.";

            case 'member_promoted':
                return "{$targetsText} {$verbWasWere} promoted to Co-Admin by {$actorName}.";

            case 'member_demoted':
                return "{$targetsText} {$verbWasWere} changed to Member by {$actorName}.";

            case 'channel_created':
                return "{$actorName} created {$channelName}.";

            case 'channel_renamed':
                $oldName = !empty($metadata['old_name']) ? '#' . ltrim($metadata['old_name'], '#') : $channelName;
                $newName = !empty($metadata['new_name']) ? '#' . ltrim($metadata['new_name'], '#') : $channelName;
                return "{$actorName} renamed the channel from {$oldName} to {$newName}.";

            case 'channel_description_changed':
                if (!empty($metadata['new_description'])) {
                    $desc = trim($metadata['new_description']);
                    if (strlen($desc) > 80) {
                        $desc = substr($desc, 0, 77) . '...';
                    }
                    return "{$actorName} changed the channel description to \"{$desc}\".";
                }
                return "{$actorName} changed the channel description.";

            case 'channel_archived':
                return "{$actorName} archived {$channelName}.";

            case 'channel_unarchived':
                return "{$actorName} unarchived {$channelName}.";

            case 'message_pinned':
                return "{$actorName} pinned a message to this conversation.";

            case 'message_unpinned':
                return "{$actorName} unpinned a message from this conversation.";

            default:
                return "{$actorName} updated {$channelName}.";
        }
    }
}
