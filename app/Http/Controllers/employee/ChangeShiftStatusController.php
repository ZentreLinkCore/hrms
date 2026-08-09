<?php

namespace App\Http\Controllers\employee;

use App\Http\Controllers\Controller;
use App\Models\Company;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Queries\PayPeriod\HandlePayPeriodQuery;

class ChangeShiftStatusController extends Controller
{
    public function index(Request $request) {
        $sort = $request->input('sort') ?? 'asc';
        $search = $request->input('search');
        $entries = $request->input('entries') ?? 10;
        
        $userId = Auth::id();

        $query = DB::table('app_shift')
                ->leftJoin('shift as ol_sh', 'app_shift.oldshiftid', '=', 'ol_sh.id')
                ->leftJoin('shift as nw_sh', 'app_shift.newshiftid', '=', 'nw_sh.id')
                ->where('app_shift.idacct', '=', $userId)
                ->select('app_shift.docnumber', 'app_shift.oldshiftid', 'app_shift.newshiftid', 'app_shift.date',
                        'app_shift.remarks', 'app_shift.file', 'app_shift.approvers', 'app_shift.status', 'app_shift.date_approve',
                        'ol_sh.type as old_shift', 'nw_sh.type as new_shift', 'app_shift.created_at', 'app_shift.cancelby', 'app_shift.cancel_reason',
                        'app_shift.cancel_at',
                        DB::raw("DATE_FORMAT(app_shift.date, '%M %e, %Y') as date_formatted"),
                        DB::raw("DATE_FORMAT(app_shift.date_approve, '%M %e, %Y') as date_approve_formatted"),
                        DB::raw("IF(app_shift.status = 1, 'Approved', IF(app_shift.status = 0, 'Pending', IF(app_shift.status = 2, 'Disapproved', 'Canceled'))) as status_name"))
                ->orderBy('date', $sort);

        if($search) {
            $query->where(function ($q) use ($search) {
                $q->where(DB::raw("DATE_FORMAT(app_shift.date, '%M %e, %Y')"), 'like', "%{$search}%")
                ->orWhere('ol_sh.type', 'like', "%{$search}%")
                ->orWhere('nw_sh.type', 'like', "%{$search}%")
                ->orWhere('app_shift.remarks', 'like', "%{$search}%")
                ->orWhere(DB::raw("DATE_FORMAT(app_shift.date_approve, '%M %e, %Y')"), 'like', "%{$search}%")
                ->orWhere(DB::raw("IF(app_shift.status = 1, 'Approved', IF(app_shift.status = 0, 'Pending', IF(app_shift.status = 2, 'Disapproved', 'Canceled')))"), 'like', "%{$search}%");
            });
        }

        $csstat = $query->paginate($entries);

        foreach($csstat as $csappstat) {
            $csappstat->old_shift_name = $csappstat->old_shift ?? ($csappstat->oldshiftid ? Shift::getShiftName($csappstat->oldshiftid) : null) ?? 'Default Shift';
            $csappstat->new_shift_name = $csappstat->new_shift ?? ($csappstat->newshiftid ? Shift::getShiftName($csappstat->newshiftid) : null) ?? 'Requested Shift';
            $csappstat->old_shift = $csappstat->old_shift_name;
            $csappstat->new_shift = $csappstat->new_shift_name;

            $csappstat->canceledbyname = $csappstat->cancelby
                ? DB::table('vw_accounts_details')->where('id', $csappstat->cancelby)->first()?->fullname ?? 'Unknown'
                : null;

            $csappstat->approvers = collect(json_decode($csappstat->approvers ?? '[]'))->map(function ($approver) {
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
            'csstat' => $csstat,
            'company' => $company,
            'accountname' => $accountname?->fullname ?? 'Unknown',
            'payperiods' => HandlePayPeriodQuery::timesheet_periods(),
        ]);
    }
}