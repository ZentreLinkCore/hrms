<?php

namespace App\Queries\Messages;

use App\Actions\Messages\ParseSearchSyntaxAction;
use App\Queries\Query;
use App\Models\Conversation;
use App\Models\Message;
use App\Models\Account;
use App\Models\AccountDetailVW;
use App\Queries\Messages\GetMessagesQuery;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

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

        $parsed = ParseSearchSyntaxAction::execute($params);
        $queryStr = $parsed['query'];
        $channelParam = $parsed['channel'];
        $isDirectSyntax = $parsed['is_direct'];
        $hasFile = $parsed['has_file'];
        $isPinned = $parsed['is_pinned'];
        $filterDays = $parsed['days'];
        $fromSenderId = $parsed['from_sender_id'];
        $fromParam = $parsed['from'];

        if ($fromParam !== '' && !$fromSenderId) {
            $fromClean = str_replace(['-', '_'], ' ', $fromParam);
            $fromAccount = Account::where(function ($q) use ($fromParam, $fromClean) {
                $q->whereRaw('LOWER(fname) = ?', [strtolower($fromParam)])
                  ->orWhereRaw('LOWER(lname) = ?', [strtolower($fromParam)])
                  ->orWhereRaw("LOWER(CONCAT(fname, ' ', lname)) = ?", [strtolower($fromClean)])
                  ->orWhereRaw("LOWER(CONCAT(lname, ' ', fname)) = ?", [strtolower($fromClean)])
                  ->orWhereRaw("LOWER(REPLACE(CONCAT(fname, ' ', lname), ' ', '')) = ?", [strtolower($fromParam)]);
            })->where('status', 1)->first();

            if ($fromAccount) {
                $fromSenderId = (int)$fromAccount->id;
            } else {
                $fromSenderId = -1; // non-existent sender
            }
        }

        $limit = isset($params['limit']) && is_numeric($params['limit']) ? max(1, min(100, (int)$params['limit'])) : 20;
        $page  = isset($params['page']) && is_numeric($params['page']) ? max(1, (int)$params['page']) : 1;
        $conversationId = isset($params['conversation_id']) && is_numeric($params['conversation_id']) ? (int)$params['conversation_id'] : null;

        $targetChannel = null;
        $channelResolved = false;

        if ($channelParam !== '') {
            $channelResolved = true;
            $cleanParam = str_replace(['-', '_'], ' ', $channelParam);

            if ($isDirectSyntax) {
                // Direct message syntax `@colleague`: resolve to direct conversation with this colleague
                $targetAccount = Account::where(function ($q) use ($channelParam, $cleanParam) {
                    $q->whereRaw('LOWER(fname) = ?', [strtolower($channelParam)])
                      ->orWhereRaw('LOWER(lname) = ?', [strtolower($channelParam)])
                      ->orWhereRaw("LOWER(CONCAT(fname, ' ', lname)) = ?", [strtolower($cleanParam)])
                      ->orWhereRaw("LOWER(CONCAT(lname, ' ', fname)) = ?", [strtolower($cleanParam)])
                      ->orWhereRaw("LOWER(CONCAT(fname, '-', lname)) = ?", [strtolower($channelParam)])
                      ->orWhereRaw("LOWER(REPLACE(CONCAT(fname, ' ', lname), ' ', '')) = ?", [strtolower($channelParam)]);
                })->where('status', 1)->first();

                if ($targetAccount) {
                    $targetChannel = Conversation::whereIn('type', ['direct', 'dm'])
                        ->whereHas('members', fn($q) => $q->where('account_id', $user->id))
                        ->whereHas('members', fn($q) => $q->where('account_id', $targetAccount->id))
                        ->first();
                    $conversationId = $targetChannel ? (int)$targetChannel->id : -1;
                } else {
                    $conversationId = -1;
                }
            } else {
                $targetChannel = Conversation::where(function ($q) use ($channelParam, $cleanParam) {
                    $q->whereRaw('LOWER(name) = ?', [strtolower($channelParam)])
                      ->orWhereRaw('LOWER(name) = ?', [strtolower($cleanParam)])
                      ->orWhereRaw("LOWER(REPLACE(name, ' ', '-')) = ?", [strtolower($channelParam)])
                      ->orWhereRaw("LOWER(REPLACE(name, ' ', '')) = ?", [strtolower($channelParam)]);
                })
                ->where('conversations.status', '!=', 0)
                ->first();

                if ($targetChannel) {
                    $conversationId = (int)$targetChannel->id;
                } else {
                    // Fallback: check if the typed name without @ matches a colleague
                    $targetAccount = Account::where(function ($q) use ($channelParam, $cleanParam) {
                        $q->whereRaw('LOWER(fname) = ?', [strtolower($channelParam)])
                          ->orWhereRaw('LOWER(lname) = ?', [strtolower($channelParam)])
                          ->orWhereRaw("LOWER(CONCAT(fname, ' ', lname)) = ?", [strtolower($cleanParam)])
                          ->orWhereRaw("LOWER(CONCAT(lname, ' ', fname)) = ?", [strtolower($cleanParam)]);
                    })->where('status', 1)->first();

                    if ($targetAccount) {
                        $targetChannel = Conversation::whereIn('type', ['direct', 'dm'])
                            ->whereHas('members', fn($q) => $q->where('account_id', $user->id))
                            ->whereHas('members', fn($q) => $q->where('account_id', $targetAccount->id))
                            ->first();
                        $conversationId = $targetChannel ? (int)$targetChannel->id : -1;
                    } else {
                        $conversationId = -1; // channel/user requested but does not exist
                    }
                }
            }
        } elseif ($conversationId) {
            $targetChannel = Conversation::find($conversationId);
        }

        $resolvedChannelInfo = null;
        if ($targetChannel && $conversationId > 0) {
            // Check visibility/authorization for the target channel or direct conversation
            $isAuthorized = false;
            if ($targetChannel->is_system) {
                $isAuthorized = (int)$user->status === 1;
            } elseif ($targetChannel->type === 'announcement' || (!$targetChannel->is_private && $targetChannel->type === 'channel')) {
                $isAuthorized = true;
            } else {
                $isAuthorized = DB::table('conversation_members')
                    ->where('conversation_id', $targetChannel->id)
                    ->where('account_id', $user->id)
                    ->exists();
            }

            // The same visibility rule as reading the conversation (manager-only channels included).
            $isAuthorized = $isAuthorized && Conversation::isVisibleTo($targetChannel->id, $user);

            if ($isAuthorized) {
                if ($targetChannel->type === 'direct' || $targetChannel->type === 'dm') {
                    $otherMember = DB::table('conversation_members as cm')
                        ->join('accounts as a', 'cm.account_id', '=', 'a.id')
                        ->where('cm.conversation_id', $targetChannel->id)
                        ->where('cm.account_id', '!=', $user->id)
                        ->select('a.id', 'a.fname', 'a.lname', 'a.pic')
                        ->first();

                    $resolvedChannelInfo = [
                        'id'          => (int)$targetChannel->id,
                        'name'        => $otherMember ? trim("{$otherMember->fname} {$otherMember->lname}") : (string)$targetChannel->name,
                        'type'        => 'direct',
                        'is_private'  => true,
                        'avatar'      => $otherMember && $otherMember->pic ? asset('assets/images/profile/' . $otherMember->pic) : null,
                        'description' => 'Direct message chat',
                    ];
                } else {
                    $resolvedChannelInfo = [
                        'id'          => (int)$targetChannel->id,
                        'name'        => (string)$targetChannel->name,
                        'type'        => (string)$targetChannel->type,
                        'is_private'  => (bool)$targetChannel->is_private,
                        'avatar'      => null,
                        'description' => (string)($targetChannel->description ?? ''),
                    ];
                }
            } else {
                $conversationId = -1; // User is not authorized to access this channel
            }
        }

        // If no query string AND no filter was specified, return empty
        $hasAnyFilter = $channelResolved || $conversationId || ($fromSenderId && $fromSenderId !== -1) || $hasFile || $isPinned || $filterDays;

        if ($queryStr === '' && !$hasAnyFilter) {
            return [
                'channel'       => null,
                'users'         => [],
                'conversations' => [],
                'messages'      => [],
                'pagination'    => [
                    'current_page' => 1,
                    'per_page'     => $limit,
                    'total'        => 0,
                    'has_more'     => false,
                ],
            ];
        }

        // If a filter was specified but target not found or unauthorized:
        if ($conversationId === -1 || $fromSenderId === -1) {
            return [
                'channel'       => null,
                'users'         => [],
                'conversations' => [],
                'messages'      => [],
                'pagination'    => [
                    'current_page' => 1,
                    'per_page'     => $limit,
                    'total'        => 0,
                    'has_more'     => false,
                ],
            ];
        }

        $words = array_values(array_filter(explode(' ', $queryStr), fn($w) => trim($w) !== ''));

        // The typed text is matched literally: `\`, `%` and `_` are escaped so they are not LIKE wildcards.
        $likeQuery = addcslashes($queryStr, '\\%_');
        $likeWords = array_map(fn ($w) => addcslashes($w, '\\%_'), $words);

        // ── 1. SEARCH USERS / COLLEAGUES (Name, Position, Department/Unit) ───────
        $usersList = [];
        if (!$conversationId && !$fromSenderId && !$hasFile && !$isPinned && !$filterDays && $page === 1 && $queryStr !== '') {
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

            // Only the columns the result reads: the view also carries salary, tax and bank numbers.
            $userQuery = AccountDetailVW::select('id', 'fname', 'lname', 'nickname', 'fullname', 'position', 'unit', 'profile', 'pos_id', 'unit_id')
                ->where('status', 1)
                ->where(function ($q) use ($likeWords, $likeQuery) {
                    $q->where('fullname', 'like', "%{$likeQuery}%")
                      ->orWhere('fname', 'like', "%{$likeQuery}%")
                      ->orWhere('lname', 'like', "%{$likeQuery}%")
                      ->orWhere('nickname', 'like', "%{$likeQuery}%")
                      ->orWhere('position', 'like', "%{$likeQuery}%")
                      ->orWhere('unit', 'like', "%{$likeQuery}%")
                      ->orWhereRaw("TRIM(CONCAT(COALESCE(fname, ''), ' ', COALESCE(lname, ''))) LIKE ?", ["%{$likeQuery}%"])
                      ->orWhereRaw("TRIM(CONCAT(COALESCE(lname, ''), ' ', COALESCE(fname, ''))) LIKE ?", ["%{$likeQuery}%"]);

                    if (count($likeWords) > 1) {
                        $q->orWhere(function ($multi) use ($likeWords) {
                            foreach ($likeWords as $w) {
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

            $matchingUsers = $userQuery->limit(30)->get();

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
        if (!$conversationId && !$fromSenderId && !$hasFile && !$isPinned && !$filterDays && $page === 1 && $queryStr !== '') {
            $myMemberConvIds = [];
            try {
                $myMemberConvIds = DB::table('conversation_members')
                    ->where('account_id', $user->id)
                    ->pluck('conversation_id')
                    ->map(fn($id) => (int)$id)
                    ->toArray();
            } catch (\Throwable $e) {}

            $matchingChannels = Conversation::visibleTo($user)->whereIn('type', ['channel', 'announcement', 'group'])
                ->where(function ($prvQuery) {
                    $prvQuery->where('is_private', false)
                             ->orWhereNull('is_private');
                })
                ->where('conversations.status', '!=', 0)
                ->where(function ($q) use ($likeQuery) {
                    $q->where('name', 'like', "%{$likeQuery}%")
                      ->orWhere('description', 'like', "%{$likeQuery}%");
                })
                ->limit(15)
                ->get();

            foreach ($matchingChannels as $ch) {
                $isMember = in_array((int)$ch->id, $myMemberConvIds, true);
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

        // If searching specifically in direct list mode (colleagues directory search only, no channel or message clutter)
        if (($params['mode'] ?? '') === 'direct' && !$conversationId) {
            return [
                'channel'       => null,
                'users'         => $usersList,
                'conversations' => [],
                'messages'      => [],
                'pagination'    => [
                    'current_page' => 1,
                    'per_page'     => $limit,
                    'total'        => count($usersList),
                    'has_more'     => false,
                ],
            ];
        }

        // ── 3. SEARCH MESSAGE CONTENTS ───
        if ($conversationId) {
            $allowedConvIds = [$conversationId];
        } else {
            $isDirectOnly = (($params['mode'] ?? '') === 'direct' || ($params['type'] ?? '') === 'direct');
            if ($isDirectOnly) {
                $allowedConvIds = DB::table('conversation_members as cm')
                    ->join('conversations as c', 'cm.conversation_id', '=', 'c.id')
                    ->where('cm.account_id', $user->id)
                    ->whereIn('c.type', ['direct', 'dm'])
                    ->pluck('c.id')
                    ->toArray();
                $channelsList = [];
            } else {
                // Only search messages from conversations/channels where the user is an actual joined member, plus system channels
                $allowedConvIds = DB::table('conversation_members')
                    ->where('account_id', $user->id)
                    ->pluck('conversation_id')
                    ->toArray();

                // System channels (General) are searchable only by an active account; announcements
                // stay searchable by everyone.
                $isActive = (int) $user->status === 1;

                $systemConvIds = Conversation::where(function ($sq) use ($isActive) {
                    if ($isActive) {
                        $sq->where('is_system', true);
                    }
                    $sq->orWhere('type', 'announcement');
                })
                ->where('status', '!=', 0)
                ->pluck('id')
                ->toArray();

                $allowedConvIds = array_values(array_unique(array_merge($allowedConvIds, $systemConvIds)));

                if (!$isActive) {
                    // A member row from before the account was deactivated must not reopen a system channel.
                    $systemOnlyIds = Conversation::where('is_system', true)
                        ->pluck('id')->map(fn ($id) => (int) $id)->all();

                    $allowedConvIds = array_values(array_diff(array_map('intval', $allowedConvIds), $systemOnlyIds));
                }
            }

            // Only conversations the caller may see at all (manager-only channels, private channels
            // the caller left, ...), whatever a membership row or a system flag says.
            $allowedConvIds = Conversation::visibleTo($user)
                ->whereIn('conversations.id', $allowedConvIds)
                ->pluck('conversations.id')
                ->map(fn ($id) => (int) $id)
                ->all();

            if (empty($allowedConvIds)) {
                return [
                    'channel'       => $resolvedChannelInfo,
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
            ->visible();

        if ($fromSenderId && $fromSenderId > 0) {
            $queryBuilder->where('sender_id', $fromSenderId);
        }

        if ($hasFile) {
            $queryBuilder->whereHas('attachments');
        }

        if ($isPinned) {
            $queryBuilder->where('is_pinned', true);
        }

        if ($filterDays && $filterDays > 0) {
            $queryBuilder->where('created_at', '>=', now()->subDays($filterDays));
        }

        if ($queryStr !== '') {
            if (count($likeWords) > 1) {
                $queryBuilder->where(function ($sub) use ($likeWords, $likeQuery) {
                    $sub->where('text', 'like', "%{$likeQuery}%")
                        ->orWhere(function ($allWordsQuery) use ($likeWords) {
                            foreach ($likeWords as $word) {
                                $allWordsQuery->where('text', 'like', "%{$word}%");
                            }
                        });
                });
            } else {
                $queryBuilder->where('text', 'like', "%{$likeQuery}%");
            }
        }

        $paginator = $queryBuilder->with(['sender', 'conversation', 'attachments'])
            ->orderBy('id', 'desc')
            ->paginate($limit, ['*'], 'page', $page);

        $items = [];
        $currentUserId = (int)$user->id;

        // The partner of every direct message the caller wrote a hit in, named with one query for the page.
        $ownDmIds = collect($paginator->items())
            ->filter(fn ($m) => (int)$m->sender_id === $currentUserId
                && $m->conversation && in_array($m->conversation->type, ['direct', 'dm']))
            ->pluck('conversation_id')->unique()->values()->all();
        $partnerNames = [];
        if (!empty($ownDmIds)) {
            $partners = DB::table('conversation_members as cm')
                ->join('accounts as a', 'cm.account_id', '=', 'a.id')
                ->whereIn('cm.conversation_id', $ownDmIds)
                ->where('cm.account_id', '!=', $currentUserId)
                ->orderBy('cm.id')
                ->select('cm.conversation_id', 'a.fname', 'a.lname')
                ->get();
            foreach ($partners as $partner) {
                $partnerNames[(int)$partner->conversation_id] ??= trim("{$partner->fname} {$partner->lname}");
            }
        }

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

            if ($conv && ($convType === 'direct' || $convType === 'dm')) {
                if ($isSelf) {
                    $convName = $partnerNames[(int)$conv->id] ?? $convName;
                } else {
                    $convName = $senderName;
                }
            }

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
                'is_pinned'           => (bool)$msg->is_pinned,
            ];
        }

        return [
            'channel'       => $resolvedChannelInfo,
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

