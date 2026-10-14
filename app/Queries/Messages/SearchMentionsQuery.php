<?php

namespace App\Queries\Messages;

use App\Queries\Query;
use App\Models\AccountDetailVW;
use App\Models\Conversation;
use App\Models\CustomMention;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class SearchMentionsQuery extends Query
{
    /**
     * Server-side debounced search for mentionable entities.
     * Searches across PEOPLE, POSITIONS, UNITS, SPECIAL, and CUSTOM.
     * Enforces conversation context and membership permissions.
     *
     * @param array $params [
     *   'conversation_id' => int (optional),
     *   'q' => string (search query after @),
     *   'limit' => int (optional limit, default 20),
     * ]
     * @return array [
     *   'data' => [
     *     'people'    => array,
     *     'positions' => array,
     *     'units'     => array,
     *     'special'   => array,
     *     'custom'    => array,
     *   ],
     *   'meta' => array,
     * ]
     */
    public static function execute($params = [])
    {
        $user = Auth::user();
        if (!$user) {
            throw new \Exception('Unauthenticated', 401);
        }

        // Only the position and unit ids are read, for the `isSelf` flags.
        $userVW = AccountDetailVW::select('id', 'pos_id', 'unit_id')->find($user->id);

        $conversationId = isset($params['conversation_id']) && is_numeric($params['conversation_id']) ? (int)$params['conversation_id'] : null;
        $conversation = null;
        $isDirect = false;

        if ($conversationId) {
            // The same rule as reading the conversation: a member, a public channel, an announcement,
            // and a manager-only channel only for roles 1, 2 and 7.
            if (!Conversation::isVisibleTo($conversationId, $user)) {
                throw new \Exception('Access denied to conversation', 403);
            }

            $conversation = Conversation::select('id', 'type', 'is_system')->find($conversationId);
            $isDirect = in_array($conversation?->type, ['direct', 'dm']);
        }

        // `?q[]=x` is an array: only a string is search text.
        $rawQ = is_string($params['q'] ?? null) ? trim($params['q']) : '';
        $q = ltrim($rawQ, '@');
        $qLower = strtolower($q);
        // `\`, `%` and `_` in the typed text are literals, not LIKE wildcards.
        $likeQ = addcslashes($q, '\\%_');
        $limit = isset($params['limit']) && is_numeric($params['limit']) ? min(50, max(5, (int)$params['limit'])) : 20;

        $people = [];
        $positions = [];
        $units = [];
        $special = [];
        $custom = [];

        // ── 1. PEOPLE (Employees) ────────────────────────────────────────────────
        // AC-44/AC-45: Only active employees (status = 1) appear in mention search.
        // Inactive/resigned employees are excluded regardless of channel type.
        // Only the columns the response uses: the view also carries salary, tax and bank numbers.
        $peopleQuery = AccountDetailVW::select('id', 'fname', 'lname', 'nickname', 'fullname', 'position', 'unit', 'profile', 'pos_id', 'unit_id')
            ->where('status', 1);

        if (!empty($q)) {
            $peopleQuery->where(function ($query) use ($likeQ) {
                $query->where('fullname', 'LIKE', "%{$likeQ}%")
                      ->orWhere('fname', 'LIKE', "%{$likeQ}%")
                      ->orWhere('lname', 'LIKE', "%{$likeQ}%")
                      ->orWhere('nickname', 'LIKE', "%{$likeQ}%")
                      ->orWhere(DB::raw("TRIM(CONCAT(COALESCE(fname, ''), ' ', COALESCE(lname, '')))"), 'LIKE', "%{$likeQ}%");
            });
        } elseif ($conversation) {
            // Initial @ state: prioritize colleagues in the active room (member ids only, and only here).
            $memberIds = DB::table('conversation_members')
                ->where('conversation_id', $conversation->id)
                ->pluck('account_id')
                ->map(fn ($id) => (int)$id)
                ->all();
            if (!empty($memberIds)) {
                $peopleQuery->whereIn('id', $memberIds);
            }
        }

        $peopleRows = $peopleQuery->limit(min(12, $limit))->get();

        foreach ($peopleRows as $col) {
            $fname = trim($col->fname ?? '');
            $lname = trim($col->lname ?? '');
            $fnameLname = trim($fname . ' ' . $lname);
            $fullName = $fnameLname ?: $col->fullname;
            $isSelf = (int)$col->id === (int)$user->id;

            $people[] = [
                'id'          => (int)$col->id,
                'name'        => $fullName,
                'displayName' => $fullName,
                'mentionText' => '@' . $fullName,
                'fname'       => $col->fname,
                'lname'       => $col->lname,
                'nickname'    => $col->nickname,
                'department'  => $col->unit ?: null,
                'jobTitle'    => $col->position ?: null,
                'avatar'      => GetMessagesQuery::resolveAvatarUrl($col->profile),
                'type'        => 'user',
                'targetId'    => (int)$col->id,
                'isSelf'      => $isSelf,
                'subtitle'    => $col->position ? ($col->unit ? "{$col->position} • {$col->unit}" : $col->position) : ($col->unit ?? ''),
            ];
        }

        // ── 2. POSITIONS (Organizational roles) ───────────────────────────────────
        // In 1-on-1, positions are suppressed unless user explicitly queries with text
        if (!$isDirect || !empty($q)) {
            $posQuery = DB::table('positions')->where('status', '!=', 0);
            if (!empty($q)) {
                $posQuery->where('name', 'LIKE', "%{$likeQ}%");
            }
            $posRows = $posQuery->limit(min(6, $limit))->get();

            foreach ($posRows as $pos) {
                $isSelf = (int)($userVW?->pos_id ?? 0) === (int)$pos->id;
                $positions[] = [
                    'id'          => (int)$pos->id,
                    'name'        => $pos->name,
                    'displayName' => $pos->name,
                    'mentionText' => '@' . $pos->name,
                    'type'        => 'position',
                    'targetId'    => (int)$pos->id,
                    'isSelf'      => $isSelf,
                    'subtitle'    => 'Organizational Position',
                ];
            }
        }

        // ── 3. UNITS (Departments) ──────────────────────────────────────────────
        if (!$isDirect || !empty($q)) {
            $unitQuery = DB::table('units')->where('status', '!=', 0);
            if (!empty($q)) {
                $unitQuery->where('name', 'LIKE', "%{$likeQ}%");
            }
            $unitRows = $unitQuery->limit(min(6, $limit))->get();

            foreach ($unitRows as $unit) {
                $isSelf = (int)($userVW?->unit_id ?? 0) === (int)$unit->id;
                $units[] = [
                    'id'          => (int)$unit->id,
                    'name'        => $unit->name,
                    'displayName' => $unit->name,
                    'mentionText' => '@' . $unit->name,
                    'type'        => 'department',
                    'targetId'    => (int)$unit->id,
                    'isSelf'      => $isSelf,
                    'subtitle'    => 'Department / Unit',
                ];
            }
        }

        // ── 4. SPECIAL MENTIONS (@all, @here, @channel) ──────────────────────────
        // Only valid in group or channel context (never in direct 1-on-1 chats)
        if (!$isDirect) {
            // Detect system channel to show accurate audience descriptions (AC-42/AC-43)
            $isSystemConv = $conversation && !empty($conversation->is_system);
            $specialItems = [
                [
                    'id'          => 'all',
                    'name'        => 'all',
                    'displayName' => 'all',
                    'mentionText' => '@all',
                    'type'        => 'all',
                    'targetId'    => 'all',
                    'isSelf'      => true,
                    'subtitle'    => $isSystemConv
                        ? 'Notify all active HRMS employees'
                        : 'Notify all members of this conversation',
                ],
                [
                    'id'          => 'here',
                    'name'        => 'here',
                    'displayName' => 'here',
                    'mentionText' => '@here',
                    'type'        => 'here',
                    'targetId'    => 'here',
                    'isSelf'      => true,
                    'subtitle'    => $isSystemConv
                        ? 'Notify active online colleagues'
                        : 'Notify online & active colleagues',
                ],
                [
                    'id'          => 'channel',
                    'name'        => 'channel',
                    'displayName' => 'channel',
                    'mentionText' => '@channel',
                    'type'        => 'channel',
                    'targetId'    => 'channel',
                    'isSelf'      => true,
                    'subtitle'    => $isSystemConv
                        ? 'Notify all active HRMS employees'
                        : 'Notify all channel subscribers',
                ],
            ];

            foreach ($specialItems as $spec) {
                if (empty($q) || str_contains($spec['name'], $qLower) || str_contains($spec['mentionText'], $qLower)) {
                    $special[] = $spec;
                }
            }
        }

        // ── 5. CUSTOM MENTIONS (@PayrollTeam, etc.) ──────────────────────────────
        if (!$isDirect) {
            $customQuery = CustomMention::where('status', 1)
                ->where(function ($query) use ($conversationId) {
                    $query->whereNull('conversation_id');
                    if ($conversationId) {
                        $query->orWhere('conversation_id', $conversationId);
                    }
                });

            if (!empty($q)) {
                $customQuery->where(function ($query) use ($likeQ) {
                    $query->where('name', 'LIKE', "%{$likeQ}%")
                          ->orWhere('display_name', 'LIKE', "%{$likeQ}%");
                });
            }

            $customRows = $customQuery->limit(min(6, $limit))->get();

            foreach ($customRows as $cm) {
                $cmUserIds = array_map('intval', $cm->user_ids ?? []);
                $isSelf = in_array((int)$user->id, $cmUserIds, true);

                $custom[] = [
                    'id'          => (int)$cm->id,
                    'name'        => $cm->name,
                    'displayName' => $cm->name,
                    'mentionText' => '@' . $cm->name,
                    'type'        => 'custom',
                    'targetId'    => (int)$cm->id,
                    'memberCount' => count($cmUserIds),
                    'isSelf'      => $isSelf,
                    'subtitle'    => $cm->description ?: 'Predefined team group',
                ];
            }
        }

        $total = count($people) + count($positions) + count($units) + count($special) + count($custom);

        return [
            'data' => [
                'people'    => $people,
                'positions' => $positions,
                'units'     => $units,
                'special'   => $special,
                'custom'    => $custom,
            ],
            'meta' => [
                'query'           => $rawQ,
                'limit'           => $limit,
                'total'           => $total,
                'conversation_id' => $conversationId,
                'is_direct'       => $isDirect,
                'is_system'       => $conversation ? (bool)($conversation->is_system ?? false) : false,
            ],
        ];
    }
}
