<?php

namespace App\Actions\Messages;

use App\Actions\Action;
use App\Models\AccountDetailVW;
use App\Models\Conversation;
use App\Models\CustomMention;
use Illuminate\Support\Facades\DB;

class ResolveMentionsAction extends Action
{
    /**
     * Resolve target audience (user IDs) for each mention in a message.
     *
     * @param array $params [
     *   'mentions' => array (optional explicit structured mentions from composer),
     *   'text' => string (optional text to parse mentions if explicit ones not passed),
     *   'conversation_id' => int|Conversation,
     *   'current_user_id' => int (optional),
     * ]
     * @return array Resolved mentions with authoritative `user_ids`
     */
    public static function execute($params = [])
    {
        $conversationId = $params['conversation_id'] ?? null;
        if ($conversationId instanceof Conversation) {
            $conversation = $conversationId;
            $conversationId = $conversation->id;
        } else {
            $conversation = $conversationId ? Conversation::with('members')->find($conversationId) : null;
        }

        $rawMentions = $params['mentions'] ?? [];
        $text = $params['text'] ?? '';

        // If client sent a JSON string for mentions, decode it
        if (is_string($rawMentions)) {
            $decoded = json_decode($rawMentions, true);
            if (is_array($decoded)) {
                $rawMentions = $decoded;
            } else {
                $rawMentions = [];
            }
        }

        // Parse mentions and deep links from text
        $textMentions = !empty($text) ? self::parseMentionsFromText($text, $conversation) : [];
        if (empty($rawMentions)) {
            $rawMentions = $textMentions;
        } elseif (!empty($textMentions)) {
            foreach ($textMentions as $tm) {
                $exists = false;
                foreach ($rawMentions as $rm) {
                    $rmType = $rm['type'] ?? '';
                    $rmTarget = $rm['target_id'] ?? $rm['message_id'] ?? $rm['channel_id'] ?? null;
                    $tmTarget = $tm['target_id'] ?? $tm['message_id'] ?? $tm['channel_id'] ?? null;
                    if ($rmType === $tm['type'] && (!empty($rmTarget) && (string)$rmTarget === (string)$tmTarget)) {
                        $exists = true;
                        break;
                    }
                    if ($rmType === 'channel_link' && $tm['type'] === 'channel_link') {
                        $rmDisp = strtolower(ltrim($rm['display_name'] ?? '', '#'));
                        $tmDisp = strtolower(ltrim($tm['display_name'] ?? '', '#'));
                        if ($rmDisp && $rmDisp === $tmDisp) {
                            $exists = true;
                            break;
                        }
                    }
                }
                if (!$exists) {
                    $rawMentions[] = $tm;
                }
            }
        }

        if (empty($rawMentions)) {
            return [];
        }

        $memberIds = $conversation && $conversation->members
            ? $conversation->members->pluck('id')->map(fn($id) => (int)$id)->all()
            : [];

        $isRestrictedContext = $conversation && in_array($conversation->type, ['group', 'direct']) && !empty($memberIds);

        $resolved = [];

        foreach ($rawMentions as $item) {
            $type = strtolower($item['type'] ?? 'user');
            $displayName = trim($item['display_name'] ?? $item['name'] ?? '');
            $targetId = $item['target_id'] ?? $item['targetId'] ?? $item['id'] ?? null;
            $userIds = [];

            switch ($type) {
                case 'user':
                case 'employee':
                case 'people':
                    $type = 'user';
                    if (!empty($targetId) && is_numeric($targetId)) {
                        $userIds = [(int)$targetId];
                    } elseif (!empty($displayName)) {
                        $cleanName = ltrim($displayName, '@');
                        $found = AccountDetailVW::where('status', '!=', 0)
                            ->where(function ($q) use ($cleanName) {
                                $q->where('fullname', 'LIKE', "%{$cleanName}%")
                                  ->orWhere('nickname', $cleanName)
                                  ->orWhere(DB::raw("TRIM(CONCAT(COALESCE(fname, ''), ' ', COALESCE(lname, '')))"), 'LIKE', "%{$cleanName}%");
                            })
                            ->first();
                        if ($found) {
                            $targetId = $found->id;
                            $displayName = trim($found->fname . ' ' . $found->lname) ?: $found->fullname;
                            $userIds = [(int)$found->id];
                        }
                    }
                    break;

                case 'position':
                    if (empty($targetId) && !empty($displayName)) {
                        $cleanName = ltrim($displayName, '@');
                        $pos = DB::table('positions')->where('status', '!=', 0)->where('name', $cleanName)->first();
                        if ($pos) {
                            $targetId = $pos->id;
                        }
                    }
                    if (!empty($targetId)) {
                        $candidates = AccountDetailVW::where('pos_id', $targetId)
                            ->where('status', '!=', 0)
                            ->pluck('id')
                            ->map(fn($id) => (int)$id)
                            ->all();
                        $userIds = $isRestrictedContext
                            ? array_values(array_intersect($candidates, $memberIds))
                            : $candidates;
                    }
                    break;

                case 'department':
                case 'unit':
                    $type = 'department';
                    if (empty($targetId) && !empty($displayName)) {
                        $cleanName = ltrim($displayName, '@');
                        $unit = DB::table('units')->where('status', '!=', 0)->where('name', $cleanName)->first();
                        if ($unit) {
                            $targetId = $unit->id;
                        }
                    }
                    if (!empty($targetId)) {
                        $candidates = AccountDetailVW::where('unit_id', $targetId)
                            ->where('status', '!=', 0)
                            ->pluck('id')
                            ->map(fn($id) => (int)$id)
                            ->all();
                        $userIds = $isRestrictedContext
                            ? array_values(array_intersect($candidates, $memberIds))
                            : $candidates;
                    }
                    break;

                case 'all':
                case 'channel':
                    $type = 'all';
                    $targetId = 'all';
                    $displayName = 'all';
                    // The audience is every reader, never a list of accounts (see formatForViewer).
                    $userIds = [];
                    break;

                case 'here':
                    $type = 'here';
                    $targetId = 'here';
                    $displayName = 'here';
                    $userIds = [];
                    break;

                case 'custom':
                    if (empty($targetId) && !empty($displayName)) {
                        $cleanName = ltrim($displayName, '@');
                        $cm = CustomMention::where('status', 1)
                            ->where(function ($q) use ($cleanName, $conversationId) {
                                $q->where('name', $cleanName)
                                  ->orWhere('display_name', $cleanName);
                            })
                            ->where(function ($q) use ($conversationId) {
                                $q->whereNull('conversation_id');
                                if ($conversationId) {
                                    $q->orWhere('conversation_id', $conversationId);
                                }
                            })
                            ->first();
                        if ($cm) {
                            $targetId = $cm->id;
                            $displayName = $cm->name;
                            $userIds = array_map('intval', $cm->user_ids ?? []);
                        }
                    } elseif (!empty($targetId)) {
                        $cm = CustomMention::find($targetId);
                        if ($cm) {
                            $displayName = $cm->name;
                            $userIds = array_map('intval', $cm->user_ids ?? []);
                        }
                    }
                    if ($isRestrictedContext && !empty($userIds)) {
                        $userIds = array_values(array_intersect($userIds, $memberIds));
                    }
                    break;

                case 'channel_link':
                    $type = 'channel_link';
                    $targetId = $item['target_id'] ?? $item['channel_id'] ?? $item['id'] ?? null;
                    if (!empty($targetId)) {
                        $ch = Conversation::find($targetId);
                        if ($ch) {
                            $displayName = $ch->name;
                        }
                    } elseif (!empty($displayName)) {
                        $cleanName = ltrim($displayName, '#');
                        $ch = Conversation::whereIn('type', ['channel', 'announcement'])
                            ->where('name', $cleanName)
                            ->first();
                        if ($ch) {
                            $targetId = $ch->id;
                            $displayName = $ch->name;
                        }
                    }
                    $cleanDisplay = ltrim($displayName, '#');
                    $resolved[] = [
                        'type'         => 'channel_link',
                        'display_name' => $cleanDisplay,
                        'mention_text' => '#' . $cleanDisplay,
                        'target_id'    => $targetId,
                        'channel_id'   => $targetId,
                        'user_ids'     => [],
                    ];
                    continue 2;

                case 'message_link':
                    $type = 'message_link';
                    $messageId = $item['message_id'] ?? $item['target_id'] ?? null;
                    $convId = $item['conversation_id'] ?? $item['channel_id'] ?? null;
                    $authorName = $item['author_name'] ?? $item['sender_name'] ?? null;
                    $channelName = $item['channel_name'] ?? null;
                    $messageText = $item['message_text'] ?? $item['text'] ?? null;
                    $authorAvatar = $item['author_avatar'] ?? null;
                    $createdAt = $item['created_at'] ?? null;

                    if ($messageId) {
                        $msg = DB::table('messages')->where('id', $messageId)->first();
                        if ($msg) {
                            $convId = $msg->conversation_id;
                            $messageText = $msg->text ?? '';
                            $createdAt = $msg->created_at;
                            if ($msg->sender_id) {
                                $author = AccountDetailVW::where('id', $msg->sender_id)->first();
                                if ($author) {
                                    $authorName = trim(($author->fname ?? '') . ' ' . ($author->lname ?? '')) ?: ($author->fullname ?? 'User');
                                    $authorAvatar = \App\Queries\Messages\GetMessagesQuery::resolveAvatarUrl($author->pic ?? null);
                                }
                            }
                            if ($convId) {
                                $conv = Conversation::find($convId);
                                if ($conv) {
                                    $channelName = $conv->name;
                                }
                            }
                        }
                    }

                    $isDirect = false;
                    $isPrivate = false;
                    $convType = $item['conversation_type'] ?? null;
                    if ($convId) {
                        $conv = Conversation::find($convId);
                        if ($conv) {
                            $convType = $conv->type;
                            $isPrivate = (bool)($conv->is_private ?? false);
                            $channelName = $conv->name;
                        }
                    }
                    $cleanAuthor = preg_replace('/^[💬🔍\s]+/u', '', $authorName ?? '') ?: ($authorName ?? 'Message');
                    $cleanChannel = ltrim($channelName ?? '', '#');
                    if (
                        $convType === 'direct' ||
                        !empty($item['is_direct']) ||
                        empty($cleanChannel) ||
                        strtolower($cleanChannel) === strtolower($cleanAuthor) ||
                        strtolower($cleanChannel) === 'direct' ||
                        strtolower($cleanChannel) === 'direct message' ||
                        strtolower($cleanChannel) === 'channel'
                    ) {
                        $isDirect = true;
                        $convType = 'direct';
                        $isPrivate = false;
                        $cleanChannel = '';
                    }

                    if ($isDirect) {
                        $mentionText = $cleanAuthor ?: 'Message';
                    } else {
                        $prefix = $isPrivate ? 'in 🔒' : 'in #';
                        $mentionText = ($cleanAuthor ?: 'Message') . ' ' . $prefix . ($cleanChannel ?: 'channel');
                    }

                    $resolved[] = [
                        'type'              => 'message_link',
                        'display_name'      => $mentionText,
                        'mention_text'      => $mentionText,
                        'target_id'         => $messageId,
                        'message_id'        => $messageId,
                        'conversation_id'   => $convId,
                        'conversation_type' => $convType,
                        'is_direct'         => $isDirect,
                        'is_private'        => $isPrivate,
                        'author_name'       => $authorName,
                        'author_avatar'     => $authorAvatar,
                        'channel_name'      => $isDirect ? '' : $cleanChannel,
                        'message_text'      => $messageText,
                        'created_at'        => $createdAt,
                        'user_ids'          => [],
                    ];
                    continue 2;
            }

            $cleanDisplay = ltrim($displayName, '@');
            $resolved[] = [
                'type'         => $type,
                'display_name' => $cleanDisplay,
                'mention_text' => '@' . $cleanDisplay,
                'target_id'    => $targetId,
                'user_ids'     => array_values(array_unique(array_map('intval', $userIds))),
            ];
        }

        return $resolved;
    }

    /**
     * Helper to format resolved mentions for a specific viewing user.
     * Appends authoritative `is_targeted: true/false`.
     */
    public static function formatForViewer(array $mentions, int $viewerUserId): array
    {
        return array_map(function ($m) use ($viewerUserId) {
            $type = $m['type'] ?? 'user';
            if ($type === 'channel_link') {
                $targetId = $m['target_id'] ?? $m['channel_id'] ?? null;
                $displayName = $m['display_name'] ?? '';
                if ($targetId) {
                    $ch = Conversation::find($targetId);
                    if ($ch && !empty($ch->name)) {
                        $displayName = $ch->name;
                    }
                }
                $cleanDisplay = ltrim($displayName, '#');
                return [
                    'type'         => 'channel_link',
                    'display_name' => $cleanDisplay,
                    'mention_text' => '#' . $cleanDisplay,
                    'target_id'    => $targetId,
                    'channel_id'   => $targetId,
                    'user_ids'     => [],
                    'is_targeted'  => false,
                ];
            }

            if ($type === 'message_link') {
                $targetId = $m['target_id'] ?? $m['message_id'] ?? null;
                $authorName = $m['author_name'] ?? null;
                $channelName = $m['channel_name'] ?? null;
                $messageText = $m['message_text'] ?? null;
                $authorAvatar = $m['author_avatar'] ?? null;
                $createdAt = $m['created_at'] ?? null;
                $conversationId = $m['conversation_id'] ?? null;

                if ($targetId) {
                    $msg = DB::table('messages')->where('id', $targetId)->first();
                    if ($msg) {
                        $conversationId = $msg->conversation_id;
                        $messageText = $msg->text ?? '';
                        $createdAt = $msg->created_at;
                        if ($msg->sender_id) {
                            $author = AccountDetailVW::where('id', $msg->sender_id)->first();
                            if ($author) {
                                $authorName = trim(($author->fname ?? '') . ' ' . ($author->lname ?? '')) ?: ($author->fullname ?? 'User');
                                $authorAvatar = \App\Queries\Messages\GetMessagesQuery::resolveAvatarUrl($author->pic ?? null);
                            }
                        }
                        if ($conversationId) {
                            $conv = Conversation::find($conversationId);
                            if ($conv) {
                                $channelName = $conv->name;
                            }
                        }
                    }
                }

                $isDirect = false;
                $isPrivate = false;
                $convType = $m['conversation_type'] ?? null;
                if ($conversationId) {
                    $conv = Conversation::find($conversationId);
                    if ($conv) {
                        $convType = $conv->type;
                        $isPrivate = (bool)($conv->is_private ?? false);
                        $channelName = $conv->name;
                    }
                }
                $cleanAuthor = preg_replace('/^[💬🔍\s]+/u', '', $authorName ?? '') ?: ($authorName ?? 'Message');
                $cleanChannel = ltrim($channelName ?? '', '#');
                if (
                    $convType === 'direct' ||
                    !empty($m['is_direct']) ||
                    empty($cleanChannel) ||
                    strtolower($cleanChannel) === strtolower($cleanAuthor) ||
                    strtolower($cleanChannel) === 'direct' ||
                    strtolower($cleanChannel) === 'direct message' ||
                    strtolower($cleanChannel) === 'channel'
                ) {
                    $isDirect = true;
                    $convType = 'direct';
                    $isPrivate = false;
                    $cleanChannel = '';
                }

                if ($isDirect) {
                    $mentionText = $cleanAuthor ?: 'Message';
                } else {
                    $prefix = $isPrivate ? 'in 🔒' : 'in #';
                    $mentionText = ($cleanAuthor ?: 'Message') . ' ' . $prefix . ($cleanChannel ?: 'channel');
                }

                return [
                    'type'              => 'message_link',
                    'display_name'      => $mentionText,
                    'mention_text'      => $mentionText,
                    'target_id'         => $targetId,
                    'message_id'        => $targetId,
                    'conversation_id'   => $conversationId,
                    'conversation_type' => $convType,
                    'is_direct'         => $isDirect,
                    'is_private'        => $isPrivate,
                    'author_name'       => $authorName,
                    'author_avatar'     => $authorAvatar,
                    'channel_name'      => $isDirect ? '' : $cleanChannel,
                    'message_text'      => $messageText,
                    'created_at'        => $createdAt,
                    'user_ids'          => [],
                    'is_targeted'       => false,
                ];
            }

            $userIds = array_map('intval', $m['user_ids'] ?? []);
            $isTargeted = false;

            // @all / @here / @channel address every reader of the conversation, so they are never
            // narrowed to a member list: a reader with no conversation_members row (General creates
            // one only on first read) is still addressed, including on messages stored with a list.
            $isBroadcast =
                in_array($type, ['all', 'channel', 'here'], true) ||
                in_array($m['target_id'] ?? '', ['all', 'here', 'channel'], true) ||
                in_array(trim($m['mention_text'] ?? ''), ['@all', '@here', '@channel'], true);

            if ($isBroadcast) {
                $userIds = [];
                $isTargeted = true;
            } elseif (!empty($userIds)) {
                $isTargeted = in_array((int)$viewerUserId, $userIds, true);
            } elseif ($type === 'user' && !empty($m['target_id'])) {
                $isTargeted = (int)$m['target_id'] === (int)$viewerUserId;
            } elseif ($type === 'special') {
                $isTargeted = true;
            }

            return [
                'type'         => $type,
                'display_name' => $m['display_name'] ?? '',
                'mention_text' => $m['mention_text'] ?? ('@' . ($m['display_name'] ?? '')),
                'target_id'    => $m['target_id'] ?? null,
                'channel_id'   => $m['channel_id'] ?? null,
                'user_ids'     => $userIds,
                'is_targeted'  => $isTargeted,
            ];
        }, $mentions);
    }

    /**
     * Fallback parser to discover @mentions, channel links, and message links in plain text when structured tokens aren't sent.
     */
    protected static function parseMentionsFromText(string $text, ?Conversation $conversation): array
    {
        $mentions = [];

        // 1. Check message deep links (e.g. hrms://channel/123/message/456, app://..., web URL)
        $msgDeepPattern = '/(?:hrms|testing_application|app):\/\/(?:channel|conversation)\/(\d+)\/message\/(\d+)|(?:hrms|testing_application|app):\/\/message\/(\d+)|https?:\/\/[^\s]+[\?&](?:id|conversation_id)=(\d+)[^\s]*[\?&]message_id=(\d+)|https?:\/\/[^\s]+[\?&]message_id=(\d+)[^\s]*[\?&](?:id|conversation_id)=(\d+)|https?:\/\/[^\s]+[\?&]message_id=(\d+)/i';
        if (preg_match_all($msgDeepPattern, $text, $msgMatches, PREG_SET_ORDER)) {
            foreach ($msgMatches as $msgMatch) {
                $msgId = (int)($msgMatch[2] ?: ($msgMatch[3] ?? 0) ?: ($msgMatch[5] ?? 0) ?: ($msgMatch[6] ?? 0) ?: ($msgMatch[8] ?? 0));
                $convId = (int)($msgMatch[1] ?: ($msgMatch[4] ?? 0) ?: ($msgMatch[7] ?? 0));
                if ($msgId > 0) {
                    $mentions[] = [
                        'type'            => 'message_link',
                        'target_id'       => $msgId,
                        'message_id'      => $msgId,
                        'conversation_id' => $convId ?: null,
                    ];
                }
            }
        }

        // 1.5 Check raw 💬 ... in [🔒#]channel patterns
        if (preg_match_all('/💬\s*([^\n#🔒]+?)\s+in\s+([#🔒])([a-zA-Z0-9_\-\.]+)/u', $text, $chipMatches, PREG_SET_ORDER)) {
            foreach ($chipMatches as $cm) {
                $authorName = trim($cm[1]);
                $isPrivate = ($cm[2] === '🔒');
                $channelName = trim($cm[3]);
                $ch = Conversation::where('name', $channelName)->orWhere('name', '#' . $channelName)->first();
                $prefix = $isPrivate ? '🔒' : '#';
                $mentions[] = [
                    'type'            => 'message_link',
                    'display_name'    => "{$authorName} in {$prefix}{$channelName}",
                    'mention_text'    => "💬 {$authorName} in {$prefix}{$channelName}",
                    'channel_name'    => $channelName,
                    'conversation_id' => $ch ? (int)$ch->id : null,
                    'is_direct'       => false,
                    'is_private'      => $isPrivate,
                    'author_name'     => $authorName,
                ];
            }
        }

        // 1.6 Check raw 💬 Author (Direct Message) patterns
        if (preg_match_all('/💬\s*([^\n#🔒]+?)(?=[,;:!?\s]|$)/u', $text, $dmMatches, PREG_SET_ORDER)) {
            foreach ($dmMatches as $dm) {
                $rawContent = trim($dm[1]);
                if (empty($rawContent) || str_contains($rawContent, ' in ')) {
                    continue;
                }
                $mentions[] = [
                    'type'              => 'message_link',
                    'display_name'      => $rawContent,
                    'mention_text'      => "💬 {$rawContent}",
                    'channel_name'      => '',
                    'conversation_type' => 'direct',
                    'is_direct'         => true,
                    'author_name'       => $rawContent,
                ];
            }
        }

        // 2. Check channel deep links (e.g. hrms://channel/123 or app://channel/123 or web URL)
        if (preg_match_all('/(?:hrms|testing_application|app):\/\/channel\/(\d+)|https?:\/\/[^\s]+[\?&]id=(\d+)(?!.*[\?&]message_id=)/i', $text, $chMatches, PREG_SET_ORDER)) {
            foreach ($chMatches as $chMatch) {
                $channelId = (int)($chMatch[1] ?: $chMatch[2]);
                $ch = Conversation::find($channelId);
                $displayName = $ch ? $ch->name : 'channel';
                $cleanDisplay = ltrim($displayName, '#');
                $mentions[] = [
                    'type'         => 'channel_link',
                    'display_name' => $cleanDisplay,
                    'mention_text' => '#' . $cleanDisplay,
                    'target_id'    => $channelId,
                    'channel_id'   => $channelId,
                ];
            }
        }

        // 3. Check #channel mentions in text
        if (preg_match_all('/#([a-zA-Z0-9_\-\.]+)(?=[,;:!?\s]|$)/u', $text, $hashMatches)) {
            $chNames = array_unique(array_filter(array_map('trim', $hashMatches[1] ?? [])));
            foreach ($chNames as $chName) {
                $cleanName = ltrim($chName, '#');
                $ch = Conversation::whereIn('type', ['channel', 'announcement'])
                    ->where(function ($q) use ($cleanName) {
                        $q->where('name', $cleanName)
                          ->orWhere('name', '#' . $cleanName);
                    })
                    ->first();
                if ($ch) {
                    $mentions[] = [
                        'type'         => 'channel_link',
                        'display_name' => ltrim($ch->name, '#'),
                        'mention_text' => '#' . ltrim($ch->name, '#'),
                        'target_id'    => (int)$ch->id,
                        'channel_id'   => (int)$ch->id,
                    ];
                }
            }
        }

        if (!preg_match_all('/@([a-zA-Z0-9_.\s-]+?)(?=[,;:!?\s]|$)/u', $text, $matches)) {
            return $mentions;
        }

        $names = array_unique(array_filter(array_map('trim', $matches[1] ?? [])));

        foreach ($names as $rawName) {
            $lower = strtolower($rawName);

            if (in_array($lower, ['all', 'channel'])) {
                $mentions[] = ['type' => 'all', 'display_name' => 'all', 'target_id' => 'all'];
                continue;
            }
            if ($lower === 'here') {
                $mentions[] = ['type' => 'here', 'display_name' => 'here', 'target_id' => 'here'];
                continue;
            }

            // Check custom mention
            $custom = CustomMention::where('status', 1)->where('name', $rawName)->first();
            if ($custom) {
                $mentions[] = ['type' => 'custom', 'display_name' => $custom->name, 'target_id' => $custom->id];
                continue;
            }

            // Check position
            $pos = DB::table('positions')->where('status', '!=', 0)->where('name', $rawName)->first();
            if ($pos) {
                $mentions[] = ['type' => 'position', 'display_name' => $pos->name, 'target_id' => $pos->id];
                continue;
            }

            // Check unit
            $unit = DB::table('units')->where('status', '!=', 0)->where('name', $rawName)->first();
            if ($unit) {
                $mentions[] = ['type' => 'department', 'display_name' => $unit->name, 'target_id' => $unit->id];
                continue;
            }

            // Check employee
            $emp = AccountDetailVW::where('status', '!=', 0)
                ->where(function ($q) use ($rawName) {
                    $q->where('fullname', 'LIKE', "%{$rawName}%")
                      ->orWhere('nickname', $rawName)
                      ->orWhere(DB::raw("TRIM(CONCAT(COALESCE(fname, ''), ' ', COALESCE(lname, '')))"), 'LIKE', "%{$rawName}%");
                })
                ->first();

            if ($emp) {
                $displayName = trim($emp->fname . ' ' . $emp->lname) ?: $emp->fullname;
                $mentions[] = ['type' => 'user', 'display_name' => $displayName, 'target_id' => $emp->id];
            }
        }

        return $mentions;
    }
}
