<?php

namespace App\Http\Controllers\manager;

use Illuminate\Http\Request;
use App\Models\AppChangeShift;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\AppAdjustment;
use App\Models\AppLeave;
use App\Models\AppOfficialBusinessTrip;
use App\Models\AppOvertime;
use Illuminate\Support\Facades\Auth;

class ApprovalRequestController extends Controller
{
    public function index()
    {
        $shifts = AppChangeShift::pendingApproval();
        $adjustments = AppAdjustment::pendingApproval();
        $overtime = AppOvertime::pendingApproval();
        $obt = AppOfficialBusinessTrip::pendingApproval();
        $leaves = AppLeave::pendingApproval();

        // Merge all three collections
        $merged = collect([$shifts, $adjustments, $overtime, $obt, $leaves])->flatten(1);

        return response()->json($merged, 200);
    }
}
