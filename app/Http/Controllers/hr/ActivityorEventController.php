<?php

namespace App\Http\Controllers\hr;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreActivityEventRequest;
use App\Models\ActivityorEvents;
use App\Handlers\CompanyEvent\FileCompanyEventHandler;
use App\Handlers\CompanyEvent\UpdateCompanyEventHandler;
use App\Handlers\CompanyEvent\DeleteCompanyEventHandler;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;
use Exception;

class ActivityorEventController extends Controller
{
    /**
     * Display a paginated listing of activities and events.
     */
    public function index(Request $request)
    {
        try {
            $activities_events = ActivityorEvents::getActorEvents($request);

            return response()->json([
                'activities_events' => $activities_events,
            ]);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    /**
     * Store a newly created activity/event in storage.
     */
    public function store(StoreActivityEventRequest $request)
    {
        try {
            $validated = $request->validated();
            FileCompanyEventHandler::execute($validated, $request);

            return response()->json([
                'success' => true,
                'message' => 'Activity/Event created successfully.',
            ]);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    /**
     * Update the specified activity/event in storage.
     */
    public function update(StoreActivityEventRequest $request, $id)
    {
        try {
            $validated = $request->validated();
            UpdateCompanyEventHandler::execute($id, $validated, $request);

            return response()->json([
                'success' => true,
                'message' => 'Activity updated successfully.',
            ]);
        } catch (ModelNotFoundException $e) {
            return response()->json(['message' => 'Event not found.'], 404);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    /**
     * Remove the specified activity/event from storage.
     */
    public function destroy(Request $request, $id)
    {
        try {
            DeleteCompanyEventHandler::execute($id, $request);

            return response()->json([
                'message' => 'Event deleted successfully.',
            ]);
        } catch (ModelNotFoundException $e) {
            return response()->json(['message' => 'Event not found.'], 404);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }
}
