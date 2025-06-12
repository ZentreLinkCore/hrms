<?php

namespace App\Http\Controllers\hr;

use App\Models\ActivityorEvents;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ActivityorEventController extends Controller
{
    public function index(Request $request) {

        $activities_events = ActivityorEvents::getActorEvents($request);

        return response()->json([
            'activities_events' => $activities_events,
        ],200);
    }

    public function update(Request $request, $id)
    {
        $event = ActivityorEvents::find($id);

        if (!$event) {
            return response()->json([
                'success' => false,
                'message' => 'Event not found.'
            ], 404);
        }

        $data = $request->validate([
            'title' => 'sometimes|string|max:255',
            'description' => 'nullable|string',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'file' => 'nullable|string|max:255',
            'location' => 'nullable|string|max:255',
            'organizer' => 'nullable|string|max:255',
            'time_start' => 'nullable|date_format:H:i:s',
        ]);

        $event->update($data);

        return response()->json([
            'success' => true,
            'message' => 'Event updated successfully.',
            'event' => $event
        ], 200);
    }
}
