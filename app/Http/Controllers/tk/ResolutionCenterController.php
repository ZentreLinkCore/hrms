<?php

namespace App\Http\Controllers\tk;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Domain\Queries\tk\GetExceptionsQuery;
use App\Domain\Queries\tk\GetDisputesQuery;
use App\Domain\Queries\tk\GetResolutionStatisticsQuery;
use App\Domain\Handlers\tk\ResolveExceptionHandler;
use App\Domain\Handlers\tk\ProcessDisputeHandler;
use App\Domain\Handlers\tk\RunAutoAuditScanHandler;
use Exception;

class ResolutionCenterController extends Controller
{
    /**
     * Get system-generated attendance exceptions.
     */
    public function getExceptions(Request $request)
    {
        try {
            $data = GetExceptionsQuery::execute($request->all());
            return response()->json([
                'success' => true,
                'data' => $data,
                'total' => count($data)
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 400);
        }
    }

    /**
     * Get employee disputes list.
     */
    public function getDisputes(Request $request)
    {
        try {
            $data = GetDisputesQuery::execute($request->all());
            return response()->json([
                'success' => true,
                'data' => $data,
                'total' => count($data)
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 400);
        }
    }

    /**
     * Resolve exception.
     */
    public function resolveException(Request $request, $id)
    {
        try {
            $data = ResolveExceptionHandler::execute([
                'id' => $id,
                'payload' => $request->all()
            ]);
            return response()->json($data);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 400);
        }
    }

    /**
     * Process dispute status change or log timeline messages.
     */
    public function processDispute(Request $request, $id)
    {
        try {
            $status = $request->input('status');
            $details = $request->input('details', []);
            $data = ProcessDisputeHandler::execute([
                'id' => $id,
                'status' => $status,
                'details' => $details
            ]);
            return response()->json($data);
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
    public function getStatistics()
    {
        try {
            $data = GetResolutionStatisticsQuery::execute();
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
     * Run simulated auto audit scan.
     */
    public function runAutoAuditScan()
    {
        try {
            $data = RunAutoAuditScanHandler::execute();
            return response()->json($data);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 400);
        }
    }
}
