<?php

namespace App\Queries\Timesheet;

use App\Queries\Query;
use App\Handlers\Shift\HandleShiftSchedule;
use App\Queries\Holiday\HandleHolidayQuery;
use App\Actions\Timesheet\ComputeNightPremiumAction;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class GetTimesheetAdjustmentsQuery extends Query
{
    public static function execute($params = [])
    {
        $category = $params['category'] ?? 'logsheet';

        $builders = [
            'logsheet'     => 'buildLogsheet',
            'change-shift' => 'buildChangeShift',
            'overtime'     => 'buildOvertime',
            'obt'          => 'buildObt',
            'leaves'       => 'buildLeave',
        ];

        $method = $builders[$category] ?? null;
        if (!$method) {
            return ['data' => [], 'total' => 0, 'current_page' => 1, 'per_page' => 10, 'departments' => [], 'pay_periods' => []];
        }

        return self::$method($params);
    }

    // ─── Shared Helpers ─────────────────────────────────────────────────────

    private static function applyCommonFilters($query, $params, $searchColumns)
    {
        $search = $params['search'] ?? null;
        $department = $params['department'] ?? null;

        if ($search) {
            $query->where(function ($q) use ($search, $searchColumns) {
                foreach ($searchColumns as $i => $col) {
                    $i === 0
                        ? $q->where($col, 'like', "%{$search}%")
                        : $q->orWhere($col, 'like', "%{$search}%");
                }
            });
        }

        if ($department && $department !== 'all') {
            $query->where('vad.unit', $department);
        }

        return $query;
    }

    private static function paginate($query, $params, $orderColumn = 'created_at')
    {
        $page = max(1, (int) ($params['page'] ?? 1));
        $perPage = max(1, (int) ($params['per_page'] ?? 10));

        $total = $query->count();
        $rows = $query->orderBy($orderColumn, 'desc')
            ->forPage($page, $perPage)
            ->get();

        return [$rows, $total, $page, $perPage];
    }

    private static function departmentOptions()
    {
        return DB::table('vw_accounts_details')
            ->whereNotNull('unit')
            ->where('unit', '!=', '')
            ->distinct()
            ->orderBy('unit')
            ->pluck('unit')
            ->map(fn ($u) => ['value' => $u, 'label' => $u])
            ->prepend(['value' => 'all', 'label' => 'All Departments'])
            ->values()
            ->toArray();
    }

    private static function payPeriodOptions()
    {
        return DB::table('payroll_period')
            ->orderBy('id', 'desc')
            ->limit(24)
            ->get()
            ->map(function ($p) {
                $label = (!empty($p->period_start) && !empty($p->period_end))
                    ? date('M j', strtotime($p->period_start)) . ' - ' . date('M j, Y', strtotime($p->period_end))
                    : ('Period #' . $p->id);
                return ['value' => $p->id, 'label' => $label];
            })
            ->prepend(['value' => 'all', 'label' => 'All Pay Periods'])
            ->values()
            ->toArray();
    }

    /**
     * timesheet.absent is stored in HOURS (e.g. 8.00 for a full missed shift),
     * despite the audit table labeling the column "Absent (Days)" — convert here.
     */
    private static function absentDays($absentHrs)
    {
        return round(((float) ($absentHrs ?? 0)) / 8, 2);
    }

    private static function statusLabel($status)
    {
        return match ((int) $status) {
            1 => 'Approved',
            2 => 'Disapproved',
            default => 'Pending',
        };
    }

    private static function docNumber($prefix, $row)
    {
        return $row->docnumber ?: ($prefix . '-' . str_pad((string) $row->id, 6, '0', STR_PAD_LEFT));
    }

    private static function formatDate($value)
    {
        return $value ? date('Y-m-d', strtotime($value)) : null;
    }

    private static function formatDateTime($value)
    {
        return $value ? date('Y-m-d H:i', strtotime($value)) : null;
    }

    private static function baseRow($row, $prefix, $category, $categoryLabel)
    {
        return [
            'id'             => (int) $row->id,
            'docnumber'      => self::docNumber($prefix, $row),
            'idacct'         => (int) $row->idacct,
            'fullname'       => $row->fullname ?? 'Employee',
            'empid'          => $row->empid ?? '',
            'unit'           => $row->unit ?? 'Operations',
            'position'       => $row->position ?? null,
            'date'           => self::formatDate($row->date),
            'remarks'        => $row->remarks ?? null,
            'status'         => (int) $row->status,
            'status_label'   => self::statusLabel($row->status),
            'category'       => $category,
            'category_label' => $categoryLabel,
            'created_at'     => self::formatDateTime($row->created_at),
            'date_approve'   => self::formatDateTime($row->date_approve),
        ];
    }

    // ─── Logsheet (app_adjustment) ─────────────────────────────────────────

    private static function buildLogsheet($params)
    {
        $query = DB::table('app_adjustment AS aa')
            ->leftJoin('vw_accounts_details AS vad', 'aa.idacct', '=', 'vad.id')
            ->leftJoin('shift AS s', 'aa.idshift', '=', 's.id')
            ->leftJoin('timesheet AS ts', function ($join) {
                $join->on('ts.idacct', '=', 'aa.idacct')->on('ts.date', '=', 'aa.date');
            })
            ->select(
                'aa.id', 'aa.docnumber', 'aa.idacct', 'aa.date', 'aa.stime', 'aa.etime',
                'aa.remarks', 'aa.status', 'aa.created_at', 'aa.date_approve',
                'vad.empid', 'vad.fullname', 'vad.unit', 'vad.position',
                's.type AS shift_name',
                'ts.late', 'ts.ut', 'ts.absent', 'ts.np'
            );

        self::applyStatus($query, $params, 'aa.status');
        self::applyCommonFilters($query, $params, ['vad.empid', 'vad.fullname', 'vad.unit', 'aa.docnumber', 'aa.remarks']);

        [$rows, $total, $page, $perPage] = self::paginate($query, $params, 'aa.created_at');

        $data = $rows->map(function ($row) {
            $base = self::baseRow($row, 'AA', 'logsheet', 'Logsheet Correction');
            return array_merge($base, [
                'shift_name' => $row->shift_name ?? 'Regular Shift',
                'stime'      => $row->stime,
                'etime'      => $row->etime,
                'late'       => (float) ($row->late ?? 0),
                'ut'         => (float) ($row->ut ?? 0),
                'absent'     => self::absentDays($row->absent),
                'np'         => (float) ($row->np ?? 0),
            ]);
        })->values()->toArray();

        return [
            'data' => $data, 'total' => $total, 'current_page' => $page, 'per_page' => $perPage,
            'departments' => self::departmentOptions(), 'pay_periods' => self::payPeriodOptions(),
        ];
    }

    // ─── Change Shift (app_shift) ───────────────────────────────────────────

    private static function buildChangeShift($params)
    {
        $query = DB::table('app_shift AS ap')
            ->leftJoin('vw_accounts_details AS vad', 'ap.idacct', '=', 'vad.id')
            ->leftJoin('shift AS os', 'ap.oldshiftid', '=', 'os.id')
            ->leftJoin('shift AS ns', 'ap.newshiftid', '=', 'ns.id')
            ->leftJoin('timesheet AS ts', function ($join) {
                $join->on('ts.idacct', '=', 'ap.idacct')->on('ts.date', '=', 'ap.date');
            })
            ->select(
                'ap.id', 'ap.docnumber', 'ap.idacct', 'ap.date', 'ap.remarks', 'ap.status',
                'ap.created_at', 'ap.date_approve',
                'vad.empid', 'vad.fullname', 'vad.unit', 'vad.position',
                'os.type AS old_shift_name', 'os.stime AS old_stime', 'os.ftime AS old_ftime',
                'ns.type AS new_shift_name', 'ns.stime AS new_stime', 'ns.ftime AS new_ftime',
                'ts.timein', 'ts.timeout', 'ts.late', 'ts.ut', 'ts.absent', 'ts.np'
            );

        self::applyStatus($query, $params, 'ap.status');
        self::applyCommonFilters($query, $params, ['vad.empid', 'vad.fullname', 'vad.unit', 'ap.docnumber', 'ap.remarks']);

        [$rows, $total, $page, $perPage] = self::paginate($query, $params, 'ap.created_at');

        $data = $rows->map(function ($row) {
            $base = self::baseRow($row, 'CS', 'change-shift', 'Change Shift');
            return array_merge($base, [
                'old_shift_name' => $row->old_shift_name ?? '—',
                'old_shift_time' => ($row->old_stime && $row->old_ftime) ? substr($row->old_stime, 0, 5) . ' - ' . substr($row->old_ftime, 0, 5) : null,
                'new_shift_name' => $row->new_shift_name ?? '—',
                'new_shift_time' => ($row->new_stime && $row->new_ftime) ? substr($row->new_stime, 0, 5) . ' - ' . substr($row->new_ftime, 0, 5) : null,
                'timein'         => $row->timein,
                'timeout'        => $row->timeout,
                'late'           => (float) ($row->late ?? 0),
                'ut'             => (float) ($row->ut ?? 0),
                'absent'         => self::absentDays($row->absent),
                'np'             => (float) ($row->np ?? 0),
            ]);
        })->values()->toArray();

        return [
            'data' => $data, 'total' => $total, 'current_page' => $page, 'per_page' => $perPage,
            'departments' => self::departmentOptions(), 'pay_periods' => self::payPeriodOptions(),
        ];
    }

    // ─── Official Business Trip (app_obt) ──────────────────────────────────

    private static function buildObt($params)
    {
        $query = DB::table('app_obt AS ao')
            ->leftJoin('vw_accounts_details AS vad', 'ao.idacct', '=', 'vad.id')
            ->select(
                'ao.id', 'ao.docnumber', 'ao.idacct', 'ao.date', 'ao.stime', 'ao.etime',
                'ao.obt_type', 'ao.hrs', 'ao.remarks', 'ao.status', 'ao.created_at', 'ao.date_approve',
                'vad.empid', 'vad.fullname', 'vad.unit', 'vad.position'
            );

        self::applyStatus($query, $params, 'ao.status');
        self::applyCommonFilters($query, $params, ['vad.empid', 'vad.fullname', 'vad.unit', 'ao.docnumber', 'ao.remarks']);

        [$rows, $total, $page, $perPage] = self::paginate($query, $params, 'ao.created_at');

        $data = $rows->map(function ($row) {
            $hrs = (float) ($row->hrs ?? 0);
            $base = self::baseRow($row, 'OB', 'obt', 'Official Business Trip');
            return array_merge($base, [
                'stime'    => $row->stime,
                'etime'    => $row->etime,
                'obt_type' => $row->obt_type ?? 'Official Business',
                'hrs'      => $hrs,
                'days'     => round($hrs / 8, 2),
            ]);
        })->values()->toArray();

        return [
            'data' => $data, 'total' => $total, 'current_page' => $page, 'per_page' => $perPage,
            'departments' => self::departmentOptions(), 'pay_periods' => self::payPeriodOptions(),
        ];
    }

    // ─── Leave (app_leave) ──────────────────────────────────────────────────

    private static function buildLeave($params)
    {
        $query = DB::table('app_leave AS al')
            ->leftJoin('vw_accounts_details AS vad', 'al.idacct', '=', 'vad.id')
            ->leftJoin('leaves AS lv', 'al.idleave', '=', 'lv.id')
            ->select(
                'al.id', 'al.docnumber', 'al.idacct', 'al.date', 'al.stime', 'al.etime',
                'al.hrs', 'al.days', 'al.remarks', 'al.status', 'al.created_at', 'al.date_approve',
                'vad.empid', 'vad.fullname', 'vad.unit', 'vad.position',
                'lv.type AS leave_type', 'lv.alias AS leave_alias', 'lv.color AS leave_color', 'lv.paid AS leave_paid'
            );

        self::applyStatus($query, $params, 'al.status');
        self::applyCommonFilters($query, $params, ['vad.empid', 'vad.fullname', 'vad.unit', 'al.docnumber', 'al.remarks']);

        [$rows, $total, $page, $perPage] = self::paginate($query, $params, 'al.created_at');

        $data = $rows->map(function ($row) {
            $base = self::baseRow($row, 'LV', 'leaves', 'Leave Filing');
            return array_merge($base, [
                'leave_type'   => $row->leave_type ?? 'Leave',
                'leave_alias'  => $row->leave_alias ?? null,
                'leave_color'  => $row->leave_color ?? null,
                'leave_paid'   => (bool) $row->leave_paid,
                'stime'        => $row->stime,
                'etime'        => $row->etime,
                'hrs'          => (float) ($row->hrs ?? 0),
                'days'         => (float) ($row->days ?? 0),
            ]);
        })->values()->toArray();

        return [
            'data' => $data, 'total' => $total, 'current_page' => $page, 'per_page' => $perPage,
            'departments' => self::departmentOptions(), 'pay_periods' => self::payPeriodOptions(),
        ];
    }

    // ─── Overtime (app_overtime) — holiday-type / rest-day OT breakdown ────

    private static function buildOvertime($params)
    {
        $query = DB::table('app_overtime AS aot')
            ->leftJoin('vw_accounts_details AS vad', 'aot.idacct', '=', 'vad.id')
            ->select(
                'aot.id', 'aot.docnumber', 'aot.idacct', 'aot.date', 'aot.stime', 'aot.etime',
                'aot.hrs', 'aot.remarks', 'aot.status', 'aot.created_at', 'aot.date_approve',
                'vad.empid', 'vad.fullname', 'vad.unit', 'vad.position'
            );

        self::applyStatus($query, $params, 'aot.status');
        self::applyCommonFilters($query, $params, ['vad.empid', 'vad.fullname', 'vad.unit', 'aot.docnumber', 'aot.remarks']);

        [$rows, $total, $page, $perPage] = self::paginate($query, $params, 'aot.created_at');

        // Batch-fetch holidays across the page's date range once (avoids N+1 lookups).
        $dates = $rows->pluck('date')->filter()->unique()->values();
        $holidays = $dates->isNotEmpty()
            ? HandleHolidayQuery::getHolidays([
                'startDate' => $dates->min(),
                'endDate'   => $dates->max(),
            ])
            : collect();

        // Cache each employee's weekly rest-day schedule (one lookup per employee, not per row).
        $scheduleCache = [];

        $data = $rows->map(function ($row) use ($holidays, &$scheduleCache) {
            $hrs = (float) ($row->hrs ?? 0);
            $bucket = self::resolveOvertimeBucket($row->idacct, $row->date, $holidays, $scheduleCache);
            $npotHrs = self::resolveNightPremiumOvertimeHrs($row->date, $row->stime, $row->etime);

            $base = self::baseRow($row, 'OT', 'overtime', 'Overtime Claim');
            $days = round($hrs / 8, 2);
            $npotDays = round($npotHrs / 8, 2);

            $bucketKeys = ['reg', 'rd', 'lh', 'lhrd', 'sh', 'shrd', 'lsh', 'lshrd', 'dlh', 'dlhrd', 'dsh', 'dshrd'];
            $zeroDays = array_fill_keys(array_map(fn ($k) => "ot_{$k}_days", $bucketKeys), 0.0);
            $zeroHrs = array_fill_keys(array_map(fn ($k) => "ot_{$k}_hrs", $bucketKeys), 0.0);
            $zeroNpotDays = array_fill_keys(array_map(fn ($k) => "npot_{$k}_days", $bucketKeys), 0.0);
            $zeroNpotHrs = array_fill_keys(array_map(fn ($k) => "npot_{$k}_hrs", $bucketKeys), 0.0);

            // Only the 8 buckets the payroll engine actually computes (reg/rd/sh/shrd/lh/lhrd/lsh/lshrd)
            // are ever populated. dlh/dlhrd/dsh/dshrd stay at 0 — there is no "double legal" vs
            // "double special" distinction anywhere else in the system to source them from.
            $zeroDays["ot_{$bucket}_days"] = $days;
            $zeroHrs["ot_{$bucket}_hrs"] = round($hrs, 2);
            $zeroNpotDays["npot_{$bucket}_days"] = $npotDays;
            $zeroNpotHrs["npot_{$bucket}_hrs"] = round($npotHrs, 2);

            return array_merge($base, $zeroDays, $zeroHrs, $zeroNpotDays, $zeroNpotHrs, [
                'stime'        => $row->stime,
                'etime'        => $row->etime,
                'hrs'          => $hrs,
                'holiday_type' => self::bucketLabel($bucket),
            ]);
        })->values()->toArray();

        return [
            'data' => $data, 'total' => $total, 'current_page' => $page, 'per_page' => $perPage,
            'departments' => self::departmentOptions(), 'pay_periods' => self::payPeriodOptions(),
        ];
    }

    /**
     * Buckets an overtime application into the same 8 holiday/rest-day categories the
     * payroll engine already computes in HandleTimesheet::buildDayRecord() (mirrored here
     * so the Timesheet Adjustment audit view agrees with payroll's numbers), using the
     * same source-of-truth helpers (HandleShiftSchedule + HandleHolidayQuery).
     */
    private static function resolveOvertimeBucket($idacct, $date, $holidays, &$scheduleCache)
    {
        if (!array_key_exists($idacct, $scheduleCache)) {
            $scheduleCache[$idacct] = HandleShiftSchedule::shiftSchedule($idacct);
        }
        $sched = $scheduleCache[$idacct];
        $dayOfWeek = Carbon::parse($date)->format('l');
        $isRestDay = ($sched[$dayOfWeek]['type'] ?? '') === 'Restday';

        $dateKey = self::formatDate($date);
        $holidayType = $holidays[$dateKey]['type'] ?? '';

        $isLegalHoliday = $holidayType === 'Regular Holiday';
        $isSpecialHoliday = in_array($holidayType, ['Special Non-Working Holiday', 'Special Working Holiday']);
        $isDoubleHoliday = $holidayType === 'Double Holiday';

        if ($isLegalHoliday) return $isRestDay ? 'lhrd' : 'lh';
        if ($isSpecialHoliday) return $isRestDay ? 'shrd' : 'sh';
        if ($isDoubleHoliday) return $isRestDay ? 'lshrd' : 'lsh';

        return $isRestDay ? 'rd' : 'reg';
    }

    /**
     * Hours of an overtime span that fall within the night-differential window
     * (10:00 PM – 6:00 AM), mirroring HandleTimesheet's $npOTHrs computation.
     */
    private static function resolveNightPremiumOvertimeHrs($date, $stime, $etime)
    {
        if (!$stime || !$etime) {
            return 0.0;
        }

        $dateStr = self::formatDate($date);
        $otStime = Carbon::parse("{$dateStr} {$stime}");
        $otEtime = Carbon::parse("{$dateStr} {$etime}");
        if ($otEtime->lte($otStime)) {
            $otEtime->addDay();
        }

        $npstime = Carbon::parse("{$dateStr} 22:00:00");
        $npftime = Carbon::parse("{$dateStr} 06:00:00")->addDay();

        $result = ComputeNightPremiumAction::execute($otStime, $otEtime, $otStime, $otEtime, $npstime, $npftime);

        return is_array($result) ? (float) $result['hrs'] : 0.0;
    }

    private static function bucketLabel($bucket)
    {
        return match ($bucket) {
            'rd' => 'Rest Day',
            'lh' => 'Legal Holiday',
            'lhrd' => 'Legal Holiday + Rest Day',
            'sh' => 'Special Holiday',
            'shrd' => 'Special Holiday + Rest Day',
            'lsh' => 'Double Holiday',
            'lshrd' => 'Double Holiday + Rest Day',
            default => 'Regular Day',
        };
    }

    private static function applyStatus($query, $params, $column)
    {
        $status = $params['status'] ?? null;
        if ($status !== null && $status !== 'all' && $status !== '') {
            $query->where($column, (int) $status);
        }
    }
}
