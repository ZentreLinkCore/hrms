<?php

namespace App\Http\Controllers\hr;

use App\Models\ChangeRequest;
use App\Models\Unit;
use App\Models\TransLog;
use App\Http\Requests\StorePositionRequest;
use App\Http\Controllers\Controller;
use App\Http\Controllers\global\GlobalController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ChangeReqApprvController extends Controller
{
    public function index(Request $request) {
        $sort = $request->input('sort') ?? 'desc';
        $search = $request->input('search');
        $entries = $request->input('entries') ?? 10;

        $query = DB::table('change_request')
                ->leftJoin('accounts', 'change_request.created_by', '=', 'accounts.id')
                ->select('change_request.docnumber', 'change_request.created_by as idacct', 'change_request.old_data', 'change_request.new_data', 'change_request.status',
                    'change_request.approved_by', 'change_request.date_approve', 'accounts.pic', 'accounts.empid',
                    DB::raw("CONCAT(accounts.lname, ', ', accounts.fname, ' ', LEFT(mname, 1), '.') as empname"),
                    'change_request.remarks', 'change_request.file',
                    DB::raw("DATE_FORMAT(change_request.date_approve, '%M %e, %Y') as date_app_formatted"),
                    DB::raw("DATE_FORMAT(change_request.created_at, '%M %e, %Y, %h:%i %p') as created_at_formatted"),
                    DB::raw("DATE_FORMAT(change_request.created_at, '%M %e, %Y') as date_create"))
                ->orderBy('change_request.created_at', $sort);


        $changereq = $query->paginate($entries);

        return response()->json([
            'changereq' => $changereq,
        ],200);
    }

    // public function update(StorePositionRequest $request, $id){
    //     $validated = $request->validated();

    //     if ($validated) {
    //         DB::transaction(function () use ($validated, $request, $id) {
    //             $position = Position::findOrFail($id);
    //             $oldValues = Position::findOrFail($id);

    //             $position->update([
    //                 'unitid' => $validated['units'],
    //                 'name' => $validated['position'],
    //                 'status' => $request['status'],
    //             ]);

    //             if ($position->wasChanged()) {
    //                 $newUnit = Unit::find($validated['units'])?->name ?? 'Unknown';
    //                 $oldUnit = Unit::find($oldValues->unitid)?->name ?? 'Unknown';
    
    //                 $changes = [
    //                     'Position Name "'.$validated['position'].'" Updated.' => [$oldValues->name, $validated['position']],
    //                     'Business unit for position name "'.$validated['position'].'" updated.' => [$oldUnit, $newUnit],
    //                     'Status for position name "'.$validated['position'].'" Updated.' => [
    //                         $oldValues->status == 1 ? 'Active' : 'Inactive',
    //                         $request['status'] == 1 ? 'Active' : 'Inactive'
    //                     ]
    //                 ];
    
    //                 foreach ($changes as $action => [$oldVal, $newVal]) {
    //                     if ((string) $oldVal !== (string) $newVal) {
    //                         TransLog::logAction($action, $oldVal, $newVal, 'HR Access', $request, 1);
    //                     }
    //                 }
    //             }
    
    //         });

    //         return response()->json([
    //             'success' => true,
    //             'message' => 'Position updated successfully.'
    //         ]);
    //     }
    // }
}
