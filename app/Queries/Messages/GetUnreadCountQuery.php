<?php

namespace App\Queries\Messages;

use App\Models\Conversation;
use App\Queries\Query;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

/**
 * The signed-in user's unread total for the navbar badge: what others wrote after the user's read position
 * in every conversation the user belongs to, plus the system channel and the announcements.
 */
class GetUnreadCountQuery extends Query
{
    /**
     * @return array  the JSON body: {success, unread_count} when the user has no accessible conversation,
     *                otherwise {success, unread_count, data: {unread_count}}
     */
    public static function execute($params = []): array
    {
        $user = Auth::user();
        if (!$user) {
            throw new \Exception('Unauthenticated', 401);
        }

        // QUERY 1: Get conversation IDs where the user is an actual member (or system channel / announcement)
        $conversations = Conversation::where(function ($query) use ($user) {
            $query->whereHas('members', function ($mQuery) use ($user) {
                $mQuery->where('account_id', $user->id);
            })
            ->orWhere('is_system', true)
            ->orWhere('type', 'announcement');
        })->get();

        $accessibleIds = $conversations->filter(function ($conv) use ($user) {
            return !($conv->role === 'manager' && !in_array((int)$user->role_access, [1, 2, 7]));
        })->pluck('id')->toArray();

        if (empty($accessibleIds)) {
            return ['success' => true, 'unread_count' => 0];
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

        return [
            'success'      => true,
            'unread_count' => $totalUnread,
            'data'         => [
                'unread_count' => $totalUnread,
            ],
        ];
    }
}
