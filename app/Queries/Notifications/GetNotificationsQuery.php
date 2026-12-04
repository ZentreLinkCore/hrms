<?php

namespace App\Queries\Notifications;

use App\Models\Notification;
use App\Queries\Query;
use Illuminate\Support\Facades\Schema;

class GetNotificationsQuery extends Query
{
    /**
     * Retrieve paginated notifications for the specified account.
     *
     * @param array $params [
     *   'idacct' => int, (required)
     *   'category' => string|null,
     *   'unread_only' => bool|int|null,
     *   'priority' => string|null,
     *   'page' => int,
     *   'per_page' => int,
     * ]
     * @return array
     */
    public static function execute($params = []): array
    {
        $idacct = (int) ($params['idacct'] ?? 0);
        $page = max(1, (int) ($params['page'] ?? 1));
        $perPage = min(100, max(1, (int) ($params['per_page'] ?? 20)));

        if (!Schema::hasTable('notifications')) {
            return [
                'data' => [],
                'current_page' => $page,
                'last_page' => 1,
                'per_page' => $perPage,
                'total' => 0,
            ];
        }

        $query = Notification::where('idacct', $idacct)
            ->active()
            ->with(['actor' => function ($q) {
                $q->select('id', 'empid', 'fname', 'lname', 'pic');
            }]);

        // Category filter
        if (!empty($params['category']) && $params['category'] !== 'all') {
            $query->where('category', $params['category']);
        }

        // Unread only filter
        if (!empty($params['unread_only'])) {
            $query->unread();
        }

        // Priority filter
        if (!empty($params['priority']) && $params['priority'] !== 'all') {
            $query->where('priority', $params['priority']);
        }

        // Order newest first
        $query->orderBy('created_at', 'desc')->orderBy('id', 'desc');

        $paginated = $query->paginate($perPage, ['*'], 'page', $page);

        $items = collect($paginated->items())->map(function (Notification $item) {
            $actor = $item->actor;
            $actorData = null;
            if ($actor) {
                $avatarUrl = null;
                if (!empty($actor->pic)) {
                    $avatarUrl = \App\Queries\Messages\GetMessagesQuery::resolveAvatarUrl($actor->pic);
                } elseif (!empty($item->data['sender_avatar'])) {
                    $avatarUrl = $item->data['sender_avatar'];
                }

                $actorData = [
                    'id' => $actor->id,
                    'fullname' => trim("{$actor->fname} {$actor->lname}"),
                    'empid' => $actor->empid,
                    'avatar_url' => $avatarUrl,
                ];
            } elseif (!empty($item->data['sender_name']) || !empty($item->data['sender_avatar'])) {
                $actorData = [
                    'id' => (int) ($item->actor_idacct ?? 0),
                    'fullname' => $item->data['sender_name'] ?? 'Colleague',
                    'empid' => '',
                    'avatar_url' => $item->data['sender_avatar'] ?? null,
                ];
            }

            return [
                'id' => (int) $item->id,
                'type' => (string) $item->type,
                'category' => (string) $item->category,
                'title' => (string) $item->title,
                'body' => (string) $item->body,
                'priority' => (string) $item->priority,
                'actor' => $actorData,
                'resource_type' => $item->resource_type,
                'resource_id' => $item->resource_id ? (int) $item->resource_id : null,
                'data' => $item->data,
                'is_actionable' => (bool) $item->is_actionable,
                'action_state' => $item->action_state,
                'is_read' => !is_null($item->read_at),
                'read_at' => $item->read_at ? $item->read_at->toIso8601String() : null,
                'created_at' => $item->created_at ? $item->created_at->toIso8601String() : null,
                'time_ago' => $item->created_at ? $item->created_at->diffForHumans() : '',
            ];
        })->all();

        return [
            'data' => $items,
            'current_page' => $paginated->currentPage(),
            'last_page' => $paginated->lastPage(),
            'per_page' => $paginated->perPage(),
            'total' => $paginated->total(),
        ];
    }
}
