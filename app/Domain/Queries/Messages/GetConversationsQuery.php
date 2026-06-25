<?php

namespace App\Domain\Queries\Messages;

use App\Domain\Queries\Query;
use App\Models\Conversation;
use App\Models\Message;
use App\Models\Account;
use App\Models\MessageReaction;
use App\Models\MessageAttachment;
use Illuminate\Support\Facades\DB;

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

        // Fetch conversations where the user is a member, OR public channels/announcements
        // Eager load messages with sender relationship, sorting messages by creation time
        $conversations = Conversation::where(function ($query) use ($user) {
            $query->whereHas('members', function ($mQuery) use ($user) {
                $mQuery->where('account_id', $user->id);
            })
            ->orWhere('type', 'channel')
            ->orWhere('type', 'announcement');
        })
        ->get();

        // Map conversations to standard output structure
        return $conversations->map(function ($conv) use ($user) {
            // Role-based visibility override for Manager discussions
            if ($conv->role === 'manager' && !in_array((int)$user->role_access, [1, 2, 7])) {
                return null;
            }

            // Get last message in conversation
            $lastMessage = Message::where('conversation_id', $conv->id)
                ->orderBy('created_at', 'desc')
                ->first();

            // Calculate unread count using Cache tracking
            $unreadCount = 0;
            if ($lastMessage && $lastMessage->sender_id !== $user->id) {
                $lastReadId = \Illuminate\Support\Facades\Cache::get("last_read_{$conv->id}_{$user->id}", 0);
                if ($lastMessage->id > $lastReadId) {
                    $unreadCount = Message::where('conversation_id', $conv->id)
                        ->where('id', '>', $lastReadId)
                        ->where('sender_id', '!=', $user->id)
                        ->count();
                }
            }

            // For DM type, display the other member's name instead of the conversation template name
            $name = $conv->name;
            $online = false;
            $jobTitle = '';
            $department = '';

            if ($conv->type === 'dm') {
                $otherMember = $conv->members()->where('accounts.id', '!=', $user->id)->first();
                if ($otherMember) {
                    $name = $otherMember->fname . ' ' . $otherMember->lname;
                    $online = true; // Simulating active status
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
                    $department = 'Operations';
                }
            } else {
                $online = true; // Channels always active
            }

            return [
                'id' => $conv->id,
                'name' => $name,
                'type' => $conv->type,
                'lastMessage' => $lastMessage ? $lastMessage->text : 'No messages yet',
                'lastMessageSent' => $lastMessage ? ($lastMessage->sender_id === $user->id) : false,
                'lastMessageRead' => true,
                'time' => $lastMessage ? $lastMessage->created_at->format('h:i A') : 'Just now',
                'unread' => $unreadCount > 0,
                'unreadCount' => $unreadCount,
                'online' => $online,
                'description' => $conv->description,
                'jobTitle' => $jobTitle,
                'department' => $department,
                'role' => $conv->role
            ];
        })->filter()->values()->all();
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
                    ['empid' => 'EMP-0001', 'fname' => 'Sarah', 'lname' => 'HR Specialist', 'email' => 'sarah.hr@zentrelink.com', 'role_access' => 4],
                    ['empid' => 'EMP-0002', 'fname' => 'John', 'lname' => 'Manager', 'email' => 'john.manager@zentrelink.com', 'role_access' => 2],
                    ['empid' => 'EMP-0003', 'fname' => 'Dave', 'lname' => 'Payroll Specialist', 'email' => 'dave.payroll@zentrelink.com', 'role_access' => 6],
                    ['empid' => 'EMP-0004', 'fname' => 'IT Helpdesk', 'lname' => 'Support', 'email' => 'it.help@zentrelink.com', 'role_access' => 3],
                ];

                foreach ($mockData as $data) {
                    $acc = Account::create([
                        'empid' => $data['empid'],
                        'fname' => $data['fname'],
                        'lname' => $data['lname'],
                        'email' => $data['email'],
                        'password' => bcrypt('password123'),
                        'role_access' => $data['role_access']
                    ]);
                    $colleagues->push($acc);
                }
            }

            // Create default channels
            $channels = [
                [
                    'name' => 'HR Department Support',
                    'type' => 'channel',
                    'description' => 'Direct assistance for employee queries',
                    'role' => 'all'
                ],
                [
                    'name' => 'Company Announcements',
                    'type' => 'announcement',
                    'description' => 'Official company-wide updates and policy releases',
                    'role' => 'all'
                ],
                [
                    'name' => 'Timekeeping & Attendance',
                    'type' => 'channel',
                    'description' => 'Queries on logs, shifts and schedules',
                    'role' => 'all'
                ],
                [
                    'name' => 'Payroll & Benefits Support',
                    'type' => 'channel',
                    'description' => 'Salary disputes and benefits filing queries',
                    'role' => 'all'
                ],
                [
                    'name' => 'Management Board Discussions',
                    'type' => 'channel',
                    'description' => 'Restricted management channel',
                    'role' => 'manager'
                ]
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
                    'name' => $col->fname . ' ' . $col->lname,
                    'type' => 'dm',
                    'description' => 'Direct message chat'
                ]);
                $conv->members()->attach($currentUser->id);
                $conv->members()->attach($col->id);
                $createdDms[$col->fname] = $conv;
            }

            // Seed initial sample message threads to make the module feel populated
            // 1. HR Department Support Channel Messages
            if (isset($createdChannels['HR Department Support'])) {
                $hrConv = $createdChannels['HR Department Support'];
                $sarah = $colleagues->where('fname', 'Sarah')->first();
                $sId = $sarah ? $sarah->id : $colleagues->first()->id;

                Message::create([
                    'conversation_id' => $hrConv->id,
                    'sender_id' => $sId,
                    'text' => 'Hello! Welcome to the HR channel. How can I help you today?',
                    'created_at' => now()->subHours(2)
                ]);
                Message::create([
                    'conversation_id' => $hrConv->id,
                    'sender_id' => $currentUser->id,
                    'text' => 'Hi! I wanted to check the status of my sick leave request submitted yesterday.',
                    'created_at' => now()->subHours(2)->addMinutes(5)
                ]);
                Message::create([
                    'conversation_id' => $hrConv->id,
                    'sender_id' => $sId,
                    'text' => 'Let me look that up for you. One moment please...',
                    'created_at' => now()->subHours(2)->addMinutes(6)
                ]);
                
                $msg = Message::create([
                    'conversation_id' => $hrConv->id,
                    'sender_id' => $sId,
                    'text' => 'I found it. Your Leave Request #LV-2026-001 is currently Pending Approval from your manager.',
                    'linked_ticket_id' => 'LV-2026-001',
                    'linked_ticket_type' => 'leave',
                    'linked_ticket_title' => 'Sick Leave (June 24)',
                    'linked_ticket_status' => 'Pending Approval',
                    'linked_ticket_status_color' => 'amber',
                    'created_at' => now()->subMinutes(10)
                ]);
            }

            // 2. Company Announcements Channel Messages
            if (isset($createdChannels['Company Announcements'])) {
                $annConv = $createdChannels['Company Announcements'];
                $hrAdmin = $colleagues->first()->id;

                $msg1 = Message::create([
                    'conversation_id' => $annConv->id,
                    'sender_id' => $hrAdmin,
                    'text' => "📢 ANNOUNCEMENT: Independence Day Holiday Notice\n\nDear team,\nPlease be guided that July 4, 2026 is declared as a non-working holiday. Enjoy the weekend with your families!",
                    'created_at' => now()->subDays(1)
                ]);
                MessageReaction::create(['message_id' => $msg1->id, 'account_id' => $currentUser->id, 'emoji' => '👍']);

                $msg2 = Message::create([
                    'conversation_id' => $annConv->id,
                    'sender_id' => $hrAdmin,
                    'text' => "📢 ANNOUNCEMENT: New Attendance Cut-off Rules\n\nPlease ensure your daily logs are complete by June 28 to avoid adjustments in the next payroll. Click the attachment below to view the full circular.",
                    'created_at' => now()->subHours(1)
                ]);
                MessageReaction::create(['message_id' => $msg2->id, 'account_id' => $currentUser->id, 'emoji' => '👍']);
                MessageAttachment::create([
                    'message_id' => $msg2->id,
                    'name' => 'Circular_Attendance_2026.pdf',
                    'size' => '2.4 MB',
                    'type' => 'pdf',
                    'path' => 'uploads/circulars/Circular_Attendance_2026.pdf'
                ]);
            }

            // 3. Direct Message with John Manager
            if (isset($createdDms['John'])) {
                $johnConv = $createdDms['John'];
                $john = $colleagues->where('fname', 'John')->first();
                $jId = $john ? $john->id : $colleagues->first()->id;

                Message::create([
                    'conversation_id' => $johnConv->id,
                    'sender_id' => $currentUser->id,
                    'text' => 'Hi John, I uploaded the performance appraisal reports in the manager portal.',
                    'created_at' => now()->subHours(5)
                ]);
                Message::create([
                    'conversation_id' => $johnConv->id,
                    'sender_id' => $jId,
                    'text' => 'Excellent, I will review them and sign off today.',
                    'created_at' => now()->subHours(4)
                ]);
                Message::create([
                    'conversation_id' => $johnConv->id,
                    'sender_id' => $currentUser->id,
                    'text' => 'By the way, could you approve my pending leave request (#LV-2026-001) for next week?',
                    'created_at' => now()->subMinutes(30)
                ]);
                Message::create([
                    'conversation_id' => $johnConv->id,
                    'sender_id' => $jId,
                    'text' => "I'll do it right after lunch. Send me a quick reminder if I forget!",
                    'created_at' => now()->subMinutes(15)
                ]);
            }
        });
    }
}
