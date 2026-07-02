<?php

namespace App\Http\Controllers\tk;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Domain\Queries\tk\GetNsdLogsQuery;
use App\Domain\Queries\tk\GetNsdStatsQuery;
use App\Domain\Queries\tk\GetNsdPolicyQuery;
use App\Domain\Handlers\tk\SaveNsdPolicyHandler;
use App\Domain\Handlers\tk\OverrideNsdLogHandler;
use App\Domain\Handlers\tk\RecalculateNsdPeriodHandler;
use Exception;
use Illuminate\Support\Facades\DB;

class NsdController extends Controller
{
    /**
     * Get Night Differential logs with filters.
     */
    public function index(Request $request)
    {
        try {
            $data = GetNsdLogsQuery::execute($request->all());
            return response()->json([
                'success' => true,
                'data' => $data
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 400);
        }
    }

    /**
     * Get statistics summary.
     */
    public function stats(Request $request)
    {
        try {
            $data = GetNsdStatsQuery::execute($request->all());
            return response()->json([
                'success' => true,
                'data' => $data
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 400);
        }
    }

    /**
     * Get NSD policy configuration.
     */
    public function getPolicy(Request $request)
    {
        try {
            $data = GetNsdPolicyQuery::execute($request->all());
            return response()->json([
                'success' => true,
                'data' => $data
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 400);
        }
    }

    /**
     * Update NSD policy configuration.
     */
    public function updatePolicy(Request $request)
    {
        try {
            $data = SaveNsdPolicyHandler::execute($request->all());
            return response()->json($data);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 400);
        }
    }

    /**
     * Override calculated NSD hours on a log.
     */
    public function overrideLog(Request $request)
    {
        try {
            $id = $request->input('id');
            $data = OverrideNsdLogHandler::execute(array_merge($request->all(), ['id' => $id]));
            return response()->json($data);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 400);
        }
    }

    /**
     * Recalculate NSD logs in the period.
     */
    public function recalculatePeriod(Request $request)
    {
        try {
            $data = RecalculateNsdPeriodHandler::execute($request->all());
            return response()->json($data);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 400);
        }
    }

    /**
     * Get departments list dynamically.
     */
    public function getDepartments(Request $request)
    {
        try {
            $depts = DB::table('vw_accounts_details')
                ->whereNotNull('unit')
                ->distinct()
                ->pluck('unit')
                ->toArray();

            if (empty($depts)) {
                $depts = ['Engineering', 'Operations', 'Sales', 'HR & Admin', 'Customer Support', 'Finance'];
            }

            // Ensure "All" is not in database distinct results since frontend handles filters,
            // but we add it to matching UI if required or just return clean list
            return response()->json([
                'success' => true,
                'data' => array_merge(['All'], $depts)
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 400);
        }
    }
}
