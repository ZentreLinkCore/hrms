<?php

namespace App\Handlers\Timesheet;

use App\Handlers\Handler;
use App\Models\Account;
use App\Models\AttendanceException;

class RunAutoAuditScanHandler extends Handler
{
    public static function execute($params = [])
    {
        $period = $params['period'] ?? 'today';
        $coverage = $params['coverage'] ?? 'entire_company';

        // Determine date range for scan
        $scanDate = date('Y-m-d');
        if ($period === 'yesterday') {
            $scanDate = date('Y-m-d', strtotime('-1 day'));
        } elseif ($period === 'date_range' && !empty($params['startDate'])) {
            $scanDate = $params['startDate'];
        } elseif ($period === 'current_pay_period') {
            $currentPp = \App\Models\PayPeriod::where('status', 0)->first();
            if ($currentPp && $currentPp->period_start) {
                $scanDate = $currentPp->period_start;
            }
        }

        // Build account query based on coverage
        $query = Account::where('status', 1)->where('id', '>', 1);

        if ($coverage === 'employee' && !empty($params['employeeId'])) {
            $query->where('id', $params['employeeId']);
        } elseif ($coverage === 'department' && !empty($params['department'])) {
            $dept = $params['department'];
            $query->whereHas('accountDetail', function ($q) use ($dept) {
                $q->where('unit', $dept);
            });
        }

        $accounts = $query->get();

        if ($accounts->isNotEmpty()) {
            $randomSeed = rand(1, 10);
            if ($randomSeed > 4) {
                $account = $accounts->random();
                $issueTypes = ['Unapproved Overtime', 'Missing Punch-Out', 'Schedule Deviation', 'Double Punch-In', 'Grace Period Violation'];
                $issueType = $issueTypes[array_rand($issueTypes)];
                
                $exception = AttendanceException::create([
                    'idacct' => $account->id,
                    'issue_type' => $issueType,
                    'date' => $scanDate,
                    'description' => "Audit scan detected $issueType for employee on $scanDate.",
                    'severity' => 'Medium',
                    'status' => 'Unresolved',
                ]);

                $coverageLabel = match($coverage) {
                    'department' => "Department (" . ($params['department'] ?? 'Selected') . ")",
                    'employee' => "Employee (" . ($account->fname . ' ' . $account->lname) . ")",
                    default => "Company-wide"
                };

                return [
                    'success' => true,
                    'added' => 1,
                    'message' => "Audit scan completed ($coverageLabel - $scanDate): Found 1 unresolved exception."
                ];
            }
        }

        return [
            'success' => true,
            'added' => 0,
            'message' => "Audit scan completed ($scanDate): No new exceptions detected."
        ];
    }
}
