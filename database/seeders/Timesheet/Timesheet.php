<?php

namespace Database\Seeders\Timesheet;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Carbon\Carbon;
use App\Models\Account;
use App\Models\AppLeave;
use App\Models\AccountJob;
use App\Models\Shift;

class Timesheet extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // seed timesheet records for all accounts for two recent dates
        $accounts = Account::all();
        // use current payroll period to choose seed dates (last two days of period)
        $payPeriod = \App\Models\PayPeriod::where('status', 0)->orderBy('id', 'asc')->first();
        if ($payPeriod) {
            $periodStart = Carbon::parse($payPeriod->period_start);
            $periodEnd = Carbon::parse($payPeriod->period_end);
            $dates = [];
            for ($d = $periodStart->copy(); $d->lte($periodEnd); $d->addDay()) {
                $dates[] = $d->toDateString();
            }
        } else {
            // fallback: seed 15 days if no active period
            $dates = [];
            for ($d = now()->subDays(14); $d->lte(now()); $d->addDay()) {
                $dates[] = $d->toDateString();
            }
        }
        $acctIds = $accounts->pluck('id')->toArray();

        // clean up existing records for these accounts/dates and period to avoid duplicates
        if (!empty($acctIds)) {
            $dateStrings = is_string($dates[0] ?? null) ? $dates : array_map(function($d) { return Carbon::parse($d)->toDateString(); }, $dates);
            DB::table('timesheet')->whereIn('idacct', $acctIds)->whereIn('date', $dateStrings)->delete();
            DB::table('app_leave')->whereIn('idacct', $acctIds)->whereIn('date', $dateStrings)->delete();
            DB::table('app_adjustment')->whereIn('idacct', $acctIds)->whereIn('date', $dateStrings)->delete();
            DB::table('app_overtime')->whereIn('idacct', $acctIds)->whereIn('date', $dateStrings)->delete();
            DB::table('app_obt')->whereIn('idacct', $acctIds)->whereIn('date', $dateStrings)->delete();
            DB::table('app_shift')->whereIn('idacct', $acctIds)->whereIn('date', $dateStrings)->delete();
            // remove any existing timesheet summaries for payperiod 1 for these accounts if tables exist
            if (Schema::hasTable('timesheet_summary_leave')) {
                DB::table('timesheet_summary_leave')->whereIn('idacct', $acctIds)->where('idpayperiod', 1)->delete();
            }
            if (Schema::hasTable('timesheet_summary')) {
                DB::table('timesheet_summary')->whereIn('idacct', $acctIds)->where('idpayperiod', 1)->delete();
            }
        }
        $rows = [];
        $appLeaveRecords = [];
        $appAdjustmentRecords = [];
        $appOvertimeRecords = [];
        $appObtRecords = [];
        $appShiftRecords = [];
        $payPeriodId = $payPeriod ? $payPeriod->id : 1;

        $jobs = AccountJob::leftJoin('shift', 'accountjob.wshift', '=', 'shift.id')
            ->select('accountjob.idacct', 'shift.stime', 'shift.ftime', 'shift.id as shiftid', 'shift.shiftmon', 'shift.shifttue', 'shift.shiftwed', 'shift.shiftthu', 'shift.shiftfri', 'shift.shiftsat', 'shift.shiftsun')
            ->get()
            ->keyBy('idacct');

        // collection of active shifts for change shift (CS) lookups
        $allShifts = Shift::whereNotNull('stime')->get();

        // track remaining SL/VL credits per account so once they're used up
        // (mahurot na) seeding falls back to Leave Without Pay (LWOP) instead
        $slVlBalances = DB::table('account_leaves')
            ->whereIn('idacct', $acctIds)
            ->whereIn('idleave', [1, 2]) // 1 = Sick Leave, 2 = Vacation Leave
            ->get()
            ->groupBy('idacct');

        $remainingLeave = [];
        foreach ($acctIds as $acctId) {
            $remainingLeave[$acctId] = [1 => 0, 2 => 0];
            foreach ($slVlBalances->get($acctId, collect()) as $bal) {
                $remainingLeave[$acctId][$bal->idleave] = max(0, $bal->entitle - $bal->prev_used);
            }
        }

        foreach ($accounts as $acct) {
            foreach ($dates as $dateStr) {
                $d = is_string($dateStr) ? Carbon::parse($dateStr) : $dateStr;
                // determine employee assigned shift (wshift) and fallback
                $job = $jobs->get($acct->id);

                $shiftId = $job->shiftid ?? 86;
                $shiftStart = $job->stime ?? '08:00:00';
                $shiftEnd = $job->ftime ?? '17:00:00';

                // Check if this day is a rest day
                $dayIndex = $d->dayOfWeek; // 0=Sunday, 1=Monday, etc.
                $dayField = match($dayIndex) {
                    0 => 'shiftsun',
                    1 => 'shiftmon',
                    2 => 'shifttue',
                    3 => 'shiftwed',
                    4 => 'shiftthu',
                    5 => 'shiftfri',
                    6 => 'shiftsat',
                };

                // If shift field value is 1, it's a rest day - skip timein/timeout
                $isRestDay = ($job && $job->$dayField == 1);
                if ($isRestDay) {
                    continue; // skip rest days - no timein/timeout
                }

                // Decision: 20% chance file leave (AA/SL/VL/OBT) without timein/timeout, 80% normal work
                $fileLeaveWithoutLog = rand(1, 100) <= 20;

                if ($fileLeaveWithoutLog) {
                    // File leave without timein/timeout
                    $leaveChoice = rand(1, 4); // 1=SL, 2=VL, 3=AA, 4=OBT

                    if ($leaveChoice === 1 || $leaveChoice === 2) {
                        // Sick Leave (1) or Vacation Leave (2) - fall back to
                        // Leave Without Pay (LWOP) once the credit is used up
                        $idleave = $leaveChoice === 1 ? 1 : 2;
                        $label = $leaveChoice === 1 ? 'Sick Leave' : 'Vacation Leave';
                        $code = $leaveChoice === 1 ? 'SL' : 'VL';

                        if ($remainingLeave[$acct->id][$idleave] > 0) {
                            $remainingLeave[$acct->id][$idleave]--;
                        } else {
                            $idleave = 3; // Leave Without Pay
                            $label = 'Leave Without Pay';
                            $code = 'LWOP';
                        }

                        $appLeaveRecords[] = [
                            'docnumber' => $code . '-' . $d->format('Ymd') . '-' . $acct->id,
                            'idacct' => $acct->id,
                            'idleave' => $idleave,
                            'idshift' => $shiftId,
                            'date' => $d->toDateString(),
                            'idtimeleavetype' => 1,
                            'stime' => $shiftStart,
                            'etime' => $shiftEnd,
                            'hrs' => '8',
                            'days' => '1',
                            'remarks' => 'Seeded ' . $label,
                            'file' => null,
                            'idpayperiod' => $payPeriodId,
                            'approvers' => json_encode([['approver' => 1, 'status' => 1, 'order' => 1]]),
                            'date_approve' => $d->copy()->setTime(17, 0, 0)->toDateTimeString(),
                            'status' => 1,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ];
                    } elseif ($leaveChoice === 3) {
                        // Absent with Leave (AA) -> app_adjustment
                        $appAdjustmentRecords[] = [
                            'docnumber' => 'AA-' . $d->format('Ymd') . '-' . $acct->id,
                            'idacct' => $acct->id,
                            'idshift' => $shiftId,
                            'date' => $d->toDateString(),
                            'stime' => $shiftStart,
                            'etime' => $shiftEnd,
                            'hrs' => '8',
                            'remarks' => 'Seeded Absent with Leave',
                            'file' => null,
                            'idpayperiod' => $payPeriodId,
                            'approvers' => json_encode([['approver' => 1, 'status' => 1, 'order' => 1]]),
                            'date_approve' => $d->copy()->setTime(17, 0, 0)->toDateTimeString(),
                            'status' => 1,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ];
                    } elseif ($leaveChoice === 4) {
                        // Offset Night Premium (OBT) -> app_obt
                        $appObtRecords[] = [
                            'docnumber' => 'OBT-' . $d->format('Ymd') . '-' . $acct->id,
                            'idacct' => $acct->id,
                            'idshift' => $shiftId,
                            'date' => $d->toDateString(),
                            'stime' => $shiftStart,
                            'etime' => $shiftEnd,
                            'obt_type' => 'Night Premium Offset',
                            'hrs' => '8',
                            'remarks' => 'Seeded Offset Night Premium',
                            'file' => null,
                            'idpayperiod' => $payPeriodId,
                            'approvers' => json_encode([['approver' => 1, 'status' => 1, 'order' => 1]]),
                            'date_approve' => $d->copy()->setTime(17, 0, 0)->toDateTimeString(),
                            'status' => 1,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ];
                    }

                    // ── Insert a timesheet row with absent=8.00 so the
                    //    Absences Report query (WHERE absent > 0) has data. ──
                    $rows[] = [
                        'temp'         => null,
                        'idacct'       => $acct->id,
                        'day'          => $d->format('l'),
                        'date'         => $d->toDateString(),
                        'idshift'      => $shiftId,
                        'date_in'      => null,
                        'timein'       => null,
                        'date_out'     => null,
                        'timeout'      => null,
                        'date_in2'     => null,
                        'timein2'      => null,
                        'date_out2'    => null,
                        'timeout2'     => null,
                        'late'         => '0.00',
                        'ut'           => '0.00',
                        'absent'       => '8.00',  // ← deducted full day
                        'reghrs'       => '0.00',
                        'acthrs'       => '0.00',
                        'excess'       => '0.00',
                        'np'           => '0.00',
                        'np_start'     => null,
                        'np_end'       => null,
                        'holidayid'    => null,
                        'idpayperiod'  => $payPeriodId,
                        'locationin'   => null,
                        'locationout'  => null,
                        'locationin1'  => null,
                        'locationout2' => null,
                        'created_at'   => now(),
                        'updated_at'   => now(),
                    ];
                } else {
                    // Normal working day with timein/timeout
                    $timein = $shiftStart;
                    $timeout = $shiftEnd;
                    $late = '0.00';
                    $ut = '0.00';
                    $excess = '0.00';
                    $np = '0.00';
                    $hasOT = false;
                    // shift used to compute the timesheet; overridden when a CS is filed
                    $effectiveShiftId = $shiftId;

                    // 15% chance: Overtime (OT) - must extend timeout by 1-3 hours
                    if (rand(1, 100) <= 15) {
                        $otHours = rand(1, 3);
                        $timeout = Carbon::parse($timeout)->addHours($otHours)->format('H:i:s');
                        $excess = number_format($otHours, 2);
                        $hasOT = true;
                    } else {
                        // randomize minor deviations: on-time, late, early_out, night_shift, change_shift
                        $scenario = \collect(['on_time', 'late', 'early_out', 'night_shift', 'change_shift'])->random();
                        if ($scenario === 'late') {
                            // add 10-30 minutes late
                            $timein = Carbon::parse($timein)->addMinutes(rand(10, 30))->format('H:i:s');
                            $late = number_format((rand(10, 30) / 60), 2);
                        }
                        if ($scenario === 'early_out') {
                            // leave 15-45 minutes earlier (undertime)
                            $timeout = Carbon::parse($timeout)->subMinutes(rand(15, 45))->format('H:i:s');
                            $ut = number_format((rand(15, 45) / 60), 2);
                        }
                        if ($scenario === 'night_shift') {
                            // night shift with night premium
                            $nightShift = $allShifts->first(function ($s) {
                                return Carbon::parse($s->stime)->format('H:i:s') === '22:00:00';
                            }) ?? $allShifts->where('id', '!=', $shiftId)->random();

                            $effectiveShiftId = $nightShift->id;
                            $timein = $nightShift->stime ?? '22:00:00';
                            $timeout = $nightShift->ftime ?? '06:00:00';
                            $np = '8.00';
                            $late = '0.00';
                            $ut = '0.00';

                            // If regular assigned shift is not night shift, force-file a Change Shift (CS)
                            if ($nightShift->id != $shiftId) {
                                $appShiftRecords[] = [
                                    'docnumber' => 'CS-' . $d->format('Ymd') . '-' . $acct->id,
                                    'idacct' => $acct->id,
                                    'oldshiftid' => $shiftId,
                                    'newshiftid' => $nightShift->id,
                                    'date' => $d->toDateString(),
                                    'remarks' => 'Seeded Change Shift (Night Shift)',
                                    'file' => null,
                                    'idpayperiod' => $payPeriodId,
                                    'approvers' => json_encode([['approver' => 1, 'status' => 1, 'order' => 1]]),
                                    'date_approve' => $d->copy()->setTime(17, 0, 0)->toDateTimeString(),
                                    'status' => 1,
                                    'created_at' => now(),
                                    'updated_at' => now(),
                                ];
                            }
                        }
                        if ($scenario === 'change_shift') {
                            // Actual timein/out is shifted to a different shift schedule.
                            // The employee force-files a Change Shift (CS) matching the new window,
                            // ensuring late/UT stay 0.00 once approved.
                            $offsetHours = rand(1, 3) * (rand(0, 1) ? 1 : -1);
                            $newStartStr = Carbon::parse($shiftStart)->addHours($offsetHours)->format('H:i:s');

                            // Find a matching shift by start time or fallback to any valid different shift
                            $matchShift = $allShifts->where('id', '!=', $shiftId)
                                ->first(function ($s) use ($newStartStr) {
                                    return Carbon::parse($s->stime)->format('H:i:s') === $newStartStr;
                                }) ?? $allShifts->where('id', '!=', $shiftId)->random();

                            $timein = $matchShift->stime;
                            $timeout = $matchShift->ftime;
                            $effectiveShiftId = $matchShift->id;
                            $late = '0.00';
                            $ut = '0.00';

                            $appShiftRecords[] = [
                                'docnumber' => 'CS-' . $d->format('Ymd') . '-' . $acct->id,
                                'idacct' => $acct->id,
                                'oldshiftid' => $shiftId,
                                'newshiftid' => $matchShift->id,
                                'date' => $d->toDateString(),
                                'remarks' => 'Seeded Change Shift (' . ($matchShift->type ?? 'New Shift') . ')',
                                'file' => null,
                                'idpayperiod' => $payPeriodId,
                                'approvers' => json_encode([['approver' => 1, 'status' => 1, 'order' => 1]]),
                                'date_approve' => $d->copy()->setTime(17, 0, 0)->toDateTimeString(),
                                'status' => 1,
                                'created_at' => now(),
                                'updated_at' => now(),
                            ];
                        }
                    }

                    // Determine if shift crosses midnight
                    $dateOut = $d->copy();
                    $timeoutObj = Carbon::parse($timeout);
                    $timeinObj = Carbon::parse($timein);
                    if ($timeoutObj->hour < $timeinObj->hour || 
                        ($timeoutObj->hour === $timeinObj->hour && $timeoutObj->minute < $timeinObj->minute)) {
                        // Timeout is next day (crosses midnight)
                        $dateOut = $d->copy()->addDay();
                    }

                    // Calculate NP start/end based on actual night premium hours (if np > 0)
                    $npStart = $np > 0 ? $d->format('Y-m-d') . ' 22:00:00' : null;
                    $npEnd = $np > 0 ? $dateOut->format('Y-m-d') . ' 06:00:00' : null;

                    $rows[] = [
                        'temp' => fake()->randomFloat(2, 36.5, 38.5),
                        'idacct' => $acct->id,
                        'day' => $d->format('l'),
                        'date' => $d->toDateString(),
                        'idshift' => $effectiveShiftId,
                        'date_in' => $d->toDateString(),
                        'timein' => $timein,
                        'date_out' => $dateOut->toDateString(),
                        'timeout' => $timeout,
                        'date_in2' => null,
                        'timein2' => null,
                        'date_out2' => null,
                        'timeout2' => null,
                        'late' => $late,
                        'ut' => $ut,
                        'absent' => '0.00',
                        'reghrs' => '8.00',
                        'acthrs' => '8.00',
                        'excess' => $excess,
                        'np' => $np,
                        'np_start' => $npStart,
                        'np_end' => $npEnd,
                        'holidayid' => null,
                        'idpayperiod' => $payPeriodId,
                        'locationin' => 'SEED Entrance',
                        'locationout' => 'SEED Exit',
                        'locationin1' => null,
                        'locationout2' => null,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];

                    // If OT recorded, create app_overtime record
                    if ($hasOT) {
                        $appOvertimeRecords[] = [
                            'docnumber' => 'OT-' . $d->format('Ymd') . '-' . $acct->id,
                            'idacct' => $acct->id,
                            'idshift' => $shiftId,
                            'date' => $d->toDateString(),
                            'date_from' => $d->toDateString(),
                            'date_to' => $dateOut->toDateString(),
                            'stime' => $shiftEnd,
                            'etime' => $timeout, // overtime end time
                            'planhrs' => $excess,
                            'hrs' => $excess,
                            'remarks' => 'Seeded Overtime (' . $excess . ' hrs)',
                            'file' => null,
                            'idpayperiod' => $payPeriodId,
                            'approvers' => json_encode([['approver' => 1, 'status' => 1, 'order' => 1]]),
                            'date_approve' => $d->copy()->setTime(17, 0, 0)->toDateTimeString(),
                            'status' => 1,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ];
                    }
                }
            }
        }

        if (!empty($rows)) {
            // chunk insert to avoid huge single queries
            foreach (array_chunk($rows, 200) as $chunk) {
                DB::table('timesheet')->insert($chunk);
            }
        }

        // insert all seeded leave records into correct tables
        if (!empty($appLeaveRecords)) {
            foreach (array_chunk($appLeaveRecords, 200) as $chunk) {
                DB::table('app_leave')->insert($chunk);
            }
        }

        if (!empty($appAdjustmentRecords)) {
            foreach (array_chunk($appAdjustmentRecords, 200) as $chunk) {
                DB::table('app_adjustment')->insert($chunk);
            }
        }

        if (!empty($appOvertimeRecords)) {
            foreach (array_chunk($appOvertimeRecords, 200) as $chunk) {
                DB::table('app_overtime')->insert($chunk);
            }
        }

        if (!empty($appObtRecords)) {
            foreach (array_chunk($appObtRecords, 200) as $chunk) {
                DB::table('app_obt')->insert($chunk);
            }
        }

        if (!empty($appShiftRecords)) {
            foreach (array_chunk($appShiftRecords, 200) as $chunk) {
                DB::table('app_shift')->insert($chunk);
            }
        }
    }
}
