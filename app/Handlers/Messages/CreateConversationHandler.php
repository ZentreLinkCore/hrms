<?php

namespace App\Handlers\Messages;

use App\Actions\Messages\RecordSystemEventAction;
use App\Handlers\Handler;
use App\Models\Account;
use App\Models\Conversation;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CreateConversationHandler extends Handler
{
    /** The names of the default company channels: no other channel may carry them (compared case-insensitively). */
    public const RESERVED_NAMES = ['general', 'company announcements'];

    /**
     * Creates a channel with its members, or opens (finding the existing one first) a direct message.
     *
     * A channel is created when the type is "channel" or when recipients are listed; otherwise the request is a
     * direct message with `recipient_id`. The channel and its members commit together, so a failed attach leaves
     * no orphan channel; the creation events are recorded after the commit because they are broadcast as written.
     *
     * @param  array  $params  {type?, name?, description?, is_private?, privacy?, recipient_id?, recipient_ids?, admin_ids?}
     * @return array  the conversation as the client lists it
     * @throws ValidationException 422 a named person does not exist, or the channel name is reserved
     * @throws \Exception 401 unauthenticated, 422 a direct message with yourself, 400 no recipient, 404 unknown recipient
     */
    public static function execute($params = []): array
    {
        $user = Auth::user();
        if (!$user) {
            throw new \Exception('Unauthenticated', 401);
        }

        // The people named must be real accounts - one lookup for both lists.
        $recipientList = collect($params['recipient_ids'] ?? [])->map(fn($id) => (int)$id);
        $adminList = collect($params['admin_ids'] ?? [])->map(fn($id) => (int)$id);
        $namedIds = $recipientList->merge($adminList)->unique()->values();
        if ($namedIds->isNotEmpty()) {
            $knownIds = DB::table('accounts')->whereIn('id', $namedIds)->pluck('id')->map(fn($id) => (int)$id);
            foreach (['recipient_ids' => $recipientList, 'admin_ids' => $adminList] as $field => $ids) {
                if ($ids->diff($knownIds)->isNotEmpty()) {
                    throw ValidationException::withMessages([$field => ['Some of the selected people do not exist.']]);
                }
            }
        }

        $type = $params['type'] ?? 'dm';
        $recipientIds = $params['recipient_ids'] ?? [];
        $recipientId = $params['recipient_id'] ?? null;

        // A direct message needs someone else: the caller's own id is not a conversation. Nothing is written.
        $targetIds = collect([$recipientId])->merge($recipientIds)->filter()->map(fn($id) => (int)$id)->unique();
        if ($type !== 'channel' && $targetIds->count() === 1 && $targetIds->first() === (int)$user->id) {
            throw new \Exception('You cannot start a direct message with yourself.', 422);
        }

        // Handle Group / Channel Conversation Creation
        if ($type === 'channel' || !empty($recipientIds)) {
            return self::createChannel($user, $params, $recipientIds);
        }

        if (!$recipientId) {
            throw new \Exception('Recipient ID is required', 400);
        }

        return self::openDirectMessage($user, $recipientId);
    }

    /**
     * Refuses the name of a default company channel. The app tells the default channels apart by name, so a
     * channel somebody else created as "General" would be shown (and sorted) as the company channel.
     *
     * @throws ValidationException
     */
    public static function assertNameIsNotReserved(string $name): void
    {
        $normalised = preg_replace('/\s+/u', ' ', mb_strtolower(trim($name)));

        if (in_array($normalised, self::RESERVED_NAMES, true)) {
            throw ValidationException::withMessages(['name' => ['This channel name is reserved for a default company channel.']]);
        }
    }

    private static function createChannel($user, array $params, $recipientIds): array
    {
        $groupName = trim($params['name'] ?? '');
        if (empty($groupName)) {
            $groupName = 'Team Group';
        }
        self::assertNameIsNotReserved($groupName);

        $memberIds = collect($recipientIds)
            ->map(fn($id) => (int)$id)
            ->push((int)$user->id)
            ->unique()
            ->values()
            ->all();

        $isPrivate = filter_var($params['is_private'] ?? false, FILTER_VALIDATE_BOOLEAN) || ($params['privacy'] ?? null) === 'private';
        $adminIds = collect($params['admin_ids'] ?? [])
            ->map(fn($id) => (int)$id)
            ->push((int)$user->id)
            ->unique()
            ->values()
            ->all();

        $convData = [
            'name'        => $groupName,
            'type'        => 'channel',
            'is_private'  => $isPrivate,
            'description' => array_key_exists('description', $params)
                ? $params['description']
                : ($isPrivate ? 'Private' : 'Public') . ' discussion channel created by ' . $user->fname . ' ' . $user->lname,
        ];

        $convData['created_by'] = $user->id;

        // The channel and its members commit together, so a failed attach leaves no orphan channel.
        $conversation = DB::transaction(function () use ($convData, $memberIds, $adminIds) {
            $conversation = Conversation::create($convData);

            $syncData = [];
            foreach ($memberIds as $mId) {
                $syncData[$mId] = [
                    'is_admin' => in_array((int)$mId, $adminIds) ? 1 : 0,
                ];
            }
            $conversation->members()->attach($syncData);

            return $conversation;
        });

        // Record channel_created system event (after the commit: it is broadcast as it is written)
        $createdSysMsg = RecordSystemEventAction::execute([
            'conversation_id' => $conversation->id,
            'event_type'      => 'channel_created',
            'actor_id'        => $user->id,
        ]);

        // If initial members were added alongside creator, record member_added event
        $otherMemberIds = collect($memberIds)->filter(fn($id) => (int)$id !== (int)$user->id)->values()->all();
        $memberAddedMsg = null;
        if (!empty($otherMemberIds)) {
            $memberAddedMsg = RecordSystemEventAction::execute([
                'conversation_id' => $conversation->id,
                'event_type'      => 'member_added',
                'actor_id'        => $user->id,
                'target_user_ids' => $otherMemberIds,
            ]);
        }

        $previewText = $memberAddedMsg ? $memberAddedMsg->text : ($createdSysMsg ? $createdSysMsg->text : "{$user->fname} {$user->lname} created #{$conversation->name}.");

        return [
            'id'                 => $conversation->id,
            'name'               => $conversation->name,
            'type'               => 'channel',
            'isDefault'          => false,
            'created_by'         => (int)$user->id,
            'isPrivate'          => (bool)$conversation->is_private,
            'is_private'         => (bool)$conversation->is_private,
            'avatar'             => null,
            'lastMessage'        => $previewText,
            'lastMessageSent'    => false,
            'lastMessageRead'    => true,
            'time'               => 'Just now',
            'unread'             => false,
            'unreadCount'        => 0,
            'description'        => $conversation->description,
            'jobTitle'           => $isPrivate ? 'Private Channel' : 'Team Discussion Channel',
            'department'         => 'Operations',
            'role'               => null,
            'isAdmin'            => true,
            'isCurrentUserAdmin' => true,
            'adminIds'           => $adminIds,
            'memberIds'          => $memberIds,
        ];
    }

    private static function openDirectMessage($user, $recipientId): array
    {
        // Check if conversation already exists; otherwise create it with its two members in one transaction
        $conversation = DB::transaction(function () use ($user, $recipientId) {
            $existing = Conversation::whereIn('type', ['dm', 'direct'])
                ->whereHas('members', function ($q) use ($user) {
                    $q->where('account_id', $user->id);
                })
                ->whereHas('members', function ($q) use ($recipientId) {
                    $q->where('account_id', $recipientId);
                })
                ->first();

            if ($existing) {
                return $existing;
            }

            $recipient = Account::find($recipientId);
            if (!$recipient) {
                throw new \Exception('Recipient not found', 404);
            }

            $created = Conversation::create([
                'name' => $recipient->fname . ' ' . $recipient->lname,
                'type' => 'dm',
                'description' => 'Direct message chat',
                'status' => 1,
                'created_by' => $user->id,
                'is_system' => false,
            ]);

            $created->members()->attach([$user->id, $recipient->id]);

            return $created;
        });

        // Standardize output mapping for conversations
        $jobTitle = 'Staff';
        $department = 'Operations';

        $otherMember = $conversation->members()->where('accounts.id', '!=', $user->id)->first();
        if ($otherMember) {
            $roleLabel = 'Staff';
            if ((int)$otherMember->role_access === 1 || (int)$otherMember->role_access === 7) {
                $roleLabel = 'Administrator';
            } elseif ((int)$otherMember->role_access === 2) {
                $roleLabel = 'Manager';
            } elseif ((int)$otherMember->role_access === 4) {
                $roleLabel = 'HR Specialist';
            } elseif ((int)$otherMember->role_access === 6) {
                $roleLabel = 'Payroll Specialist';
            }
            $jobTitle = $roleLabel;
        }

        $avatar = null;
        if ($otherMember && $otherMember->pic) {
            $avatar = asset('assets/images/profile/' . $otherMember->pic);
        }

        return [
            'id' => $conversation->id,
            'name' => $otherMember ? ($otherMember->fname . ' ' . $otherMember->lname) : $conversation->name,
            'type' => 'dm',
            'avatar' => $avatar,
            'lastMessage' => 'No messages yet',
            'lastMessageSent' => false,
            'lastMessageRead' => true,
            'time' => 'Just now',
            'unread' => false,
            'unreadCount' => 0,
            'description' => $conversation->description,
            'jobTitle' => $jobTitle,
            'department' => $department,
            'role' => $jobTitle,
            'other_user_id' => $otherMember ? (int)$otherMember->id : (int)$recipientId,
            'other_user_name' => $otherMember ? ($otherMember->fname . ' ' . $otherMember->lname) : null,
            'other_user_avatar' => $avatar,
        ];
    }
}
