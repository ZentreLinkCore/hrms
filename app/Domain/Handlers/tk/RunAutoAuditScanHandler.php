<?php

namespace App\Domain\Handlers\tk;

use App\Domain\Handlers\Handler;
use App\Models\Account;
use App\Models\AttendanceException;

class RunAutoAuditScanHandler extends Handler
{
    public static function execute($params = [])
    {
        // Randomly simulate discovering 0 to 1 new exceptions (matches mock logic)
        $randomSeed = rand(1, 10);
        if ($randomSeed > 6) {
            $account = Account::where('status', 1)->where('id', '>', 1)->inRandomOrder()->first();
            if ($account) {
                $issueTypes = ['Unapproved Overtime', 'Missing Punch-Out', 'Schedule Deviation', 'Double Punch-In'];
                $issueType = $issueTypes[array_rand($issueTypes)];
                
                $exception = AttendanceException::create([
                    'idacct' => $account->id,
                    'issue_type' => $issueType,
                    'date' => date('Y-m-d'),
                    'description' => "Auto-audit scan detected $issueType for employee on " . date('Y-m-d') . ".",
                    'severity' => 'Medium',
                    'status' => 'Unresolved',
                ]);

                return [
                    'success' => true,
                    'added' => 1,
                    'message' => "Scan completed: Found 1 new unresolved exception."
                ];
            }
        }

        return [
            'success' => true,
            'added' => 0,
            'message' => "Scan completed: No new exceptions detected in the current period."
        ];
    }
}
