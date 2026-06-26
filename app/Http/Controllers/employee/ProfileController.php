<?php

namespace App\Http\Controllers\employee;

use App\Http\Controllers\Controller;
use App\Models\Account;
use App\Models\Unit;
use App\Domain\Handlers\AccountLeave\HandleAccountLeave;
use App\Domain\Handlers\Allowance\HandleEmployeeAllowance;
use App\Models\SchoolBackground;
use App\Models\WorkExperience;
use App\Models\TrainingModel;
use App\Models\ExamsTakenModel;
use App\Models\ChangeRequest;
use App\Models\Awards;
use App\Domain\Handlers\SchoolBackground\HandleSchoolBackground;
use App\Domain\Handlers\WorkExperience\HandleWorkExperience;
use App\Models\TransLog;
use App\Http\Requests\StoreChangeRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Arr;
use App\Domain\Handlers\HandleGlobal;
use Carbon\Carbon;

class ProfileController extends Controller
{
    private function getTextById($list, $id){
        $values = array_column($list, 'id');
        $index = array_search($id, $values);
        return $index !== false ? $list[$index]['text'] : null;
    }

    public function index(Request $request) {
        $userId = Auth::id();

        $user = DB::table('vw_accounts_details')
                ->select('empid', 'lname', 'fname', 'mname', 'fullname', 'salutation', 'nickname', 'gender', 'birth_place', 'bdate',
                    'civil_status', 'dependents', 'profile', 'spouse', 'nationality', 'religion', 'bloodtype', 'height', 'weight',
                    'wshift', 'laborid', 'wshifttype_id', 'hire_date', 'email', 'contact_number', 'emergency_name', 'emergency_number', 'relationship',
                    'tin_no', 'bank_acc_no', 'sss_no', 'prc_licence', 'hdmf_no', 'driver_licence', 'philhealth_no', 'passport', 'site',
                    'salary', 'idpaygrp', 'daysmonth',
                    'pos_id', 'idlvl', 'unit_id', 'emptype_id', 'address', 'status', 'id',
                    'addr_street', 'addr_area', 'addr_city', 'addr_prov', 'addr_code')
                ->where('id', $userId)
                ->first();

        $unit = Unit::head($user->unit_id);
        
        $allowance_method = config('const.allowance_method');

        if ($user) {
            $user->age = Carbon::parse($user->bdate)->age;
            $user->status_name = match ($user->status) {
                3 => 'Resigned',
                2 => 'Inactive',
                default => 'Active',
            };
            $user->head = $unit->head;
            $user->site_info = DB::table('vw_site')->where('id', $user->site)->first();

            $user->position = $this->getTextById(HandleGlobal::getFilterPosition(), $user->pos_id);
            $user->joblevel = $this->getTextById(HandleGlobal::getFilterJoblvl(), $user->idlvl);
            $user->classification = $this->getTextById(HandleGlobal::getFilterUnits(), $user->unit_id);
            $user->employee_type = $this->getTextById(HandleGlobal::getFilterEmployeeStatus(), $user->emptype_id);
            $user->nationalityname = $this->getTextById(HandleGlobal::getFilterNationality(), $user->nationality);
            $user->paygroupname = $this->getTextById(HandleGlobal::getFilterPayGroup(), $user->idpaygrp);
            $user->laborname = $this->getTextById(config('const.labor_type'), $user->laborid);
            $user->shifttypename = $this->getTextById(config('const.bank_type'), $user->wshifttype_id);
        }

        $types = [
            'education' => 'educational_background',
            'experience' => 'employment_history',
            'training' => 'trainings_taken',
            'exams' => 'exams_taken',
            'award' => 'awards',
            'change_req' => 'change_req',
        ];

        $background = [];
        foreach ($types as $key => $type) {
            $req = new Request(['type' => $type, 'idacct' => $userId]);
            $background[$key] = $this->fetchTableData($req)->original['dataTable'];
        }
        
        return response()->json([
            'user' => $user,
            'background' => $background,
            'leave' =>  HandleAccountLeave::getLeaves($userId, 'leaves_entitlement'),
            'allowance' => HandleEmployeeAllowance::getAllowances($userId, $allowance_method),
            'dependents' => [],
        ], 200);
        
    }

    public function store(StoreChangeRequest $request){
        $userId = Auth::id();

        $hasPending = ChangeRequest::where('created_by', $userId)->where('status', 0)->exists();
        if ($hasPending) {
            return response()->json([
                'success' => false,
                'message' => 'You already have a pending change request. Please wait for it to be processed before filing a new one.'
            ], 422);
        }

        $validated = $request->all();
        $changes = json_decode($request->input('changes'), true);

        DB::transaction(function () use ($validated, $changes, $request) {
            $latest = ChangeRequest::orderBy('id', 'desc')->first();
            $nextNumber = 1;
            if ($latest && preg_match('/CR(\d+)/', $latest->docnumber, $matches)) {
                $nextNumber = intval($matches[1]) + 1;
            }

            $fileName = null;
            if ($request->hasFile('file')) {
                $file = $request->file('file');
                $originalFilename = $file->getClientOriginalName();
                $path = public_path('assets/documents/activity_events');

                if (!file_exists($path)) {
                    mkdir($path, 0777, true);
                }

                $file->move($path, $originalFilename);
                $fileName = $originalFilename;
            }

            $fieldLabels = [
                'fname'            => 'First Name',
                'lname'            => 'Last Name',
                'mname'            => 'Middle Name',
                'suffix'           => 'Suffix',
                'nickname'         => 'Nickname',
                'mstatus'          => 'Marital Status',
                'dependents'       => 'Dependents',
                'street'           => 'Street',
                'area'             => 'Area',
                'city'             => 'City',
                'province'         => 'Province',
                'code'             => 'Code',
                'contact_number'   => 'Contact Number',
                'phone_number'     => 'Phone Number',
                'fax_number'       => 'Fax Number',
                'email_add'        => 'Email Address',
                'emer_cont_name'   => 'Emergency Contact Name',
                'emer_cont_num'    => 'Emergency Contact Number',
                'remarks'          => 'Remarks',
                'file'             => 'File',
            ];

            $dependentLabels = [
                'name'      => "Child's Name",
                'birthdate' => "Child's Birth Date",
                'age'       => "Child's Age",
            ];

            $docnumber = 'CR' . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);

            $user = DB::table('vw_accounts_details')
                ->where('id', Auth::id())
                ->first();

            $old_data = [];
            $new_data = [];
            $index = 1;
            foreach ($changes as $change) {
                $field = $change['field'];
                $newValue = $change['change_request'];
                $label = $fieldLabels[$field] ?? ucfirst(str_replace('_', ' ', $field));

                if ($field === 'dependents') {
                    $decodedNewDependents = json_decode($newValue, true);
                    $decodedOldDependents = isset($user->dependents) ? json_decode($user->dependents, true) : [];

                    $mapDependents = function($dependents) use ($dependentLabels) {
                        if (!is_array($dependents)) {
                            return [];
                        }
                        return array_map(function($dep) use ($dependentLabels) {
                            if (!is_array($dep)) {
                                return [];
                            }
                            $labeledDep = [];
                            foreach ($dep as $k => $v) {
                                $depLabel = $dependentLabels[$k] ?? ucfirst(str_replace('_', ' ', $k));
                                $labeledDep[$depLabel] = $v;
                            }
                            return $labeledDep;
                        }, $dependents);
                    };

                    $old_data[] = [
                        'index' => $index,
                        'field' => $label,
                        'change_request' => $mapDependents($decodedOldDependents),
                    ];
                    $new_data[] = [
                        'index' => $index,
                        'field' => $label,
                        'change_request' => $mapDependents($decodedNewDependents),
                    ];
                } else {
                    $oldValue = $user->$field ?? null;
                    $old_data[] = [
                        'index' => $index,
                        'field' => $label,
                        'change_request' => $oldValue
                    ];
                    $new_data[] = [
                        'index' => $index,
                        'field' => $label,
                        'change_request' => $newValue
                    ];
                }
                $index++;
            }

            $approverIds = DB::table('vw_accounts_details')
                            ->where('access_type_id', 4)
                            ->pluck('id')
                            ->values()
                            ->toArray();
            
            $approversString = implode(',', $approverIds);

            ChangeRequest::create([
                'docnumber'    => $docnumber,
                'created_by'   => Auth::id(),
                'old_data'     => json_encode($old_data),
                'new_data'     => json_encode($new_data),
                'approvers'    => $approversString,
                'status'       => 0,
                'date_approve' => null,
                'remarks'      => $validated['remarks'] ?? '',
                'file'         => $fileName,
            ]);

            $user = Account::find(Auth::id());
            $mname = $user->mname ? strtoupper(substr($user->mname, 0, 1)) . '.' : '';
            TransLog::logAction(
                $user->lname . ', ' . $user->fname . ' ' . $mname . ' submitted a change request.',
                '',
                'Remarks: ' . $validated['remarks'],
                'Employee Access',
                $request,
                0
            );
        });

        return response()->json([
            'success' => true,
            'message' => 'Change request created successfully.'
        ]);
    }

    public function fetchTableData(Request $request){
        $dataTable = [];
        switch ($request->type) {
            case 'educational_background':
                $dataTable = HandleSchoolBackground::education($request);
                break;
            case 'employment_history':
                $dataTable = HandleWorkExperience::experience($request);
                break;
            case 'trainings_taken':
                $dataTable = TrainingModel::trainingsTaken($request);
                break;
            case 'exams_taken':
                $dataTable = ExamsTakenModel::exams($request);
                break;
            case 'awards':
                $dataTable = Awards::empAward($request);
                break;
            case 'change_req':
                $dataTable = ChangeRequest::changeRequest($request);
                break;
            default:
                return response()->json(['error' => 'Invalid request type'], 400);
        }

        return response()->json(['dataTable' => $dataTable]);
    }

    public function updateProfileImage(StoreChangeRequest $request) {
        $validated = $request->validated();

        if ($validated) {
            if ($request->has('remove') && $request->boolean('remove')) {
                $user = Account::find(Auth::id());
                if ($user) {
                    $oldProfileImage = $user->pic;

                    $user->pic = null;
                    $user->save();

                    $mname = $user->mname ? strtoupper(substr($user->mname, 0, 1)) . '.' : '';

                    TransLog::logAction(
                        'Profile image for ' . $user->lname . ', ' . $user->fname . ' ' . $mname . ' removed.',
                        $oldProfileImage,
                        '',
                        'Employee Access',
                        $request,
                        1
                    );

                    return response()->json(['success' => true, 'message' => 'Profile image removed.'], 200);
                } else {
                    return response()->json(['success' => false, 'message' => 'User not found'], 404);
                }
            }

            if ($request->hasFile('pic')) {
                $file = $request->file('pic');
                $originalFilename = $file->getClientOriginalName();
                $path = 'assets/images/profile/';
                $file->move(public_path($path), $originalFilename);

                $user = Account::find(Auth::id());
                if ($user) {
                    $oldProfileImage = $user->pic;

                    $user->pic = $originalFilename;
                    $user->save();

                    $mname = $user->mname ? strtoupper(substr($user->mname, 0, 1)) . '.' : '';

                    TransLog::logAction(
                        'Profile image for ' . $user->lname . ', ' . $user->fname . ' ' . $mname . ' updated.',
                        $oldProfileImage,
                        $originalFilename,
                        'Employee Access',
                        $request,
                        1
                    );

                    return response()->json(['success' => true, 'filename' => $originalFilename], 200);
                } else {
                    return response()->json(['success' => false, 'message' => 'User not found'], 404);
                }
            }

            return response()->json(['success' => false, 'message' => 'No file uploaded or invalid request'], 400);
        }
    }
}
