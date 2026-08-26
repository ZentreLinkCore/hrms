<?php

namespace App\Queries\ManagementReports;

use App\Queries\Query;
use App\Models\AccountDetailVW;
use App\Models\Timesheet;
use App\Models\AppLeave;
use App\Models\AppAdjustment;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class GetManagementReportsQuery extends Query
{
    protected static $unitCache = [];
    protected static $subordinateCache = [];

    /**
     * Recursively collect all unit IDs managed by the given user,
     * including all descendant sub-units (children, grandchildren, etc.),
     * matching the logic in MyTeamController.
     */
    public static function getManagedUnitIds($userId): array
    {
        if (isset(self::$unitCache[$userId])) {
            return self::$unitCache[$userId];
        }

        $allUnits = DB::table('units')
            ->where(function($q) {
                $q->where('status', 1)->orWhereNull('status');
            })
            ->select('id', 'idunder', 'idhead')
            ->get();

        $directUnitIds = $allUnits
            ->filter(function($u) use ($userId) {
                return (int)($u->idhead ?? 0) === (int)$userId;
            })
            ->pluck('id')
            ->map(fn($id) => (int)$id)
            ->toArray();

        // Fallback: if user is not explicitly listed as head, check their own unit
        if (empty($directUnitIds)) {
            $userAcc = DB::table('vw_accounts_details')->where('id', $userId)->first();
            if ($userAcc && !empty($userAcc->unit_id)) {
                $directUnitIds = [(int)$userAcc->unit_id];
            }
        }

        $allManagedUnitIds = [];
        $queue = $directUnitIds;

        while (!empty($queue)) {
            foreach ($queue as $uid) {
                $allManagedUnitIds[] = (int)$uid;
            }
            $children = $allUnits
                ->whereIn('idunder', $queue)
                ->pluck('id')
                ->map(fn($id) => (int)$id)
                ->toArray();
            $newChildren = array_values(array_diff($children, $allManagedUnitIds));
            if (empty($newChildren)) {
                break;
            }
            $queue = $newChildren;
        }

        return self::$unitCache[$userId] = array_values(array_unique($allManagedUnitIds));
    }

    /**
     * Get list of managed departments/units for the logged in manager
     */
    public static function getManagedDepartments($userId): array
    {
        $managedUnitIds = self::getManagedUnitIds($userId);
        if (empty($managedUnitIds)) {
            return [];
        }

        return DB::table('units')
            ->where(function($q) {
                $q->where('status', 1)->orWhereNull('status');
            })
            ->whereIn('id', $managedUnitIds)
            ->select('id', 'name')
            ->orderBy('name', 'asc')
            ->get()
            ->map(fn($u) => ['id' => (int)$u->id, 'name' => $u->name])
            ->toArray();
    }

    /**
     * Collect the given unit ID plus all its recursive descendants (children, grandchildren, etc.).
     */
    public static function getSubUnitIds(int $unitId): array
    {
        $allUnits = DB::table('units')
            ->where(function($q) {
                $q->where('status', 1)->orWhereNull('status');
            })
            ->select('id', 'idunder')
            ->get();

        $result = [(int)$unitId];
        $queue = [(int)$unitId];

        while (!empty($queue)) {
            $children = $allUnits
                ->whereIn('idunder', $queue)
                ->pluck('id')
                ->map(fn($id) => (int)$id)
                ->toArray();
            $newChildren = array_values(array_diff($children, $result));
            if (empty($newChildren)) {
                break;
            }
            foreach ($newChildren as $cid) {
                $result[] = (int)$cid;
            }
            $queue = $newChildren;
        }

        return array_values(array_unique($result));
    }

    /**
     * Resolves a department filter param (numeric ID, numeric string, or name string)
     * into all matching unit IDs including recursive sub-units (idunder).
     */
    public static function resolveDepartmentUnitIds($dept, array $managedUnitIds = []): array
    {
        if (empty($dept) || $dept === 'all') {
            return $managedUnitIds;
        }

        $targetUnitId = null;
        if (is_numeric($dept)) {
            $targetUnitId = (int) $dept;
        } else {
            $unit = DB::table('units')
                ->where(function($q) {
                    $q->where('status', 1)->orWhereNull('status');
                })
                ->where(function($q) use ($dept) {
                    $q->where('name', $dept)
                      ->orWhere('name', 'like', "%{$dept}%");
                })
                ->first();
            if ($unit) {
                $targetUnitId = (int) $unit->id;
            }
        }

        if ($targetUnitId !== null) {
            $unitAndSubIds = self::getSubUnitIds($targetUnitId);
            if (!empty($managedUnitIds)) {
                return array_values(array_intersect($unitAndSubIds, $managedUnitIds));
            }
            return $unitAndSubIds;
        }

        return [];
    }

    /**
     * Query active employees in these managed units
     */
    public static function getSubordinateIds($userId)
    {
        if (isset(self::$subordinateCache[$userId])) {
            return self::$subordinateCache[$userId];
        }

        $managedUnitIds = self::getManagedUnitIds($userId);

        if (empty($managedUnitIds)) {
            return self::$subordinateCache[$userId] = [];
        }

        return self::$subordinateCache[$userId] = DB::table('accountjob')
            ->join('accounts', 'accountjob.idacct', '=', 'accounts.id')
            ->where('accounts.status', 1)
            ->whereIn('accountjob.unitid', $managedUnitIds)
            ->pluck('accountjob.idacct')
            ->map(fn($id) => (int)$id)
            ->toArray();
    }

    public static function getTardiness($userId, $params = [])
    {
        $managedUnitIds = self::getManagedUnitIds($userId);
        $subordinateIds = self::getSubordinateIds($userId);
        if (empty($subordinateIds)) {
            return [
                'data' => [],
                'total' => 0,
                'statistics' => [
                    'total_late' => 0,
                    'avg_minutes' => 0,
                    'pending_count' => 0,
                    'excused_count' => 0
                ]
            ];
        }

        $cutoff_period = \App\Queries\PayPeriod\HandlePayPeriodQuery::handlePeriod($params);
        $baseQuery = Timesheet::join('vw_accounts_details', 'timesheet.idacct', '=', 'vw_accounts_details.id')
            ->leftJoin('shift', 'timesheet.idshift', '=', 'shift.id')
            ->leftJoin('app_adjustment', function($join) {
                $join->on('timesheet.idacct', '=', 'app_adjustment.idacct')
                     ->on('timesheet.date', '=', 'app_adjustment.date');
            })
            ->whereIn('timesheet.idacct', $subordinateIds)
            ->whereBetween('timesheet.date', [$cutoff_period['period_start'], $cutoff_period['period_end']]);

        if (!empty($params['search'])) {
            $search = $params['search'];
            $baseQuery->where(function($q) use ($search) {
                $q->where('vw_accounts_details.fullname', 'like', "%{$search}%")
                  ->orWhere('vw_accounts_details.empid', 'like', "%{$search}%")
                  ->orWhere('vw_accounts_details.position', 'like', "%{$search}%");
            });
        }

        if (!empty($params['department']) && $params['department'] !== 'all') {
            $deptUnitIds = self::resolveDepartmentUnitIds($params['department'], $managedUnitIds);
            if (!empty($deptUnitIds)) {
                $baseQuery->whereIn('vw_accounts_details.unit_id', $deptUnitIds);
            } else {
                $dept = $params['department'];
                $baseQuery->where(function($q) use ($dept) {
                    $q->where('vw_accounts_details.unit', $dept)
                      ->orWhere('vw_accounts_details.unit_id', $dept);
                });
            }
        }

        $records = $baseQuery->select(
            'timesheet.id',
            'timesheet.idacct',
            'timesheet.date',
            'timesheet.timein',
            'timesheet.timeout',
            'timesheet.date_in',
            'timesheet.date_out',
            'vw_accounts_details.empid',
            'vw_accounts_details.fullname',
            'vw_accounts_details.position',
            'vw_accounts_details.unit as department',
            'vw_accounts_details.profile',
            'shift.type as shift_name',
            'shift.stime as shift_stime',
            'shift.ftime as shift_ftime',
            'app_adjustment.status as adj_status',
            'app_adjustment.remarks as adj_remarks'
        )->orderBy('timesheet.date', 'desc')->get();

        $mapped = $records->map(function($ts) {
            $initials = collect(explode(' ', $ts->fullname))->map(fn($n) => $n[0] ?? '')->join('');
            $initials = strtoupper(substr($initials, 0, 2));

            $colors = ['bg-teal-500', 'bg-purple-500', 'bg-blue-500', 'bg-rose-500', 'bg-amber-500', 'bg-indigo-500', 'bg-emerald-500', 'bg-orange-500', 'bg-cyan-500', 'bg-slate-500'];
            $avatar_bg = $colors[$ts->id % count($colors)];

            $status = 'pending';
            $reason = 'No explanation submitted';

            if ($ts->adj_status !== null) {
                if ($ts->adj_status == 0) {
                    $status = 'pending';
                    $reason = $ts->adj_remarks ?? 'Pending explanation';
                } elseif ($ts->adj_status == 1) {
                    $status = 'resolved';
                    $reason = $ts->adj_remarks ?? 'Excused by manager';
                } elseif ($ts->adj_status == 2) {
                    $status = 'deduction';
                    $reason = $ts->adj_remarks ?? 'Disapproved by manager';
                }
            } else {
                $daysDiff = Carbon::parse($ts->date)->diffInDays(Carbon::now());
                if ($daysDiff > 3) {
                    $status = 'deduction';
                    $reason = 'No explanation submitted in time';
                }
            }

            $late_minutes = 0;
            if ($ts->timein && $ts->shift_stime) {
                $dateStr = Carbon::parse($ts->date)->toDateString();
                $stimeObj = Carbon::parse($dateStr . ' ' . $ts->shift_stime);
                $date_in = $ts->date_in ? Carbon::parse($ts->date_in)->toDateString() : $dateStr;
                $datetimein = Carbon::parse($date_in . ' ' . $ts->timein);
                if ($stimeObj->lt($datetimein)) {
                    $late_minutes = $stimeObj->diffInMinutes($datetimein);
                }
            }

            $approver_remarks = null;
            if ($ts->adj_status == 1) {
                $approver_remarks = $ts->adj_remarks ?? 'Excused by manager';
            } elseif ($ts->adj_status == 2) {
                $approver_remarks = $ts->adj_remarks ?? 'Disapproved by manager';
            }

            $empIdFormatted = !empty($ts->empid) ? (is_numeric($ts->empid) ? str_pad((string)$ts->empid, 5, '0', STR_PAD_LEFT) : (string)$ts->empid) : '—';

            return [
                'id' => $ts->id,
                'emp_id' => $empIdFormatted,
                'name' => $ts->fullname,
                'initials' => $initials,
                'avatar_bg' => $avatar_bg,
                'profile' => $ts->profile ?? null,
                'position' => $ts->position ?? '',
                'department' => $ts->department ?? '',
                'date' => Carbon::parse($ts->date)->format('Y-m-d'),
                'shift' => $ts->shift_name ?? '08:00 AM - 05:00 PM',
                'actual_in' => $ts->timein ? Carbon::parse($ts->timein)->format('h:i A') : '',
                'late_minutes' => $late_minutes,
                'status' => $status,
                'reason' => $reason,
                'approver_remarks' => $approver_remarks
            ];
        });

        $mapped = $mapped->filter(function($x) {
            return $x['late_minutes'] > 0;
        })->values();

        $statusFilter = $params['status'] ?? 'all';
        if ($statusFilter !== 'all') {
            $mapped = $mapped->filter(function($x) use ($statusFilter) {
                if ($statusFilter === 'excused') {
                    return $x['status'] === 'excused' || $x['status'] === 'resolved';
                }
                return $x['status'] === $statusFilter;
            })->values();
        }

        $totalLate = $mapped->count();
        $avgMinutes = $totalLate ? round($mapped->avg('late_minutes')) : 0;
        $pendingCount = $mapped->filter(fn($x) => $x['status'] === 'pending')->count();
        $excusedCount = $mapped->filter(fn($x) => $x['status'] === 'excused' || $x['status'] === 'resolved')->count();

        $page = intval($params['page'] ?? 1);
        $limit = $params['limit'] ?? 10;
        
        if ($limit !== 'all') {
            $limit = intval($limit);
            $paginated = $mapped->slice(($page - 1) * $limit, $limit)->values();
        } else {
            $paginated = $mapped;
        }

        return [
            'data' => $paginated,
            'total' => $totalLate,
            'statistics' => [
                'total_late' => $totalLate,
                'avg_minutes' => $avgMinutes,
                'pending_count' => $pendingCount,
                'excused_count' => $excusedCount
            ]
        ];
    }

    public static function getUndertime($userId, $params = [])
    {
        $managedUnitIds = self::getManagedUnitIds($userId);
        $subordinateIds = self::getSubordinateIds($userId);
        if (empty($subordinateIds)) {
            return [
                'data' => [],
                'total' => 0,
                'statistics' => [
                    'total_undertime' => 0,
                    'total_hours' => 0.0,
                    'pending_count' => 0,
                    'excused_count' => 0
                ]
            ];
        }

        $cutoff_period = \App\Queries\PayPeriod\HandlePayPeriodQuery::handlePeriod($params);
        $baseQuery = Timesheet::join('vw_accounts_details', 'timesheet.idacct', '=', 'vw_accounts_details.id')
            ->leftJoin('shift', 'timesheet.idshift', '=', 'shift.id')
            ->leftJoin('app_adjustment', function($join) {
                $join->on('timesheet.idacct', '=', 'app_adjustment.idacct')
                     ->on('timesheet.date', '=', 'app_adjustment.date');
            })
            ->whereIn('timesheet.idacct', $subordinateIds)
            ->whereBetween('timesheet.date', [$cutoff_period['period_start'], $cutoff_period['period_end']]);

        if (!empty($params['search'])) {
            $search = $params['search'];
            $baseQuery->where(function($q) use ($search) {
                $q->where('vw_accounts_details.fullname', 'like', "%{$search}%")
                  ->orWhere('vw_accounts_details.empid', 'like', "%{$search}%")
                  ->orWhere('vw_accounts_details.position', 'like', "%{$search}%");
            });
        }

        if (!empty($params['department']) && $params['department'] !== 'all') {
            $deptUnitIds = self::resolveDepartmentUnitIds($params['department'], $managedUnitIds);
            if (!empty($deptUnitIds)) {
                $baseQuery->whereIn('vw_accounts_details.unit_id', $deptUnitIds);
            } else {
                $dept = $params['department'];
                $baseQuery->where(function($q) use ($dept) {
                    $q->where('vw_accounts_details.unit', $dept)
                      ->orWhere('vw_accounts_details.unit_id', $dept);
                });
            }
        }

        $records = $baseQuery->select(
            'timesheet.id',
            'timesheet.idacct',
            'timesheet.date',
            'timesheet.timein',
            'timesheet.timeout',
            'timesheet.date_in',
            'timesheet.date_out',
            'vw_accounts_details.empid',
            'vw_accounts_details.fullname',
            'vw_accounts_details.position',
            'vw_accounts_details.unit as department',
            'vw_accounts_details.profile',
            'shift.type as shift_name',
            'shift.stime as shift_stime',
            'shift.ftime as shift_ftime',
            'app_adjustment.status as adj_status',
            'app_adjustment.remarks as adj_remarks'
        )->orderBy('timesheet.date', 'desc')->get();

        $mapped = $records->map(function($ts) {
            $initials = collect(explode(' ', $ts->fullname))->map(fn($n) => $n[0] ?? '')->join('');
            $initials = strtoupper(substr($initials, 0, 2));

            $colors = ['bg-teal-500', 'bg-purple-500', 'bg-blue-500', 'bg-rose-500', 'bg-amber-500', 'bg-indigo-500', 'bg-emerald-500', 'bg-orange-500', 'bg-cyan-500', 'bg-slate-500'];
            $avatar_bg = $colors[$ts->id % count($colors)];

            $status = 'pending';
            $reason = 'No explanation submitted';

            if ($ts->adj_status !== null) {
                if ($ts->adj_status == 0) {
                    $status = 'pending';
                    $reason = $ts->adj_remarks ?? 'Pending explanation';
                } elseif ($ts->adj_status == 1) {
                    $status = 'excused';
                    $reason = $ts->adj_remarks ?? 'Excused by manager';
                } elseif ($ts->adj_status == 2) {
                    $status = 'deduction';
                    $reason = $ts->adj_remarks ?? 'Disapproved by manager';
                }
            } else {
                $daysDiff = Carbon::parse($ts->date)->diffInDays(Carbon::now());
                if ($daysDiff > 3) {
                    $status = 'deduction';
                    $reason = 'No explanation submitted in time';
                }
            }

            $ut_minutes = 0;
            if ($ts->timeout && $ts->shift_ftime) {
                $dateStr = Carbon::parse($ts->date)->toDateString();
                $stimeObj = Carbon::parse($dateStr . ' ' . ($ts->shift_stime ?? '00:00:00'));
                $ftimeObj = Carbon::parse($dateStr . ' ' . $ts->shift_ftime);
                if ($ftimeObj->lt($stimeObj)) {
                    $ftimeObj->addDay(); // Adjust for next day if shift ends after midnight
                }
                $date_out = $ts->date_out ? Carbon::parse($ts->date_out)->toDateString() : $dateStr;
                $datetimeout = Carbon::parse($date_out . ' ' . $ts->timeout);
                if ($datetimeout->lt($ftimeObj)) {
                    $ut_minutes = $datetimeout->diffInMinutes($ftimeObj);
                }
            }

            $empIdFormatted = !empty($ts->empid) ? (is_numeric($ts->empid) ? str_pad((string)$ts->empid, 5, '0', STR_PAD_LEFT) : (string)$ts->empid) : '—';

            return [
                'id' => $ts->id,
                'emp_id' => $empIdFormatted,
                'name' => $ts->fullname,
                'initials' => $initials,
                'avatar_bg' => $avatar_bg,
                'profile' => $ts->profile ?? null,
                'position' => $ts->position ?? '',
                'department' => $ts->department ?? '',
                'date' => Carbon::parse($ts->date)->format('Y-m-d'),
                'shift' => $ts->shift_name ?? '08:00 AM - 05:00 PM',
                'actual_out' => $ts->timeout ? Carbon::parse($ts->timeout)->format('h:i A') : '',
                'ut_minutes' => $ut_minutes,
                'status' => $status,
                'reason' => $reason
            ];
        });

        $mapped = $mapped->filter(function($x) {
            return $x['ut_minutes'] > 0;
        })->values();

        $statusFilter = $params['status'] ?? 'all';
        if ($statusFilter !== 'all') {
            $mapped = $mapped->filter(function($x) use ($statusFilter) {
                if ($statusFilter === 'excused') {
                    return $x['status'] === 'excused' || $x['status'] === 'resolved';
                }
                return $x['status'] === $statusFilter;
            })->values();
        }

        $totalUndertime = $mapped->count();
        $totalMinutes = $mapped->sum('ut_minutes');
        $totalHours = number_format($totalMinutes / 60, 1);
        $pendingCount = $mapped->filter(fn($x) => $x['status'] === 'pending')->count();
        $excusedCount = $mapped->filter(fn($x) => $x['status'] === 'excused' || $x['status'] === 'resolved')->count();

        $page = intval($params['page'] ?? 1);
        $limit = $params['limit'] ?? 10;
        
        if ($limit !== 'all') {
            $limit = intval($limit);
            $paginated = $mapped->slice(($page - 1) * $limit, $limit)->values();
        } else {
            $paginated = $mapped;
        }

        return [
            'data' => $paginated,
            'total' => $totalUndertime,
            'statistics' => [
                'total_undertime' => $totalUndertime,
                'total_hours' => $totalHours,
                'pending_count' => $pendingCount,
                'excused_count' => $excusedCount
            ]
        ];
    }

    public static function getAbsences($userId, $params = [])
    {
        $subordinateIds = self::getSubordinateIds($userId);
        if (empty($subordinateIds)) {
            return [
                'data' => [],
                'total' => 0,
                'statistics' => [
                    'total_absences' => 0,
                    'unexcused_count' => 0,
                    'excused_count' => 0,
                    'awol_count' => 0
                ]
            ];
        }

        $cutoff_period = \App\Queries\PayPeriod\HandlePayPeriodQuery::handlePeriod($params);
        $employees = AccountDetailVW::whereIn('id', $subordinateIds)->get();

        $allAbsences = collect();

        // Period-scoped data (holidays + prior period) is the same for all employees; resolve once.
        $sharedPeriodData = \App\Handlers\Timesheet\HandleTimesheet::buildSharedPeriodData($cutoff_period);

        foreach ($employees as $employee) {
            $details = \App\Handlers\Timesheet\HandleTimesheet::timesheet_details($cutoff_period, $employee->empid, $sharedPeriodData);
            if (empty($details) || empty($details['timesheet_records'])) {
                continue;
            }

            foreach ($details['timesheet_records'] as $record) {
                if (($record['status'] ?? '') === 'A') {
                    $leave = AppLeave::where('idacct', $employee->id)
                        ->where('date', $record['date'])
                        ->leftJoin('leaves', 'app_leave.idleave', '=', 'leaves.id')
                        ->select('app_leave.status', 'app_leave.remarks', 'leaves.type')
                        ->first();

                    $adjustment = AppAdjustment::where('idacct', $employee->id)
                        ->where('date', $record['date'])
                        ->first();

                    $type = 'Unexcused';
                    $leave_applied = 'None';
                    $status = 'pending';
                    $reason = 'No contact / No call no show';

                    if ($leave) {
                        $leaveName = $leave->type ?? 'Leave';
                        if ($leave->status == 0) {
                            $type = 'Excused';
                            $leave_applied = "$leaveName (Pending)";
                            $status = 'excused';
                            $reason = $leave->remarks ?? 'Leave applied';
                        } elseif ($leave->status == 1) {
                            $type = 'Excused';
                            $leave_applied = "$leaveName (Approved)";
                            $status = 'approved';
                            $reason = $leave->remarks ?? 'Approved leave';
                        } elseif ($leave->status == 2) {
                            $type = 'Unexcused';
                            $leave_applied = "$leaveName (Rejected)";
                            $status = 'unexcused';
                            $reason = $leave->remarks ?? 'Disapproved leave';
                        }
                    } elseif ($adjustment) {
                        if ($adjustment->status == 0) {
                            $type = 'Excused';
                            $leave_applied = 'Waiver (Pending)';
                            $status = 'pending';
                            $reason = $adjustment->remarks ?? 'Pending waiver explanation';
                        } elseif ($adjustment->status == 1) {
                            $type = 'Excused';
                            $leave_applied = 'Waiver (Approved)';
                            $status = 'approved';
                            $reason = $adjustment->remarks ?? 'Waiver approved by manager';
                        } elseif ($adjustment->status == 2) {
                            $type = 'Unexcused';
                            $leave_applied = 'Waiver (Rejected)';
                            $status = 'unexcused';
                            $reason = $adjustment->remarks ?? 'Waiver rejected by manager';
                        }
                    } else {
                        $daysDiff = Carbon::parse($record['date'])->diffInDays(Carbon::now());
                        if ($daysDiff > 3) {
                            $type = 'AWOL';
                            $status = 'unexcused';
                            $reason = 'AWOL - HR investigating consecutive days';
                        }
                    }

                    $initials = collect(explode(' ', $employee->fullname))->map(fn($n) => $n[0] ?? '')->join('');
                    $initials = strtoupper(substr($initials, 0, 2));

                    $colors = ['bg-teal-500', 'bg-purple-500', 'bg-blue-500', 'bg-rose-500', 'bg-amber-500', 'bg-indigo-500', 'bg-emerald-500', 'bg-orange-500', 'bg-cyan-500', 'bg-slate-500'];
                    $avatar_bg = $colors[$employee->id % count($colors)];

                    $allAbsences->push([
                        'id' => $record['date'] . '-' . $employee->id,
                        'emp_id' => str_pad((string)($employee->empid ?? $employee->id), 5, '0', STR_PAD_LEFT),
                        'name' => $employee->fullname,
                        'initials' => $initials,
                        'avatar_bg' => $avatar_bg,
                        'profile' => $employee->profile ?? null,
                        'position' => $employee->position ?? '',
                        'department' => $employee->unit ?? '',
                        'unit_id' => (int)($employee->unit_id ?? 0),
                        'date' => $record['date'],
                        'type' => $type,
                        'leave_applied' => $leave_applied,
                        'status' => $status,
                        'reason' => $reason
                    ]);
                }
            }
        }

        // Apply filters
        if (!empty($params['search'])) {
            $search = strtolower($params['search']);
            $allAbsences = $allAbsences->filter(function($x) use ($search) {
                return stripos($x['name'], $search) !== false ||
                       stripos($x['emp_id'], $search) !== false ||
                       stripos($x['position'], $search) !== false;
            });
        }

        if (!empty($params['department'])) {
            $deptUnitIds = self::resolveDepartmentUnitIds($params['department'], $managedUnitIds ?? []);
            if (!empty($deptUnitIds)) {
                $allAbsences = $allAbsences->filter(fn($x) => in_array((int)$x['unit_id'], $deptUnitIds));
            } else {
                $allAbsences = $allAbsences->filter(fn($x) => $x['department'] === $params['department']);
            }
        }

        $typeFilter = strtolower($params['type'] ?? 'all');
        if ($typeFilter !== 'all') {
            $allAbsences = $allAbsences->filter(fn($x) => strtolower($x['type']) === $typeFilter);
        }

        $totalAbsences = $allAbsences->count();
        $unexcusedCount = $allAbsences->filter(fn($x) => $x['type'] === 'Unexcused' || $x['type'] === 'AWOL')->count();
        $excusedCount = $allAbsences->filter(fn($x) => $x['type'] === 'Excused')->count();
        $awolCount = $allAbsences->filter(fn($x) => $x['type'] === 'AWOL')->count();

        // Sort descending by date
        $allAbsences = $allAbsences->sortByDesc('date')->values();

        $page = intval($params['page'] ?? 1);
        $limit = $params['limit'] ?? 10;
        
        if ($limit !== 'all') {
            $limit = intval($limit);
            $paginated = $allAbsences->slice(($page - 1) * $limit, $limit)->values();
        } else {
            $paginated = $allAbsences;
        }

        return [
            'data' => $paginated,
            'total' => $totalAbsences,
            'statistics' => [
                'total_absences' => $totalAbsences,
                'unexcused_count' => $unexcusedCount,
                'excused_count' => $excusedCount,
                'awol_count' => $awolCount
            ]
        ];
    }

    public static function getResolutions($userId, $params = [])
    {
        $subordinateIds = self::getSubordinateIds($userId);
        if (empty($subordinateIds)) {
            return [
                'data' => [],
                'total' => 0,
                'statistics' => [
                    'total_tickets' => 0,
                    'pending_count' => 0,
                    'approved_count' => 0,
                    'rejected_count' => 0
                ]
            ];
        }

        $cutoff_period = \App\Queries\PayPeriod\HandlePayPeriodQuery::handlePeriod($params);
        $baseQuery = AppAdjustment::join('vw_accounts_details', 'app_adjustment.idacct', '=', 'vw_accounts_details.id')
            ->whereIn('app_adjustment.idacct', $subordinateIds)
            ->whereBetween('app_adjustment.date', [$cutoff_period['period_start'], $cutoff_period['period_end']]);

        if (!empty($params['search'])) {
            $search = $params['search'];
            $baseQuery->where(function($q) use ($search) {
                $q->where('vw_accounts_details.fullname', 'like', "%{$search}%")
                  ->orWhere('vw_accounts_details.empid', 'like', "%{$search}%")
                  ->orWhere('vw_accounts_details.position', 'like', "%{$search}%");
            });
        }

        $statusFilter = $params['status'] ?? 'all';
        if ($statusFilter !== 'all') {
            $statusVal = $statusFilter === 'pending' ? 0 : ($statusFilter === 'approved' ? 1 : 2);
            $baseQuery->where('app_adjustment.status', $statusVal);
        }

        $records = $baseQuery->select(
            'app_adjustment.id',
            'app_adjustment.idacct',
            'app_adjustment.date',
            'app_adjustment.remarks',
            'app_adjustment.file',
            'app_adjustment.status',
            'app_adjustment.created_at',
            'vw_accounts_details.empid',
            'vw_accounts_details.fullname',
            'vw_accounts_details.profile',
            'vw_accounts_details.position',
            'vw_accounts_details.unit_id',
            'vw_accounts_details.unit as department'
        )->orderBy('app_adjustment.created_at', 'desc')->get();

        $mapped = $records->map(function($adj) {
            $initials = collect(explode(' ', $adj->fullname))->map(fn($n) => $n[0] ?? '')->join('');
            $initials = strtoupper(substr($initials, 0, 2));

            $colors = ['bg-teal-500', 'bg-purple-500', 'bg-blue-500', 'bg-rose-500', 'bg-amber-500', 'bg-indigo-500', 'bg-emerald-500', 'bg-orange-500', 'bg-cyan-500', 'bg-slate-500'];
            $avatar_bg = $colors[$adj->id % count($colors)];

            $remarks = $adj->remarks ?? '';
            $discType = 'Attendance Adjustment';
            if (stripos($remarks, 'punch') !== false || stripos($remarks, 'checkout') !== false || stripos($remarks, 'check out') !== false || stripos($remarks, 'forgot') !== false) {
                $discType = 'Missing Punch Out';
            } elseif (stripos($remarks, 'late') !== false || stripos($remarks, 'traffic') !== false || stripos($remarks, 'delay') !== false) {
                $discType = 'Late Dispute';
            } elseif (stripos($remarks, 'shift') !== false || stripos($remarks, 'schedule') !== false) {
                $discType = 'Shift Discrepancy';
            } elseif (stripos($remarks, 'absent') !== false || stripos($remarks, 'waiver') !== false || stripos($remarks, 'WFH') !== false) {
                $discType = 'Absent Waiver';
            }

            $status = 'pending';
            if ($adj->status == 1) {
                $status = 'approved';
            } elseif ($adj->status == 2) {
                $status = 'rejected';
            }

            return [
                'id' => $adj->id,
                'emp_id' => str_pad((string)($adj->empid ?? $adj->idacct ?? $adj->id), 5, '0', STR_PAD_LEFT),
                'name' => $adj->fullname,
                'initials' => $initials,
                'avatar_bg' => $avatar_bg,
                'profile' => $adj->profile ?? null,
                'position' => $adj->position ?? '',
                'department' => $adj->department ?? '',
                'unit_id' => (int)($adj->unit_id ?? 0),
                'date' => Carbon::parse($adj->date)->format('Y-m-d'),
                'discrepancy_type' => $discType,
                'details' => $remarks,
                'attached_file' => $adj->file ?? null,
                'status' => $status,
                'submitted_at' => Carbon::parse($adj->created_at)->format('Y-m-d h:i A')
            ];
        });

        if (!empty($params['department'])) {
            $deptUnitIds = self::resolveDepartmentUnitIds($params['department'], $managedUnitIds ?? []);
            if (!empty($deptUnitIds)) {
                $mapped = $mapped->filter(fn($x) => in_array((int)$x['unit_id'], $deptUnitIds))->values();
            } else {
                $mapped = $mapped->filter(fn($x) => $x['department'] === $params['department'])->values();
            }
        }

        $totalTickets = $mapped->count();
        $pendingCount = $mapped->filter(fn($x) => $x['status'] === 'pending')->count();
        $approvedCount = $mapped->filter(fn($x) => $x['status'] === 'approved')->count();
        $rejectedCount = $mapped->filter(fn($x) => $x['status'] === 'rejected')->count();

        $page = intval($params['page'] ?? 1);
        $limit = $params['limit'] ?? 10;
        
        if ($limit !== 'all') {
            $limit = intval($limit);
            $paginated = $mapped->slice(($page - 1) * $limit, $limit)->values();
        } else {
            $paginated = $mapped;
        }

        return [
            'data' => $paginated,
            'total' => $totalTickets,
            'statistics' => [
                'total_tickets' => $totalTickets,
                'pending_count' => $pendingCount,
                'approved_count' => $approvedCount,
                'rejected_count' => $rejectedCount
            ]
        ];
    }

    public static function getYTD($userId)
    {
        $subordinateIds = self::getSubordinateIds($userId);
        if (empty($subordinateIds)) {
            return [
                'attendance_rate' => 100.0,
                'total_late_instances' => 0,
                'avg_late_minutes' => 0.0,
                'total_undertime_hours' => 0.0,
                'total_absences' => 0,
                'resolution_rate' => 100.0,
                'department_stats' => [],
                'monthly_trends' => [],
                'top_violators' => []
            ];
        }

        $currentYear = Carbon::now()->year;

        $timesheets = Timesheet::join('vw_accounts_details', 'timesheet.idacct', '=', 'vw_accounts_details.id')
            ->leftJoin('shift', 'timesheet.idshift', '=', 'shift.id')
            ->whereIn('timesheet.idacct', $subordinateIds)
            ->whereYear('timesheet.date', $currentYear)
            ->select(
                'timesheet.idacct',
                'timesheet.date',
                'timesheet.timein',
                'timesheet.timeout',
                'timesheet.date_in',
                'timesheet.date_out',
                'timesheet.idshift',
                'shift.stime as shift_stime',
                'shift.ftime as shift_ftime',
                'shift.type as shift_name',
                'vw_accounts_details.empid',
                'vw_accounts_details.fullname',
                'vw_accounts_details.profile',
                'vw_accounts_details.position',
                'vw_accounts_details.unit as department'
            )
            ->get();

        $holidays = \App\Queries\Holiday\HandleHolidayQuery::getHolidays([
            'startDate' => "$currentYear-01-01",
            'endDate' => "$currentYear-12-31"
        ]);

        $timesheets->transform(function($ts) use ($holidays) {
            $dateStr = Carbon::parse($ts->date)->toDateString();
            $late_minutes = 0;
            if ($ts->timein && $ts->shift_stime) {
                $stimeObj = Carbon::parse($dateStr . ' ' . $ts->shift_stime);
                $date_in = $ts->date_in ? Carbon::parse($ts->date_in)->toDateString() : $dateStr;
                $datetimein = Carbon::parse($date_in . ' ' . $ts->timein);
                if ($stimeObj->lt($datetimein)) {
                    $late_minutes = $stimeObj->diffInMinutes($datetimein);
                }
            }

            $ut_minutes = 0;
            if ($ts->timeout && $ts->shift_ftime) {
                $stimeObj = Carbon::parse($dateStr . ' ' . ($ts->shift_stime ?? '00:00:00'));
                $ftimeObj = Carbon::parse($dateStr . ' ' . $ts->shift_ftime);
                if ($ftimeObj->lt($stimeObj)) {
                    $ftimeObj->addDay();
                }
                $date_out = $ts->date_out ? Carbon::parse($ts->date_out)->toDateString() : $dateStr;
                $datetimeout = Carbon::parse($date_out . ' ' . $ts->timeout);
                if ($datetimeout->lt($ftimeObj)) {
                    $ut_minutes = $datetimeout->diffInMinutes($ftimeObj);
                }
            }

            $isRestDay = ($ts->idshift == 1 || stripos($ts->shift_name ?? '', 'Rest') !== false);
            $dateStr = Carbon::parse($ts->date)->toDateString();
            $isHoliday = isset($holidays[$dateStr]) && ($holidays[$dateStr]['flag'] ?? 0) == 1;
            
            $absent = 0.0;
            if (!$isRestDay && !$isHoliday) {
                if (empty($ts->timein)) {
                    $absent = 1.0;
                } else {
                    if (empty($ts->timeout) && $ts->shift_ftime) {
                        $ftimeObj = Carbon::parse($dateStr . ' ' . $ts->shift_ftime);
                        $stimeObj = Carbon::parse($dateStr . ' ' . ($ts->shift_stime ?? '00:00:00'));
                        if ($ftimeObj->lt($stimeObj)) {
                            $ftimeObj->addDay();
                        }
                        if (Carbon::now()->gt($ftimeObj)) {
                            $absent = 1.0;
                        }
                    }
                }
            }

            $ts->late = $late_minutes;
            $ts->ut = $ut_minutes;
            $ts->absent = $absent;

            return $ts;
        });

        $adjustments = AppAdjustment::whereIn('idacct', $subordinateIds)
            ->whereYear('date', $currentYear)
            ->get();

        $totalScheduled = $timesheets->count();
        $totalAbsences = $timesheets->where('absent', '>', 0)->count();

        $approvedLeavesCount = AppLeave::whereIn('idacct', $subordinateIds)
            ->whereYear('date', $currentYear)
            ->where('status', 1)
            ->count();

        $unexcusedAbsences = max(0, $totalAbsences - $approvedLeavesCount);
        $attendanceRate = $totalScheduled > 0 ? round((($totalScheduled - $unexcusedAbsences) / $totalScheduled) * 100, 1) : 100.0;

        $lates = $timesheets->where('late', '>', 0);
        $totalLateInstances = $lates->count();
        $avgLateMinutes = $totalLateInstances > 0 ? round($lates->avg('late'), 1) : 0.0;

        $totalUndertimeMinutes = $timesheets->sum('ut');
        $totalUndertimeHours = round($totalUndertimeMinutes / 60, 1);

        $totalTickets = $adjustments->count();
        $resolvedTickets = $adjustments->whereIn('status', [1, 2])->count();
        $resolutionRate = $totalTickets > 0 ? round(($resolvedTickets / $totalTickets) * 100, 1) : 100.0;

        $deptStats = [];
        $byDept = $timesheets->groupBy('department');
        foreach ($byDept as $deptName => $deptTimesheets) {
            if (empty($deptName)) $deptName = 'General';
            $deptEmpIds = $deptTimesheets->pluck('idacct')->unique()->toArray();
            $deptScheduled = $deptTimesheets->count();
            $deptAbsences = $deptTimesheets->where('absent', '>', 0)->count();
            
            $deptApprovedLeaves = AppLeave::whereIn('idacct', $deptEmpIds)
                ->whereYear('date', $currentYear)
                ->where('status', 1)
                ->count();

            $deptUnexcused = max(0, $deptAbsences - $deptApprovedLeaves);
            $deptRate = $deptScheduled > 0 ? round((($deptScheduled - $deptUnexcused) / $deptScheduled) * 100, 1) : 100.0;

            $deptLates = $deptTimesheets->where('late', '>', 0);
            $deptLateCount = $deptLates->count();
            $deptUTHours = round($deptTimesheets->sum('ut') / 60, 1);

            $deptStats[] = [
                'name' => $deptName,
                'members' => count($deptEmpIds),
                'rate' => $deptRate,
                'lates' => $deptLateCount,
                'undertime' => $deptUTHours,
                'absences' => $deptAbsences
            ];
        }

        $monthlyTrends = [];
        $months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
        for ($m = 1; $m <= 12; $m++) {
            $monthName = $months[$m - 1];
            $monthTimesheets = $timesheets->filter(function($ts) use ($m) {
                return Carbon::parse($ts->date)->month === $m;
            });

            if ($monthTimesheets->isEmpty()) {
                $monthlyTrends[] = [
                    'month' => $monthName,
                    'rate' => 100.0,
                    'lates' => 0,
                    'undertimes' => 0.0,
                    'absences' => 0
                ];
                continue;
            }

            $mScheduled = $monthTimesheets->count();
            $mAbsences = $monthTimesheets->where('absent', '>', 0)->count();
            
            $mApprovedLeaves = AppLeave::whereIn('idacct', $subordinateIds)
                ->whereYear('date', $currentYear)
                ->whereMonth('date', $m)
                ->where('status', 1)
                ->count();

            $mUnexcused = max(0, $mAbsences - $mApprovedLeaves);
            $mRate = $mScheduled > 0 ? round((($mScheduled - $mUnexcused) / $mScheduled) * 100, 1) : 100.0;

            $mLatesCount = $monthTimesheets->where('late', '>', 0)->count();
            $mUTHours = round($monthTimesheets->sum('ut') / 60, 1);

            $monthlyTrends[] = [
                'month' => $monthName,
                'rate' => $mRate,
                'lates' => $mLatesCount,
                'undertimes' => $mUTHours,
                'absences' => $mAbsences
            ];
        }

        $topViolators = [];
        $byEmp = $timesheets->groupBy('idacct');
        $colors = ['bg-teal-500', 'bg-purple-500', 'bg-blue-500', 'bg-rose-500', 'bg-amber-500', 'bg-indigo-500', 'bg-emerald-500', 'bg-orange-500', 'bg-cyan-500', 'bg-slate-500'];
        foreach ($byEmp as $empId => $empTimesheets) {
            $empLates = $empTimesheets->where('late', '>', 0);
            if ($empLates->isEmpty()) continue;

            $first = $empTimesheets->first();
            $avatar_bg = $colors[$empId % count($colors)];

            $topViolators[] = [
                'name' => $first->fullname,
                'emp_id' => $first->empid ?? $empId,
                'avatar_bg' => $avatar_bg,
                'profile' => $first->profile ?? null,
                'lates' => $empLates->count(),
                'mins' => intval($empLates->sum('late')),
                'rank' => $first->position ?? 'Staff'
            ];
        }

        usort($topViolators, function($a, $b) {
            return $b['mins'] <=> $a['mins'];
        });
        $topViolators = array_slice($topViolators, 0, 5);

        // Calculate dynamic compliance alerts
        $alerts = [];
        foreach ($byEmp as $empId => $empTimesheets) {
            $empLatesCount = $empTimesheets->where('late', '>', 0)->count();
            if ($empLatesCount >= 10) {
                $first = $empTimesheets->first();
                $alerts[] = [
                    'type' => 'danger',
                    'icon' => 'mdi-alert-decagram text-rose-500',
                    'title' => 'Tardiness Threshold Breached',
                    'message' => "<strong>{$first->fullname}</strong> reached {$empLatesCount} late entries. Policy requires initiating coaching logs."
                ];
            }
        }

        foreach ($byEmp as $empId => $empTimesheets) {
            $absentDays = $empTimesheets->where('absent', '>', 0);
            if ($absentDays->count() >= 3) {
                $empApprovedLeaves = AppLeave::where('idacct', $empId)
                    ->whereYear('date', $currentYear)
                    ->where('status', 1)
                    ->pluck('date')
                    ->toArray();

                $empApprovedAdjustments = AppAdjustment::where('idacct', $empId)
                    ->whereYear('date', $currentYear)
                    ->where('status', 1)
                    ->pluck('date')
                    ->toArray();

                $unexcusedDays = $absentDays->filter(function($ts) use ($empApprovedLeaves, $empApprovedAdjustments) {
                    $dateStr = Carbon::parse($ts->date)->toDateString();
                    return !in_array($dateStr, $empApprovedLeaves) && !in_array($dateStr, $empApprovedAdjustments);
                });

                if ($unexcusedDays->count() >= 3) {
                    $first = $empTimesheets->first();
                    $alerts[] = [
                        'type' => 'warning',
                        'icon' => 'mdi-alert-octagon text-amber-600',
                        'title' => 'AWOL Monitoring Alert',
                        'message' => "<strong>{$first->fullname}</strong> has {$unexcusedDays->count()} unexcused absences this year. HR review is recommended."
                    ];
                }
            }
        }

        if (empty($alerts)) {
            $alerts[] = [
                'type' => 'info',
                'icon' => 'mdi-information-outline text-teal-600',
                'title' => 'Compliance Healthy',
                'message' => 'All team members are currently within standard policy thresholds.'
            ];
        } else {
            $alerts = array_slice($alerts, 0, 3);
        }

        return [
            'attendance_rate' => $attendanceRate,
            'total_late_instances' => $totalLateInstances,
            'avg_late_minutes' => $avgLateMinutes,
            'total_undertime_hours' => $totalUndertimeHours,
            'total_absences' => $totalAbsences,
            'resolution_rate' => $resolutionRate,
            'department_stats' => $deptStats,
            'monthly_trends' => $monthlyTrends,
            'top_violators' => $topViolators,
            'alerts' => $alerts
        ];
    }
}
