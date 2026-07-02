<?php

namespace Database\Seeders;

use App\Models\Account;
use App\Models\AttendanceException;
use App\Models\AttendanceDispute;
use Illuminate\Database\Seeder;

class AttendanceResolutionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get some seeded accounts to attach exceptions/disputes to
        $accounts = Account::where('status', 1)->where('id', '>', 1)->take(10)->get();

        if ($accounts->isEmpty()) {
            return;
        }

        // Add 5 Exceptions
        AttendanceException::create([
            'idacct' => $accounts[0]->id,
            'issue_type' => 'Missing Punch-Out',
            'date' => '2026-06-20',
            'description' => 'Punch-in recorded at 08:30:11. No punch-out logged for the scheduled shift (08:00 - 17:00).',
            'severity' => 'High',
            'status' => 'Unresolved',
        ]);

        if (isset($accounts[1])) {
            AttendanceException::create([
                'idacct' => $accounts[1]->id,
                'issue_type' => 'Overtime Variance',
                'date' => '2026-06-18',
                'description' => 'Employee worked 13.5 hours but scheduled shift was 8 hours. 5.5 hours overtime lacks approval.',
                'severity' => 'Medium',
                'status' => 'Unresolved',
            ]);
        }

        if (isset($accounts[2])) {
            AttendanceException::create([
                'idacct' => $accounts[2]->id,
                'issue_type' => 'Schedule Deviation',
                'date' => '2026-06-23',
                'description' => 'Clock-in detected at 09:12 on scheduled Rest Day (Tuesday) without shift override or authorization.',
                'severity' => 'High',
                'status' => 'Unresolved',
            ]);
        }

        if (isset($accounts[3])) {
            AttendanceException::create([
                'idacct' => $accounts[3]->id,
                'issue_type' => 'Double Punch-In',
                'date' => '2026-06-22',
                'description' => 'Two punch-ins detected within 2 minutes (08:02 and 08:04). No out-punch logged.',
                'severity' => 'Low',
                'status' => 'Unresolved',
            ]);
        }

        if (isset($accounts[4])) {
            AttendanceException::create([
                'idacct' => $accounts[4]->id,
                'issue_type' => 'Grace Period Violation',
                'date' => '2026-06-24',
                'description' => 'Biometric timestamp is 09:46 (Grace period ends 09:30). Total late duration: 1 hr 16 mins.',
                'severity' => 'Low',
                'status' => 'Resolved',
                'resolved_by' => 'Timekeeper Admin',
                'resolved_at' => '2026-06-25 09:00:00',
                'resolution_details' => 'System late calculation applied. Exception acknowledged.',
            ]);
        }

        // Add 4 Disputes
        if (isset($accounts[5])) {
            $empName = $accounts[5]->fname . ' ' . $accounts[5]->lname;
            AttendanceDispute::create([
                'idacct' => $accounts[5]->id,
                'issue_type' => 'Late Deduction Dispute',
                'date' => '2026-06-17',
                'description' => 'Marked late by 1.5 hours due to off-site meeting. I checked-in directly at the client offices in Quezon City. Logsheet verified by client manager is attached.',
                'status' => 'Pending',
                'attachments' => [
                    ['name' => 'Client_Attendance_Log_June17.pdf', 'size' => '142 KB']
                ],
                'timeline' => [
                    [
                        'sender' => $empName,
                        'role' => 'Employee',
                        'message' => 'Requesting correction of my 1.5 hours late deduction. I went straight to the client site for the project briefing. Here is the signed visitor\'s log sheet.',
                        'timestamp' => '2026-06-21 09:15:30'
                    ]
                ]
            ]);
        }

        if (isset($accounts[6])) {
            $empName = $accounts[6]->fname . ' ' . $accounts[6]->lname;
            AttendanceDispute::create([
                'idacct' => $accounts[6]->id,
                'issue_type' => 'Absent Override',
                'date' => '2026-06-19',
                'description' => 'System logged an absent record on June 19. I attended the Design Gallery Exhibition in behalf of the company. Approval email was forwarded. Requesting DTR status correction.',
                'status' => 'Pending',
                'attachments' => [
                    ['name' => 'Exhibition_Invites_And_Photos.zip', 'size' => '4.2 MB']
                ],
                'timeline' => [
                    [
                        'sender' => $empName,
                        'role' => 'Employee',
                        'message' => 'Please remove the absent tag on my June 19 DTR record. Product Director approved my attendance at the gallery expo. Photos attached.',
                        'timestamp' => '2026-06-20 14:00:22'
                    ],
                    [
                        'sender' => 'Timekeeper Admin',
                        'role' => 'Timekeeper',
                        'message' => 'Hi! Please forward the formal director approval email to hr-ops@zentrelink.com or attach the email screenshot here.',
                        'timestamp' => '2026-06-20 16:30:10'
                    ],
                    [
                        'sender' => $empName,
                        'role' => 'Employee',
                        'message' => 'Just uploaded the approval screenshot. Let me know if you need anything else.',
                        'timestamp' => '2026-06-20 17:15:45'
                    ]
                ]
            ]);
        }

        if (isset($accounts[7])) {
            $empName = $accounts[7]->fname . ' ' . $accounts[7]->lname;
            AttendanceDispute::create([
                'idacct' => $accounts[7]->id,
                'issue_type' => 'Night Shift Differential',
                'date' => '2026-06-15',
                'description' => 'Requesting night differential allowance for emergency tax closing preparation. Worked until 02:30 AM but night premiums were not automatically calculated on DTR.',
                'status' => 'Approved',
                'attachments' => [
                    ['name' => 'Overtime_Tax_Closing_Brief.pdf', 'size' => '204 KB']
                ],
                'timeline' => [
                    [
                        'sender' => $empName,
                        'role' => 'Employee',
                        'message' => 'Please audit the night diff premiums for June 15. The exit punch was 02:32 AM.',
                        'timestamp' => '2026-06-16 08:30:00'
                    ],
                    [
                        'sender' => 'Timekeeper Admin',
                        'role' => 'Timekeeper',
                        'message' => 'Verified biometric entry and exit. Night shift differential from 10:00 PM to 02:30 AM (4.5 hours) has been approved and recalculated.',
                        'timestamp' => '2026-06-16 11:20:00'
                    ]
                ]
            ]);
        }

        if (isset($accounts[8])) {
            $empName = $accounts[8]->fname . ' ' . $accounts[8]->lname;
            AttendanceDispute::create([
                'idacct' => $accounts[8]->id,
                'issue_type' => 'Biometric Missed Punch',
                'date' => '2026-06-21',
                'description' => 'Forgot card on Sunday special duty. Clocked in at 08:00 AM manually with building security. Please remove absent deduction.',
                'status' => 'Rejected',
                'attachments' => [],
                'timeline' => [
                    [
                        'sender' => $empName,
                        'role' => 'Employee',
                        'message' => 'I didn\'t bring my ID badge on Sunday. I worked from 08:00 AM to 05:00 PM. Front desk log records can verify.',
                        'timestamp' => '2026-06-22 10:00:00'
                    ],
                    [
                        'sender' => 'Timekeeper Admin',
                        'role' => 'Timekeeper',
                        'message' => 'Dispute rejected. Lobby security records do not register your entry or exit logs for Sunday June 21. Please verify the date.',
                        'timestamp' => '2026-06-23 15:45:00'
                    ]
                ]
            ]);
        }
    }
}
