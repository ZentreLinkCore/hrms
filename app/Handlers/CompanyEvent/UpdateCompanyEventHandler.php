<?php

namespace App\Handlers\CompanyEvent;

use App\Handlers\Handler;
use App\Models\ActivityorEvents;
use App\Models\Announcement;
use App\Models\TransLog;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Exception;

class UpdateCompanyEventHandler extends Handler
{
    /**
     * Update an existing company activity or event inside a database transaction.
     *
     * @param int|string $id
     * @param array $params Validated request data
     * @param \Illuminate\Http\Request|null $request
     * @return \App\Models\ActivityorEvents
     */
    public static function execute($id, $params = [], $request = null)
    {
        return DB::transaction(function () use ($id, $params, $request) {
            $actevents = ActivityorEvents::findOrFail($id);
            $oldValues = clone $actevents;

            $formattedTimeStart = $actevents->time_start;
            if (array_key_exists('time_start', $params) && !empty($params['time_start'])) {
                try {
                    $formattedTimeStart = Carbon::parse($params['time_start'])->format('H:i:s');
                } catch (Exception $e) {
                    $formattedTimeStart = $params['time_start'];
                }
            }

            $fileName = $actevents->file;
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

            $actevents->update([
                'title'       => $params['title'] ?? $actevents->title,
                'description' => array_key_exists('description', $params) ? $params['description'] : $actevents->description,
                'start_date'  => $params['start_date'] ?? $actevents->start_date,
                'end_date'    => array_key_exists('end_date', $params) ? $params['end_date'] : $actevents->end_date,
                'file'        => $fileName,
                'location'    => array_key_exists('location', $params) ? $params['location'] : $actevents->location,
                'organizer'   => array_key_exists('organizer', $params) ? $params['organizer'] : $actevents->organizer,
                'time_start'  => $formattedTimeStart,
            ]);

            if ($actevents->wasChanged()) {
                $eventTitle = $actevents->title;
                $changes = [
                    'Title for the Event "' . $eventTitle . '" Updated.' => [$oldValues->title, $actevents->title],
                    'Description for the Event "' . $eventTitle . '" Updated.' => [$oldValues->description, $actevents->description],
                    'Start Date for the Event "' . $eventTitle . '" Updated.' => [$oldValues->start_date, $actevents->start_date],
                    'End Date for the Event "' . $eventTitle . '" Updated.' => [$oldValues->end_date, $actevents->end_date],
                    'File for the Event "' . $eventTitle . '" Updated.' => [$oldValues->file, $fileName],
                    'Location for the Event "' . $eventTitle . '" Updated.' => [$oldValues->location, $actevents->location],
                    'Organizer for the Event "' . $eventTitle . '" Updated.' => [$oldValues->organizer, $actevents->organizer],
                    'Time Start for the Event "' . $eventTitle . '" Updated.' => [$oldValues->time_start, $formattedTimeStart],
                ];

                foreach ($changes as $action => [$oldVal, $newVal]) {
                    if ((string) $oldVal !== (string) $newVal) {
                        TransLog::logAction($action, (string) $oldVal, (string) $newVal, 'HR Access', $request, 1);
                    }
                }
            }

            // Sync the linked announcement by title (best-effort: update the most recent match)
            $linkedAnnouncement = Announcement::where('title', $oldValues->title)
                ->where('category', 'Company Event')
                ->latest()
                ->first();

            if ($linkedAnnouncement) {
                $linkedAnnouncement->update([
                    'title'        => $actevents->title,
                    'content'      => $actevents->description ?? $actevents->title,
                    'published_at' => $actevents->start_date,
                ]);
            }

            return $actevents;
        });
    }
}
