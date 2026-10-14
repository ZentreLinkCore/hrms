<?php

namespace App\Queries\Messages;

use App\Models\Account;
use App\Models\AccountDetailVW;
use App\Models\Conversation;
use App\Queries\Query;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

/**
 * A page of a conversation's member list for the member drawer: who they are, who is an admin, and whether
 * the viewer is one. The system channel has no member list (every active employee has access), only a head count.
 */
class GetConversationMembersQuery extends Query
{
    /**
     * @param  array  $params  {conversation_id, page?, limit?, search?}
     * @return array  the JSON body of the response
     * @throws \Exception 401 unauthenticated, 404 the conversation does not exist or the viewer may not see it
     */
    public static function execute($params = []): array
    {
        $user = Auth::user();
        if (!$user) {
            throw new \Exception('Unauthenticated', 401);
        }

        $conversation = Conversation::visibleTo($user)->find($params['conversation_id'] ?? 0);
        if (!$conversation) {
            throw new \Exception('Conversation not found', 404);
        }

        $page = max(1, (int)($params['page'] ?? 1));
        $limit = max(1, min(100, (int)($params['limit'] ?? 30)));
        $search = trim((string)($params['search'] ?? ''));

        // General and Announcement channels: every active company employee has access, so there
        // is no member list to return - only how many people that is.
        if ($conversation->is_system) {
            $memberCount = Account::where('status', 1)->count();

            return [
                'success'      => true,
                'is_system'    => true,
                'member_count' => $memberCount,
                'members'      => [],
                'data'         => [
                    'conversationId'      => $conversation->id,
                    'conversationName'    => $conversation->name,
                    'conversationType'    => $conversation->type,
                    'isSystemChannel'     => true,
                    'isCurrentUserAdmin'  => false,
                    'page'                => 1,
                    'limit'               => $limit,
                    'hasMore'             => false,
                    'has_more'            => false,
                    'totalMembers'        => $memberCount,
                    'member_count'        => $memberCount,
                    'members'             => [],
                    'description'         => $conversation->description ?: 'Team collaboration and discussion channel',
                ],
                'message'      => 'General is a company-wide channel. All active employees have access.',
            ];
        }

        // Null for a public-channel viewer who has not taken part yet
        $currentUserMember = DB::table('conversation_members')
            ->where('conversation_id', $conversation->id)
            ->where('account_id', $user->id)
            ->first();

        // The is_system flag marks a default channel (the migration back-fill flags the legacy ones).
        $isDefault = (bool)$conversation->is_system;

        $isCurrentUserAdmin = false;
        if (!$isDefault) {
            if (isset($conversation->created_by) && (int)$conversation->created_by === (int)$user->id) {
                $isCurrentUserAdmin = true;
            } elseif (isset($currentUserMember->is_admin) && $currentUserMember->is_admin) {
                $isCurrentUserAdmin = true;
            } elseif (empty($conversation->created_by) && in_array((int)($user->role_access ?? 0), [1, 2])) {
                $isCurrentUserAdmin = true;
            }
        }

        $query = DB::table('conversation_members as cm')
            ->where('cm.conversation_id', $conversation->id);

        if (!empty($search)) {
            $query->join('accounts as a', 'a.id', '=', 'cm.account_id')
                ->where(function ($q) use ($search) {
                    $q->where('a.fname', 'like', "%{$search}%")
                      ->orWhere('a.lname', 'like', "%{$search}%")
                      ->orWhere('a.nickname', 'like', "%{$search}%");
                });
        }

        $totalCount = $query->count();

        $memberRecords = $query
            ->select('cm.*')
            ->offset(($page - 1) * $limit)
            ->limit($limit)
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

            $isCreator = (!$isDefault && isset($conversation->created_by) && (int)$conversation->created_by === (int)$accId);
            $isCoAdmin = (!$isDefault && isset($record->is_admin) && (bool)$record->is_admin && !$isCreator);
            $isAdmin = $isCreator || $isCoAdmin;

            $roleTitle = 'Member';
            if ($isCreator) {
                $roleTitle = 'Lead Admin';
            } elseif ($isCoAdmin) {
                $roleTitle = 'Co-Admin';
            }

            $members[] = [
                'id'            => (int)$accId,
                'name'          => $name,
                'avatar'        => $avatar,
                'jobTitle'      => $jobTitle,
                'department'    => $department,
                'role'          => $roleTitle,
                'isAdmin'       => (bool)$isAdmin,
                'isCreator'     => (bool)$isCreator,
                'isCoAdmin'     => (bool)$isCoAdmin,
                'isCurrentUser' => ((int)$accId === (int)$user->id),
            ];
        }

        if ($page === 1) {
            usort($members, function ($a, $b) {
                if ($a['isCurrentUser']) return -1;
                if ($b['isCurrentUser']) return 1;
                if ($a['isAdmin'] !== $b['isAdmin']) return $a['isAdmin'] ? -1 : 1;
                return strcasecmp($a['name'], $b['name']);
            });
        }

        $hasMore = ($page * $limit) < $totalCount;

        return [
            'success' => true,
            'data' => [
                'conversationId'     => $conversation->id,
                'conversationName'   => $conversation->name,
                'conversationType'   => $conversation->type,
                'description'        => $conversation->description,
                'isCurrentUserAdmin' => (bool)$isCurrentUserAdmin,
                'page'               => $page,
                'limit'              => $limit,
                'hasMore'            => $hasMore,
                'has_more'           => $hasMore,
                'totalMembers'       => $totalCount,
                'members'            => $members,
            ]
        ];
    }
}
