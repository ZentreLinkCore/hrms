<?php

namespace App\Queries\Messages;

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
use Illuminate\Support\Facades\Schema;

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

        $rawQueryStr = trim((string)($params['q'] ?? $params['query'] ?? ''));
        $queryStr = $rawQueryStr;

        $channelParam = trim((string)($params['channel'] ?? $params['channel_name'] ?? $params['user'] ?? $params['colleague'] ?? ''));
        $isDirectSyntax = false;
        if ($channelParam !== '') {
            if (str_starts_with($channelParam, '@') || isset($params['user']) || isset($params['colleague'])) {
                $isDirectSyntax = true;
            }
            $channelParam = ltrim($channelParam, '#@');
        }

        $hasFile = !empty($params['has_file']) || !empty($params['has_files']) || !empty($params['attachment']);
        $isPinned = !empty($params['is_pinned']) || !empty($params['pinned']);
        $filterDays = isset($params['days']) && is_numeric($params['days']) ? (int)$params['days'] : null;
        $fromSenderId = isset($params['sender_id']) && is_numeric($params['sender_id']) ? (int)$params['sender_id'] : null;
        $fromParam = trim((string)($params['from'] ?? ''));

        // Slack search modifier extractions:
        // 1. has:file or has:attachment
        if (preg_match('/\bhas:(file|attachment|files|attachments)\b/iu', $queryStr)) {
            $hasFile = true;
            $queryStr = trim(preg_replace('/\bhas:(file|attachment|files|attachments)\b/iu', '', $queryStr));
        }

        // 2. is:pinned or has:pin
        if (preg_match('/\b(is:pinned|has:pin)\b/iu', $queryStr)) {
            $isPinned = true;
            $queryStr = trim(preg_replace('/\b(is:pinned|has:pin)\b/iu', '', $queryStr));
        }

        // 3. during:(\d+)d
        if (preg_match('/\bduring:(\d+)d\b/iu', $queryStr, $dMatches)) {
            $filterDays = (int)$dMatches[1];
            $queryStr = trim(preg_replace('/\bduring:(\d+)d\b/iu', '', $queryStr));
        }

        // 4. from:(@?[^\s]+)
        if ($fromParam === '' && !$fromSenderId && preg_match('/\bfrom:(@?[^\s]+)/iu', $queryStr, $fMatches)) {
            $fromParam = ltrim($fMatches[1], '@');
            $queryStr = trim(preg_replace('/\bfrom:(@?[^\s]+)/iu', '', $queryStr));
        }

        // 5. in:([#]?[^\s]+)
        if ($channelParam === '' && preg_match('/\bin:([#]?[^\s]+)/iu', $queryStr, $inMatches)) {
            $isDirectSyntax = false;
            $channelParam = ltrim($inMatches[1], '#');
            $queryStr = trim(preg_replace('/\bin:([#]?[^\s]+)/iu', '', $queryStr));
        }

        // 6. with:(@?[^\s]+)
        if ($channelParam === '' && preg_match('/\bwith:(@?[^\s]+)/iu', $queryStr, $withMatches)) {
            $isDirectSyntax = true;
            $channelParam = ltrim($withMatches[1], '@');
            $queryStr = trim(preg_replace('/\bwith:(@?[^\s]+)/iu', '', $queryStr));
        }

        // 7. Support channel-specific search using `#channel-name` or direct message search using `@colleague-name` syntax
        // Example: `#General leave request` or `@Maria leave request` or `@Maria-Santos leave request`
        if ($channelParam === '' && preg_match('/^([#@])([^\s]+)\s*(.*)$/u', $queryStr, $matches)) {
            $isDirectSyntax = ($matches[1] === '@');
            $channelParam = $matches[2];
            $queryStr = trim($matches[3]);
        }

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
                ->where(function ($stQuery) {
                    if (Schema::hasColumn('conversations', 'status')) {
                        $stQuery->where('conversations.status', '!=', 0);
                    }
                })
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
            if ($targetChannel->is_system || strtolower((string)$targetChannel->name) === 'general') {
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

            $userQuery = AccountDetailVW::where('status', 1)
                ->where(function ($q) use ($words, $queryStr) {
                    $q->where('fullname', 'like', "%{$queryStr}%")
                      ->orWhere('fname', 'like', "%{$queryStr}%")
                      ->orWhere('lname', 'like', "%{$queryStr}%")
                      ->orWhere('nickname', 'like', "%{$queryStr}%")
                      ->orWhere('position', 'like', "%{$queryStr}%")
                      ->orWhere('unit', 'like', "%{$queryStr}%")
                      ->orWhereRaw("TRIM(CONCAT(COALESCE(fname, ''), ' ', COALESCE(lname, ''))) LIKE ?", ["%{$queryStr}%"])
                      ->orWhereRaw("TRIM(CONCAT(COALESCE(lname, ''), ' ', COALESCE(fname, ''))) LIKE ?", ["%{$queryStr}%"]);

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
                    if (Schema::hasColumn('conversations', 'is_private')) {
                        $prvQuery->where('is_private', false)
                                 ->orWhereNull('is_private');
                    }
                })
                ->where(function ($stQuery) {
                    if (Schema::hasColumn('conversations', 'status')) {
                        $stQuery->where('conversations.status', '!=', 0);
                    }
                })
                ->where(function ($q) use ($words, $queryStr) {
                    $q->where('name', 'like', "%{$queryStr}%")
                      ->orWhere('description', 'like', "%{$queryStr}%");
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
                        if (Schema::hasColumn('conversations', 'is_system')) {
                            $sq->where('is_system', true);
                        }
                        $sq->orWhere('name', 'General');
                    }
                    $sq->orWhere('type', 'announcement');
                })
                ->where(function ($stQuery) {
                    if (Schema::hasColumn('conversations', 'status')) {
                        $stQuery->where('status', '!=', 0);
                    }
                })
                ->pluck('id')
                ->toArray();

                $allowedConvIds = array_values(array_unique(array_merge($allowedConvIds, $systemConvIds)));

                if (!$isActive) {
                    // A member row from before the account was deactivated must not reopen General.
                    $systemOnlyIds = Conversation::where(function ($sq) {
                        if (Schema::hasColumn('conversations', 'is_system')) {
                            $sq->where('is_system', true);
                        }
                        $sq->orWhere('name', 'General');
                    })->pluck('id')->map(fn ($id) => (int) $id)->all();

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
            ->where(function ($delQuery) {
                if (Schema::hasColumn('messages', 'is_deleted')) {
                    $delQuery->where('is_deleted', false);
                }
                $delQuery->where('text', '!=', 'This message was deleted.')
                    ->where('text', '!=', 'You deleted this message');
            });

        if ($fromSenderId && $fromSenderId > 0) {
            $queryBuilder->where('sender_id', $fromSenderId);
        }

        if ($hasFile) {
            $queryBuilder->whereHas('attachments');
        }

        if ($isPinned && Schema::hasColumn('messages', 'is_pinned')) {
            $queryBuilder->where('is_pinned', true);
        }

        if ($filterDays && $filterDays > 0) {
            $queryBuilder->where('created_at', '>=', now()->subDays($filterDays));
        }

        if ($queryStr !== '') {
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

            if ($conv && ($convType === 'direct' || $convType === 'dm')) {
                if ($isSelf) {
                    $otherAccount = DB::table('conversation_members as cm')
                        ->join('accounts as a', 'cm.account_id', '=', 'a.id')
                        ->where('cm.conversation_id', $conv->id)
                        ->where('cm.account_id', '!=', $currentUserId)
                        ->select('a.fname', 'a.lname')
                        ->first();
                    if ($otherAccount) {
                        $convName = trim("{$otherAccount->fname} {$otherAccount->lname}");
                    }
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

