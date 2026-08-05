<?php

namespace App\Http\Controllers\tk;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Queries\Nsd\GetNsdLogsQuery;
use App\Queries\Nsd\GetNsdStatsQuery;
use App\Queries\Nsd\GetNsdPolicyQuery;
use App\Handlers\Nsd\SaveNsdPolicyHandler;
use App\Handlers\Nsd\OverrideNsdLogHandler;
use Exception;
use Illuminate\Support\Facades\DB;

class NsdController extends Controller
{
    /**
     * Get Night Differential logs with filters and pagination.
     */
    public function index(Request $request)
    {
        try {
            $result = GetNsdLogsQuery::execute($request->all());
            return response()->json([
                'success' => true,
                'data' => $result['data'],
                'total' => $result['total'],
                'current_page' => $result['current_page'],
                'last_page' => $result['last_page'],
                'per_page' => $result['per_page'],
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
