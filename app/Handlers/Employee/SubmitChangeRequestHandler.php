<?php

namespace App\Handlers\Employee;

use App\Handlers\Handler;
use App\Models\ChangeRequest;
use App\Models\Account;
use App\Models\TransLog;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Exception;

class SubmitChangeRequestHandler extends Handler
{
    public static function execute($request)
    {
        $userId = Auth::id();

        $hasPending = ChangeRequest::where('created_by', $userId)->where('status', 0)->exists();
        if ($hasPending) {
            throw new Exception('You already have a pending change request. Please wait for it to be processed before filing a new one.');
        }

        $changesRaw = $request->input('changes');
        $changes = is_string($changesRaw) ? json_decode($changesRaw, true) : (is_array($changesRaw) ? $changesRaw : []);

        if (empty($changes)) {
            throw new Exception('No changes submitted for change request.');
        }

        return DB::transaction(function () use ($request, $changes, $userId) {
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
                ->where('id', $userId)
                ->first();

            $old_data = [];
            $new_data = [];
            $index = 1;

            foreach ($changes as $change) {
                $field = $change['field'] ?? '';
                $newValue = $change['change_request'] ?? '';
                $label = $fieldLabels[$field] ?? ucfirst(str_replace('_', ' ', $field));

                if ($field === 'dependents') {
                    $decodedNewDependents = is_string($newValue) ? json_decode($newValue, true) : $newValue;
                    $decodedOldDependents = isset($user->dependents) ? json_decode($user->dependents, true) : [];

                    $mapDependents = function ($deps) use ($dependentLabels) {
                        if (!is_array($deps)) return [];
                        return array_map(function ($dep) use ($dependentLabels) {
                            if (!is_array($dep)) return [];
                            $labeledDep = [];
                            foreach ($dep as $k => $v) {
                                $depLabel = $dependentLabels[$k] ?? ucfirst(str_replace('_', ' ', $k));
                                $labeledDep[$depLabel] = $v;
                            }
                            return $labeledDep;
                        }, $deps);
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
                        'change_request' => $oldValue,
                    ];
                    $new_data[] = [
                        'index' => $index,
                        'field' => $label,
                        'change_request' => $newValue,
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
                'created_by'   => $userId,
                'old_data'     => json_encode($old_data),
                'new_data'     => json_encode($new_data),
                'approvers'    => $approversString,
                'status'       => 0,
                'date_approve' => null,
                'remarks'      => $request->input('remarks', ''),
                'file'         => $fileName,
            ]);

            $accUser = Account::find($userId);
            $mnameStr = ($accUser && $accUser->mname) ? strtoupper(substr($accUser->mname, 0, 1)) . '.' : '';
            $userNameStr = $accUser ? ($accUser->lname . ', ' . $accUser->fname . ' ' . $mnameStr) : 'Employee';

            TransLog::logAction(
                $userNameStr . ' submitted a change request.',
                '',
                'Remarks: ' . $request->input('remarks', ''),
                'Employee Access',
                $request,
                0
            );

            return [
                'success' => true,
                'message' => 'Change request created successfully.',
            ];
        });
    }
}
