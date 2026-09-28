<?php

namespace App\Queries\Messages;

use App\Queries\Query;
use App\Models\Conversation;
use App\Models\Message;
use App\Models\Account;
use App\Models\AccountDetailVW;
use App\Models\MessageReaction;
use App\Models\MessageAttachment;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;

class GetConversationsQuery extends Query
{
    public static function execute($params = [])
    {
        $user = auth()->user();
        if (!$user) {
            return [];
        }

        // Self-initialize default conversations if empty
        self::initializeDefaultConversations($user);

        // QUERY 1: Fetch conversations with members eager loaded
        // Eager loading members eliminates N×1 queries for DM name/avatar lookups
        $conversations = Conversation::where(function ($query) use ($user) {
            $query->whereHas('members', function ($mQuery) use ($user) {
                $mQuery->where('account_id', $user->id);
            })
            ->orWhere(function ($chQuery) {
                $chQuery->where('type', 'channel');
                if (\Illuminate\Support\Facades\Schema::hasColumn('conversations', 'is_private')) {
                    $chQuery->where('is_private', false);
                }
            })
            ->orWhere('type', 'announcement');
        })
        ->where(function ($stQuery) {
            if (\Illuminate\Support\Facades\Schema::hasColumn('conversations', 'status')) {
                $stQuery->where('conversations.status', '!=', 0);
            }
        })
        ->with(['members'])
        ->get();

        if ($conversations->isEmpty()) {
            return [];
        }

        $conversationIds = $conversations->pluck('id')->toArray();

        // QUERY 2: Get the last message per conversation in a single JOIN query
        // Replaces N separate "Message::where(...)->orderBy(...)->first()" calls
        // Slack thread rule: Thread replies (reply_to_id IS NOT NULL) stay in their thread
        // and do not display in the conversation list unless explicitly broadcast ("Also send to channel").
        $lastMessageSubquery = Message::whereIn('conversation_id', $conversationIds)
            ->where(function ($threadQuery) {
                $threadQuery->whereNull('reply_to_id');
                if (\Illuminate\Support\Facades\Schema::hasColumn('messages', 'is_thread_broadcast')) {
                    $threadQuery->orWhere('is_thread_broadcast', true);
                }
            })
            ->where(function ($delQuery) {
                if (\Illuminate\Support\Facades\Schema::hasColumn('messages', 'is_deleted')) {
                    $delQuery->where('is_deleted', false);
                }
                $delQuery->where('text', '!=', 'This message was deleted.')
                    ->where('text', '!=', 'You deleted this message');
            })
            ->select('conversation_id', DB::raw('MAX(id) as max_id'))
            ->groupBy('conversation_id');

        $lastMessages = Message::with('attachments')
            ->joinSub($lastMessageSubquery, 'lm', function ($join) {
                $join->on('messages.conversation_id', '=', 'lm.conversation_id')
                     ->on('messages.id', '=', 'lm.max_id');
            })
            ->select('messages.*')
            ->get()
            ->keyBy('conversation_id');

        // Read last_read positions from cache or database (in-memory optimized with fallback)
        $lastReadMap = [];
        foreach ($conversationIds as $convId) {
            $lastReadMap[$convId] = (int) Cache::remember("last_read_{$convId}_{$user->id}", 86400, function () use ($convId, $user) {
                $member = DB::table('conversation_members')
                    ->where('conversation_id', $convId)
                    ->where('account_id', $user->id)
                    ->first();
                return $member ? (int) $member->last_read_message_id : 0;
            });
        }

        // QUERY 3: Get unread counts for ALL conversations in a single query
        // Uses CASE WHEN to apply per-conversation last_read thresholds
        // Replaces N separate count() queries
        $unreadCounts = collect();
        if (!empty($lastReadMap)) {
            $caseWhen = collect($lastReadMap)
                ->map(fn($lastReadId, $convId) => "WHEN {$convId} THEN {$lastReadId}")
                ->join(' ');

            $unreadCounts = DB::table('messages')
                ->select('conversation_id', DB::raw('COUNT(*) as cnt'))
                ->whereIn('conversation_id', $conversationIds)
                ->where('sender_id', '!=', $user->id)
                ->whereRaw("id > (CASE conversation_id {$caseWhen} ELSE 0 END)")
                ->where(function ($threadQuery) {
                    $threadQuery->whereNull('reply_to_id');
                    if (\Illuminate\Support\Facades\Schema::hasColumn('messages', 'is_thread_broadcast')) {
                        $threadQuery->orWhere('is_thread_broadcast', true);
                    }
                })
                ->where(function ($delQuery) {
                    if (\Illuminate\Support\Facades\Schema::hasColumn('messages', 'is_deleted')) {
                        $delQuery->where('is_deleted', false);
                    }
                    $delQuery->where('text', '!=', 'This message was deleted.')
                        ->where('text', '!=', 'You deleted this message');
                })
                ->groupBy('conversation_id')
                ->pluck('cnt', 'conversation_id');
        }

        // QUERY 4: Get max last_read_message_id of other members per conversation in a single query
        $otherLastReadMap = DB::table('conversation_members')
            ->select('conversation_id', DB::raw('MAX(last_read_message_id) as max_read_id'))
            ->whereIn('conversation_id', $conversationIds)
            ->where('account_id', '!=', $user->id)
            ->groupBy('conversation_id')
            ->pluck('max_read_id', 'conversation_id');

        // Map to output — no more per-iteration DB queries
        return $conversations->map(function ($conv) use ($user, $lastMessages, $unreadCounts, $otherLastReadMap) {
            // Role-based visibility override for Manager discussions
            if ($conv->role === 'manager' && !in_array((int)$user->role_access, [1, 2, 7])) {
                return null;
            }

            $lastMessage     = $lastMessages->get($conv->id);
            $unreadCount     = (int) $unreadCounts->get($conv->id, 0);
            $lastMessageSent = $lastMessage
                ? ((int)$lastMessage->sender_id === (int)$user->id)
                : false;
            $maxOtherReadId  = (int) $otherLastReadMap->get($conv->id, 0);
            $lastMessageRead = $lastMessageSent
                ? ($maxOtherReadId >= $lastMessage->id)
                : true;

            // No unread count if the last message is from self
            if ($lastMessage && $lastMessageSent) {
                $unreadCount = 0;
            }

            $name        = $conv->name;
            $online      = false;
            $jobTitle    = '';
            $department  = '';
            $avatar      = null;

            $otherMember = null;
            if ($conv->type === 'dm') {
                // Members already eager loaded — zero extra query
                $otherMember = $conv->members->first(fn($m) => (int)$m->id !== (int)$user->id);
                if ($otherMember) {
                    $name   = $otherMember->fname . ' ' . $otherMember->lname;
                    $online = true;
                    // Pull real position and unit from the account detail view
                    $detail     = AccountDetailVW::find((int)$otherMember->id);
                    $jobTitle   = $detail?->position ?: 'Staff';
                    $department = $detail?->unit ?: 'Operations';
                    $avatar     = $otherMember->pic
                        ? asset('assets/images/profile/' . $otherMember->pic)
                        : null;
                }
            } else {
                $online = true; // Channels always active
                $avatar = $conv->avatar;
            }

            $lastMessageText = 'No messages yet';
            $lastAttachmentType = null;
            if ($lastMessage) {
                if (!empty(trim($lastMessage->text ?? '')) && $lastMessage->text !== 'This message was deleted.' && $lastMessage->text !== 'You deleted this message') {
                    $lastMessageText = $lastMessage->text;
                } elseif ($lastMessage->linked_ticket_title) {
                    $lastMessageText = 'Ticket: ' . $lastMessage->linked_ticket_title;
                } elseif ($lastMessage->attachments && $lastMessage->attachments->isNotEmpty()) {
                    $att = $lastMessage->attachments->first();
                    $attType = strtolower($att->type ?? '');
                    $lastAttachmentType = $attType;
                    if (str_contains($attType, 'image') || in_array($attType, ['image', 'photo', 'gif'])) {
                        $lastMessageText = 'Sent a photo';
                    } elseif (str_contains($attType, 'video') || in_array($attType, ['video'])) {
                        $lastMessageText = 'Sent a video';
                    } elseif (str_contains($attType, 'audio') || in_array($attType, ['audio', 'voice'])) {
                        $lastMessageText = 'Sent a voice message';
                    } else {
                        $lastMessageText = 'Sent a file';
                    }
                }
            }

            $isDefault = empty($conv->created_by) || in_array((int)$conv->id, [1, 2, 3, 4, 5, 6]);

            $isCurrentUserAdmin = false;
            $adminIds = [];
            if ($conv->type === 'channel' && !$isDefault) {
                $userPivot = $conv->members->first(fn($m) => (int)$m->id === (int)$user->id);
                $isCreator = isset($conv->created_by) && (int)$conv->created_by === (int)$user->id;
                $isCoAdmin = $userPivot && isset($userPivot->pivot) && !empty($userPivot->pivot->is_admin);

                if ($isCreator || $isCoAdmin) {
                    $isCurrentUserAdmin = true;
                }

                $adminIds = $conv->members->filter(fn($m) => !empty($m->pivot->is_admin))->pluck('id')->map(fn($id) => (int)$id)->all();
                if (isset($conv->created_by) && (int)$conv->created_by > 0) {
                    $adminIds[] = (int)$conv->created_by;
                    $adminIds = array_values(array_unique($adminIds));
                }
            }

            $isPrivate = (bool)($conv->is_private ?? false);
            $isArchived = (bool)($conv->is_archived ?? false);
            $status = isset($conv->status) ? (int)$conv->status : 1;
            $memberIds = $conv->members->pluck('id')->map(fn($id) => (int)$id)->all();

            return [
                'id'              => $conv->id,
                'name'            => $name,
                'type'            => $conv->type,
                'isDefault'       => (bool)$isDefault,
                'created_by'      => $conv->created_by ? (int)$conv->created_by : null,
                'isPrivate'       => $isPrivate,
                'is_private'      => $isPrivate,
                'isArchived'      => $isArchived,
                'is_archived'     => $isArchived,
                'status'          => $status,
                'adminIds'        => $adminIds,
                'memberIds'       => $memberIds,
                'avatar'          => $avatar,
                'lastMessage'     => $lastMessageText,
                'lastAttachmentType' => $lastAttachmentType,
                'lastMessageSent' => $lastMessageSent,
                'lastMessageRead' => $lastMessageRead,
                'time'            => $lastMessage
                    ? $lastMessage->created_at->format('h:i A')
                    : 'Just now',
                'unread'          => $unreadCount > 0,
                'unreadCount'     => $unreadCount,
                'online'          => $online,
                'description'     => $conv->description,
                'jobTitle'        => $jobTitle,
                'department'      => $department,
                'role'            => $conv->type === 'dm' ? ($jobTitle ?: 'Staff') : ($conv->department ?: ($conv->role === 'all' ? null : $conv->role)),
                'isAdmin'         => $isCurrentUserAdmin,
                'isCurrentUserAdmin' => $isCurrentUserAdmin,
                'other_user_id'   => ($conv->type === 'dm' && $otherMember) ? (int)$otherMember->id : null,
                'other_user_name' => ($conv->type === 'dm' && $otherMember) ? ($otherMember->fname . ' ' . $otherMember->lname) : null,
                'other_user_avatar' => ($conv->type === 'dm' && $otherMember && $otherMember->pic) ? asset('assets/images/profile/' . $otherMember->pic) : null,
                'lastMessageTimestamp' => $lastMessage
                    ? $lastMessage->created_at->timestamp
                    : ($conv->updated_at ? $conv->updated_at->timestamp : 0),
            ];
        })
        ->filter()
        ->sortByDesc('lastMessageTimestamp')
        ->values()
        ->all();
    }

    private static function initializeDefaultConversations($currentUser)
    {
        if (Conversation::count() > 0) {
            return;
        }

        DB::transaction(function () use ($currentUser) {
            // Find or create some mock colleagues to chat with
            $colleagues = Account::where('id', '!=', $currentUser->id)->limit(5)->get();

            // If no other accounts exist, create mock users
            if ($colleagues->isEmpty()) {
                $mockData = [
                    ['empid' => 'EMP-0001', 'fname' => 'Sarah',      'lname' => 'HR Specialist',     'email' => 'sarah.hr@zentrelink.com',      'role_access' => 4],
                    ['empid' => 'EMP-0002', 'fname' => 'John',       'lname' => 'Manager',            'email' => 'john.manager@zentrelink.com',  'role_access' => 2],
                    ['empid' => 'EMP-0003', 'fname' => 'Dave',       'lname' => 'Payroll Specialist', 'email' => 'dave.payroll@zentrelink.com',  'role_access' => 6],
                    ['empid' => 'EMP-0004', 'fname' => 'IT Helpdesk','lname' => 'Support',            'email' => 'it.help@zentrelink.com',       'role_access' => 3],
                ];

                foreach ($mockData as $data) {
                    $acc = Account::create([
                        'empid'       => $data['empid'],
                        'fname'       => $data['fname'],
                        'lname'       => $data['lname'],
                        'email'       => $data['email'],
                        'password'    => bcrypt('password123'),
                        'role_access' => $data['role_access'],
                    ]);
                    $colleagues->push($acc);
                }
            }

            // Create default channels
            $channels = [
                ['name' => 'HR Department Support',       'type' => 'channel',      'description' => 'Direct assistance for employee queries',              'role' => 'all'],
                ['name' => 'Company Announcements',       'type' => 'announcement', 'description' => 'Official company-wide updates and policy releases',   'role' => 'all'],
                ['name' => 'Timekeeping & Attendance',    'type' => 'channel',      'description' => 'Queries on logs, shifts and schedules',               'role' => 'all'],
                ['name' => 'Payroll & Benefits Support',  'type' => 'channel',      'description' => 'Salary disputes and benefits filing queries',         'role' => 'all'],
                ['name' => 'Management Board Discussions','type' => 'channel',      'description' => 'Restricted management channel',                       'role' => 'manager'],
            ];

            $createdChannels = [];
            foreach ($channels as $cData) {
                $conv = Conversation::create($cData);
                $conv->members()->attach($currentUser->id);
                foreach ($colleagues as $col) {
                    $conv->members()->attach($col->id);
                }
                $createdChannels[$cData['name']] = $conv;
            }

            // Create DM conversations
            $createdDms = [];
            foreach ($colleagues as $col) {
                $conv = Conversation::create([
                    'name'        => $col->fname . ' ' . $col->lname,
                    'type'        => 'dm',
                    'description' => 'Direct message chat',
                ]);
                $conv->members()->attach($currentUser->id);
                $conv->members()->attach($col->id);
                $createdDms[$col->fname] = $conv;
            }

            // Seed initial sample message threads
            if (isset($createdChannels['HR Department Support'])) {
                $hrConv = $createdChannels['HR Department Support'];
                $sarah  = $colleagues->where('fname', 'Sarah')->first();
                $sId    = $sarah ? $sarah->id : $colleagues->first()->id;

                Message::create(['conversation_id' => $hrConv->id, 'sender_id' => $sId,             'text' => 'Hello! Welcome to the HR channel. How can I help you today?',                                                                        'created_at' => now()->subHours(2)]);
                Message::create(['conversation_id' => $hrConv->id, 'sender_id' => $currentUser->id, 'text' => 'Hi! I wanted to check the status of my sick leave request submitted yesterday.',                                                     'created_at' => now()->subHours(2)->addMinutes(5)]);
                Message::create(['conversation_id' => $hrConv->id, 'sender_id' => $sId,             'text' => 'Let me look that up for you. One moment please...',                                                                                  'created_at' => now()->subHours(2)->addMinutes(6)]);
                Message::create(['conversation_id' => $hrConv->id, 'sender_id' => $sId,             'text' => 'I found it. Your Leave Request #LV-2026-001 is currently Pending Approval from your manager.', 'linked_ticket_id' => 'LV-2026-001', 'linked_ticket_type' => 'leave', 'linked_ticket_title' => 'Sick Leave (June 24)', 'linked_ticket_status' => 'Pending Approval', 'linked_ticket_status_color' => 'amber', 'created_at' => now()->subMinutes(10)]);
            }

            if (isset($createdChannels['Company Announcements'])) {
                $annConv  = $createdChannels['Company Announcements'];
                $hrAdmin  = $colleagues->first()->id;

                $msg1 = Message::create(['conversation_id' => $annConv->id, 'sender_id' => $hrAdmin, 'text' => "📢 ANNOUNCEMENT: Independence Day Holiday Notice\n\nDear team,\nPlease be guided that July 4, 2026 is declared as a non-working holiday. Enjoy the weekend with your families!", 'created_at' => now()->subDays(1)]);
                MessageReaction::create(['message_id' => $msg1->id, 'account_id' => $currentUser->id, 'emoji' => '👍']);

                $msg2 = Message::create(['conversation_id' => $annConv->id, 'sender_id' => $hrAdmin, 'text' => "📢 ANNOUNCEMENT: New Attendance Cut-off Rules\n\nPlease ensure your daily logs are complete by June 28 to avoid adjustments in the next payroll. Click the attachment below to view the full circular.", 'created_at' => now()->subHours(1)]);
                MessageReaction::create(['message_id' => $msg2->id, 'account_id' => $currentUser->id, 'emoji' => '👍']);
                MessageAttachment::create(['message_id' => $msg2->id, 'name' => 'Circular_Attendance_2026.pdf', 'size' => '2.4 MB', 'type' => 'pdf', 'path' => 'uploads/circulars/Circular_Attendance_2026.pdf']);
            }

            if (isset($createdDms['John'])) {
                $johnConv = $createdDms['John'];
                $john     = $colleagues->where('fname', 'John')->first();
                $jId      = $john ? $john->id : $colleagues->first()->id;

                Message::create(['conversation_id' => $johnConv->id, 'sender_id' => $currentUser->id, 'text' => 'Hi John, I uploaded the performance appraisal reports in the manager portal.',                          'created_at' => now()->subHours(5)]);
                Message::create(['conversation_id' => $johnConv->id, 'sender_id' => $jId,             'text' => 'Excellent, I will review them and sign off today.',                                                      'created_at' => now()->subHours(4)]);
                Message::create(['conversation_id' => $johnConv->id, 'sender_id' => $currentUser->id, 'text' => 'By the way, could you approve my pending leave request (#LV-2026-001) for next week?',                   'created_at' => now()->subMinutes(30)]);
                Message::create(['conversation_id' => $johnConv->id, 'sender_id' => $jId,             'text' => "I'll do it right after lunch. Send me a quick reminder if I forget!",                                   'created_at' => now()->subMinutes(15)]);
            }
        });
    }
}
