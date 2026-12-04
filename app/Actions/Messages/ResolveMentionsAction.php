<?php

namespace App\Actions\Messages;

use App\Actions\Action;
use App\Models\Account;
use App\Models\AccountDetailVW;
use App\Models\Conversation;
use App\Models\CustomMention;
use Illuminate\Support\Facades\DB;

class ResolveMentionsAction extends Action
{
    /** The columns of `vw_accounts_details` a name lookup reads (the view also holds salary, TIN, SSS ...). */
    private const EMPLOYEE_NAME_COLUMNS = ['id', 'fname', 'lname', 'fullname'];

    /** What a message link shows of the message and its author: nothing else is read. */
    private const LINKED_MESSAGE_COLUMNS = ['id', 'conversation_id', 'sender_id', 'text', 'created_at'];
    private const LINKED_AUTHOR_COLUMNS = ['id', 'fname', 'lname', 'pic'];

    /**
     * Resolve target audience (user IDs) for each mention in a message.
     *
     * @param array $params [
     *   'mentions' => array (optional explicit structured mentions from composer),
     *   'text' => string (optional text to parse mentions if explicit ones not passed),
     *   'conversation_id' => int|Conversation,
     *   'current_user_id' => int (optional),
     *   'lookups' => array (optional, from linkLookupsFor(): the link targets of a whole page, read once),
     * ]
     * @return array Resolved mentions with authoritative `user_ids`
     */
    public static function execute($params = [])
    {
        $conversationId = $params['conversation_id'] ?? null;
        $conversation = null;
        if ($conversationId instanceof Conversation) {
            $conversation = $conversationId;
            $conversationId = $conversation->id;
        }
        $lookups = $params['lookups'] ?? null;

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
        if (!is_array($rawMentions)) {
            $rawMentions = [];
        }

        // Parse mentions and deep links from text. A name the composer already sent as a structured user
        // mention is not looked up again from the text.
        $textMentions = !empty($text) ? self::parseMentionsFromText($text, $rawMentions) : [];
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

        // Position, department and custom-group audiences are narrowed to the members when only the members
        // can read the conversation (a DM or a private channel); in a public channel or an announcement
        // everyone reads the message, so everyone is addressed. The conversation is read (once) only when a
        // mention needs this, and its members are never loaded: the narrowing is a query on
        // `conversation_members`.
        $closed = null;
        $isClosedConversation = function () use (&$closed, &$conversation, $conversationId): bool {
            if ($closed === null) {
                if ($conversationId && $conversation === null) {
                    $conversation = Conversation::find($conversationId);
                }
                $closed = $conversation !== null
                    && ($conversation->type === 'dm' || ($conversation->type === 'channel' && (bool) $conversation->is_private));
            }

            return $closed;
        };
        $memberIdsQuery = fn () => DB::table('conversation_members')->where('conversation_id', $conversationId);

        $resolved = [];
        $sender = auth()->user();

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
                                  ->orWhere('empid', $cleanName)
                                  ->orWhere(DB::raw("TRIM(CONCAT(COALESCE(fname, ''), ' ', COALESCE(lname, '')))"), 'LIKE', "%{$cleanName}%");
                            })
                            ->select(self::EMPLOYEE_NAME_COLUMNS)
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
                        $holders = AccountDetailVW::where('pos_id', $targetId)->where('status', '!=', 0);
                        if ($isClosedConversation()) {
                            $holders->whereIn('id', $memberIdsQuery()->select('account_id'));
                        }
                        $userIds = $holders->pluck('id')->map(fn($id) => (int)$id)->all();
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
                        $members = AccountDetailVW::where('unit_id', $targetId)->where('status', '!=', 0);
                        if ($isClosedConversation()) {
                            $members->whereIn('id', $memberIdsQuery()->select('account_id'));
                        }
                        $userIds = $members->pluck('id')->map(fn($id) => (int)$id)->all();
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
                        $cm = CustomMention::where('status', 1)
                            ->where(function ($q) use ($conversationId) {
                                $q->whereNull('conversation_id');
                                if ($conversationId) {
                                    $q->orWhere('conversation_id', $conversationId);
                                }
                            })
                            ->find($targetId);
                        if ($cm) {
                            $displayName = $cm->name;
                            $userIds = array_map('intval', $cm->user_ids ?? []);
                        }
                    }
                    if (!empty($userIds) && $isClosedConversation()) {
                        $present = $memberIdsQuery()->whereIn('account_id', $userIds)->pluck('account_id')->map(fn($id) => (int)$id)->all();
                        $userIds = array_values(array_intersect($userIds, $present));
                    }
                    break;

                case 'channel_link':
                    $type = 'channel_link';
                    $targetId = $item['target_id'] ?? $item['channel_id'] ?? $item['id'] ?? null;
                    if (!empty($targetId)) {
                        $ch = self::visibleConversation($targetId, $sender, $lookups);
                        // A channel the sender cannot see is not named, here or in the stored mention
                        // (the text parser may already have copied its name into $displayName).
                        $displayName = $ch ? $ch->name : 'channel';
                    } elseif (!empty($displayName)) {
                        $cleanName = ltrim($displayName, '#');
                        $ch = Conversation::visibleTo($sender ?? self::everyoneViewer())
                            ->whereIn('type', ['channel', 'announcement'])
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
                    $resolved[] = self::messageLinkMention($item, $sender, $lookups);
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
     * The details of a linked message ("app://message/45") as one viewer may see them. A message the
     * viewer cannot read (Conversation::isVisibleTo) reveals nothing: not its text, author or avatar,
     * and not the name of the conversation it lives in. $viewer null means "an employee who can read
     * only what every employee can": the live broadcast is one payload for every subscriber.
     *
     * What the chip shows about a message comes from the database, never from the request: a `message_id`
     * that matches no row is a hidden link (id only), and the text, avatar and time of an item are never
     * copied, so a forged `{message_id: 999999, author_name: "CEO", message_text: "..."}` shows nothing.
     *
     * @param  array|null  $lookups  from linkLookupsFor(): the messages, channels and authors of a whole page
     */
    private static function messageLinkMention(array $item, ?Account $viewer, ?array $lookups = null): array
    {
        $messageId = $item['message_id'] ?? $item['target_id'] ?? null;
        $convId = $item['conversation_id'] ?? $item['channel_id'] ?? null;
        $authorName = $item['author_name'] ?? $item['sender_name'] ?? null;
        $channelName = $item['channel_name'] ?? null;
        $messageText = null;
        $authorAvatar = null;
        $createdAt = null;

        if ($messageId) {
            $msg = is_numeric($messageId) ? self::linkedMessage((int) $messageId, $lookups) : null;
            if (!$msg || !self::visibleConversation($msg->conversation_id, $viewer, $lookups)) {
                return self::hiddenMessageLink($messageId);
            }
            $convId = $msg->conversation_id;
            $messageText = $msg->text ?? '';
            $createdAt = $msg->created_at;
            $authorName = null;
            if ($msg->sender_id) {
                $author = self::linkedAuthor((int) $msg->sender_id, $lookups);
                if ($author) {
                    $authorName = trim(($author->fname ?? '') . ' ' . ($author->lname ?? '')) ?: 'User';
                    $authorAvatar = \App\Queries\Messages\GetMessagesQuery::resolveAvatarUrl($author->pic ?? null);
                }
            }
        }

        // A bare conversation id must not name a private channel either.
        $conv = null;
        if ($convId) {
            $conv = self::visibleConversation($convId, $viewer, $lookups);
            if (!$conv) {
                return self::hiddenMessageLink($messageId);
            }
        }

        $isDirect = false;
        $isPrivate = false;
        $convType = $item['conversation_type'] ?? null;
        if ($conv) {
            $convType = $conv->type;
            $isPrivate = (bool)($conv->is_private ?? false);
            $channelName = $conv->name;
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

        return [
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
    }

    /** A link to a message the viewer may not read: only the id the sender typed, nothing about the message. */
    private static function hiddenMessageLink($messageId): array
    {
        return [
            'type'              => 'message_link',
            'display_name'      => 'Message',
            'mention_text'      => 'Message',
            'target_id'         => $messageId,
            'message_id'        => $messageId,
            'conversation_id'   => null,
            'conversation_type' => 'direct',
            'is_direct'         => true,
            'is_private'        => false,
            'author_name'       => null,
            'author_avatar'     => null,
            'channel_name'      => '',
            'message_text'      => null,
            'created_at'        => null,
            'user_ids'          => [],
        ];
    }

    /**
     * The conversation, when $viewer may see it (Conversation::visibleTo), else null. Read from $lookups when
     * the page preloaded it for this viewer, otherwise with one query.
     */
    private static function visibleConversation($conversationId, ?Account $viewer, ?array $lookups = null): ?Conversation
    {
        if (!is_numeric($conversationId)) {
            return null;
        }
        $conversationId = (int) $conversationId;
        if ($lookups !== null && $lookups['viewer_id'] === (int) ($viewer->id ?? 0) && array_key_exists($conversationId, $lookups['conversations'])) {
            return $lookups['conversations'][$conversationId];
        }

        return Conversation::visibleTo($viewer ?? self::everyoneViewer())->find($conversationId);
    }

    private static function linkedMessage(int $messageId, ?array $lookups = null): ?object
    {
        if ($lookups !== null && array_key_exists($messageId, $lookups['messages'])) {
            return $lookups['messages'][$messageId];
        }

        return DB::table('messages')->where('id', $messageId)->first(self::LINKED_MESSAGE_COLUMNS);
    }

    private static function linkedAuthor(int $accountId, ?array $lookups = null): ?Account
    {
        if ($lookups !== null && array_key_exists($accountId, $lookups['authors'])) {
            return $lookups['authors'][$accountId];
        }

        return Account::select(self::LINKED_AUTHOR_COLUMNS)->find($accountId);
    }

    /**
     * Everything the link mentions of a whole page point at, read with three queries however many links
     * there are: the linked messages, the conversations $viewer may see among the ones involved, and the
     * authors of the messages found. Pass the result as `lookups` to execute() / formatForViewer(); an id
     * the page did not announce is simply looked up on its own.
     *
     * @param  array<int, array>  $mentionLists  the stored mentions of each message of the page
     * @return array{viewer_id: int, messages: array, conversations: array, authors: array}
     */
    public static function linkLookupsFor(array $mentionLists, ?Account $viewer): array
    {
        $channelIds = [];
        $messageIds = [];
        foreach ($mentionLists as $mentions) {
            foreach ((array) $mentions as $mention) {
                $type = $mention['type'] ?? '';
                if ($type === 'channel_link') {
                    $id = $mention['target_id'] ?? $mention['channel_id'] ?? null;
                    if (is_numeric($id)) {
                        $channelIds[] = (int) $id;
                    }
                } elseif ($type === 'message_link') {
                    $messageId = $mention['message_id'] ?? $mention['target_id'] ?? null;
                    if (is_numeric($messageId) && (int) $messageId > 0) {
                        $messageIds[] = (int) $messageId;
                    }
                    $id = $mention['conversation_id'] ?? $mention['channel_id'] ?? null;
                    if (is_numeric($id)) {
                        $channelIds[] = (int) $id;
                    }
                }
            }
        }

        $lookups = ['viewer_id' => (int) ($viewer->id ?? 0), 'messages' => [], 'conversations' => [], 'authors' => []];

        $messageIds = array_values(array_unique($messageIds));
        if ($messageIds) {
            $lookups['messages'] = array_fill_keys($messageIds, null);
            foreach (DB::table('messages')->whereIn('id', $messageIds)->get(self::LINKED_MESSAGE_COLUMNS) as $row) {
                $lookups['messages'][(int) $row->id] = $row;
                $channelIds[] = (int) $row->conversation_id;
            }
        }

        $channelIds = array_values(array_unique($channelIds));
        if ($channelIds) {
            $lookups['conversations'] = array_fill_keys($channelIds, null);
            foreach (Conversation::visibleTo($viewer ?? self::everyoneViewer())->whereIn('id', $channelIds)->get() as $conversation) {
                $lookups['conversations'][(int) $conversation->id] = $conversation;
            }
        }

        $authorIds = [];
        foreach ($lookups['messages'] as $row) {
            if ($row && $row->sender_id && isset($lookups['conversations'][(int) $row->conversation_id])) {
                $authorIds[] = (int) $row->sender_id;
            }
        }
        $authorIds = array_values(array_unique($authorIds));
        if ($authorIds) {
            $lookups['authors'] = array_fill_keys($authorIds, null);
            foreach (Account::select(self::LINKED_AUTHOR_COLUMNS)->whereIn('id', $authorIds)->get() as $author) {
                $lookups['authors'][(int) $author->id] = $author;
            }
        }

        return $lookups;
    }

    /** The account a mention is formatted for; null (viewer id 0) is the least-privileged employee. */
    private static function viewerAccount(int $userId): ?Account
    {
        if ($userId <= 0) {
            return null;
        }
        $auth = auth()->user();

        return $auth && (int) $auth->id === $userId ? $auth : Account::find($userId);
    }

    /** An ordinary employee in no conversation: sees only what every employee can see. */
    private static function everyoneViewer(): Account
    {
        $account = new Account();
        $account->id = 0;
        $account->role_access = 3;

        return $account;
    }

    /**
     * Helper to format resolved mentions for a specific viewing user.
     * Appends authoritative `is_targeted: true/false`.
     */
    public static function formatForViewer(array $mentions, int $viewerUserId, ?array $lookups = null): array
    {
        // The viewer's account is only needed to resolve a link, and then only once for the whole list.
        $viewerLoaded = false;
        $viewerAccount = null;
        $viewer = function () use (&$viewerLoaded, &$viewerAccount, $viewerUserId): ?Account {
            if (!$viewerLoaded) {
                $viewerAccount = self::viewerAccount($viewerUserId);
                $viewerLoaded = true;
            }

            return $viewerAccount;
        };

        return array_map(function ($m) use ($viewerUserId, $viewer, $lookups) {
            $type = $m['type'] ?? 'user';
            if ($type === 'channel_link') {
                $targetId = $m['target_id'] ?? $m['channel_id'] ?? null;
                // The name of a channel the viewer cannot see is not revealed.
                $displayName = 'channel';
                if ($targetId) {
                    $ch = self::visibleConversation($targetId, $viewer(), $lookups);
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
                return array_merge(
                    self::messageLinkMention($m, $viewer(), $lookups),
                    ['is_targeted' => false]
                );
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
     *
     * @param  array  $structured  the structured mentions the composer sent: a `@name` the text repeats for
     *                             one of its user mentions is that mention, not a second person to look up
     */
    protected static function parseMentionsFromText(string $text, array $structured = []): array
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
        $chipSpans = [];
        if (preg_match_all('/💬\s*([^\n#🔒]+?)\s+in\s+([#🔒])([a-zA-Z0-9_\-\.]+)/u', $text, $chipMatches, PREG_SET_ORDER | PREG_OFFSET_CAPTURE)) {
            foreach ($chipMatches as $cm) {
                $chipSpans[] = [$cm[0][1], $cm[0][1] + strlen($cm[0][0])];
                $authorName = trim($cm[1][0]);
                $isPrivate = ($cm[2][0] === '🔒');
                $channelName = trim($cm[3][0]);
                // Only a channel the sender may see, like every other channel lookup here: a private channel the
                // sender is not in resolves exactly like a channel that does not exist.
                $ch = Conversation::visibleTo(auth()->user() ?? self::everyoneViewer())
                    ->whereIn('type', ['channel', 'announcement'])
                    ->where(function ($q) use ($channelName) {
                        $q->where('name', $channelName)->orWhere('name', '#' . $channelName);
                    })
                    ->first();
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

        // 1.6 Check raw 💬 Author (Direct Message) patterns, except the 💬 of a chip matched above (its
        // author's first word is not a direct-message link of its own).
        if (preg_match_all('/💬\s*([^\n#🔒]+?)(?=[,;:!?\s]|$)/u', $text, $dmMatches, PREG_SET_ORDER | PREG_OFFSET_CAPTURE)) {
            foreach ($dmMatches as $dm) {
                $offset = $dm[0][1];
                foreach ($chipSpans as [$from, $to]) {
                    if ($offset >= $from && $offset < $to) {
                        continue 2;
                    }
                }
                $rawContent = trim($dm[1][0]);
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
                $ch = Conversation::visibleTo(auth()->user() ?? self::everyoneViewer())->find($channelId);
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
                // Only a channel the sender may see: typing a private channel's name must not reveal its id.
                $ch = Conversation::visibleTo(auth()->user() ?? self::everyoneViewer())
                    ->whereIn('type', ['channel', 'announcement'])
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

        if (!preg_match_all('/@([a-zA-Z0-9_.\s-]+?)(?=[,;:!?\s]|$)/u', $text, $matches, PREG_SET_ORDER | PREG_OFFSET_CAPTURE)) {
            return $mentions;
        }

        // Where the text repeats a structured user mention ("@Maria Clara"): a `@name` token inside such a span
        // is that person, and the token (cut at the first space) must not be looked up as someone else.
        $structuredSpans = [];
        foreach ($structured as $item) {
            if (!in_array(strtolower($item['type'] ?? 'user'), ['user', 'employee', 'people'], true)) {
                continue;
            }
            $shown = trim((string) ($item['mention_text'] ?? ('@' . ltrim((string) ($item['display_name'] ?? $item['name'] ?? ''), '@'))));
            if ($shown === '' || $shown === '@') {
                continue;
            }
            for ($from = 0; ($at = stripos($text, $shown, $from)) !== false; $from = $at + 1) {
                $structuredSpans[] = [$at, $at + strlen($shown)];
            }
        }

        $names = [];
        foreach ($matches as $match) {
            $name = trim($match[1][0]);
            $start = $match[0][1];
            if ($name === '' || isset($names[$name])) {
                continue;
            }
            foreach ($structuredSpans as [$from, $to]) {
                if ($start >= $from && $start < $to) {
                    continue 2;
                }
            }
            $names[$name] = true;
        }

        foreach (array_map("strval", array_keys($names)) as $rawName) {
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

            // Check employee: only a unique exact match (nickname or full name) is a person; "@ma" or an
            // ambiguous first name mentions nobody instead of an arbitrary account that contains it.
            $emp = self::uniqueEmployeeNamed($rawName);

            if ($emp) {
                $displayName = trim($emp->fname . ' ' . $emp->lname) ?: $emp->fullname;
                $mentions[] = ['type' => 'user', 'display_name' => $displayName, 'target_id' => $emp->id];
            }
        }

        return $mentions;
    }

    /** The one active employee whose nickname or full name is exactly $name, or null when none or several are. */
    private static function uniqueEmployeeNamed(string $name): ?AccountDetailVW
    {
        $matches = AccountDetailVW::where('status', '!=', 0)
            ->where(function ($q) use ($name) {
                $q->where('nickname', $name)
                  ->orWhere('empid', $name)
                  ->orWhere('fullname', $name)
                  ->orWhere(DB::raw("TRIM(CONCAT(COALESCE(fname, ''), ' ', COALESCE(lname, '')))"), $name);
            })
            ->select(self::EMPLOYEE_NAME_COLUMNS)
            ->limit(2)
            ->get();

        return $matches->count() === 1 ? $matches->first() : null;
    }
}
