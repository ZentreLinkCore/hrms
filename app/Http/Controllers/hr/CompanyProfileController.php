<?php

namespace App\Http\Controllers\hr;

use App\Handlers\Company\UpdateEmployerDetailsHandler;
use App\Handlers\HandleGlobal;
use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\CompanyAttachment;
use App\Models\TransLog;
use App\Queries\Company\GetEmployerDetailsQuery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Exception;

class CompanyProfileController extends Controller
{
    /**
     * HR portal company profile.
     *
     * Keeps its own legacy payload — flat addr_* columns, the industry filter
     * list, and the employee handbook attachments — because the HR profile page
     * and its tabs read those directly. The payroll employer-details pages use
     * employerDetails() below instead; do not merge the two shapes.
     */
    public function index(Request $request)
    {
        $query = DB::table('company')
                ->select('id', 'unittype', 'employername', 'signatory_position', 'signatory_pos_id',
                        'trade_name', 'rdo', 'companyname', 'profile', 'cnumber',
                        'fnumber', 'email', 'idtype', 'idind', 'idsize', 'website', 'idbir',
                        'idsss', 'idibig', 'idhealth', 'addr_bldg', 'addr_street', 'addr_brgy',
                        'addr_city', 'addr_prov', 'addr_code', 'mission', 'vision')
                ->first();

        $filter['industry'] = HandleGlobal::getFilterCompanyIndustry();
        $attachments = [];

        if ($query) {
            if (isset($query->idind)) {
                $index = array_search($query->idind, array_column($filter['industry'], 'id'));
                if ($index !== false) {
                    $query->indname = $filter['industry'][$index]['text'];
                }
            }

            $query->unittype_desc = Company::UNIT_TYPES[$query->unittype] ?? 'Unknown';
            $query->size = Company::COMPANY_SIZES[$query->idsize] ?? 'Unknown';

            foreach (DB::table('employee_handbook')->where('company_id', $query->id)->get() as $attachment) {
                $attachments[$attachment->id] = $attachment;
            }

            $query->attachments = $attachments;
        }

        return response()->json([
            'company'    => $query,
            'filter'     => $filter,
            'attachment' => $attachments,
        ]);
    }

    /**
     * Payroll Government Routines employer details (BIR / SSS / PhilHealth / Pag-IBIG).
     *
     * Returns the statutory registration numbers plus the authorized-signatory
     * employee picker list.
     */
    public function employerDetails(Request $request)
    {
        try {
            return response()->json(GetEmployerDetailsQuery::execute($request->all()));
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    /**
     * Update the employer record with field-level translog auditing.
     * Shared by the HR company profile page and the payroll employer-details pages.
     */
    public function updateCompanyProfile(Request $request)
    {
        $validated = $request->validate([
            'companyname'        => 'sometimes|nullable|string|max:255',
            'trade_name'         => 'sometimes|nullable|string|max:255',
            'employername'       => 'sometimes|nullable|string|max:255',
            'signatory_position' => 'sometimes|nullable|string|max:255',
            'signatory_pos_id'   => 'sometimes|nullable|integer|exists:positions,id',
            'email'              => 'sometimes|nullable|email|max:255',
            'website'            => 'sometimes|nullable|string|max:255',
            'cnumber'            => 'sometimes|nullable|string|max:50',
            'fnumber'            => 'sometimes|nullable|string|max:50',
            'idbir'              => 'sometimes|nullable|string|max:50',
            'idsss'              => 'sometimes|nullable|string|max:50',
            'idhealth'           => 'sometimes|nullable|string|max:50',
            'idibig'             => 'sometimes|nullable|string|max:50',
            'rdo'                => 'sometimes|nullable|string|max:50',
            'idind'              => 'sometimes|nullable|integer',
            'idsize'             => 'sometimes|nullable|integer',
            'unittype'           => 'sometimes|nullable|integer',
            'addr_bldg'          => 'sometimes|nullable|string|max:255',
            'addr_street'        => 'sometimes|nullable|string|max:255',
            'addr_brgy'          => 'sometimes|nullable|string|max:255',
            'addr_city'          => 'sometimes|nullable|string|max:255',
            'addr_prov'          => 'sometimes|nullable|string|max:255',
            'addr_code'          => 'sometimes|nullable|string|max:20',
            'mission'            => 'sometimes|nullable|string',
            'vision'             => 'sometimes|nullable|string',
        ]);

        try {
            $company = UpdateEmployerDetailsHandler::execute($validated, Auth::id());

            // Resolve display labels (same as index()) so the frontend
            // can refresh its reactive data without a second fetch.
            $filter = HandleGlobal::getFilterCompanyIndustry();
            if (isset($company->idind)) {
                $index = array_search($company->idind, array_column($filter, 'id'));
                if ($index !== false) {
                    $company->indname = $filter[$index]['text'];
                }
            }
            $company->unittype_desc = Company::UNIT_TYPES[$company->unittype] ?? 'Unknown';
            $company->size          = Company::COMPANY_SIZES[$company->idsize]  ?? 'Unknown';

            return response()->json([
                'success' => true,
                'message' => 'Company profile updated successfully',
                'company' => $company,
            ]);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    /**
     * Upload Company Logo / Profile Image
     */
    public function updateProfileImage(Request $request)
    {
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
                $oldProfileImage = $company->profile;
                $company->profile = $originalFilename;
                $company->save();

                TransLog::logAction(
                    'Company profile image updated.',
                    $oldProfileImage,
                    $originalFilename,
                    TransLog::MODULE_HR_ACCESS,
                    $request,
                    TransLog::ACTION_UPDATE
                );

                return response()->json([
                    'success'  => true,
                    'filename' => $originalFilename,
                    'logo_url' => asset($path . $originalFilename),
                ], 200);
            }

            return response()->json(['success' => false, 'message' => 'Company not found'], 404);
        }

        return response()->json(['success' => false, 'message' => 'No file uploaded'], 400);
    }

    public function addCompanyAttachment(Request $request)
    {
        $attachementID = DB::table('employee_handbook')->insertGetId([
            'company_id' => 1,
            'doctype'    => $request->input('doctype'),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $newattachment = CompanyAttachment::where('id', $attachementID)->first();

        TransLog::logAction(
            'New statement added for Company\'s Profile, Employee\'s Handbook',
            '',
            'Document Type : ' . $request->input('doctype'),
            TransLog::MODULE_HR_ACCESS,
            $request,
            TransLog::ACTION_INSERT
        );

        return response()->json([
            'success'  => true,
            'message'  => 'Company Attachment added successfully.',
            'position' => $newattachment,
        ], 201);
    }

    public function deleteAttachment(Request $request)
    {
        $deleted = DB::table('employee_handbook')->where('id', $request->id)->delete();

        TransLog::logAction(
            'Company Employee Handbook Attachment "' . $request->input('attachment') . '" Deleted.',
            '',
            '',
            TransLog::MODULE_HR_ACCESS,
            $request,
            TransLog::ACTION_DELETE
        );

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

    public function uploadAttachment(Request $request)
    {
        $request->validate([
            'attachment' => 'required|file|mimes:pdf|max:2048',
            'id'         => 'required|integer',
        ]);

        if ($request->hasFile('attachment')) {
            $file = $request->file('attachment');
            $path = 'assets/documents/emp_handbook/';

            $directoryPath = public_path($path);
            if (! is_dir($directoryPath)) {
                mkdir($directoryPath, 0775, true);
            }

            $filename = time() . '.' . $file->getClientOriginalExtension();
            $file->move($directoryPath, $filename);

            $attachment = CompanyAttachment::find($request->input('id'));
            if (! $attachment) {
                return response()->json(['message' => 'Attachment not found'], 404);
            }

            $attachment->update(['attachment' => $filename]);

            return response()->json([
                'success'    => true,
                'message'    => 'File uploaded successfully',
                'attachment' => $attachment,
            ]);
        }

        return response()->json(['success' => false, 'message' => 'No file uploaded'], 400);
    }
}
