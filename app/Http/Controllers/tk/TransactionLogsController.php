<?php

namespace App\Http\Controllers\tk;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Queries\TransactionLog\GetTransactionLogsQuery;
use Exception;

class TransactionLogsController extends Controller
{
    /**
     * Get transaction/audit logs with filters.
     */
    public function index(Request $request)
    {
        try {
            $data = GetTransactionLogsQuery::execute($request->all());
            return response()->json($data);
        } catch (Exception $e) {
            return response()->json([
                'message' => $e->getMessage()
            ], 400);
        }
    }
}
