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

        $filter['empname'] = GlobalController::getFilterEmpname();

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

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('accounts.empid', 'like', "%{$search}%")
                  ->orWhere('accounts.fname', 'like', "%{$search}%")
                  ->orWhere('accounts.lname', 'like', "%{$search}%")
                  ->orWhere('change_request.docnumber', 'like', "%{$search}%");
            });
        }


        $changereq = $query->paginate($entries);

        $changereq->getCollection()->transform(function ($item) {
            $item->old_data = json_decode($item->old_data, true);
            $item->new_data = json_decode($item->new_data, true);
            return $item;
        });

        return response()->json([
            'changereq' => $changereq,
            'filter' => $filter
        ],200);
    }
}
