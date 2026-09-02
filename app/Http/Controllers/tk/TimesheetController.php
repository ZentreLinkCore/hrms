<?php

namespace App\Http\Controllers\tk;

use App\Models\PayPeriod;
use App\Models\Timesheet;
use Illuminate\Http\Request;
use App\Models\AccountDetailVW;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Handlers\HandleGlobal;
use App\Handlers\Timesheet\HandleTimesheet;
use App\Queries\PayPeriod\HandlePayPeriodQuery;
use Exception;

class TimesheetController extends Controller
{
    public function index(Request $request)
    {
        try {
            $req = $request->all();
            if (isset($req['params']) && is_array($req['params'])) {
                $req = array_merge($req, $req['params']);
            }
            
            if (empty($req['empid']) || (isset($req['portal']) && $req['portal'] == 'emp')) {
                $idacct = Auth::id();
                if ($idacct) {
                    $account = AccountDetailVW::where('id', $idacct)->first();
                    if ($account && !empty($account->empid)) {
                        $req['empid'] = $account->empid;
                    }
                }
            }
            
            $cutoff_period = HandlePayPeriodQuery::handlePeriod($req);
            $filter['positions'] = HandleGlobal::getFilterPosition();
                    
            $timesheets = [];
            if (isset($req['empid']) && $req['empid']) {
                $timesheets = HandleTimesheet::timesheet_details($cutoff_period, $req['empid']);

                // If page/limit is requested (e.g., mobile lazy pagination), chunk the daily records
                if (isset($req['limit']) || isset($req['page'])) {
                    $page = max((int)($req['page'] ?? 1), 1);
                    $limit = max((int)($req['limit'] ?? 5), 1);
                    $allRecords = $timesheets['timesheet_records'] ?? [];
                    $totalRecords = count($allRecords);
                    $offset = ($page - 1) * $limit;
                    $pagedRecords = array_slice($allRecords, $offset, $limit);

                    $timesheets['timesheet_records'] = array_values($pagedRecords);
                    $timesheets['pagination'] = [
                        'current_page' => $page,
                        'per_page' => $limit,
                        'total' => $totalRecords,
                        'has_more' => ($offset + $limit) < $totalRecords,
                        'total_pages' => (int)ceil($totalRecords / $limit),
                    ];
                }
            }
           
            $rawPeriods = HandlePayPeriodQuery::rawTimesheetPeriods();
            $periodsList = $rawPeriods->map(function ($pp) {
                $pStart = date('M d', strtotime($pp->period_start));
                $pEnd = date('M d, Y', strtotime($pp->period_end));
                $payDate = $pp->paydate ? date('M d, Y', strtotime($pp->paydate)) : 'End of Period';
                return [
                    'id' => $pp->id,
                    'period_start' => $pp->period_start,
                    'period_end' => $pp->period_end,
                    'check_period_flag' => $pp->tk_process_status == 0 ? 'Y' : 'N',
                    'paydate' => $payDate,
                    'formatted' => "{$pStart} - {$pEnd}",
                ];
            })->values()->toArray();

            if (isset($cutoff_period['period_start']) && isset($cutoff_period['period_end'])) {
                $pStart = date('M d', strtotime($cutoff_period['period_start']));
                $pEnd = date('M d, Y', strtotime($cutoff_period['period_end']));
                $cutoff_period['formatted'] = "{$pStart} - {$pEnd}";
                if (empty($cutoff_period['paydate'])) {
                    $matchingPp = $rawPeriods->firstWhere('id', $cutoff_period['id'] ?? null);
                    $cutoff_period['paydate'] = $matchingPp && $matchingPp->paydate 
                        ? date('M d, Y', strtotime($matchingPp->paydate))
                        : 'End of Period';
                }
            }
           
            return response()->json([
                'period' => $cutoff_period,
                'timesheets' => $timesheets,
                'periods' => $periodsList,
            ], 200);
        } catch (Exception $e) {
            Log::error('Error fetching timesheet details: ' . $e->getMessage());
            return response()->json([
                'message' => $e->getMessage()
            ], 400);
        }
    }
}

