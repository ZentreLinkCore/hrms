<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Queries\Ai\GetAiHealthQuery;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class AiHealthController extends Controller
{
    /** Roles allowed to read the AI assistant's failure record. */
    private const ADMIN_ROLES = [1, 7];

    /** Widest range the aggregates will scan in one request. */
    private const MAX_RANGE_DAYS = 90;

    /**
     * Failure, denial, and latency summary for the AI assistant.
     */
    public function index(Request $request)
    {
        $user = $request->user();

        if (! $user || ! in_array((int) $user->role_access, self::ADMIN_ROLES, true)) {
            return response()->json(['message' => 'You do not have permission to perform this action.'], 403);
        }

        $validator = Validator::make($request->all(), [
            'start' => 'required|date',
            'end' => 'required|date|after_or_equal:start',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $start = Carbon::parse($request->input('start'));
        $end = Carbon::parse($request->input('end'));

        if ($start->diffInDays($end) > self::MAX_RANGE_DAYS) {
            return response()->json([
                'errors' => ['end' => ['The date range must not exceed '.self::MAX_RANGE_DAYS.' days.']],
            ], 422);
        }

        try {
            $health = GetAiHealthQuery::execute([
                'start' => $start->toDateString(),
                'end' => $end->toDateString(),
            ]);

            return response()->json($health, 200);
        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }
}
