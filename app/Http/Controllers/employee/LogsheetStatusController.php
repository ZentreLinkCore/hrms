<?php

namespace App\Http\Controllers\employee;

use App\Http\Controllers\Controller;
use App\Http\Controllers\global\GlobalController;
use App\Models\Shift;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LogsheetStatusController extends Controller
{
    public function index(Request $request) {
        $sort = $request->input('sort') ?? 'asc';
        $search = $request->input('search');
        $entries = $request->input('entries') ?? 10;
        
        $userId = Auth::id();

        $query = DB::table('app_adjustment')
                ->where('idacct', '=', $userId)
                ->select('docnumber', 'idshift', 'remarks', 'status', 'date', 'created_at', 'hrs', 'file', 'approvers',
                        DB::raw("DATE_FORMAT(date, '%M %e, %Y') as date_formatted"),
                        DB::raw("DATE_FORMAT(date_approve, '%M %e, %Y') as date_approve_formatted"),
                        DB::raw("IF(status = 1, 'Approved', IF(status = 0, 'Pending', IF(status = 2, 'Disapproved', 'Canceled'))) as status_name"),
                        DB::raw("CONCAT(DATE_FORMAT(stime, '%l:%i %p'), ' - ', DATE_FORMAT(etime, '%l:%i %p')) as actuallogs"))
                ->orderBy('date', $sort);

        if($search) {
            $query->where(function ($q) use ($search) {
                $q->where(DB::raw("DATE_FORMAT(date, '%M %e, %Y')"), 'like', "%{$search}%")
                ->orWhere(DB::raw("DATE_FORMAT(date_approve, '%M %e, %Y')"), 'like', "%{$search}%")
                ->orWhere(DB::raw("IF(status = 1, 'Approved', IF(status = 0, 'Pending', IF(status = 2, 'Disapproved', 'Canceled')))"), 'like', "%{$search}%")
                ->orWhere(DB::raw("CONCAT(DATE_FORMAT(stime, '%l:%i %p'), ' - ', DATE_FORMAT(etime, '%l:%i %p'))"), 'like', "%{$search}%");
            });
        }

        $logsheetstat = $query->paginate($entries);

        foreach($logsheetstat as $logsheet) {
            if (isset($logsheet->idshift)) {
                $logsheet->shiftname = Shift::getShiftName($logsheet->idshift);
            }

            if (!empty($logsheet->approvers)) {
                $logsheet->approvers = collect(json_decode($logsheet->approvers))->map(function ($approver) {
                    $account = DB::table('vw_accounts_details')
                                ->where('id', $approver->approver)
                                ->first();

                    return [
                        'id'            => $approver->id,
                        'order'         => $approver->order,
                        'status'        => match ($approver->status) {
                            1 => 'Approved',
                            2 => 'Disapproved',
                            3 => 'Canceled',
                            default => 'Pending'
                        },
                        'approver_id'   => $approver->approver,
                        'approver_name' => $account?->empname ?? 'Unknown'
                    ];
                });
            } else {
                $logsheet->approvers = [];
            }
        }


        return response()->json([
            'logsheetstat' => $logsheetstat
        ]);
    }
}
