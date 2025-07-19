<?php

namespace App\Http\Controllers\hr;

use App\Models\ChangeRequest;
use App\Models\TransLog;
use App\Models\Company;
use App\Http\Controllers\Controller;
use App\Http\Controllers\global\GlobalController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ChangeReqApprvController extends Controller
{
    public function index(Request $request) {
        $sort = $request->input('sort') ?? 'desc';
        $search = $request->input('search');
        $entries = $request->input('entries') ?? 10;

        $filter['empname'] = GlobalController::getFilterEmpname();

        $query = DB::table('change_request')
                ->leftJoin('accounts', 'change_request.created_by', '=', 'accounts.id')
                ->leftJoin('accounts as approver', 'change_request.approved_by', '=', 'approver.id')
                ->leftJoin('accounts as canceled', 'change_request.cancelby', '=', 'canceled.id')
                ->select('change_request.id', 'change_request.docnumber', 'change_request.created_by as idacct', 'change_request.old_data', 'change_request.new_data', 'change_request.status',
                    'change_request.approved_by', 'change_request.date_approve', 'accounts.pic', 'accounts.empid',
                    DB::raw("CONCAT(accounts.lname, ', ', accounts.fname, ' ', LEFT(accounts.mname, 1), '.') as empname"),
                    DB::raw("CONCAT(approver.lname, ', ', approver.fname, ' ', LEFT(approver.mname, 1), '.') as approver_name"),
                    DB::raw("CONCAT(canceled.lname, ', ', canceled.fname, ' ', LEFT(canceled.mname, 1), '.') as canceled_name"),
                    'change_request.remarks', 'change_request.file', 'change_request.cancel_reason',
                    DB::raw("DATE_FORMAT(change_request.date_approve, '%M %e, %Y') as date_app_formatted"),
                    DB::raw("DATE_FORMAT(change_request.cancel_date, '%M %e, %Y') as date_canceled_formatted"),
                    DB::raw("DATE_FORMAT(change_request.created_at, '%M %e, %Y, %h:%i %p') as created_at_formatted"),
                    DB::raw("DATE_FORMAT(change_request.created_at, '%M %e, %Y') as date_create"))
                ->orderBy('change_request.created_at', $sort);

        if (!$search || strtolower(trim($search)) === 'pending') {
            $query->where('change_request.status', 0);
        }

        if ($search) {
            if (strtolower(trim($search)) !== 'all') {
                $query->where(function ($q) use ($search) {
                    $q->where('accounts.empid', 'like', "%{$search}%")
                    ->orWhere('change_request.docnumber', 'like', "%{$search}%")
                    ->orWhere('change_request.new_data', 'like', "%{$search}%")
                    ->orWhere('change_request.old_data', 'like', "%{$search}%")
                    ->orWhere('change_request.cancel_reason', 'like', "%{$search}%")
                    ->orWhere('change_request.remarks', 'like', "%{$search}%")
                    ->orWhere(DB::raw("IF(change_request.status = 0, 'Pending', IF(change_request.status = 1, 'Approved', 'Disapproved'))"), 'like', "%{$search}%")
                    ->orWhere(DB::raw("CONCAT(accounts.lname, ', ', accounts.fname, ' ', LEFT(accounts.mname, 1), '.')"), 'like', "%{$search}%")
                    ->orWhere(DB::raw("CONCAT(approver.lname, ', ', approver.fname, ' ', LEFT(approver.mname, 1), '.'), '.')"), 'like', "%{$search}%")
                    ->orWhere(DB::raw("CONCAT(canceled.lname, ', ', canceled.fname, ' ', LEFT(canceled.mname, 1), '.'), '.')"), 'like', "%{$search}%")
                    ->orWhere(DB::raw("DATE_FORMAT(change_request.date_approve, '%M %e, %Y')"), 'like', "%{$search}%")
                    ->orWhere(DB::raw("DATE_FORMAT(change_request.cancel_date, '%M %e, %Y')"), 'like', "%{$search}%")
                    ->orWhere(DB::raw("DATE_FORMAT(change_request.created_at, '%M %e, %Y')"), 'like', "%{$search}%");
                });
            }
        }

        $changereq = $query->paginate($entries);

        $changereq->getCollection()->transform(function ($item) {
            $item->old_data = json_decode($item->old_data, true);
            $item->new_data = json_decode($item->new_data, true);
            return $item;
        });

        $company = Company::getCompanyInfoPrint()->first();

        return response()->json([
            'changereq' => $changereq,
            'filter' => $filter,
            'company' => $company
        ],200);
    }

    public function store(Request $request){
        $data = $request->all();

        if (empty($data['data']) || !is_array($data['data'])) {
            return response()->json(['message' => 'No data provided'], 400);
        }

        if (!isset($data['status'])) {
            return response()->json(['message' => 'Status is required'], 400);
        }

        foreach ($data['data'] as $item) {
            if (!isset($item['id'])) {
                continue;
            }

            $changeRequest = ChangeRequest::find($item['id']);

            if ($changeRequest) {
                $changeRequest->status = $data['status'];
                if($data['status'] == 1){
                    $changeRequest->approved_by = Auth::id();
                    $changeRequest->date_approve = now();
                }

                if ($data['status'] == 2 && isset($data['cancel_reason'])) {
                    $changeRequest->cancelby = Auth::id();
                    $changeRequest->cancel_reason = $data['cancel_reason'];
                    $changeRequest->cancel_date = now();
                }

                $changeRequest->save();
            }
        }

        return response()->json(['message' => 'Requests updated successfully.']);
    }
}
