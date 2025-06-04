<?php

namespace App\Http\Controllers\employee;

use App\Http\Controllers\Controller;
use App\Http\Controllers\global\GlobalController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LogsheetStatusController extends Controller
{
    // public function index(Request $request) {
    //     $status = $request->input('status');
    //     $datefilefrom = $request->input('datefilefrom');
    //     $datefileto = $request->input('datefileto');
    //     $userId = Auth::id();
    //     $entries = $request->input('entries', 10);

    //     $selectedColumns = ['idacct', 'date', 'stime', 'etime', 'remarks', 'approver1', 'approver1_at', 'approver1_stat',
    //                         'approver2', 'approver2_at', 'approver2_stat', 'approver3', 'approver3_at', 'approver3_stat',
    //                         'approver4', 'approver4_at', 'approver4_stat', 'approver5', 'approver5_at', 'approver5_stat',
    //                         'date_approve', 'status'];

    //     $query = DB::table('app_adjustment')
    //             ->select($selectedColumns)
    //             ->whereNull('cancelby')
    //             ->where('idacct', '=', $userId)
    //             ->orderBy('date', 'desc');
    //     if (isset($status)) {
    //         $query->where('status', $status);
    //     }
    //     if (isset($datefilefrom) && isset($datefileto)) {
    //         $query->whereBetween('date', [$datefilefrom, $datefileto]);
    //     }

    //     $logsheet = $query->paginate($entries);
        
    //     $filter['empname'] = GlobalController::getFilterEmpname();

    //     foreach ($logsheet as $logsheets) {
    //         for ($i = 1; $i <= 5; $i++) {
    //             $approverKey = "approver{$i}";
    //             $approverNameKey = "approver{$i}_name";
                
    //             if (isset($logsheets->$approverKey)) {
    //                 $values = array_column($filter['empname'], 'id');
    //                 $index = array_search($logsheets->$approverKey, $values);
    //                 if ($index !== false) {
    //                     $logsheets->$approverNameKey = $filter['empname'][$index]['text'];
    //                 }
    //             }
    //         }

    //         if (isset($logsheets->stime)) {
    //             $stime = \Carbon\Carbon::createFromFormat('H:i:s', $logsheets->stime)->format('g:i A');
    //             $logsheets->stime = $stime;
    //         }
    //         if (isset($logsheets->etime)) {
    //             $etime = \Carbon\Carbon::createFromFormat('H:i:s', $logsheets->etime)->format('g:i A');
    //             $logsheets->etime = $etime;
    //         }

    //         if ($logsheets->status == 1) {
    //             $logsheets->statname = 'Approved';
    //         } elseif ($logsheets->status == 2) {
    //             $logsheets->statname = 'Disapproved';
    //         } else {
    //             $logsheets->statname = $this->getPendingApproverStatus($logsheets);
    //         }
    //     }

    //     $empnameMap = [];
    //     foreach ($filter['empname'] as $emp) {
    //         $empnameMap[$emp['value']] = $emp['label'];
    //     }
    //     $currentUser = isset($empnameMap[$userId]) ? $empnameMap[$userId] : null;

    //     return response()->json([
    //         'list' => $logsheet->total(),
    //         'logsheet' => $logsheet,
    //         'column' => count($selectedColumns),
    //         'empname' => $currentUser
    //     ]);
    // }

    // private function getPendingApproverStatus($logsheets){
    //     for ($i = 1; $i <= 5; $i++) {
    //         $approverKey = "approver{$i}";
    //         $approverStatKey = "approver{$i}_stat";
            
    //         if (isset($logsheets->$approverKey) && isset($logsheets->$approverStatKey) && $logsheets->$approverStatKey == 3) {
    //             return "Pending Approver {$i}";
    //         }
    //     }

    //     return 'Pending Approver 5';
    // }

    public function index(Request $request) {
        $sort = $request->input('sort') ?? 'asc';
        $search = $request->input('search');
        $entries = $request->input('entries') ?? 10;
        
        $userId = Auth::id();

        $query = DB::table('app_adjustment')
                ->leftJoin('vw_accounts_details', 'app_adjustment.idacct', '=', 'vw_accounts_details.id')
                ->where('app_adjustment.idacct', '=', $userId)
                ->select('app_adjustment.date', 'app_adjustment');
        
        $query->orderBy('vw_accounts_details.lname', $sort ?? 'asc');

    }
}
