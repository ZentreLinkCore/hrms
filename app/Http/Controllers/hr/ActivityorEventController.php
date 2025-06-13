<?php

namespace App\Http\Controllers\hr;

use App\Models\ActivityorEvents;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreActivityEventRequest;
use App\Models\TransLog;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ActivityorEventController extends Controller
{
    public function index(Request $request) {

        $activities_events = ActivityorEvents::getActorEvents($request);

        return response()->json([
            'activities_events' => $activities_events,
        ],200);
    }

    public function store(StoreActivityEventRequest $request) {
        $validated = $request->validated();

        if ($validated) {
            DB::transaction(function () use ($validated, $request) {
                $formattedTimeStart = null;
                if (!empty($request['time_start'])) {
                    $formattedTimeStart = Carbon::parse($request['time_start'])->format('H:i:s');
                }

                $fileName = null;
                if ($request->hasFile('file')) {
                    $file = $request->file('file');
                    $originalFilename = $file->getClientOriginalName();
                    $path = public_path('assets/documents/activity_events');

                    if (!file_exists($path)) {
                        mkdir($path, 0777, true);
                    }

                    $file->move($path, $originalFilename);
                    $fileName = $originalFilename;
                }

                $activityEvent = ActivityorEvents::create([
                    'title' => $validated['title'],
                    'description' => $validated['description'],
                    'start_date' => $validated['start_date'],
                    'end_date' => $validated['end_date'],
                    'file' => $fileName,
                    'location' => $validated['location'],
                    'organizer' => $validated['organizer'],
                    'time_start' => $formattedTimeStart,
                    'created_by' => Auth::id(),
                ]);

                $newValue = "Activity/Event: ".$validated['title'].", Duration: ".$validated['start_date']." - ".$validated['end_date']."" ;

                if ($activityEvent) {
                    $userName = optional(Auth::user())->fname . ' ' . optional(Auth::user())->lname ?? 'Unknown User';
                    $description = "$userName created Activity/Event: " . $activityEvent->title;
                    TransLog::logAction($description,'-', $newValue, 'HR Access', $request, 0);
                }
            });
            return response()->json([
                'success' => true,
                'message' => 'Activity/Event created successfully.'
            ]);
        }
    }

    public function update(StoreActivityEventRequest $request, $id) {
        $validated = $request->validated();

        if($validated) {
            DB::transaction(function() use ($validated, $request, $id){
                $actevents = ActivityorEvents::findOrFail($id);
                $oldValues = clone $actevents;

                $fileName = $actevents->file;
                if ($request->hasFile('file')) {
                    $file = $request->file('file');
                    $originalFilename = $file->getClientOriginalName();
                    $path = public_path('assets/documents/activity_events');

                    if (!file_exists($path)) {
                        mkdir($path, 0777, true);
                    }

                    $file->move($path, $originalFilename);
                    $fileName = $originalFilename;
                }

                $actevents->update([
                    'title' => $validated['title'],
                    'description' => $validated['description'],
                    'start_date' => $validated['start_date'],
                    'end_date' => $validated['end_date'],
                    'file' => $fileName,
                    'location' => $validated['location'],
                    'organizer' => $validated['organizer'],
                    'time_start' => $request['time_start'],
                ]);

                if($actevents->wasChanged()) {
                    $changes = [
                        'Title for the Event "'.$validated['title'].'" Updated.' => [$oldValues->title, $validated['title']],
                        'Description for the Event "'.$validated['title'].'" Updated.' => [$oldValues->description, $validated['description']],
                        'Start Date for the Event "'.$validated['title'].'" Updated.' => [$oldValues->start_date, $validated['start_date']],
                        'End Date for the Event "'.$validated['title'].'" Updated.' => [$oldValues->end_date, $validated['end_date']],
                        'File for the Event "'.$validated['title'].'" Updated.' => [$oldValues->file, $fileName],
                        'Location for the Event "'.$validated['title'].'" Updated.' => [$oldValues->location, $validated['location']],
                        'Organizer for the Event "'.$validated['title'].'" Updated.' => [$oldValues->organizer, $validated['organizer']],
                        'Time Start for the Event "'.$validated['title'].'" Updated.' => [$oldValues->time_start, $request['time_start']],
                    ];

                    foreach ($changes as $action => [$oldVal, $newVal]) {
                        if ((string) $oldVal !== (string) $newVal) {
                            TransLog::logAction($action, $oldVal, $newVal, 'HR Access', $request, 1);
                        }
                    }
                }
            });

            return response()->json([
                'success' => true,
                'message' => 'Activity updated successfully.'
            ]);
        }
    }

    public function destroy(Request $request, $id) {
        DB::transaction(function () use ($request, $id) {
            $activityEvent = ActivityorEvents::findOrFail($id);

            $activityEvent->delete();

            $user = Auth::user();
            $userName = $user ? $user->fname . ' ' . $user->lname : 'Unknown User';

            $actEventLabel = $activityEvent->title;
            $description = "$userName deleted position → $actEventLabel";
            
            TransLog::logAction($description, '', '', 'HR Access', $request, 2);
        });
    }
}
