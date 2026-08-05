<?php

namespace App\Handlers\Timesheet;

use App\Handlers\Handler;
use App\Models\TimesheetSummary;
use App\Models\AttendanceException;
use App\Models\AccountDetailVW;
use App\Models\PayPeriod;
use App\Handlers\Timesheet\HandleTimesheet;
use App\Queries\PayPeriod\HandlePayPeriodQuery;
use Carbon\Carbon;

class RunAutoAuditScanHandler extends Handler
{
    public static function execute($params = [])
    {
        $period   = $params['period']   ?? 'today';
        $coverage = $params['coverage'] ?? 'entire_company';

        // ─── 1. Resolve date range & pay period context ──────────────────────
        $today      = Carbon::today();
        $ppId       = null;
        $startDate  = null;
        $endDate    = null;
        $rangeLabel = '';

        switch ($period) {
            case 'yesterday':
                $startDate  = $today->copy()->subDay();
                $endDate    = $today->copy()->subDay();
                $rangeLabel = $startDate->toDateString();
                break;

            case 'date_range':
                $startDate  = $params['startDate']
                    ? Carbon::parse($params['startDate'])
                    : $today->copy();
                $endDate    = $params['endDate']
                    ? Carbon::parse($params['endDate'])
                    : $startDate->copy();
                $rangeLabel = $startDate->toDateString() === $endDate->toDateString()
                    ? $startDate->toDateString()
                    : "{$startDate->toDateString()} → {$endDate->toDateString()}";
                break;

            case 'current_pay_period':
                $pp = PayPeriod::where('status', 0)->orderBy('id', 'asc')->first()
                    ?? PayPeriod::whereNotNull('period_start')->orderBy('id', 'desc')->first();

                if ($pp) {
                    $ppId       = $pp->id;
                    $startDate  = Carbon::parse($pp->period_start);
                    $endDate    = $pp->period_end
                        ? Carbon::parse($pp->period_end)
                        : $today->copy();
                    $rangeLabel = $pp->period ?? "{$startDate->toDateString()} → {$endDate->toDateString()}";
                } else {
                    $startDate  = $today->copy()->startOfMonth();
                    $endDate    = $today->copy();
                    $rangeLabel = "{$startDate->toDateString()} → {$endDate->toDateString()}";
                }
                break;

            default: // 'today'
                $startDate  = $today->copy();
                $endDate    = $today->copy();
                $rangeLabel = $today->toDateString();
                break;
        }

        // ─── 2. Resolve coverage: employee IDs to scan ────────────────────────
        if ($coverage === 'employee' && !empty($params['employeeId'])) {
            $employeeIds = collect([(int) $params['employeeId']]);
        } elseif ($coverage === 'department' && !empty($params['department'])) {
            $dept        = $params['department'];
            $employeeIds = AccountDetailVW::where('unit', $dept)
                ->where('status', 1)
                ->where('id', '>', 1)
                ->pluck('id');
        } else {
            // Entire company
            $employeeIds = AccountDetailVW::where('status', 1)
                ->where('id', '>', 1)
                ->pluck('id');
        }

        if ($employeeIds->isEmpty()) {
            return [
                'success' => true,
                'added'   => 0,
                'cleared' => 0,
                'message' => "Audit scan completed ({$rangeLabel}): No employees found for the selected coverage.",
            ];
        }

        // ─── 3. Resolve cut-off period for HandleTimesheet ────────────────────
        $periodParams = $ppId ? ['idperiod' => $ppId] : [
            'period_start' => $startDate->toDateString(),
            'period_end'   => $endDate->toDateString(),
        ];

        $cutoffPeriod = HandlePayPeriodQuery::handlePeriod($periodParams);

        if (empty($cutoffPeriod) || empty($cutoffPeriod['period_start']) || empty($cutoffPeriod['period_end'])) {
            return self::scanFromSummaryTable($ppId, $startDate, $endDate, $rangeLabel, $employeeIds, $coverage, $params);
        }

        $sharedPeriodData = HandleTimesheet::buildSharedPeriodData($cutoffPeriod);

        // ─── 4. Per-day scan across all dates in period for each employee ──────
        $added   = 0;
        $cleared = 0;
        $skipped = 0;

        foreach ($employeeIds as $idacct) {
            $emp = AccountDetailVW::where('id', $idacct)->first(['empid', 'fullname']);
            if (!$emp) continue;

            $timesheetDetails = HandleTimesheet::timesheet_details($cutoffPeriod, $emp->empid, $sharedPeriodData);

            if (empty($timesheetDetails) || empty($timesheetDetails['timesheet_records'])) {
                continue;
            }

            $records = $timesheetDetails['timesheet_records'];

            foreach ($records as $dayRecord) {
                $dayDate = $dayRecord['date'] ?? null;
                if (!$dayDate) continue;

                $status    = $dayRecord['status'] ?? null;
                $rawAbsent = $dayRecord['absent'] ?? null;
                $absentVal = is_numeric($rawAbsent) ? (float) $rawAbsent : 0;

                // Check leave application for this date
                $leaveApp         = $dayRecord['application']['leave'] ?? null;
                $hasApprovedLeave = false;
                $hasPendingLeave  = false;
                $leaveTypeName    = 'Leave';

                if (!empty($leaveApp)) {
                    $lStatus = $leaveApp['status'] ?? null;
                    $leaveTypeName = $leaveApp['leave_alias'] ?? ($leaveApp['type'] ?? 'Leave');

                    if ($lStatus === 1 || $lStatus === 'Approved' || (is_numeric($lStatus) && (int) $lStatus === 1)) {
                        $hasApprovedLeave = true;
                    } elseif ($lStatus === 0 || $lStatus === 'Pending' || (is_numeric($lStatus) && (int) $lStatus === 0) || empty($lStatus)) {
                        $hasPendingLeave = true;
                    }
                }

                // Employee is unexcused absent ONLY if flagged absent AND has NO approved leave
                $isUnexcusedAbsent = (($status === 'A') || ($absentVal > 0)) && !$hasApprovedLeave;

                if (!$isUnexcusedAbsent) {
                    // AUTO-CLEAR: If employee has punch logs OR an approved leave application,
                    // auto-resolve any existing 'Unresolved' Absent exception for this date!
                    $reason = $hasApprovedLeave
                        ? 'Auto-resolved by Audit Scanner: Approved leave application detected for this date.'
                        : 'Auto-resolved by Audit Scanner: Valid punch logs / attendance detected on re-scan.';

                    $autoCleared = AttendanceException::where('idacct', $idacct)
                        ->where('date', $dayDate)
                        ->whereIn('issue_type', ['Absent / No-Show', 'Absent (Pending Leave Approval)'])
                        ->where('status', 'Unresolved')
                        ->update([
                            'status'             => 'Resolved',
                            'resolution_details' => $reason,
                            'resolved_at'        => now(),
                        ]);

                    if ($autoCleared > 0) {
                        $cleared += $autoCleared;
                    }
                    continue;
                }

                // Check if exception already exists for this date
                $existingException = AttendanceException::where('idacct', $idacct)
                    ->where('date', $dayDate)
                    ->whereIn('issue_type', ['Absent / No-Show', 'Absent (Pending Leave Approval)'])
                    ->first();

                if ($existingException) {
                    // 1. If a pending leave application was filed since last scan, update exception note & type
                    if ($hasPendingLeave && $existingException->issue_type !== 'Absent (Pending Leave Approval)') {
                        $existingException->update([
                            'issue_type'  => 'Absent (Pending Leave Approval)',
                            'severity'    => 'Medium',
                            'description' => "Employee was absent on {$dayDate}. ⏳ PENDING LEAVE: A {$leaveTypeName} application was filed for this date and is pending manager/HR approval.",
                        ]);
                    }
                    // 2. If a previously pending leave was rejected/cancelled, revert back to Absent / No-Show
                    elseif (!$hasPendingLeave && $existingException->issue_type === 'Absent (Pending Leave Approval)') {
                        $existingException->update([
                            'issue_type'  => 'Absent / No-Show',
                            'severity'    => 'High',
                            'description' => "Employee was absent on {$dayDate} without approved leave (leave application was rejected/cancelled).",
                        ]);
                    }
                    $skipped++;
                    continue;
                }

                // Determine issue_type, severity, and description for new exception
                if ($hasPendingLeave) {
                    $issueType   = 'Absent (Pending Leave Approval)';
                    $severity    = 'Medium';
                    $description = "Employee was absent on {$dayDate}. ⏳ PENDING LEAVE: A {$leaveTypeName} application was filed for this date and is pending manager/HR approval.";
                } else {
                    $issueType   = 'Absent / No-Show';
                    $severity    = match(true) {
                        $absentVal >= 1.0 => 'High',
                        $absentVal >= 0.5 => 'Medium',
                        default           => 'High',
                    };
                    $description = "Employee was absent on {$dayDate} without any leave filing (detected by biometric audit scanner).";
                }

                AttendanceException::create([
                    'idacct'      => $idacct,
                    'issue_type'  => $issueType,
                    'date'        => $dayDate,
                    'description' => $description,
                    'severity'    => $severity,
                    'status'      => 'Unresolved',
                ]);

                $added++;
            }
        }

        // ─── 5. Response ──────────────────────────────────────────────────────
        $coverageLabel = match($coverage) {
            'department' => "Department (" . ($params['department'] ?? 'Selected') . ")",
            'employee'   => "Specific Employee",
            default      => "Company-wide",
        };

        $msgParts = [];
        if ($added > 0) {
            $msgParts[] = "Detected {$added} new absent exception(s)";
        }
        if ($cleared > 0) {
            $msgParts[] = "Auto-resolved {$cleared} exception(s) (approved leaves/punch logs detected)";
        }

        if (empty($msgParts)) {
            $message = "Audit scan completed ({$coverageLabel} — {$rangeLabel}): All exception records are up to date.";
        } else {
            $message = "Audit scan completed ({$coverageLabel} — {$rangeLabel}): " . implode(' & ', $msgParts) . ".";
        }

        return [
            'success'       => true,
            'added'         => $added,
            'cleared'       => $cleared,
            'skipped'       => $skipped,
            'scanned_range' => $rangeLabel,
            'message'       => $message,
        ];
    }

    /**
     * Fallback: scan from timesheet_summary table when period details are unavailable.
     */
    private static function scanFromSummaryTable($ppId, $startDate, $endDate, $rangeLabel, $employeeIds, $coverage, $params)
    {
        $summaryQuery = TimesheetSummary::whereIn('idacct', $employeeIds)
            ->where('absents', '>', 0);

        if ($ppId) {
            $summaryQuery->where('idpayperiod', $ppId);
        }

        $summaries = $summaryQuery->get();

        if ($summaries->isEmpty()) {
            return [
                'success' => true,
                'added'   => 0,
                'cleared' => 0,
                'message' => "Audit scan completed ({$rangeLabel}): No absent records found in that period.",
            ];
        }

        $added         = 0;
        $skipped       = 0;
        $exceptionDate = $startDate->toDateString();

        foreach ($summaries as $row) {
            $exists = AttendanceException::where('idacct', $row->idacct)
                ->where('date', $exceptionDate)
                ->whereIn('issue_type', ['Absent / No-Show', 'Absent (Pending Leave Approval)'])
                ->exists();

            if ($exists) {
                $skipped++;
                continue;
            }

            $absentCount = (float) $row->absents;
            $severity    = match(true) {
                $absentCount >= 5 => 'High',
                $absentCount >= 2 => 'Medium',
                default           => 'Low',
            };

            AttendanceException::create([
                'idacct'      => $row->idacct,
                'issue_type'  => 'Absent / No-Show',
                'date'        => $exceptionDate,
                'description' => "Employee recorded {$absentCount} absent day(s) for period {$rangeLabel}, detected by the biometric audit scanner.",
                'severity'    => $severity,
                'status'      => 'Unresolved',
            ]);

            $added++;
        }

        $coverageLabel = match($coverage) {
            'department' => "Department (" . ($params['department'] ?? 'Selected') . ")",
            'employee'   => "Specific Employee",
            default      => "Company-wide",
        };

        return [
            'success'       => true,
            'added'         => $added,
            'cleared'       => 0,
            'skipped'       => $skipped,
            'scanned_range' => $rangeLabel,
            'message'       => "Audit scan completed ({$coverageLabel} — {$rangeLabel}): Found {$added} absent record(s).",
        ];
    }
}
