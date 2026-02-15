<?php

namespace App\Domain\Handlers\ApplicationStatus;

use Carbon\Carbon;
use App\Models\AppLeave;
use App\Models\AppOvertime;
use App\Models\AppAdjustment;
use App\Models\AppChangeShift;
use App\Domain\Handlers\Handler;
use Illuminate\Support\Facades\DB;
use App\Models\AppOfficialBusinessTrip;
use App\Domain\Queries\PayPeriod\HandlePayPeriodQuery;

class HandleApplicationStatus extends Handler
{
    public static function getApplicationStatus($id, $req = array()) {
        $cutoff_period = HandlePayPeriodQuery::handlePeriod();

        $start = Carbon::parse($cutoff_period['period_start']);
        $end   = Carbon::parse($cutoff_period['period_end']);
        
        // Optimize: Select only needed columns and add indexes on: idacct, date, status, created_at
        $cs = AppChangeShift::select('id', 'idacct', 'docnumber', 'date', 'status', DB::raw("'cs' as type"), DB::raw("'Change Shift' as str_type"), 'created_at')
            ->where('idacct', $id);
        $aa = AppAdjustment::select('id', 'idacct', 'docnumber', 'date', 'status', DB::raw("'aa' as type"), DB::raw("'Attendance Adjustment' as str_type"), 'created_at')
            ->where('idacct', $id);
        $ot = AppOvertime::select('id', 'idacct', 'docnumber', 'date', 'status', DB::raw("'ot' as type"), DB::raw("'Overtime' as str_type"), 'created_at')
            ->where('idacct', $id);
        $obt = AppOfficialBusinessTrip::select('id', 'idacct', 'docnumber', 'date', 'status', DB::raw("'obt' as type"), DB::raw("'Official Business Trip' as str_type"), 'created_at')
            ->where('idacct', $id);
        $leave = AppLeave::select('id', 'idacct', 'docnumber', 'date', 'status', DB::raw("'leave' as type"), DB::raw("'Leave' as str_type"), 'created_at')
            ->where('idacct', $id);
        
        // Apply type filter before union for better performance
        if(isset($req['type']) && $req['type']){
            $typeMap = [
                'cs' => $cs,
                'aa' => $aa,
                'ot' => $ot,
                'obt' => $obt,
                'leave' => $leave,
            ];
            
            if(isset($typeMap[$req['type']])){
                $query = DB::query()->fromSub($typeMap[$req['type']], 'application_status');
            } else {
                // If invalid type, return empty result
                $query = DB::query()->fromSub($cs->whereRaw('1 = 0'), 'application_status');
            }
        } else {
            $query = DB::query()->fromSub(
                $cs
                    ->unionAll($aa)
                    ->unionAll($ot)
                    ->unionAll($obt)
                    ->unionAll($leave),
                'application_status'
            );
        }

        // Apply date filter (for application date field)
        if(isset($req['date_from']) && $req['date_from'] && isset($req['date_to']) && $req['date_to']){
            $date_from = Carbon::parse($req['date_from'])->format('Y-m-d');
            $date_to = Carbon::parse($req['date_to'])->format('Y-m-d');
            $query->whereBetween('date', [$date_from, $date_to]);
        }else{
            $query->whereBetween('date', [$start->format('Y-m-d'), $end->format('Y-m-d')]);
        }

        // Apply created_at date filter (for filed date) - handle timestamp field
        if(isset($req['created_from']) && $req['created_from'] && isset($req['created_to']) && $req['created_to']){
            $created_from = Carbon::parse($req['created_from'])->startOfDay()->format('Y-m-d H:i:s');
            $created_to = Carbon::parse($req['created_to'])->endOfDay()->format('Y-m-d H:i:s');
            $query->whereBetween('created_at', [$created_from, $created_to]);
        }

        // Optimized search
        if (!empty($req['search'])) {
            $search = strtolower(trim($req['search']));
            
            $query->where(function ($q) use ($search) {
                // Basic fields - these are fast
                $q->whereRaw('LOWER(docnumber) like ?', ["%{$search}%"])
                  ->orWhereRaw('LOWER(str_type) like ?', ["%{$search}%"]);

                // Status mapping
                $statusMap = [
                    'approved' => 1,
                    'approve' => 1,
                    'pending' => 0,
                    'pend' => 0,
                    'disapproved' => 2,
                    'disapprove' => 2,
                    'declined' => 2,
                    'decline' => 2,
                    'canceled' => 3,
                    'cancelled' => 3,
                ];
                
                if(isset($statusMap[$search])){
                    $q->orWhere('status', $statusMap[$search]);
                }

                // Only do expensive date formatting if search looks like a date
                if (preg_match('/[0-9]{1,4}|jan|feb|mar|apr|may|jun|jul|aug|sep|oct|nov|dec/i', $search)) {
                    // Year search - simple and fast
                    if (preg_match('/^\d{4}$/', $search)) {
                        $q->orWhereRaw("YEAR(date) = ?", [$search]);
                    }
                    // Month and day search (e.g., 'Jan 5', 'December 15')
                    else if (preg_match('/^(jan|feb|mar|apr|may|jun|jul|aug|sep|oct|nov|dec)[a-z]* ?\d{1,2}$/i', $search)) {
                        $q->orWhereRaw("DATE_FORMAT(date, '%b %e') like ?", ["%{$search}%"])
                          ->orWhereRaw("DATE_FORMAT(date, '%M %e') like ?", ["%{$search}%"]);
                    }
                    // Month abbreviation only
                    else if (preg_match('/^(jan|feb|mar|apr|may|jun|jul|aug|sep|oct|nov|dec)[a-z]*$/i', $search)) {
                        $q->orWhereRaw("LOWER(DATE_FORMAT(date, '%b')) like ?", ["%{$search}%"])
                          ->orWhereRaw("LOWER(DATE_FORMAT(date, '%M')) like ?", ["%{$search}%"]);
                    }
                    // Date with day (general pattern)
                    else if (preg_match('/\d{1,2}/', $search)) {
                        $q->orWhereRaw("DATE_FORMAT(date, '%b %e, %Y') like ?", ["%{$search}%"]);
                    }
                }
            });
        }

        // Apply status filter
        if (isset($req['status']) && is_numeric($req['status'])) {
            $query->where('status', $req['status']);
        }

        // Pagination parameters
        $perPage = isset($req['per_page']) && is_numeric($req['per_page']) 
            ? (int)$req['per_page'] 
            : 10; // Default 10 items per page
        
        $page = isset($req['page']) && is_numeric($req['page']) 
            ? (int)$req['page'] 
            : 1; // Default first page

        $results = $query
            ->orderBy('created_at', 'desc')
            ->paginate($perPage, ['*'], 'page', $page);
            
        return $results;
    }   
}