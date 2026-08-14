<?php

namespace App\Http\Controllers\employee;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Queries\Employee\GetAnnouncementsQuery;
use App\Handlers\Employee\MarkAnnouncementReadHandler;

class AnnouncementController extends Controller
{
    /**
     * GET /api/employee/announcements
     * List all active announcements with the authenticated employee's read state.
     */
    public function index(Request $request)
    {
        try {
            $user = auth()->user();
            if (!$user) {
                return response()->json(['success' => false, 'message' => 'Unauthenticated'], 401);
            }

            $announcements = GetAnnouncementsQuery::execute(['user' => $user]);

            return response()->json([
                'success' => true,
                'data'    => $announcements,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * POST /api/employee/announcements/{id}/read
     * Mark a single announcement as read. Idempotent.
     */
    public function markAsRead(Request $request, $id)
    {
        try {
            $user = auth()->user();
            if (!$user) {
                return response()->json(['success' => false, 'message' => 'Unauthenticated'], 401);
            }

            MarkAnnouncementReadHandler::execute([
                'announcement_id' => $id,
                'idacct'          => $user->id,
            ]);

            return response()->json([
                'success' => true,
                'id'      => (string) $id,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * POST /api/employee/announcements/mark-all-read
     * Mark all active announcements as read for the authenticated employee.
     */
    public function markAllAsRead(Request $request)
    {
        try {
            $user = auth()->user();
            if (!$user) {
                return response()->json(['success' => false, 'message' => 'Unauthenticated'], 401);
            }

            $announcementIds = \App\Models\Announcement::active()->pluck('id');

            foreach ($announcementIds as $announcementId) {
                MarkAnnouncementReadHandler::execute([
                    'announcement_id' => $announcementId,
                    'idacct'          => $user->id,
                ]);
            }

            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }
}
