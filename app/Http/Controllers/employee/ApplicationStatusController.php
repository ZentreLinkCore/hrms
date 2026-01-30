<?php

namespace App\Http\Controllers\employee;

use App\Domain\Queries\PayPeriod\HandlePayPeriodQuery;
use App\Http\Controllers\Controller;
use App\Models\AppAdjustment;
use App\Models\AppChangeShift;
use App\Models\AppLeave;
use App\Models\AppOfficialBusinessTrip;
use App\Models\AppOvertime;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ApplicationStatusController extends Controller
{
    public function index(Request $request)
    {
        $req = $request->all();    
        
        $cutoff_period = HandlePayPeriodQuery::handlePeriod();

        $start = Carbon::parse($cutoff_period['period_start']);
        $end   = Carbon::parse($cutoff_period['period_end']);
        
        $cs = AppChangeShift::select('id', 'docnumber', 'date', 'status', DB::raw("'cs' as type"), DB::raw("'Change Shift' as str_type"), 'created_at');
        $aa = AppAdjustment::select('id', 'docnumber', 'date', 'status', DB::raw("'aa' as type"), DB::raw("'Attendance Adjustment' as str_type"), 'created_at');
        $ot = AppOvertime::select('id', 'docnumber', 'date', 'status', DB::raw("'ot' as type"), DB::raw("'Overtime' as str_type"), 'created_at');
        $obt = AppOfficialBusinessTrip::select('id', 'docnumber', 'date', 'status', DB::raw("'obt' as type"), DB::raw("'Official Business Trip' as str_type"), 'created_at');
        $leave = AppLeave::select('id', 'docnumber', 'date', 'status', DB::raw("'leave' as type"), DB::raw("'Leave' as str_type"), 'created_at');
        
        $query = DB::query()->fromSub(
            $cs
                ->unionAll($aa)
                ->unionAll($ot)
                ->unionAll($obt)
                ->unionAll($leave),
            'application_status'
        );

        if(isset($req['type']) && $req['type']){
            $query->where('type', $req['type']);
        }

        if(isset($req['date_from']) && $req['date_from'] && isset($req['date_to']) && $req['date_to']){
            $date_from = Carbon::parse($req['date_from'])->format('Y-m-d');
            $date_to = Carbon::parse($req['date_to'])->format('Y-m-d');
            $query->whereBetween('date', [$date_from, $date_to]);
        }else{
            $query->whereBetween('date', [$start->format('Y-m-d'), $end->format('Y-m-d')]);
        }

        if (!empty($req['search'])) {
            $search = strtolower(trim($req['search']));
            $statusMap = [
                'approved' => 1,
                'pending' => 0,
                'disapproved' => 2,
                'canceled' => 3,
                'cancelled' => 3,
            ];
            $fullMonths = [
                'january','february','march','april','may','june','july','august','september','october','november','december'
            ];
            $abbrMonths = [
                'jan','feb','mar','apr','may','jun','jul','aug','sep','oct','nov','dec'
            ];
            $query->where(function ($q) use ($search, $statusMap, $fullMonths, $abbrMonths) {
                // Basic LIKEs for main fields
                $q->whereRaw('LOWER(docnumber) like ?', ["%{$search}%"])
                  ->orWhereRaw('LOWER(str_type) like ?', ["%{$search}%"]);

                // Optimize date search: only add LIKEs if search contains month or digit
                if (preg_match('/[a-z]{3,}|\d{1,2}/i', $search)) {
                    $q->orWhereRaw("LOWER(DATE_FORMAT(date, '%M %e, %Y')) like ?", ["%{$search}%"])
                      ->orWhereRaw("LOWER(DATE_FORMAT(date, '%b %e, %Y')) like ?", ["%{$search}%"])
                      ->orWhereRaw("LOWER(DATE_FORMAT(created_at, '%M %e, %Y')) like ?", ["%{$search}%"])
                      ->orWhereRaw("LOWER(DATE_FORMAT(created_at, '%b %e, %Y')) like ?", ["%{$search}%"]);
                }

                // Year search
                if (preg_match('/^\d{4}$/', $search)) {
                    $q->orWhereRaw("YEAR(date) = ?", [$search])
                      ->orWhereRaw("YEAR(created_at) = ?", [$search]);
                }

                // Month search
                if (in_array($search, $fullMonths)) {
                    $q->orWhereRaw("LOWER(DATE_FORMAT(date, '%M')) = ?", [$search])
                      ->orWhereRaw("LOWER(DATE_FORMAT(created_at, '%M')) = ?", [$search]);
                } elseif (in_array($search, $abbrMonths)) {
                    $q->orWhereRaw("LOWER(DATE_FORMAT(date, '%b')) = ?", [$search])
                      ->orWhereRaw("LOWER(DATE_FORMAT(created_at, '%b')) = ?", [$search]);
                }

                // Month and day search (e.g., 'Dec 1', 'January 15')
                if (preg_match('/^([a-z]{3,9}) ?([0-9]{1,2})$/i', $search, $matches)) {
                    $month = strtolower($matches[1]);
                    $day = ltrim($matches[2], '0');
                    if (in_array($month, $abbrMonths) || in_array($month, $fullMonths)) {
                        $q->orWhereRaw("LOWER(DATE_FORMAT(date, '%b %e')) = ?", ["$month $day"])
                          ->orWhereRaw("LOWER(DATE_FORMAT(date, '%M %e')) = ?", ["$month $day"])
                          ->orWhereRaw("LOWER(DATE_FORMAT(created_at, '%b %e')) = ?", ["$month $day"])
                          ->orWhereRaw("LOWER(DATE_FORMAT(created_at, '%M %e')) = ?", ["$month $day"]);
                    }
                }

                // Status string search (allow any substring, e.g., 'appro', 'pend', 'disap', 'canc')
                foreach ($statusMap as $statusStr => $statusVal) {
                    if (strpos($statusStr, $search) !== false || strpos($search, $statusStr) !== false) {
                        $q->orWhere('status', $statusVal);
                    }
                }
            });
        }

        if (isset($req['status']) && $req['status']) {
            $query->where('status', $req['status']);
        }

        $results = $query
            ->orderBy('created_at', 'desc')
            ->paginate(5);
    
        return response()->json([
            'message' => 'Application Status Endpoint',
            'data' => $results,
        ], 200);
    }
}
