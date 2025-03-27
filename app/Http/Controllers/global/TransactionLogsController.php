<?php

namespace App\Http\Controllers\global;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TransactionLogsController extends Controller
{
    public function index(Request $request) {
        $module = $request->query('module');

        $action = $request->input('action');
        $datefrom = $request->input('datefrom');
        $dateto = $request->input('dateto');
        $entries = $request->input('entries', 10);

        $selectedColumns = ['ta.date', DB::raw("DATE_FORMAT(ta.time, '%h:%i %p') as time"), 'ta.module', 'ta.action', 'ta.oldvalue', 'ta.newvalue', 'us.fullname as createdby'];

        $query = DB::table('translog as ta')
                ->leftJoin('vw_accounts_details as us', 'ta.createdby', '=', 'us.id')
                ->select($selectedColumns)
                ->where('ta.module', '=', $module)
                ->orderBy('date', 'desc')
                ->orderBy('time', 'desc');

        if (isset($action)) {
            $query->where('action', 'like', "%{$action}%");
        }
        if (isset($datefrom) && isset($dateto)) {
            $query->whereBetween('date', [$datefrom, $dateto]);
        }

        $translog = $query->paginate($entries);

        return response()->json([
            'list' => $translog->total(),
            'translog' => $translog,
            'column' => count($selectedColumns)
        ]);
    }
}
