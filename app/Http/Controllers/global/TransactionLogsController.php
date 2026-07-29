<?php

namespace App\Http\Controllers\global;

use App\Http\Controllers\Controller;
use App\Queries\TransactionLog\GetTransactionLogsQuery;
use Illuminate\Http\Request;
use Exception;

class TransactionLogsController extends Controller
{
    /**
     * Get system-wide audit transaction logs with filters.
     */
    public function index(Request $request)
    {
        try {
            $data = GetTransactionLogsQuery::execute($request->all());
            return response()->json($data, 200);
        } catch (Exception $e) {
            return response()->json([
                'message' => $e->getMessage()
            ], 400);
        }
    }
}
