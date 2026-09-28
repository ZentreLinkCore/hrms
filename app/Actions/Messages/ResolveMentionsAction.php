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

        // If no explicit mentions were provided, parse from text
        if (empty($rawMentions) && !empty($text)) {
            $rawMentions = self::parseMentionsFromText($text, $conversation);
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
                    $userIds = $memberIds;
                    break;

                case 'here':
                    $type = 'here';
                    $targetId = 'here';
                    $displayName = 'here';
                    // Active members in conversation
                    $userIds = $memberIds;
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
            $userIds = array_map('intval', $m['user_ids'] ?? []);
            $isTargeted = false;

            if (!empty($userIds)) {
                $isTargeted = in_array((int)$viewerUserId, $userIds, true);
            } elseif (($m['type'] ?? '') === 'user' && !empty($m['target_id'])) {
                $isTargeted = (int)$m['target_id'] === (int)$viewerUserId;
            } elseif (
                in_array($m['type'] ?? '', ['all', 'channel', 'here', 'special'], true) ||
                in_array($m['target_id'] ?? '', ['all', 'here', 'channel'], true) ||
                in_array(trim($m['mention_text'] ?? ''), ['@all', '@here', '@channel'], true)
            ) {
                $isTargeted = true;
            }

            return [
                'type'         => $m['type'],
                'display_name' => $m['display_name'],
                'mention_text' => $m['mention_text'] ?? ('@' . $m['display_name']),
                'target_id'    => $m['target_id'] ?? null,
                'user_ids'     => $userIds,
                'is_targeted'  => $isTargeted,
            ];
        }, $mentions);
    }

    /**
     * Fallback parser to discover @mentions in plain text when structured tokens aren't sent.
     */
    protected static function parseMentionsFromText(string $text, ?Conversation $conversation): array
    {
        $mentions = [];
        if (!preg_match_all('/@([a-zA-Z0-9_.\s-]+?)(?=[,;:!?\s]|$)/u', $text, $matches)) {
            return [];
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
