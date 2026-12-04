<?php

namespace App\Http\Controllers\global;

use App\Http\Controllers\Controller;
use App\Handlers\Notifications\DismissNotificationHandler;
use App\Handlers\Notifications\MarkAllNotificationsReadHandler;
use App\Handlers\Notifications\MarkNotificationReadHandler;
use App\Handlers\Notifications\UpdateNotificationPreferencesHandler;
use App\Handlers\Notifications\UpdateNotificationSettingsHandler;
use App\Queries\Notifications\GetNotificationCountQuery;
use App\Queries\Notifications\GetNotificationsQuery;
use App\Queries\Notifications\GetNotificationSettingsQuery;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Exception;

class NotificationsController extends Controller
{
    /**
     * Get paginated notifications for authenticated user.
     */
    public function index(Request $request): JsonResponse
    {
        try {
            $idacct = $request->user()->id;
            $params = array_merge($request->all(), ['idacct' => $idacct]);
            $result = GetNotificationsQuery::execute($params);

            return response()->json($result, 200);
        } catch (Exception $e) {
            return $this->errorResponse($e);
        }
    }

    /**
     * Get unread notification counts (total & category breakdown).
     */
    public function count(Request $request): JsonResponse
    {
        try {
            $idacct = $request->user()->id;
            $result = GetNotificationCountQuery::execute(['idacct' => $idacct]);

            return response()->json($result, 200);
        } catch (Exception $e) {
            return $this->errorResponse($e);
        }
    }

    /**
     * Mark a single notification as read.
     */
    public function markRead(Request $request, $id): JsonResponse
    {
        try {
            $idacct = $request->user()->id;
            $result = MarkNotificationReadHandler::execute([
                'id' => (int) $id,
                'idacct' => $idacct,
            ]);

            return response()->json($result, 200);
        } catch (Exception $e) {
            return $this->errorResponse($e);
        }
    }

    /**
     * Mark all notifications as read (optional category scope).
     */
    public function markAllRead(Request $request): JsonResponse
    {
        try {
            $idacct = $request->user()->id;
            $result = MarkAllNotificationsReadHandler::execute([
                'idacct' => $idacct,
                'category' => $request->input('category'),
            ]);

            return response()->json($result, 200);
        } catch (Exception $e) {
            return $this->errorResponse($e);
        }
    }

    /**
     * Soft-delete/dismiss a notification.
     */
    public function dismiss(Request $request, $id): JsonResponse
    {
        try {
            $idacct = $request->user()->id;
            $result = DismissNotificationHandler::execute([
                'id' => (int) $id,
                'idacct' => $idacct,
            ]);

            return response()->json($result, 200);
        } catch (Exception $e) {
            return $this->errorResponse($e);
        }
    }

    /**
     * Get global settings and category channel preferences.
     */
    public function getSettings(Request $request): JsonResponse
    {
        try {
            $idacct = $request->user()->id;
            $result = GetNotificationSettingsQuery::execute(['idacct' => $idacct]);

            return response()->json($result, 200);
        } catch (Exception $e) {
            return $this->errorResponse($e);
        }
    }

    /**
     * Update global delivery options (DND, reminders, master toggles).
     */
    public function updateSettings(Request $request): JsonResponse
    {
        try {
            $idacct = $request->user()->id;
            $result = UpdateNotificationSettingsHandler::execute([
                'idacct' => $idacct,
                'settings' => $request->all(),
            ]);

            return response()->json($result, 200);
        } catch (Exception $e) {
            return $this->errorResponse($e);
        }
    }

    /**
     * Update per-category channel delivery preferences.
     */
    public function updatePreference(Request $request, $category): JsonResponse
    {
        try {
            $idacct = $request->user()->id;
            $params = array_merge($request->all(), [
                'idacct' => $idacct,
                'category' => $category,
            ]);

            $result = UpdateNotificationPreferencesHandler::execute($params);

            return response()->json($result, 200);
        } catch (Exception $e) {
            return $this->errorResponse($e);
        }
    }

    /**
     * Standard error response helper.
     */
    protected function errorResponse(Exception $e): JsonResponse
    {
        $code = (int) $e->getCode();
        if ($code < 400 || $code > 599) {
            $code = 400;
        }

        return response()->json([
            'message' => $e->getMessage(),
        ], $code);
    }
}
