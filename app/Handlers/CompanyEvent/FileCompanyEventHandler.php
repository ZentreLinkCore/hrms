<?php

namespace App\Handlers\CompanyEvent;

use App\Handlers\Handler;
use App\Models\ActivityorEvents;
use App\Models\Announcement;
use App\Models\TransLog;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Exception;

class FileCompanyEventHandler extends Handler
{
    /**
     * File a new company activity or event inside a database transaction.
     * Also creates a corresponding Announcement so employees see the event
     * in their announcements feed.
     *
     * @param array $params Validated request data
     * @param \Illuminate\Http\Request|null $request The incoming HTTP request (for file uploads and IP tracking)
     * @return \App\Models\ActivityorEvents
     */
    public static function execute($params = [], $request = null)
    {
        return DB::transaction(function () use ($params, $request) {
            $formattedTimeStart = null;
            if (!empty($params['time_start'])) {
                try {
                    $formattedTimeStart = Carbon::parse($params['time_start'])->format('H:i:s');
                } catch (Exception $e) {
                    $formattedTimeStart = $params['time_start'];
                }
            }

            $fileName = null;
            if ($request && $request->hasFile('file')) {
                $file = $request->file('file');
                $originalFilename = $file->getClientOriginalName();
                $fileName = time() . '_' . $originalFilename;
                $path = public_path('assets/documents/activity_events');

                if (!file_exists($path)) {
                    mkdir($path, 0777, true);
                }

                $file->move($path, $fileName);
            }

            $activityEvent = ActivityorEvents::create([
                'title'       => $params['title'],
                'description' => $params['description'] ?? null,
                'start_date'  => $params['start_date'],
                'end_date'    => $params['end_date'] ?? $params['start_date'],
                'file'        => $fileName,
                'location'    => $params['location'] ?? null,
                'organizer'   => $params['organizer'] ?? null,
                'time_start'  => $formattedTimeStart,
                'created_by'  => Auth::id(),
            ]);

            $user = Auth::user();
            $userName = $user ? ($user->fname . ' ' . $user->lname) : 'HR Department';

            // Build a summary for the announcement
            $dateRange = $params['start_date'];
            $endDate   = $params['end_date'] ?? $params['start_date'];
            if ($endDate && $endDate !== $params['start_date']) {
                $dateRange .= ' – ' . $endDate;
            }

            $summaryParts = [];
            if (!empty($params['location'])) {
                $summaryParts[] = '📍 ' . $params['location'];
            }
            if ($formattedTimeStart) {
                $summaryParts[] = '🕐 ' . Carbon::parse($formattedTimeStart)->format('g:i A');
            }
            if (!empty($params['organizer'])) {
                $summaryParts[] = '🗂 Organized by ' . $params['organizer'];
            }

            $summary = implode('  ·  ', $summaryParts) ?: $params['title'];
            $content = $params['description'] ?? $summary;

            // Create the linked announcement (published = active, category = Company Event)
            $announcement = Announcement::create([
                'title'        => $params['title'],
                'category'     => 'Company Event',
                'importance'   => 'normal',
                'content'      => $content,
                'summary'      => $summary,
                'pinned'       => false,
                'idacct'       => Auth::id(),
                'author_name'  => $userName,
                'author_role'  => 'HR Department',
                'published_at' => $params['start_date'],
                'status'       => 1,
            ]);

            // Dispatch announcement.created notification to active employees (FR-12, AC-24)
            $recipientIds = \App\Actions\Notifications\ResolveNotificationRecipientsAction::execute([
                'scope' => 'all',
                'exclude_ids' => [Auth::id()],
            ]);
            \App\Actions\Notifications\CreateBatchNotificationsAction::execute(
                $recipientIds,
                'announcement.created',
                'announcements',
                $params['title'],
                $summary,
                [
                    'actor_idacct' => Auth::id(),
                    'resource_type' => 'announcement',
                    'resource_id' => $announcement->id ?? null,
                    'priority' => 'normal',
                ]
            );

            // Audit log
            $eventValue = "Activity/Event: " . $params['title'] . ", Duration: " . $params['start_date'] . " - " . $endDate;
            $logDescription = "$userName created Activity/Event: " . $activityEvent->title;
            TransLog::logAction($logDescription, '-', $eventValue, 'HR Access', $request, 0);

            return $activityEvent;
        });
    }
}
