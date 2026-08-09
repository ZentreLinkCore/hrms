<?php

namespace App\Http\Controllers\employee;

use App\Http\Controllers\Controller;
use App\Models\Company;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Queries\PayPeriod\HandlePayPeriodQuery;

class OBTripStatusController extends Controller
{
    public function index(Request $request) {
        $sort = $request->input('sort') ?? 'asc';
        $search = $request->input('search');
        $entries = $request->input('entries') ?? 10;
        
        $userId = Auth::id();

        $query = DB::table('app_obt')
                ->where('idacct', '=', $userId)
                ->select('docnumber', 'date', 'remarks', 'file', 'approvers', 'status', 'date_approve', 'created_at', 'cancelby', 'cancel_reason', 'cancel_at',
                        'idshift', 'hrs', 'obt_type', 'stime', 'etime',
                        DB::raw("CONCAT(DATE_FORMAT(stime, '%h:%i %p'), ' - ', DATE_FORMAT(etime, '%h:%i %p')) as obt_logs"),
                        DB::raw("DATE_FORMAT(date, '%M %e, %Y') as date_formatted"),
                        DB::raw("DATE_FORMAT(date_approve, '%M %e, %Y') as date_approve_formatted"),
                        DB::raw("IF(status = 1, 'Approved', IF(status = 0, 'Pending', IF(status = 2, 'Disapproved', 'Canceled'))) as status_name"))
                ->orderBy('date', $sort);

        if($search) {
            $query->where(function ($q) use ($search) {
                $q->where(DB::raw("DATE_FORMAT(date, '%M %e, %Y')"), 'like', "%{$search}%")
                ->orWhere(DB::raw("CONCAT(DATE_FORMAT(stime, '%h:%i %p'), ' - ', DATE_FORMAT(etime, '%h:%i %p'))"), 'like', "%{$search}%")
                ->orWhere('obt_type', 'like', "%{$search}%")
                ->orWhere('remarks', 'like', "%{$search}%")
                ->orWhere(DB::raw("IF(status = 1, 'Approved', IF(status = 0, 'Pending', IF(status = 2, 'Disapproved', 'Canceled')))"), 'like', "%{$search}%");
            });
        }

        $obtstat = $query->paginate($entries);

        foreach($obtstat as $obtappstat) {
            $obtappstat->obtstart = Carbon::parse($obtappstat->stime)->format('h:i A');
            $obtappstat->obtend   = Carbon::parse($obtappstat->etime)->format('h:i A');

            $obtappstat->canceledbyname = $obtappstat->cancelby
                ? DB::table('vw_accounts_details')->where('id', $obtappstat->cancelby)->first()?->fullname ?? 'Unknown'
                : null;

            $obtappstat->approvers = collect(json_decode($obtappstat->approvers ?? '[]'))->map(function ($approver) {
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
            'obtstat' => $obtstat,
            'company' => $company,
            'accountname' => $accountname?->fullname ?? 'Unknown',
            'payperiods' => HandlePayPeriodQuery::timesheet_periods(),
        ]);
    }
}