<?php

namespace App\Http\Controllers\employee;

use App\Http\Controllers\Controller;
use App\Http\Controllers\global\GlobalController;
use App\Models\Company;
use App\Models\CompanyAttachment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Carbon\Carbon;

class EmployeeDetailsController extends Controller
{
    public function index(Request $request) {
        $query = DB::table('vw_accounts_details')
                ->select('id','empid', 'fullname', 'fname', 'lname', 'mname', 'suffix',
                        'nickname', 'salutation', 'profile', 'gender', 'bdate', 'email', 'contact_number',
                        'addr_street', 'addr_area', 'addr_city', 'addr_prov', 'addr_code', 'per_street',
                        'per_area', 'per_city', 'per_prov', 'per_code', 'address', 'birth_place', 'civil_status',
                        'dependents', 'spouse', 'nationality', 'religion', 'emergency_name', 'emergency_number',
                        'tin_no', 'sss_no', 'philhealth_no', 'hdmf_no')
                ->where('id', Auth::id())
                ->first();

        $filter['industry'] = GlobalController::getFilterCompanyIndustry();

        // if ($query) {
        //     if (isset($query->idind)) {
        //         $values = array_column($filter['industry'], 'value');
        //         $index = array_search($query->idind, $values);
        //         if ($index !== false) {
        //             $query->indname = $filter['industry'][$index]['label'];
        //         }
        //     }

        //     $query->unittype_desc = match($query->unittype) {
        //         1 => 'Public',
        //         2 => 'Private',
        //         3 => 'Non-Profit',
        //         default => 'Unknown'
        //     };

        //     $query->size = match($query->idsize) {
        //         1 => '1-49',
        //         2 => '50-99',
        //         3 => '100-299',
        //         4 => '300-399',
        //         5 => '400-499',
        //         6 => '500-599',
        //         default => 'Unknown'
        //     };

        //     $attachments = DB::table('employee_handbook')
        //     ->where('company_id', $query->id)
        //     ->get();

        //     $attachments_object = [];
        //     foreach ($attachments as $attachment) {
        //         $attachments_object[$attachment->id] = $attachment;
        //     }

        //     $query->attachments = $attachments_object;
        // }

        return response()->json([
            'employee_details' => $query,
            'filter' => $filter,
            // 'attachment' => $query->attachments
        ]);
    }

    public function updateProfileImage(Request $request) {
        $request->validate([
            'profile_image' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        $createdBy = Auth::id();
        $ipAddress = $request->ip();
    
        if ($request->hasFile('profile_image')) {
            $file = $request->file('profile_image');
    
            $originalFilename = $file->getClientOriginalName();
    
            $path = 'assets/images/profile/';
    
            $file->move(public_path($path), $originalFilename);
            
            $company = Company::first();
            if ($company) {
                $oldProfileImage = $company->profile;  //para sa karaan nga image

                $company->profile = $originalFilename;
                $company->save();

                DB::table('translog')->insert([
                    'date' => now()->toDateString(),
                    'time' => now()->toTimeString(),
                    'module' => 'HR Access',
                    'action' => 'Company profile image updated.',
                    'oldvalue' => $oldProfileImage,
                    'newvalue' => $originalFilename,
                    'createdby' => $createdBy,
                    'ip_address' => $ipAddress,
                    'mac_address' => null,
                ]);
    
                return response()->json(['success' => true, 'filename' => $originalFilename], 200);
            } else {
                return response()->json(['success' => false, 'message' => 'Company not found'], 404);
            }
        }
    
        return response()->json(['success' => false, 'message' => 'No file uploaded'], 400);
    }

    public function updateCompanyProfile(Request $request) {
        $company = Company::first();
    
        if (!$company) {
            return response()->json(['success' => false, 'message' => 'Company not found'], 404);
        }
    
        $oldValues = $company->only([
            'companyname', 'email', 'cnumber', 'fnumber', 'website', 'idind', 
            'idsize', 'unittype', 'idbir', 'idsss', 'idhealth', 'idibig', 
            'addr_bldg', 'addr_street', 'addr_brgy', 'addr_city', 'addr_prov', 
            'addr_code', 'mission', 'vision'
        ]);
    
        $company->update($request->only([
            'companyname', 'email', 'cnumber', 'fnumber', 'website', 'idind', 
            'idsize', 'unittype', 'idbir', 'idsss', 'idhealth', 'idibig', 
            'addr_bldg', 'addr_street', 'addr_brgy', 'addr_city', 'addr_prov', 
            'addr_code', 'mission', 'vision'
        ]));
    
        $createdBy = Auth::id();
        $ipAddress = $request->ip();
    
        $fieldLogMap = [
            'companyname' => 'Company Name Updated',
            'email' => 'Company Email Updated',
            'cnumber' => 'Company Contact Number Updated',
            'fnumber' => 'Company Fax Number Updated',
            'website' => 'Company Website Updated',
            'idind' => 'Company Industry Updated',
            'idsize' => 'Company Size Updated',
            'unittype' => 'Company Unit Type Updated',
            'idbir' => 'Company BIR ID Updated',
            'idsss' => 'Company SSS ID Updated',
            'idhealth' => 'Company Health ID Updated',
            'idibig' => 'Company Pag-IBIG ID Updated',
            'addr_bldg' => 'Company Building Address Updated',
            'addr_street' => 'Company Street Address Updated',
            'addr_brgy' => 'Company Barangay Address Updated',
            'addr_city' => 'Company City Address Updated',
            'addr_prov' => 'Company Province Address Updated',
            'addr_code' => 'Company Address Code Updated',
            'mission' => 'Company Mission Updated',
            'vision' => 'Company Vision Updated',
        ];
    
        $industryMap = GlobalController::getFilterCompanyIndustry();
        $sizeMap = [
            1 => '1-49',
            2 => '50-99',
            3 => '100-299',
            4 => '300-399',
            5 => '400-499',
            6 => '500-599',
        ];
        $unitTypeMap = [
            1 => 'Public',
            2 => 'Private',
            3 => 'Non-Profit',
        ];

        $oldDescriptiveValues = $oldValues;

        if (isset($oldDescriptiveValues['idind'])) {
            $index = array_search($oldDescriptiveValues['idind'], array_column($industryMap, 'value'));
            $oldDescriptiveValues['idind'] = $index !== false ? $industryMap[$index]['label'] : 'Unknown';
        }
        $oldDescriptiveValues['idsize'] = $sizeMap[$oldValues['idsize']] ?? 'Unknown';
        $oldDescriptiveValues['unittype'] = $unitTypeMap[$oldValues['unittype']] ?? 'Unknown';
    
        foreach ($oldValues as $key => $oldValue) {
            if ($oldValue != $company->{$key}) {
                $newValue = $company->{$key};

                if ($key == 'idind') {
                    $newValueLabel = array_column($industryMap, 'value');
                    $index = array_search($newValue, $newValueLabel);
                    $newValue = $index !== false ? $industryMap[$index]['label'] : 'Unknown';
                } elseif ($key == 'idsize') {
                    $newValue = $sizeMap[$newValue] ?? 'Unknown';
                } elseif ($key == 'unittype') {
                    $newValue = $unitTypeMap[$newValue] ?? 'Unknown';
                } else {
                    $newValue = $company->{$key};
                }

                DB::table('translog')->insert([
                    'date' => now()->toDateString(),
                    'time' => now()-> toTimeString(),
                    'module' => 'HR Access',
                    'action' => $fieldLogMap[$key],  // Use the mapping for the action
                    'oldvalue' => $oldDescriptiveValues[$key],
                    'newvalue' => $newValue,
                    'createdby' => $createdBy,
                    'ip_address' => $ipAddress,
                    'mac_address' => null,
                ]);
            }
        }
    
        return response()->json(['success' => true, 'message' => 'Company profile updated successfully'], 200);
    }

    public function addCompanyAttachment(Request $request) {
        $createdBy = Auth::id();
        $ipAddress = $request->ip();

        $attachementID = DB::table('employee_handbook')->insertGetId([
            'company_id' => 1,
            'doctype' => $request->input('doctype'),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $newattachment = CompanyAttachment::where('id', $attachementID)->first();

        DB::table('translog')->insert([
            'date' => Carbon::now()->toDateString(),
            'time' => Carbon::now()->toTimeString(),
            'module' => 'HR Access',
            'action' => 'New statement added for Company\'s Profile, Employee\'s Handbook',
            'oldvalue' => '',
            'newvalue' => 'Document Type : ' . $request->input('doctype'),
            'createdby' => $createdBy,
            'ip_address' => $ipAddress,
            'mac_address' => null,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Company Attachemnt added successfully.',
            'position' => $newattachment,
        ], 201);
    }

    public function deleteAttachment(Request $request) {
        $createdBy = Auth::id();
        $ipAddress = $request->ip();

        $deleted = DB::table('employee_handbook')->where('id', $request->id)->delete();

        DB::table('translog')->insert([
            'date' => now()->toDateString(),
            'time' => now()->toTimeString(),
            'module' => 'HR Access',
            'action' => 'Company Employee Handbook Attachment "' . $request->input('attachment') . '" Deleted.',
            'oldvalue' => '',
            'newvalue' => '',
            'createdby' => $createdBy,
            'ip_address' => $ipAddress,
            'mac_address' => '',
        ]);

        if ($deleted) {
            return response()->json([
                'success' => true,
                'message' => 'Employee handbook attachment deleted successfully.',
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Employee handbook attachment not found or could not be deleted.',
        ], 404);
    }

    public function uploadAttachment(Request $request){
        $request->validate([
            'attachment' => 'required|file|mimes:pdf|max:2048',
            'id' => 'required|integer',
        ]);

        if ($request->hasFile('attachment')) {
            $file = $request->file('attachment');
            
            $path = 'assets/documents/emp_handbook/';
            
            $directoryPath = public_path($path);
            if (!is_dir($directoryPath)) {
                mkdir($directoryPath, 0775, true);
            }

            $filename = time() . '.' . $file->getClientOriginalExtension();
            $file->move($directoryPath, $filename);

            $attachment = CompanyAttachment::find($request->input('id'));
            if (!$attachment) {
                return response()->json(['message' => 'Attachment not found'], 404);
            }

            $attachment->update(['attachment' => $filename]);

            return response()->json([
                'success' => true,
                'message' => 'File uploaded successfully',
                'attachment' => $attachment,
            ]);
        }

        return response()->json(['success' => false, 'message' => 'No file uploaded'], 400);
    }

}
