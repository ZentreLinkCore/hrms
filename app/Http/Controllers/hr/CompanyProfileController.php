<?php

namespace App\Http\Controllers\hr;

use App\Http\Controllers\Controller;
use App\Http\Controllers\global\GlobalController;
use App\Models\TransLog;
use App\Models\Company;
use App\Models\EmployeeHandbook;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class CompanyProfileController extends Controller
{
    public function index(Request $request) {
        $company = Company::first();

        $filter['industry'] = GlobalController::getFilterCompanyIndustry();
        $filter['company_size'] = config('const.company_size');
        $filter['unit_type'] = config('const.unit_type');

        if ($company) {
            if (isset($company->idind)) {
                $values = array_column($filter['industry'], 'id');
                $index = array_search($company->idind, $values);
                if ($index !== false) {
                    $company->indname = $filter['industry'][$index]['text'];
                }
            }

            $sizeMap = config('const.company_size');
            $unitTypeMap = config('const.unit_type');

            $company->size = collect($sizeMap)->firstWhere('id', $company->idsize)['text'] ?? 'Unknown';
            $company->unittype_desc = collect($unitTypeMap)->firstWhere('id', $company->unittype)['text'] ?? 'Unknown';

            $attachments = EmployeeHandbook::where('company_id', $company->id)->get();

            $attachments_object = [];
            foreach ($attachments as $attachment) {
                $attachments_object[$attachment->id] = $attachment;
            }

            $company->attachments = $attachments_object;
        }

        return response()->json([
            'company' => $company,
            'filter' => $filter,
            'attachment' => $company->attachments
        ]);
    }

    public function updateProfileImage(Request $request) {
        $request->validate([
            'profile_image' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);
    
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

                TransLog::logAction('Company profile image updated.', $oldProfileImage, $originalFilename, 'HR Access', $request, 1);
    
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
            'addr_code', 'rdo', 'mission', 'vision'
        ]);
    
        $company->update($request->only([
            'companyname', 'email', 'cnumber', 'fnumber', 'website', 'idind', 
            'idsize', 'unittype', 'idbir', 'idsss', 'idhealth', 'idibig', 
            'addr_bldg', 'addr_street', 'addr_brgy', 'addr_city', 'addr_prov', 
            'addr_code', 'rdo', 'mission', 'vision'
        ]));
    
        $fieldLogMap = [
            'companyname' => 'Company Name Updated.',
            'email' => 'Company Email Updated.',
            'cnumber' => 'Company Contact Number Updated.',
            'fnumber' => 'Company Fax Number Updated.',
            'website' => 'Company Website Updated.',
            'idind' => 'Company Industry Updated.',
            'idsize' => 'Company Size Updated.',
            'unittype' => 'Company Unit Type Updated.',
            'idbir' => 'Company BIR ID Updated.',
            'idsss' => 'Company SSS ID Updated.',
            'idhealth' => 'Company Health ID Updated.',
            'idibig' => 'Company Pag-IBIG ID Updated.',
            'addr_bldg' => 'Company Building Address Updated.',
            'addr_street' => 'Company Street Address Updated.',
            'addr_brgy' => 'Company Barangay Address Updated.',
            'addr_city' => 'Company City Address Updated.',
            'addr_prov' => 'Company Province Address Updated.',
            'addr_code' => 'Company Address Code Updated.',
            'rdo' => 'RDO Code Updated.',
            'mission' => 'Company Mission Updated.',
            'vision' => 'Company Vision Updated.',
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
            $index = array_search($oldDescriptiveValues['idind'], array_column($industryMap, 'id'));
            $oldDescriptiveValues['idind'] = $index !== false ? $industryMap[$index]['text'] : 'Unknown';
        }
        $oldDescriptiveValues['idsize'] = $sizeMap[$oldValues['idsize']] ?? 'Unknown';
        $oldDescriptiveValues['unittype'] = $unitTypeMap[$oldValues['unittype']] ?? 'Unknown';
    
        foreach ($oldValues as $key => $oldValue) {
            if ($oldValue != $company->{$key}) {
                $newValue = $company->{$key};

                if ($key == 'idind') {
                    $newValueLabel = array_column($industryMap, 'id');
                    $index = array_search($newValue, $newValueLabel);
                    $newValue = $index !== false ? $industryMap[$index]['text'] : 'Unknown';
                } elseif ($key == 'idsize') {
                    $newValue = $sizeMap[$newValue] ?? 'Unknown';
                } elseif ($key == 'unittype') {
                    $newValue = $unitTypeMap[$newValue] ?? 'Unknown';
                } else {
                    $newValue = $company->{$key};
                }

                TransLog::logAction($fieldLogMap[$key], $oldDescriptiveValues[$key], $newValue, 'HR Access', $request, 1);
            }
        }
    
        return response()->json(['success' => true, 'message' => 'Company profile updated successfully'], 200);
    }

    public function addCompanyAttachment(Request $request) {

        $attachementID = EmployeeHandbook::create([
            'company_id' => 1,
            'doctype' => $request->input('doctype'),
        ]);

        $newattachment = EmployeeHandbook::where('id', $attachementID)->first();

        TransLog::logAction('New statement added for Company`s Profile, Employee`s Handbook', '', 'Document Type : ' . $request->input('doctype'), 'HR Access', $request, 0);

        return response()->json([
            'success' => true,
            'message' => 'Company Attachemnt added successfully.',
            'position' => $newattachment,
        ], 201);
    }

    public function deleteAttachment(Request $request, $id) {
        DB::transaction(function () use ($request, $id) {
            $emphandbook = EmployeeHandbook::findOrFail($id);

            $deletedName = EmployeeHandbook::empHandbookByID($id);
            $emphandbook->delete();

            $user = Auth::user();
            $userName = $user ? $user->fname . ' ' . $user->lname : 'Unknown User';

            $handbookLabel = $deletedName['doctype'];
            $description = "$userName deleted handbook → $handbookLabel";
            
            TransLog::logAction($description, '', '', 'HR Access', $request, 2);
        });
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

            $attachment = EmployeeHandbook::find($request->input(key: 'id'));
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

        return response()->json([
            'success' => false,
            'message' => 'No file uploaded'],
            400);
    }

}
