<?php

namespace App\Http\Controllers\tk;

use App\Http\Controllers\Controller;
use App\Domain\Queries\tk\GetLeaveBalancesQuery;
use App\Domain\Queries\tk\GetLeaveUsageQuery;
use App\Domain\Queries\tk\GetLedgerHistoryQuery;
use App\Domain\Handlers\tk\AdjustLeaveCreditsHandler;
use Illuminate\Http\Request;
use Exception;

class LeaveRecordsController extends Controller
{
    public function balances(Request $request)
    {
        try {
            $data = GetLeaveBalancesQuery::execute($request->all());
            return response()->json([
                'data' => $data,
                'total' => count($data)
            ]);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    public function usage(Request $request)
    {
        try {
            $data = GetLeaveUsageQuery::execute($request->all());
            return response()->json([
                'data' => $data,
                'total' => count($data)
            ]);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    public function ledgerHistory(Request $request)
    {
        try {
            $data = GetLedgerHistoryQuery::execute($request->all());
            return response()->json($data);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    public function adjust(Request $request)
    {
        try {
            $result = AdjustLeaveCreditsHandler::execute($request->all());
            return response()->json([
                'success' => true,
                'updatedBalances' => $result
            ]);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }
}
