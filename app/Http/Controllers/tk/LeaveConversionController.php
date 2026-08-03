<?php

namespace App\Http\Controllers\tk;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Account;
use App\Models\Leave;
use App\Models\AccountLeave;
use App\Models\AppLeave;
use App\Queries\Leave\GetLeaveConversionPeriodQuery;
use App\Queries\Leave\GetLeaveConversionRequestsQuery;
use App\Queries\Leave\GetLeaveTypesQuery;
use App\Queries\Leave\GetLeaveTypeAuditLogsQuery;
use App\Handlers\Leave\SubmitLeaveConversionRequestHandler;
use App\Handlers\Leave\ProcessLeaveConversionRequestHandler;
use App\Handlers\Leave\UpdateLeaveTypeConfigHandler;
use App\Handlers\Leave\UpdateLeaveConversionPeriodHandler;
use Exception;
use Illuminate\Support\Facades\DB;

class LeaveConversionController extends Controller
{
    public function getPeriod()
    {
        try {
            $data = GetLeaveConversionPeriodQuery::execute();
            return response()->json($data);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    public function getPeriodHistory()
    {
        try {
            $data = \App\Queries\Leave\GetPeriodHistoryQuery::execute();
            return response()->json($data);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    public function updatePeriodStatus(Request $request)
    {
        try {
            $data = UpdateLeaveConversionPeriodHandler::execute($request->all());
            return response()->json($data);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    public function getRequests(Request $request)
    {
        try {
            $data = GetLeaveConversionRequestsQuery::execute($request->all());
            return response()->json(['data' => $data]);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    public function submitRequest(Request $request)
    {
        try {
            $data = SubmitLeaveConversionRequestHandler::execute($request->all());
            return response()->json($data);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    public function processRequest(Request $request)
    {
        try {
            $data = ProcessLeaveConversionRequestHandler::execute($request->all());
            return response()->json($data);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    public function getLeaveTypes()
    {
        try {
            $data = GetLeaveTypesQuery::execute();
            return response()->json($data);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    public function updateLeaveTypeConfig(Request $request)
    {
        try {
            $data = UpdateLeaveTypeConfigHandler::execute($request->all());
            return response()->json($data);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    public function getLeaveTypeAuditLogs()
    {
        try {
            $data = GetLeaveTypeAuditLogsQuery::execute();
            return response()->json($data);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    public function getEmployeeProfile()
    {
        try {
            $user = Auth::user();
            if (!$user) {
                return response()->json(['message' => 'Unauthorized'], 401);
            }
            
            $profile = $this->getEmployeeDetailsData($user);
            return response()->json($profile);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    public function getAllEmployees()
    {
        try {
            $accounts = Account::where('status', 1)->where('id', '<>', 1)->get();
            $data = $accounts->map(function ($acc) {
                return $this->getEmployeeDetailsData($acc);
            });
            return response()->json($data);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    private function getEmployeeDetailsData($account)
    {
        $details = DB::table('vw_accounts_details')->where('id', $account->id)->first();

        $dailyRate = $details && $details->salary ? (float)($details->salary / 22) : 2500.00;
        $position = $details ? $details->position : 'Employee';
        $unit = $details ? $details->unit : 'Operations';

        // Fetch balances for vacation and sick leaves
        $balances = [];
        $leaves = Leave::whereIn('alias', ['VL', 'SL', 'vacation', 'sick'])->get();
        foreach ($leaves as $lv) {
            $accountLeave = AccountLeave::where('idacct', $account->id)
                ->where('idleave', $lv->id)
                ->first();

            $leaveCounts = AppLeave::where('idacct', $account->id)
                ->where('idleave', $lv->id)
                ->selectRaw('SUM(CASE WHEN `status` = 1 THEN 1 ELSE 0 END) AS used')
                ->selectRaw('SUM(CASE WHEN `status` = 0 THEN 1 ELSE 0 END) AS pending')
                ->first();

            $used = $leaveCounts ? ($leaveCounts->used ?? 0) : 0;
            $pending = $leaveCounts ? ($leaveCounts->pending ?? 0) : 0;
            $conversion = $accountLeave ? ($accountLeave->conversion ?? 0) : 0;

            $entitle = $accountLeave ? ($accountLeave->entitle ?? 0) : 0;
            $balance = $entitle - ($used + $pending + $conversion);

            $balances[strtolower($lv->alias)] = (float)$balance;
        }

        // Fallbacks for standard names used in UI (vacation, sick)
        if (!isset($balances['vacation']) && isset($balances['vl'])) {
            $balances['vacation'] = $balances['vl'];
        }
        if (!isset($balances['sick']) && isset($balances['sl'])) {
            $balances['sick'] = $balances['sl'];
        }

        // Add defaults if missing
        if (!isset($balances['vacation'])) $balances['vacation'] = 15.0;
        if (!isset($balances['sick'])) $balances['sick'] = 10.0;

        return [
            'empid' => $account->empid,
            'fullname' => $account->fname . ' ' . $account->lname,
            'position' => $position,
            'unit' => $unit,
            'dailyRate' => round($dailyRate, 2),
            'balances' => $balances
        ];
    }
}
