<?php

namespace App\Queries\Employee;

use App\Queries\Query;
use App\Models\Announcement;

class GetAnnouncementsQuery extends Query
{
    /**
     * Fetch all active announcements with the authenticated employee's read status.
     *
     * Returns an array shaped to match the frontend AnnouncementItem contract:
     *   id, title, category, importance, pinned, read, content, summary,
     *   author { name, role, avatar }, published_at, attachments[]
     *
     * Note: Attachments are stored in the `attachments` table (Attachment model) and
     * linked via morph (morphable_type = 'announcement', morphable_id = announcement.id).
     * If no attachment model/morph exists yet, falls back to [].
     *
     * @param  array $params  ['user' => Account]
     */
    public static function execute($params = [])
    {
        $user = $params['user'] ?? auth()->user();
        $userId = $user ? (int) $user->id : 0;

        // Fetch active announcements, newest first.
        // Eager-load reads for this specific employee to avoid N+1.
        $announcements = Announcement::active()
            ->with([
                'reads' => function ($q) use ($userId) {
                    $q->where('idacct', $userId);
                },
            ])
            ->orderByDesc('pinned')
            ->orderByDesc('published_at')
            ->orderByDesc('created_at')
            ->get();

        return $announcements->map(function (Announcement $ann) use ($userId) {
            $isRead = $ann->reads->isNotEmpty();

            return [
                'id'           => (string) $ann->id,
                'title'        => $ann->title,
                'category'     => $ann->category,
                'importance'   => $ann->importance,
                'pinned'       => (bool) $ann->pinned,
                'read'         => $isRead,
                'content'      => $ann->content,
                'summary'      => $ann->summary ?? '',
                'author'       => [
                    'name'   => $ann->author_name ?? '',
                    'role'   => $ann->author_role ?? '',
                    'avatar' => '',
                ],
                'published_at' => $ann->published_at
                    ? $ann->published_at->format('Y-m-d')
                    : ($ann->created_at ? $ann->created_at->format('Y-m-d') : null),
                'attachments'  => [],   // Extended in a future iteration when attachments morph is wired
            ];
        })->values()->all();
    }
}
