<?php

namespace App\Queries\Messages;

use App\Queries\Query;
use App\Models\Conversation;
use App\Models\Message;
use App\Models\AccountDetailVW;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class SearchMessagesQuery extends Query
{
    public static function execute($params = [])
    {
        $user = Auth::user();
        if (!$user) {
            return [
                'users'         => [],
                'conversations' => [],
                'messages'      => [],
                'pagination'    => [
                    'current_page' => 1,
                    'per_page'     => 20,
                    'total'        => 0,
                    'has_more'     => false,
                ],
            ];
        }

        $queryStr = trim((string)($params['q'] ?? $params['query'] ?? ''));
        if ($queryStr === '') {
            return [
                'users'         => [],
                'conversations' => [],
                'messages'      => [],
                'pagination'    => [
                    'current_page' => 1,
                    'per_page'     => 20,
                    'total'        => 0,
                    'has_more'     => false,
                ],
            ];
        }

        $limit = isset($params['limit']) && is_numeric($params['limit']) ? max(1, min(100, (int)$params['limit'])) : 20;
        $page  = isset($params['page']) && is_numeric($params['page']) ? max(1, (int)$params['page']) : 1;
        $conversationId = isset($params['conversation_id']) && is_numeric($params['conversation_id']) ? (int)$params['conversation_id'] : null;

        $words = array_values(array_filter(explode(' ', $queryStr), fn($w) => trim($w) !== ''));

        // ── 1. SEARCH USERS / COLLEAGUES (Name, Position, Department/Unit) ───────
        $usersList = [];
        if (!$conversationId && $page === 1) {
            // Find existing direct conversations map for auth user
            $directConvMap = [];
            try {
                $directConvMap = DB::table('conversations as c')
                    ->join('conversation_members as cm1', function ($join) use ($user) {
                        $join->on('c.id', '=', 'cm1.conversation_id')
                             ->where('cm1.account_id', '=', $user->id);
                    })
                    ->join('conversation_members as cm2', function ($join) use ($user) {
                        $join->on('c.id', '=', 'cm2.conversation_id')
                             ->where('cm2.account_id', '!=', $user->id);
                    })
                    ->whereIn('c.type', ['direct', 'dm'])
                    ->pluck('c.id', 'cm2.account_id')
                    ->toArray();
            } catch (\Throwable $e) {}

            $userQuery = AccountDetailVW::where('status', 1)
                ->where(function ($q) use ($words, $queryStr) {
                    $q->where('fullname', 'like', "%{$queryStr}%")
                      ->orWhere('fname', 'like', "%{$queryStr}%")
                      ->orWhere('lname', 'like', "%{$queryStr}%")
                      ->orWhere('nickname', 'like', "%{$queryStr}%")
                      ->orWhere('position', 'like', "%{$queryStr}%")
                      ->orWhere('unit', 'like', "%{$queryStr}%")
                      ->orWhere(DB::raw("TRIM(CONCAT(COALESCE(fname, ''), ' ', COALESCE(lname, '')))"), 'like', "%{$queryStr}%");

                    if (count($words) > 1) {
                        $q->orWhere(function ($multi) use ($words) {
                            foreach ($words as $w) {
                                $multi->where(function ($sub) use ($w) {
                                    $sub->where('fullname', 'like', "%{$w}%")
                                        ->orWhere('fname', 'like', "%{$w}%")
                                        ->orWhere('lname', 'like', "%{$w}%")
                                        ->orWhere('nickname', 'like', "%{$w}%")
                                        ->orWhere('position', 'like', "%{$w}%")
                                        ->orWhere('unit', 'like', "%{$w}%");
                                });
                            }
                        });
                    }
                });

            $matchingUsers = $userQuery->limit(15)->get();

            foreach ($matchingUsers as $u) {
                $fname = trim((string)($u->fname ?? ''));
                $lname = trim((string)($u->lname ?? ''));
                $fullName = trim("{$fname} {$lname}") ?: (string)($u->fullname ?? 'Colleague');
                $isSelf = (int)$u->id === (int)$user->id;

                $avatarUrl = null;
                if (!empty($u->profile)) {
                    $avatarUrl = GetMessagesQuery::resolveAvatarUrl($u->profile);
                } elseif (!empty($u->avatar)) {
                    $avatarUrl = GetMessagesQuery::resolveAvatarUrl($u->avatar);
                }

                $usersList[] = [
                    'id'              => (int)$u->id,
                    'name'            => $fullName,
                    'fname'           => $fname,
                    'lname'           => $lname,
                    'nickname'        => (string)($u->nickname ?? ''),
                    'jobTitle'        => (string)($u->position ?? ''),
                    'position'        => (string)($u->position ?? ''),
                    'department'      => (string)($u->unit ?? ''),
                    'unit'            => (string)($u->unit ?? ''),
                    'avatar'          => $avatarUrl,
                    'is_self'         => $isSelf,
                    'conversation_id' => isset($directConvMap[$u->id]) ? (int)$directConvMap[$u->id] : null,
                ];
            }
        }

        // ── 2. SEARCH CHANNELS (Public channels & announcements only — private channels excluded) ──
        $channelsList = [];
        if (!$conversationId && $page === 1) {
            $matchingChannels = Conversation::whereIn('type', ['channel', 'announcement', 'group'])
                ->where(function ($prvQuery) {
                    if (\Illuminate\Support\Facades\Schema::hasColumn('conversations', 'is_private')) {
                        $prvQuery->where('is_private', false)
                                 ->orWhereNull('is_private');
                    }
                })
                ->where(function ($stQuery) {
                    if (\Illuminate\Support\Facades\Schema::hasColumn('conversations', 'status')) {
                        $stQuery->where('conversations.status', '!=', 0);
                    }
                })
                ->with(['members' => function ($mQ) use ($user) {
                    $mQ->where('account_id', $user->id);
                }])
                ->where(function ($q) use ($words, $queryStr) {
                    $q->where('name', 'like', "%{$queryStr}%")
                      ->orWhere('description', 'like', "%{$queryStr}%");
                })
                ->limit(15)
                ->get();

            foreach ($matchingChannels as $ch) {
                $isMember = $ch->members && $ch->members->isNotEmpty();
                $channelsList[] = [
                    'id'          => (int)$ch->id,
                    'name'        => (string)$ch->name,
                    'type'        => (string)$ch->type,
                    'is_private'  => false,
                    'is_member'   => $isMember,
                    'description' => (string)($ch->description ?? ''),
                ];
            }
        }

        // ── 3. SEARCH MESSAGE CONTENTS (Only for channels/DMs where user is a joined member) ───
        if ($conversationId) {
            $isMember = DB::table('conversation_members')
                ->where('conversation_id', $conversationId)
                ->where('account_id', $user->id)
                ->exists();

            if (!$isMember) {
                return [
                    'users'         => $usersList,
                    'conversations' => $channelsList,
                    'messages'      => [],
                    'pagination'    => [
                        'current_page' => $page,
                        'per_page'     => $limit,
                        'total'        => 0,
                        'has_more'     => false,
                    ],
                ];
            }
            $allowedConvIds = [$conversationId];
        } else {
            // Only search messages from conversations/channels where the user is an actual joined member, plus system channels
            $allowedConvIds = DB::table('conversation_members')
                ->where('account_id', $user->id)
                ->pluck('conversation_id')
                ->toArray();

            $systemConvIds = Conversation::where('is_system', true)
                ->orWhere('name', 'General')
                ->orWhere('type', 'announcement')
                ->pluck('id')
                ->toArray();

            $allowedConvIds = array_values(array_unique(array_merge($allowedConvIds, $systemConvIds)));

            if (empty($allowedConvIds)) {
                return [
                    'users'         => $usersList,
                    'conversations' => $channelsList,
                    'messages'      => [],
                    'pagination'    => [
                        'current_page' => $page,
                        'per_page'     => $limit,
                        'total'        => 0,
                        'has_more'     => false,
                    ],
                ];
            }
        }

        $queryBuilder = Message::whereIn('conversation_id', $allowedConvIds)
            ->where('is_deleted', false)
            ->where('text', '!=', 'This message was deleted.')
            ->where('text', '!=', 'You deleted this message');

        if (count($words) > 1) {
            $queryBuilder->where(function ($sub) use ($words, $queryStr) {
                $sub->where('text', 'like', "%{$queryStr}%")
                    ->orWhere(function ($allWordsQuery) use ($words) {
                        foreach ($words as $word) {
                            $allWordsQuery->where('text', 'like', "%{$word}%");
                        }
                    });
            });
        } else {
            $queryBuilder->where('text', 'like', "%{$queryStr}%");
        }

        $paginator = $queryBuilder->with(['sender', 'conversation', 'attachments'])
            ->orderBy('id', 'desc')
            ->paginate($limit, ['*'], 'page', $page);

        $items = [];
        $currentUserId = (int)$user->id;

        foreach ($paginator->items() as $msg) {
            $sender = $msg->sender;
            $isSelf = $sender && (int)$sender->id === $currentUserId;

            $senderName = 'Colleague';
            $senderAvatar = null;

            if ($sender) {
                $fname = trim((string)($sender->fname ?? ''));
                $lname = trim((string)($sender->lname ?? ''));
                if ($fname !== '' && $lname !== '') {
                    $senderName = "{$fname} {$lname}";
                } elseif (!empty($sender->name)) {
                    $senderName = $sender->name;
                }
                $senderAvatar = GetMessagesQuery::resolveAvatarUrl($sender->avatar ?? $sender->pic ?? null);
            }

            if ($isSelf) {
                $senderName = 'You';
            }

            $conv = $msg->conversation;
            $convName = $conv ? ($conv->name ?? 'Conversation') : 'Conversation';
            $convType = $conv ? ($conv->type ?? 'direct') : 'direct';

            $timeFormatted = '';
            if ($msg->created_at) {
                $dt = Carbon::parse($msg->created_at);
                $timeFormatted = $dt->isToday()
                    ? $dt->format('g:i A')
                    : ($dt->isYesterday() ? 'Yesterday ' . $dt->format('g:i A') : $dt->format('M j, g:i A'));
            }

            $items[] = [
                'id'                  => (int)$msg->id,
                'conversation_id'     => (int)$msg->conversation_id,
                'conversation_name'   => $convName,
                'conversation_type'   => $convType,
                'text'                => (string)$msg->text,
                'sender'              => $senderName,
                'sender_id'           => $sender ? (int)$sender->id : null,
                'sender_avatar'       => $senderAvatar,
                'is_self'             => $isSelf,
                'time'                => $timeFormatted,
                'created_at'          => $msg->created_at ? Carbon::parse($msg->created_at)->toIso8601String() : null,
                'reply_to_id'         => $msg->reply_to_id ? (int)$msg->reply_to_id : null,
                'is_thread_broadcast' => (bool)$msg->is_thread_broadcast,
                'attachments_count'   => $msg->attachments ? $msg->attachments->count() : 0,
            ];
        }

        return [
            'users'         => $usersList,
            'conversations' => $channelsList,
            'messages'      => $items,
            'pagination'    => [
                'current_page' => $paginator->currentPage(),
                'per_page'     => $paginator->perPage(),
                'total'        => $paginator->total(),
                'has_more'     => $paginator->hasMorePages(),
            ],
        ];
    }
}

