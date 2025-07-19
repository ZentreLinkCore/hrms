<?php

namespace App\Http\Controllers\hr;

use App\Models\ChangeRequest;
use App\Models\Account;
use App\Models\AccountDependent;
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
                    'change_request.remarks', 'change_request.file', 'change_request.cancel_reason', 'change_request.created_by',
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

                    $newData = $changeRequest->new_data;

                    if (is_string($newData)) {
                        $newData = json_decode($newData, true);
                    }

                    $fieldsToUpdate = [];

                    foreach ($newData as $entry) {
                        if (!isset($entry['field']) || !isset($entry['change_request'])) continue;

                        switch (strtolower($entry['field'])) {
                            case 'first name':
                                $fieldsToUpdate['fname'] = $entry['change_request'];
                                break;
                            case 'last name':
                                $fieldsToUpdate['lname'] = $entry['change_request'];
                                break;
                            case 'middle name':
                                $fieldsToUpdate['mname'] = $entry['change_request'];
                                break;
                            case 'suffix':
                                $fieldsToUpdate['suffix'] = $entry['change_request'];
                                break;
                            case 'nickname':
                                $fieldsToUpdate['nickname'] = $entry['change_request'];
                                break;
                            case 'street':
                                $fieldsToUpdate['addr_street'] = $entry['change_request'];
                                $fieldsToUpdate['per_street'] = $entry['change_request'];
                                break;
                            case 'area':
                                $fieldsToUpdate['addr_area'] = $entry['change_request'];
                                $fieldsToUpdate['per_area'] = $entry['change_request'];
                                break;
                            case 'city':
                                $fieldsToUpdate['addr_city'] = $entry['change_request'];
                                $fieldsToUpdate['per_city'] = $entry['change_request'];
                                break;
                            case 'prov':
                                $fieldsToUpdate['addr_prov'] = $entry['change_request'];
                                $fieldsToUpdate['per_prov'] = $entry['change_request'];
                                break;
                            case 'code':
                                $fieldsToUpdate['addr_code'] = $entry['change_request'];
                                $fieldsToUpdate['per_code'] = $entry['change_request'];
                                break;
                            case 'contact number':
                                $fieldsToUpdate['cnumber'] = $entry['change_request'];
                                break;
                            case 'phone number':
                                $fieldsToUpdate['pnumber'] = $entry['change_request'];
                                break;
                            case 'email address':
                                $fieldsToUpdate['email'] = $entry['change_request'];
                                break;
                            case 'marital status':
                                $fieldsToUpdate['civil_status'] = $entry['change_request'];
                                break;
                            case 'emergency contact name':
                                $fieldsToUpdate['emergency_name'] = $entry['change_request'];
                                break;
                            case 'emergency contact number':
                                $fieldsToUpdate['emergency_number'] = $entry['change_request'];
                                break;
                            case 'dependents':
                                $dependents = $entry['change_request'];

                                if (is_string($dependents)) {
                                    $dependents = json_decode($dependents, true);
                                }

                                if (is_array($dependents)) {
                                    $account = Account::find($changeRequest->created_by);
                                    if ($account) {
                                        AccountDependent::where('idacct', $account->id)->delete();

                                        $dependentLabels = [
                                            "Child's Name"      => 'name',
                                            "Child's Birth Date"=> 'birthdate',
                                            "Child's Age"       => 'age',
                                        ];

                                        foreach ($dependents as $dep) {
                                            $mapped = [];

                                            foreach ($dep as $label => $value) {
                                                if (isset($dependentLabels[$label])) {
                                                    $mapped[$dependentLabels[$label]] = $value;
                                                }
                                            }

                                            if (!empty($mapped['name']) || !empty($mapped['birthdate'])) {
                                                AccountDependent::create([
                                                    'idacct'    => $account->id,
                                                    'name'      => $mapped['name'] ?? null,
                                                    'birthdate' => $mapped['birthdate'] ?? null,
                                                    'age'       => $mapped['age'] ?? null,
                                                ]);
                                            }
                                        }
                                    }
                                }
                                break;
                        }
                    }

                    if (!empty($fieldsToUpdate)) {
                        $account = Account::find($changeRequest->created_by);
                        if ($account) {
                            $account->update($fieldsToUpdate);
                        }
                    }
                    
                    $user = Account::find(Auth::id());
                    $requestor = Account::find($changeRequest->created_by);
                    $mname = $user->mname ? strtoupper(substr($user->mname, 0, 1)) . '.' : '';
                    TransLog::logAction(
                        $user->lname . ', ' . $user->fname . ' ' . $mname . ' approved change request for ' . $requestor->lname . ', ' . $requestor->fname . ' ' . $requestor->mname . '.',
                        '',
                        'Requestor Remarks: ' . $changeRequest->remarks,
                        'HR Access',
                        $request,
                        1
                    );
                }

                if ($data['status'] == 2 && isset($data['cancel_reason'])) {
                    $changeRequest->cancelby = Auth::id();
                    $changeRequest->cancel_reason = $data['cancel_reason'];
                    $changeRequest->cancel_date = now();

                    $user = Account::find(Auth::id());
                    $requestor = Account::find($changeRequest->created_by);
                    $mname = $user->mname ? strtoupper(substr($user->mname, 0, 1)) . '.' : '';
                    TransLog::logAction(
                        $user->lname . ', ' . $user->fname . ' ' . $mname . ' disapproved change request for ' . $requestor->lname . ', ' . $requestor->fname . ' ' . $requestor->mname . '.',
                        '',
                        'Approver Reason: ' . $changeRequest->cancel_reason,
                        'HR Access',
                        $request,
                        1
                    );
                }

                $changeRequest->save();
            }
        }

        return response()->json(['message' => 'Requests updated successfully.']);
    }
}
