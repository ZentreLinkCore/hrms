<?php

namespace App\Http\Controllers\employee;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Conversation;
use App\Models\Account;
use App\Models\AccountDetailVW;
use App\Queries\Messages\GetConversationsQuery;
use App\Queries\Messages\GetMessagesQuery;
use App\Handlers\Messages\SendMessageHandler;
use App\Handlers\Messages\ToggleReactionHandler;
use App\Models\AppOvertime;
use App\Models\AppLeave;
use App\Models\AppOfficialBusinessTrip;
use App\Models\AppChangeShift;
use App\Models\AppAdjustment;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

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

            $sinceId  = $request->input('since_id');
            $beforeId = $request->input('before_id');
            $limit    = $request->input('limit', 25);

            $result = GetMessagesQuery::execute([
                'conversation_id' => $id,
                'since_id'        => $sinceId,
                'before_id'       => $beforeId,
                'limit'           => $limit,
            ]);

            $messages          = $result['messages'] ?? [];
            $hasMore           = (bool) ($result['has_more'] ?? false);
            $maxOtherReadId    = (int) ($result['max_other_read_id'] ?? 0);

            // Mark conversation as read in Cache and database.
            // Only update read marker for real messages that exist in the database (protects foreign key constraint)
            if (!empty($messages) && !$beforeId) {
                $maxIdFromBatch = max(array_column($messages, 'id'));
                // Verify the message ID actually exists in the messages table
                $realLatestId = (int) DB::table('messages')
                    ->where('conversation_id', $id)
                    ->where('id', '<=', $maxIdFromBatch)
                    ->max('id');

                if ($realLatestId > 0) {
                    $currentRead = (int) DB::table('conversation_members')
                        ->where('conversation_id', $id)
                        ->where('account_id', $user->id)
                        ->value('last_read_message_id');

                    if ($realLatestId > $currentRead) {
                        DB::table('conversation_members')->updateOrInsert(
                            ['conversation_id' => $id, 'account_id' => $user->id],
                            ['last_read_message_id' => $realLatestId, 'updated_at' => now()]
                        );
                        Cache::put("last_read_{$id}_{$user->id}", $realLatestId);
                    }
                }
            }

            // Check typing status.
            // Cache member IDs for 5 minutes — eliminates the Conversation::find() + members()
            // query that used to fire on every 3-second poll.
            $isOtherUserTyping = false;
            $typingUser        = '';

            $memberIds = Cache::remember("conv_members_{$id}", 300, function () use ($id, $user) {
                $conversation = Conversation::find($id);
                if (!$conversation) return [];
                return $conversation
                    ->members()
                    ->where('accounts.id', '!=', $user->id)
                    ->pluck('accounts.id')
                    ->toArray();
            });

            foreach ($memberIds as $memberId) {
                if (Cache::has("typing_{$id}_{$memberId}")) {
                    $isOtherUserTyping = true;
                    $typingUser        = Cache::get("typing_{$id}_{$memberId}");
                    break;
                }
            }

            return response()->json([
                'success'      => true,
                'data'         => $messages,
                'pagination'   => [
                    'has_more' => $hasMore,
                    'per_page' => (int) $limit,
                ],
                'has_more'     => $hasMore,
                'last_read_id' => $maxOtherReadId,
                'typing'       => [
                    'is_typing' => $isOtherUserTyping,
                    'user'      => $typingUser,
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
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

            // QUERY 1: Get accessible conversation IDs
            $conversations = Conversation::where(function ($query) use ($user) {
                $query->whereHas('members', function ($mQuery) use ($user) {
                    $mQuery->where('account_id', $user->id);
                })
                ->orWhere('type', 'channel')
                ->orWhere('type', 'announcement');
            })->get();

            $accessibleIds = $conversations->filter(function ($conv) use ($user) {
                return !($conv->role === 'manager' && !in_array((int)$user->role_access, [1, 2, 7]));
            })->pluck('id')->toArray();

            if (empty($accessibleIds)) {
                return response()->json(['success' => true, 'unread_count' => 0]);
            }

            // Read last_read positions from cache or database (in-memory optimized with fallback)
            $lastReadMap = [];
            foreach ($accessibleIds as $convId) {
                $lastReadMap[$convId] = (int) Cache::remember("last_read_{$convId}_{$user->id}", 86400, function () use ($convId, $user) {
                    $member = DB::table('conversation_members')
                        ->where('conversation_id', $convId)
                        ->where('account_id', $user->id)
                        ->first();
                    return $member ? (int) $member->last_read_message_id : 0;
                });
            }

            // QUERY 2: Single aggregated count using CASE WHEN per conversation threshold
            // Replaces N separate count() queries with one SQL statement
            $caseWhen = collect($lastReadMap)
                ->map(fn($lastReadId, $convId) => "WHEN {$convId} THEN {$lastReadId}")
                ->join(' ');

            $totalUnread = DB::table('messages')
                ->whereIn('conversation_id', $accessibleIds)
                ->where('sender_id', '!=', $user->id)
                ->whereRaw("id > (CASE conversation_id {$caseWhen} ELSE 0 END)")
                ->count();

            return response()->json([
                'success'      => true,
                'unread_count' => $totalUnread,
                'data'         => [
                    'unread_count' => $totalUnread,
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    public function markConversationAsRead(Request $request, $id)
    {
        try {
            $user = auth()->user();
            if (!$user) {
                return response()->json(['success' => false, 'message' => 'Unauthenticated'], 401);
            }

            // Find latest message in this conversation
            $latestMessage = \App\Models\Message::where('conversation_id', $id)->orderBy('id', 'desc')->first();
            if ($latestMessage) {
                DB::table('conversation_members')->updateOrInsert(
                    ['conversation_id' => $id, 'account_id' => $user->id],
                    ['last_read_message_id' => $latestMessage->id, 'updated_at' => now()]
                );
                Cache::put("last_read_{$id}_{$user->id}", $latestMessage->id);
                
                $timeStr = $latestMessage->created_at->format('h:i A');
                
                // Broadcast UnreadCountUpdated to current user so the navbar badge updates
                broadcast(new \App\Events\Messages\UnreadCountUpdated(
                    userId: $user->id,
                    conversationId: (int)$id,
                    unreadCount: 0,
                    lastMessage: mb_substr($latestMessage->text, 0, 80),
                    lastMessageTime: $timeStr,
                    lastMessageSent: ((int)$latestMessage->sender_id === (int)$user->id)
                ));
            }

            return response()->json([
                'success' => true,
                'message' => 'Conversation marked as read'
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

            // Broadcast the typing event to other subscribers in the conversation
            broadcast(new \App\Events\Messages\UserTyping((int)$id, (int)$user->id, $userName))->toOthers();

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
                'reply_to' => $request->input('reply_to_id', $request->input('reply_to')),
                'attachments' => $request->input('attachments', []),
                'linked_ticket' => $request->input('linked_ticket', $request->input('linkedTicket')),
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
                        'avatar' => $col->profile ? asset('assets/images/profile/' . $col->profile) : null,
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

            $type = $request->input('type', 'dm');
            $recipientIds = $request->input('recipient_ids', []);
            $recipientId = $request->input('recipient_id');

            // Handle Group / Channel Conversation Creation
            if ($type === 'channel' || !empty($recipientIds)) {
                $groupName = trim($request->input('name', ''));
                if (empty($groupName)) {
                    $groupName = 'Team Group';
                }

                $memberIds = collect($recipientIds)
                    ->map(fn($id) => (int)$id)
                    ->push((int)$user->id)
                    ->unique()
                    ->values()
                    ->all();

                $convData = [
                    'name'        => $groupName,
                    'type'        => 'channel',
                    'description' => $request->input('description', 'Group discussion created by ' . $user->fname . ' ' . $user->lname),
                ];

                try {
                    if (Schema::hasColumn('conversations', 'created_by')) {
                        $convData['created_by'] = $user->id;
                    }
                } catch (\Throwable $e) {}

                $conversation = Conversation::create($convData);

                try {
                    $hasIsAdmin = Schema::hasColumn('conversation_members', 'is_admin');
                } catch (\Throwable $e) {
                    $hasIsAdmin = false;
                }

                if ($hasIsAdmin) {
                    $syncData = [];
                    foreach ($memberIds as $mId) {
                        $syncData[$mId] = [
                            'is_admin' => ((int)$mId === (int)$user->id) ? 1 : 0,
                        ];
                    }
                    $conversation->members()->attach($syncData);
                } else {
                    $conversation->members()->attach($memberIds);
                }

                return response()->json([
                    'success' => true,
                    'data' => [
                        'id'                 => $conversation->id,
                        'name'               => $conversation->name,
                        'type'               => 'channel',
                        'avatar'             => null,
                        'lastMessage'        => 'No messages yet',
                        'lastMessageSent'    => false,
                        'lastMessageRead'    => true,
                        'time'               => 'Just now',
                        'unread'             => false,
                        'unreadCount'        => 0,
                        'online'             => true,
                        'description'        => $conversation->description,
                        'jobTitle'           => 'Team Discussion Channel',
                        'department'         => 'Operations',
                        'role'               => null,
                        'isAdmin'            => true,
                        'isCurrentUserAdmin' => true,
                    ]
                ]);
            }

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

            $avatar = null;
            if ($otherMember && $otherMember->pic) {
                $avatar = asset('assets/images/profile/' . $otherMember->pic);
            }

            return response()->json([
                'success' => true,
                'data' => [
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
    public function toggleReaction(Request $request, $conversationId, $messageId)
    {
        try {
            $reactions = ToggleReactionHandler::execute([
                'conversation_id' => $conversationId,
                'message_id'      => $messageId,
                'emoji'           => $request->input('emoji', ''),
            ]);

            return response()->json([
                'success'   => true,
                'reactions' => $reactions,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    public function editMessage(Request $request, $conversationId, $messageId)
    {
        try {
            $data = \App\Handlers\Messages\EditMessageHandler::execute([
                'conversation_id' => $conversationId,
                'message_id'      => $messageId,
                'text'            => $request->input('text', ''),
            ]);

            return response()->json([
                'success' => true,
                'data'    => $data,
            ]);
        } catch (\Exception $e) {
            $status = ($e->getCode() >= 400 && $e->getCode() < 600) ? $e->getCode() : 500;
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], $status);
        }
    }

    public function deleteMessage(Request $request, $conversationId, $messageId)
    {
        try {
            $data = \App\Handlers\Messages\DeleteMessageHandler::execute([
                'conversation_id' => $conversationId,
                'message_id'      => $messageId,
            ]);

            return response()->json([
                'success' => true,
                'data'    => $data,
            ]);
        } catch (\Exception $e) {
            $status = ($e->getCode() >= 400 && $e->getCode() < 600) ? $e->getCode() : 500;
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], $status);
        }
    }

    public function uploadAttachment(Request $request)
    {
        try {
            // 1. Check if post_max_size was exceeded (PHP empties $_FILES and $_POST when payload exceeds post_max_size)
            $contentLength = (int) ($request->header('Content-Length') ?? 0);
            if (empty($_FILES) && empty($_POST) && $contentLength > 0) {
                $postMax = ini_get('post_max_size');
                return response()->json([
                    'success' => false,
                    'message' => "The uploaded file exceeds the server post_max_size limit ({$postMax}).",
                ], 422);
            }

            // 2. Check if file has an upload error code before validation
            if ($request->hasFile('file')) {
                $file = $request->file('file');
                if (!$file->isValid()) {
                    $uploadMax = ini_get('upload_max_filesize');
                    return response()->json([
                        'success' => false,
                        'message' => 'Upload failed: ' . $file->getErrorMessage() . " (upload_max_filesize is {$uploadMax})",
                    ], 422);
                }
            } elseif (isset($_FILES['file']['error']) && $_FILES['file']['error'] !== UPLOAD_ERR_OK) {
                $errCode = $_FILES['file']['error'];
                $uploadMax = ini_get('upload_max_filesize');
                return response()->json([
                    'success' => false,
                    'message' => "Upload error code {$errCode}. (upload_max_filesize is {$uploadMax})",
                ], 422);
            }

            $request->validate([
                'file' => 'required|file|max:102400',
            ]);

            $result = \App\Handlers\Messages\UploadAttachmentHandler::execute([
                'file' => $request->file('file'),
                'type' => $request->input('type'),
            ]);

            return response()->json([
                'success' => true,
                'data'    => $result,
            ]);
        } catch (\Illuminate\Validation\ValidationException $ve) {
            return response()->json([
                'success' => false,
                'message' => $ve->getMessage(),
                'errors'  => $ve->errors(),
            ], 422);
        } catch (\Exception $e) {
            $status = ($e->getCode() >= 400 && $e->getCode() < 600) ? $e->getCode() : 500;
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], $status);
        }
    }

    public function getLinkPreview(Request $request)
    {
        try {
            $url = $request->query('url') ?: $request->input('url');
            $result = \App\Queries\Messages\GetLinkPreviewQuery::execute([
                'url' => $url,
            ]);

            return response()->json($result);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    public function updateTicketStatus(Request $request, $conversationId, $messageId)
    {
        try {
            $user = auth()->user();
            if (!$user) {
                return response()->json(['success' => false, 'message' => 'Unauthenticated'], 401);
            }

            $status = $request->input('status', 'Approved');
            $statusColor = $request->input('status_color', $status === 'Approved' ? 'success' : 'error');

            $message = \App\Models\Message::where('conversation_id', $conversationId)
                ->where('id', $messageId)
                ->first();

            if (!$message) {
                return response()->json(['success' => false, 'message' => 'Message not found'], 404);
            }

            $message->linked_ticket_status = $status;
            $message->linked_ticket_status_color = $statusColor;
            if ($message->linked_ticket_data && is_array($message->linked_ticket_data)) {
                $ticketData = $message->linked_ticket_data;
                $ticketData['status'] = $status;
                $ticketData['statusColor'] = $statusColor;
                $ticketData['status_color'] = $statusColor;
                $message->linked_ticket_data = $ticketData;
            }
            $message->save();

            // 2. Synchronize the actual application in HRMS database tables
            $docnumber = $message->linked_ticket_id;
            if (!empty($docnumber)) {
                $isApproved = strtolower($status) === 'approved';
                $statusCode = $isApproved ? 1 : 2;
                $numericId = preg_replace('/[^0-9]/', '', $docnumber);

                $appRecord = AppOvertime::where('docnumber', $docnumber)
                    ->orWhere('id', $numericId)
                    ->first()
                    ?: AppLeave::where('app_leave.docnumber', $docnumber)
                    ->orWhere('app_leave.id', $numericId)
                    ->first()
                    ?: AppOfficialBusinessTrip::where('docnumber', $docnumber)
                    ->orWhere('id', $numericId)
                    ->first()
                    ?: AppChangeShift::where('app_shift.docnumber', $docnumber)
                    ->orWhere('app_shift.id', $numericId)
                    ->first()
                    ?: AppAdjustment::where('docnumber', $docnumber)
                    ->orWhere('id', $numericId)
                    ->first();

                if ($appRecord) {
                    if ($isApproved) {
                        $appRecord->status = 1;
                        $appRecord->date_approve = now();

                        // Mark approvers tier as approved if present
                        if (!empty($appRecord->approvers)) {
                            $approvers = is_string($appRecord->approvers) ? json_decode($appRecord->approvers, true) : $appRecord->approvers;
                            if (is_array($approvers)) {
                                foreach ($approvers as &$appr) {
                                    if (is_array($appr)) {
                                        $appr['status'] = 1;
                                    } elseif (is_object($appr)) {
                                        $appr->status = 1;
                                    }
                                }
                                unset($appr);
                                $appRecord->approvers = json_encode($approvers);
                            }
                        }

                        // Sync Timesheet if change shift
                        if ($appRecord instanceof AppChangeShift) {
                            if (class_exists(\App\Actions\Shift\SyncTimesheetShiftAction::class)) {
                                \App\Actions\Shift\SyncTimesheetShiftAction::execute($appRecord->idacct, $appRecord->date, $appRecord->newshiftid);
                            }
                        }
                    } else {
                        $appRecord->status = 2; // Disapproved / Declined
                        $appRecord->cancelby = $user->id;
                        $appRecord->cancel_at = now();
                        $appRecord->cancel_reason = $request->input('reason', 'Declined via mobile conversation');
                    }
                    $appRecord->save();
                }
            }

            $fullTicket = array_merge(
                is_array($message->linked_ticket_data) ? $message->linked_ticket_data : [],
                [
                    'id'          => $message->linked_ticket_id,
                    'type'        => $message->linked_ticket_type,
                    'title'       => $message->linked_ticket_title,
                    'status'      => $message->linked_ticket_status,
                    'statusColor' => $message->linked_ticket_status_color,
                ]
            );

            return response()->json([
                'success' => true,
                'data'    => [
                    'message_id'                 => $message->id,
                    'linked_ticket_id'           => $message->linked_ticket_id,
                    'linked_ticket_type'         => $message->linked_ticket_type,
                    'linked_ticket_title'        => $message->linked_ticket_title,
                    'linked_ticket_status'       => $message->linked_ticket_status,
                    'linked_ticket_status_color' => $message->linked_ticket_status_color,
                    'linkedTicket'               => $fullTicket,
                    'linked_ticket'              => $fullTicket,
                ],
                'message' => "Application request marked as {$status}",
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    public function getConversationMembers(Request $request, $id)
    {
        try {
            $user = auth()->user();
            if (!$user) {
                return response()->json(['success' => false, 'message' => 'Unauthenticated'], 401);
            }

            $conversation = Conversation::find($id);
            if (!$conversation) {
                return response()->json(['success' => false, 'message' => 'Conversation not found'], 404);
            }

            $currentUserMember = DB::table('conversation_members')
                ->where('conversation_id', $conversation->id)
                ->where('account_id', $user->id)
                ->first();

            if (!$currentUserMember) {
                return response()->json(['success' => false, 'message' => 'Unauthorized access to conversation'], 403);
            }

            try {
                $hasIsAdmin = Schema::hasColumn('conversation_members', 'is_admin');
            } catch (\Throwable $e) {
                $hasIsAdmin = false;
            }

            try {
                $hasCreatedBy = Schema::hasColumn('conversations', 'created_by');
            } catch (\Throwable $e) {
                $hasCreatedBy = false;
            }

            $isCurrentUserAdmin = false;
            if ($hasIsAdmin && isset($currentUserMember->is_admin) && $currentUserMember->is_admin) {
                $isCurrentUserAdmin = true;
            } elseif ($hasCreatedBy && isset($conversation->created_by) && (int)$conversation->created_by === (int)$user->id) {
                $isCurrentUserAdmin = true;
            }

            $memberRecords = DB::table('conversation_members')
                ->where('conversation_id', $conversation->id)
                ->get()
                ->keyBy('account_id');

            $memberAccountIds = $memberRecords->keys()->all();

            $accountDetails = AccountDetailVW::whereIn('id', $memberAccountIds)
                ->get()
                ->keyBy('id');

            $accounts = Account::whereIn('id', $memberAccountIds)->get()->keyBy('id');

            $members = [];
            foreach ($memberAccountIds as $accId) {
                $record = $memberRecords[$accId];
                $detail = $accountDetails->get($accId);
                $account = $accounts->get($accId);

                $name = $detail ? $detail->fullname : ($account ? ($account->fname . ' ' . $account->lname) : 'Member #' . $accId);
                $avatar = null;
                if ($detail && $detail->profile) {
                    $avatar = asset('assets/images/profile/' . $detail->profile);
                } elseif ($account && $account->pic) {
                    $avatar = asset('assets/images/profile/' . $account->pic);
                }

                $jobTitle = $detail ? ($detail->position ?? 'Staff') : 'Staff';
                $department = $detail ? ($detail->unit ?? 'Operations') : 'Operations';

                $isAdmin = false;
                if ($hasIsAdmin && isset($record->is_admin) && $record->is_admin) {
                    $isAdmin = true;
                } elseif ($hasCreatedBy && isset($conversation->created_by) && (int)$conversation->created_by === (int)$accId) {
                    $isAdmin = true;
                }

                $members[] = [
                    'id'            => (int)$accId,
                    'name'          => $name,
                    'avatar'        => $avatar,
                    'jobTitle'      => $jobTitle,
                    'department'    => $department,
                    'role'          => $isAdmin ? 'Admin' : 'Member',
                    'isAdmin'       => (bool)$isAdmin,
                    'isCurrentUser' => ((int)$accId === (int)$user->id),
                    'online'        => true,
                ];
            }

            // Sort: current user first, then admins, then members alphabetically
            usort($members, function ($a, $b) {
                if ($a['isCurrentUser']) return -1;
                if ($b['isCurrentUser']) return 1;
                if ($a['isAdmin'] !== $b['isAdmin']) return $a['isAdmin'] ? -1 : 1;
                return strcasecmp($a['name'], $b['name']);
            });

            return response()->json([
                'success' => true,
                'data' => [
                    'conversationId'     => $conversation->id,
                    'conversationName'   => $conversation->name,
                    'conversationType'   => $conversation->type,
                    'isCurrentUserAdmin' => (bool)$isCurrentUserAdmin,
                    'totalMembers'       => count($members),
                    'members'            => $members,
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function removeConversationMember(Request $request, $id, $memberId)
    {
        try {
            $user = auth()->user();
            if (!$user) {
                return response()->json(['success' => false, 'message' => 'Unauthenticated'], 401);
            }

            $conversation = Conversation::find($id);
            if (!$conversation) {
                return response()->json(['success' => false, 'message' => 'Conversation not found'], 404);
            }

            $currentUserMember = DB::table('conversation_members')
                ->where('conversation_id', $conversation->id)
                ->where('account_id', $user->id)
                ->first();

            if (!$currentUserMember) {
                return response()->json(['success' => false, 'message' => 'Unauthorized access to conversation'], 403);
            }

            try {
                $hasIsAdmin = Schema::hasColumn('conversation_members', 'is_admin');
            } catch (\Throwable $e) {
                $hasIsAdmin = false;
            }

            try {
                $hasCreatedBy = Schema::hasColumn('conversations', 'created_by');
            } catch (\Throwable $e) {
                $hasCreatedBy = false;
            }

            $isCurrentUserAdmin = false;
            if ($hasIsAdmin && isset($currentUserMember->is_admin) && $currentUserMember->is_admin) {
                $isCurrentUserAdmin = true;
            } elseif ($hasCreatedBy && isset($conversation->created_by) && (int)$conversation->created_by === (int)$user->id) {
                $isCurrentUserAdmin = true;
            }

            $targetMemberId = (int)$memberId;
            $isSelf = ((int)$user->id === $targetMemberId);

            // Permission rule:
            // Only group admins can remove other members!
            if (!$isSelf && !$isCurrentUserAdmin) {
                return response()->json([
                    'success' => false,
                    'message' => 'Permission denied. Only group admins can remove members.'
                ], 403);
            }

            $targetMember = DB::table('conversation_members')
                ->where('conversation_id', $conversation->id)
                ->where('account_id', $targetMemberId)
                ->first();

            if (!$targetMember) {
                return response()->json(['success' => false, 'message' => 'Member not found in this group'], 404);
            }

            DB::table('conversation_members')
                ->where('conversation_id', $conversation->id)
                ->where('account_id', $targetMemberId)
                ->delete();

            return response()->json([
                'success'         => true,
                'message'         => $isSelf ? 'You have left the group.' : 'Member removed successfully.',
                'removedMemberId' => $targetMemberId,
            ]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function addConversationMembers(Request $request, $id)
    {
        try {
            $user = auth()->user();
            if (!$user) {
                return response()->json(['success' => false, 'message' => 'Unauthenticated'], 401);
            }

            $conversation = Conversation::find($id);
            if (!$conversation) {
                return response()->json(['success' => false, 'message' => 'Conversation not found'], 404);
            }

            $memberIds = $request->input('member_ids', []);
            if (empty($memberIds)) {
                return response()->json(['success' => false, 'message' => 'No members selected'], 400);
            }

            try {
                $hasIsAdmin = Schema::hasColumn('conversation_members', 'is_admin');
            } catch (\Throwable $e) {
                $hasIsAdmin = false;
            }

            foreach ($memberIds as $mId) {
                $exists = DB::table('conversation_members')
                    ->where('conversation_id', $conversation->id)
                    ->where('account_id', (int)$mId)
                    ->exists();

                if (!$exists) {
                    $insertData = [
                        'conversation_id' => $conversation->id,
                        'account_id'      => (int)$mId,
                        'created_at'      => now(),
                        'updated_at'      => now(),
                    ];
                    if ($hasIsAdmin) {
                        $insertData['is_admin'] = 0; // Newly added members are normal members
                    }
                    DB::table('conversation_members')->insert($insertData);
                }
            }

            return response()->json([
                'success' => true,
                'message' => 'Members added successfully.'
            ]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }
}

