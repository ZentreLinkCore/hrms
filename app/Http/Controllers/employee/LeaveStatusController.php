<?php

namespace App\Http\Controllers\employee;

use App\Http\Controllers\Controller;
use App\Models\Company;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Queries\PayPeriod\HandlePayPeriodQuery;

class LeaveStatusController extends Controller
{
    public function index(Request $request) {
        $sort = $request->input('sort') ?? 'asc';
        $search = $request->input('search');
        $entries = $request->input('entries') ?? 10;
        
        $userId = Auth::id();

        $query = DB::table('app_leave')
                ->leftJoin('leaves', 'app_leave.idleave', '=', 'leaves.id')
                ->where('app_leave.idacct', '=', $userId)
                ->select('app_leave.docnumber', 'app_leave.date', 'app_leave.remarks', 'app_leave.file', 'app_leave.approvers', 'app_leave.status', 'app_leave.date_approve', 'app_leave.created_at', 'app_leave.cancelby', 'app_leave.cancel_reason', 'app_leave.cancel_at',
                        'app_leave.idshift', 'app_leave.hrs', 'app_leave.days', 'app_leave.idtimeleavetype', 'app_leave.idleave', 'app_leave.stime', 'app_leave.etime',
                        'leaves.type as lvname',
                        DB::raw("IF(app_leave.idtimeleavetype = 1, 'Whole Day', IF(app_leave.idtimeleavetype = 2, '1st Half', '2nd Half')) as dy_type"),
                        DB::raw("CONCAT(DATE_FORMAT(app_leave.stime, '%h:%i %p'), ' - ', DATE_FORMAT(app_leave.etime, '%h:%i %p')) as obt_logs"),
                        DB::raw("DATE_FORMAT(app_leave.date, '%M %e, %Y') as date_formatted"),
                        DB::raw("DATE_FORMAT(app_leave.date_approve, '%M %e, %Y') as date_approve_formatted"),
                        DB::raw("IF(app_leave.status = 1, 'Approved', IF(app_leave.status = 0, 'Pending', IF(app_leave.status = 2, 'Disapproved', 'Canceled'))) as status_name"))
                ->orderBy('app_leave.date', $sort);

        if($search) {
            $query->where(function ($q) use ($search) {
                $q->where(DB::raw("DATE_FORMAT(app_leave.date, '%M %e, %Y')"), 'like', "%{$search}%")
                ->orWhere('leaves.type', 'like', "%{$search}%")
                ->orWhere(DB::raw("IF(app_leave.idtimeleavetype = 1, 'Whole Day', IF(app_leave.idtimeleavetype = 2, '1st Half', '2nd Half'))"), 'like', "%{$search}%")
                ->orWhere('app_leave.remarks', 'like', "%{$search}%")
                ->orWhere(DB::raw("IF(app_leave.status = 1, 'Approved', IF(app_leave.status = 0, 'Pending', IF(app_leave.status = 2, 'Disapproved', 'Canceled')))"), 'like', "%{$search}%");
            });
        }

        $lvstat = $query->paginate($entries);

        foreach($lvstat as $lvappstat) {
            $lvappstat->lvstart = Carbon::parse($lvappstat->stime)->format('h:i A');
            $lvappstat->lvend   = Carbon::parse($lvappstat->etime)->format('h:i A');

            $lvappstat->canceledbyname = $lvappstat->cancelby
                ? DB::table('vw_accounts_details')->where('id', $lvappstat->cancelby)->first()?->fullname ?? 'Unknown'
                : null;

            $lvappstat->approvers = collect(json_decode($lvappstat->approvers ?? '[]'))->map(function ($approver) {
                $account = DB::table('vw_accounts_details')->find($approver->approver);

                return [
                    'id'            => $approver->id ?? $approver->approver ?? null,
                    'order'         => $approver->order ?? 1,
                    'status'        => match ((int)($approver->status ?? 0)) {
                        1 => 'Approved',
                        2 => 'Disapproved',
                        3 => 'Canceled',
                        default => 'Pending'
                    },
                    'approver_id'   => $approver->approver ?? null,
                    'approver_name' => $account->fullname ?? 'Unknown',
                    'date_approve'  => !empty($approver->date_approve)
                                        ? Carbon::parse($approver->date_approve)->format('Y-m-d')
                                        : null,
                ];
            });
        }

        $company = Company::getCompanyInfoPrint()->first();
        $accountname = DB::table('vw_accounts_details')->find($userId);

        return response()->json([
            'lvstat' => $lvstat,
            'company' => $company,
            'accountname' => $accountname?->fullname ?? 'Unknown',
            'payperiods' => HandlePayPeriodQuery::timesheet_periods(),
        ]);
    }
}