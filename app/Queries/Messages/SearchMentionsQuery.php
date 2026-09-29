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

        $userVW = AccountDetailVW::find($user->id);

        $conversationId = $params['conversation_id'] ?? null;
        $conversation = null;
        $isDirect = false;
        $memberIds = [];

        if ($conversationId) {
            $conversation = Conversation::with('members')->find($conversationId);
            if ($conversation) {
                $memberIds = $conversation->members->pluck('id')->map(fn($id) => (int)$id)->all();
                $isDirect = in_array($conversation->type, ['direct', 'dm']);

                // Ensure user belongs to conversation or conversation is public
                $isMember = in_array((int)$user->id, $memberIds);
                $isPublicChannel = $conversation->type === 'channel' && empty($conversation->is_private);
                $isAnnouncement = $conversation->type === 'announcement';

                if (!$isMember && !$isPublicChannel && !$isAnnouncement) {
                    throw new \Exception('Access denied to conversation', 403);
                }
            }
        }

        $rawQ = trim((string)($params['q'] ?? ''));
        $q = ltrim($rawQ, '@');
        $qLower = strtolower($q);
        $limit = isset($params['limit']) && is_numeric($params['limit']) ? min(50, max(5, (int)$params['limit'])) : 20;

        $people = [];
        $positions = [];
        $units = [];
        $special = [];
        $custom = [];

        // ── 1. PEOPLE (Employees) ────────────────────────────────────────────────
        // AC-44/AC-45: Only active employees (status = 1) appear in mention search.
        // Inactive/resigned employees are excluded regardless of channel type.
        $peopleQuery = AccountDetailVW::where('status', 1);

        if (!empty($q)) {
            $peopleQuery->where(function ($query) use ($q) {
                $query->where('fullname', 'LIKE', "%{$q}%")
                      ->orWhere('fname', 'LIKE', "%{$q}%")
                      ->orWhere('lname', 'LIKE', "%{$q}%")
                      ->orWhere('nickname', 'LIKE', "%{$q}%")
                      ->orWhere(DB::raw("TRIM(CONCAT(COALESCE(fname, ''), ' ', COALESCE(lname, '')))"), 'LIKE', "%{$q}%");
            });
        } elseif ($conversation && !empty($memberIds)) {
            // Initial @ state: prioritize colleagues in the active room
            $peopleQuery->whereIn('id', $memberIds);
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
                'department'  => $col->unit ?? 'Operations',
                'jobTitle'    => $col->position ?? 'Staff',
                'avatar'      => $col->profile ? asset('assets/images/profile/' . $col->profile) : null,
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
                $posQuery->where('name', 'LIKE', "%{$q}%");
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
                $unitQuery->where('name', 'LIKE', "%{$q}%");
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
                $customQuery->where(function ($query) use ($q) {
                    $query->where('name', 'LIKE', "%{$q}%")
                          ->orWhere('display_name', 'LIKE', "%{$q}%");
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
                'conversation_id' => $conversationId ? (int)$conversationId : null,
                'is_direct'       => $isDirect,
                'is_system'       => $conversation ? (bool)($conversation->is_system ?? false) : false,
            ],
        ];
    }
}
