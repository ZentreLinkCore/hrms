<?php

namespace App\Http\Controllers\employee;

use App\Http\Controllers\Controller;
use App\Models\Shift;
use App\Models\Company;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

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
                        'cancelby', 'cancel_reason',
                        DB::raw("DATE_FORMAT(date, '%M %e, %Y') as date_formatted"),
                        DB::raw("DATE_FORMAT(date_approve, '%M %e, %Y') as date_approve_formatted"),
                        DB::raw("DATE_FORMAT(cancel_at, '%M %e, %Y') as canceled_date_formatted"),
                        DB::raw("IF(status = 1, 'Approved', IF(status = 0, 'Pending', IF(status = 2, 'Disapproved', 'Canceled'))) as status_name"),
                        DB::raw("CONCAT(DATE_FORMAT(stime, '%l:%i %p'), ' - ', DATE_FORMAT(etime, '%l:%i %p')) as actuallogs"))
                ->orderBy('date', $sort);

        if($search) {
            $query->where(function ($q) use ($search) {
                $q->where(DB::raw("DATE_FORMAT(date, '%M %e, %Y')"), 'like', "%{$search}%")
                ->orWhere('remarks', 'like', "%{$search}%")
                ->orWhere(DB::raw("DATE_FORMAT(date_approve, '%M %e, %Y')"), 'like', "%{$search}%")
                ->orWhere(DB::raw("IF(status = 1, 'Approved', IF(status = 0, 'Pending', IF(status = 2, 'Disapproved', 'Canceled')))"), 'like', "%{$search}%")
                ->orWhere(DB::raw("CONCAT(DATE_FORMAT(stime, '%l:%i %p'), ' - ', DATE_FORMAT(etime, '%l:%i %p'))"), 'like', "%{$search}%");
            });
        }

        $logsheetstat = $query->paginate($entries);

        foreach($logsheetstat as $logsheet) {
            $logsheet->shiftname = $logsheet->idshift ? Shift::getShiftName($logsheet->idshift) : null;
            $logsheet->canceledbyname = $logsheet->cancelby
                ? DB::table('vw_accounts_details')->where('id', $logsheet->cancelby)->first()?->fullname ?? 'Unknown'
                : null;

            $logsheet->approvers = collect(json_decode($logsheet->approvers ?? '[]'))->map(function ($approver) {
                $account = DB::table('vw_accounts_details')->find($approver->approver);

                return [
                    'id'            => $approver->id,
                    'order'         => $approver->order,
                    'status'        => match ($approver->status) {
                        0 => 'Pending',
                        1 => 'Approved',
                        2 => 'Disapproved',
                        3 => 'Canceled'
                    },
                    'approver_id'   => $approver->approver,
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
            'logsheetstat' => $logsheetstat,
            'company' => $company,
            'accountname' => $accountname?->fullname ?? 'Unknown',
        ]);
    }
}
