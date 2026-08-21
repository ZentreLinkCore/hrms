<?php

namespace App\Handlers\CompanyEvent;

use App\Handlers\Handler;
use App\Models\ActivityorEvents;
use App\Models\Announcement;
use App\Models\TransLog;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DeleteCompanyEventHandler extends Handler
{
    /**
     * Delete an existing company activity or event inside a database transaction.
     *
     * @param int|string $id
     * @param \Illuminate\Http\Request|null $request
     * @return bool
     */
    public static function execute($id, $request = null)
    {
        return DB::transaction(function () use ($id, $request) {
            $activityEvent = ActivityorEvents::findOrFail($id);
            $eventTitle = $activityEvent->title;

            $activityEvent->delete();

            // Deactivate the linked announcement (best-effort match by title + category)
            Announcement::where('title', $eventTitle)
                ->where('category', 'Company Event')
                ->update(['status' => 0]);

            $user = Auth::user();
            $userName = $user ? ($user->fname . ' ' . $user->lname) : 'Unknown User';
            $description = "$userName deleted Activity/Event: $eventTitle";

            TransLog::logAction($description, '', '', 'HR Access', $request, 2);

            return true;
        });
    }
}
