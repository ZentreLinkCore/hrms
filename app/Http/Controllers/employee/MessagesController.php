<?php

namespace App\Http\Controllers\employee;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Conversation;
use App\Models\Account;
use App\Models\AccountDetailVW;
use App\Domain\Queries\Messages\GetConversationsQuery;
use App\Domain\Queries\Messages\GetMessagesQuery;
use App\Domain\Handlers\Messages\SendMessageHandler;

class MessagesController extends Controller
{
    public function getConversations(Request $request)
    {
        try {
            $conversations = GetConversationsQuery::execute();
            return response()->json([
                'success' => true,
                'data' => $conversations
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function getMessages(Request $request, $id)
    {
        try {
            $user = auth()->user();
            if (!$user) {
                return response()->json(['success' => false, 'message' => 'Unauthenticated'], 401);
            }

            $messages = GetMessagesQuery::execute([
                'conversation_id' => $id,
                'since_id' => $request->input('since_id')
            ]);

            // Mark conversation as read in Cache
            $latestMessage = \App\Models\Message::where('conversation_id', $id)->orderBy('id', 'desc')->first();
            if ($latestMessage) {
                \Illuminate\Support\Facades\Cache::put("last_read_{$id}_{$user->id}", $latestMessage->id);
            }

            // Check if other members are typing in this conversation (expires automatically in Cache)
            $isOtherUserTyping = false;
            $typingUser = '';

            $conversation = Conversation::find($id);
            if ($conversation) {
                $otherMembers = $conversation->members()->where('accounts.id', '!=', $user->id)->get();
                foreach ($otherMembers as $member) {
                    if (\Illuminate\Support\Facades\Cache::has("typing_{$id}_{$member->id}")) {
                        $isOtherUserTyping = true;
                        $typingUser = \Illuminate\Support\Facades\Cache::get("typing_{$id}_{$member->id}");
                        break;
                    }
                }
            }

            return response()->json([
                'success' => true,
                'data' => $messages,
                'typing' => [
                    'is_typing' => $isOtherUserTyping,
                    'user' => $typingUser
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function getUnreadCount(Request $request)
    {
        try {
            $user = auth()->user();
            if (!$user) {
                return response()->json(['success' => false, 'message' => 'Unauthenticated'], 401);
            }

            // Fetch conversations where user is member or public channels/announcements
            $conversations = Conversation::where(function ($query) use ($user) {
                $query->whereHas('members', function ($mQuery) use ($user) {
                    $mQuery->where('account_id', $user->id);
                })
                ->orWhere('type', 'channel')
                ->orWhere('type', 'announcement');
            })->get();

            $totalUnread = 0;
            foreach ($conversations as $conv) {
                // Role-based visibility override for Manager discussions
                if ($conv->role === 'manager' && !in_array((int)$user->role_access, [1, 2, 7])) {
                    continue;
                }

                $lastMessage = \App\Models\Message::where('conversation_id', $conv->id)
                    ->orderBy('id', 'desc')
                    ->first();

                if ($lastMessage && $lastMessage->sender_id !== $user->id) {
                    $lastReadId = \Illuminate\Support\Facades\Cache::get("last_read_{$conv->id}_{$user->id}", 0);
                    if ($lastMessage->id > $lastReadId) {
                        $unreadCount = \App\Models\Message::where('conversation_id', $conv->id)
                            ->where('id', '>', $lastReadId)
                            ->where('sender_id', '!=', $user->id)
                            ->count();
                        $totalUnread += $unreadCount;
                    }
                }
            }

            return response()->json([
                'success' => true,
                'unread_count' => $totalUnread
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function sendTypingEvent(Request $request, $id)
    {
        try {
            $user = auth()->user();
            if (!$user) {
                return response()->json(['success' => false, 'message' => 'Unauthenticated'], 401);
            }

            // Put typing flag in Cache for 5 seconds
            $userName = $user->fname . ' ' . $user->lname;
            \Illuminate\Support\Facades\Cache::put("typing_{$id}_{$user->id}", $userName, 5);

            return response()->json([
                'success' => true
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function sendMessage(Request $request, $id)
    {
        try {
            $message = SendMessageHandler::execute([
                'conversation_id' => $id,
                'text' => $request->input('text', ''),
                'reply_to' => $request->input('reply_to'),
                'attachments' => $request->input('attachments', [])
            ]);

            return response()->json([
                'success' => true,
                'data' => $message
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function getRecipients(Request $request)
    {
        try {
            $user = auth()->user();
            if (!$user) {
                return response()->json(['success' => false, 'message' => 'Unauthenticated'], 401);
            }

            // Fetch public channels and announcements
            $channels = Conversation::whereIn('type', ['channel', 'announcement'])->get()->map(function ($conv) {
                return [
                    'id' => $conv->id,
                    'name' => $conv->name,
                    'department' => 'Company Channel',
                    'isChannel' => true,
                    'isAnnouncement' => $conv->type === 'announcement',
                    'role' => $conv->role
                ];
            });

            // Fetch colleagues
            $colleagues = AccountDetailVW::where('id', '!=', $user->id)
                ->where('status', '!=', 0)
                ->get()
                ->map(function ($col) {
                    return [
                        'id' => $col->id,
                        'name' => $col->fullname,
                        'department' => $col->unit ?? 'Operations',
                        'jobTitle' => $col->position ?? 'Staff',
                        'online' => true // Simulating active status
                    ];
                });

            // Merge channels first, then colleagues
            $recipients = $channels->merge($colleagues)->values()->all();

            return response()->json([
                'success' => true,
                'data' => $recipients
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function createConversation(Request $request)
    {
        try {
            $user = auth()->user();
            if (!$user) {
                return response()->json(['success' => false, 'message' => 'Unauthenticated'], 401);
            }

            $recipientId = $request->input('recipient_id');
            if (!$recipientId) {
                return response()->json(['success' => false, 'message' => 'Recipient ID is required'], 400);
            }

            // Check if conversation already exists
            $conversation = Conversation::where('type', 'dm')
                ->whereHas('members', function ($q) use ($user) {
                    $q->where('account_id', $user->id);
                })
                ->whereHas('members', function ($q) use ($recipientId) {
                    $q->where('account_id', $recipientId);
                })
                ->first();

            if (!$conversation) {
                $recipient = Account::find($recipientId);
                if (!$recipient) {
                    return response()->json(['success' => false, 'message' => 'Recipient not found'], 404);
                }

                $conversation = Conversation::create([
                    'name' => $recipient->fname . ' ' . $recipient->lname,
                    'type' => 'dm',
                    'description' => 'Direct message chat'
                ]);

                $conversation->members()->attach([$user->id, $recipient->id]);
            }

            // Standardize output mapping for conversations
            $online = true;
            $jobTitle = 'Staff';
            $department = 'Operations';

            $otherMember = $conversation->members()->where('accounts.id', '!=', $user->id)->first();
            if ($otherMember) {
                $online = true;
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

            return response()->json([
                'success' => true,
                'data' => [
                    'id' => $conversation->id,
                    'name' => $otherMember ? ($otherMember->fname . ' ' . $otherMember->lname) : $conversation->name,
                    'type' => 'dm',
                    'lastMessage' => 'No messages yet',
                    'lastMessageSent' => false,
                    'lastMessageRead' => true,
                    'time' => 'Just now',
                    'unread' => false,
                    'unreadCount' => 0,
                    'online' => $online,
                    'description' => $conversation->description,
                    'jobTitle' => $jobTitle,
                    'department' => $department,
                    'role' => $conversation->role
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function getEmployeeProfile(Request $request, $id)
    {
        try {
            $employee = AccountDetailVW::find($id);
            if (!$employee) {
                // Fallback to standard Account search
                $acc = Account::find($id);
                if (!$acc) {
                    return response()->json(['success' => false, 'message' => 'Employee profile not found'], 404);
                }
                $employee = (object)[
                    'fullname' => $acc->fname . ' ' . $acc->lname,
                    'position' => 'Staff',
                    'unit' => 'Operations',
                    'email' => $acc->email,
                    'contact_number' => $acc->cnumber ?? $acc->pnumber ?? '+1 (555) 010-0000'
                ];
            }

            $avatarColors = ['purple', 'blue', 'green', 'orange', 'teal', 'pink', 'indigo'];
            $avatarColor = $avatarColors[$id % count($avatarColors)];

            return response()->json([
                'success' => true,
                'data' => [
                    'name' => $employee->fullname,
                    'jobTitle' => $employee->position ?? 'Staff',
                    'department' => $employee->unit ?? 'Operations Department',
                    'employmentStatus' => 'Regular - Full Time',
                    'email' => $employee->email,
                    'phone' => $employee->contact_number ?? '+1 (555) 010-0000',
                    'reportingManager' => 'Emily Director (HR Director)',
                    'avatarColor' => $avatarColor
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
}
