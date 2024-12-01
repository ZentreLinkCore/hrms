<?php

namespace App\Http\Controllers\hr;

use App\Http\Controllers\Controller;
use App\Http\Controllers\global\GlobalController;
use App\Models\Company;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class CompanyProfileController extends Controller
{
    public function index(Request $request) {
        $query = DB::table('company')
                ->select('unittype', 'employername', 'rdo', 'companyname', 'profile', 'cnumber',
                        'fnumber', 'email', 'idtype', 'idind', 'idsize', 'website', 'idbir',
                        'idsss', 'idibig', 'idhealth', 'addr_bldg', 'addr_street', 'addr_brgy',
                        'addr_city', 'addr_prov', 'addr_code', 'mission', 'vision')
                ->first();

        $filter['industry'] = GlobalController::getFilterCompanyIndustry();

        if ($query) {
            if (isset($query->idind)) {
                $values = array_column($filter['industry'], 'value');
                $index = array_search($query->idind, $values);
                if ($index !== false) {
                    $query->indname = $filter['industry'][$index]['label'];
                }
            }

            $query->unittype_desc = match($query->unittype) {
                1 => 'Public',
                2 => 'Private',
                3 => 'Non-Profit',
                default => 'Unknown'
            };

            $query->size = match($query->idsize) {
                1 => '1-49',
                2 => '50-99',
                3 => '100-299',
                4 => '300-399',
                5 => '400-499',
                6 => '500-599',
                default => 'Unknown'
            };
        }

        return response()->json([
            'company' => $query,
            'filter' => $filter
        ]);
    }

    public function updateProfileImage(Request $request) {
        $request->validate([
            'profile_image' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        $createdBy = auth()->id();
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

        // Update the company profile with validated data
        $company->update($request->only([
            'companyname', 'email', 'cnumber', 'fnumber', 'website', 'idind', 
            'idsize', 'unittype', 'idbir', 'idsss', 'idhealth', 'idibig', 
            'addr_bldg', 'addr_street', 'addr_brgy', 'addr_city', 'addr_prov', 
            'addr_code', 'mission', 'vision'
        ]));

        return response()->json(['success' => true, 'message' => 'Company profile updated successfully'], 200);
    }

}
