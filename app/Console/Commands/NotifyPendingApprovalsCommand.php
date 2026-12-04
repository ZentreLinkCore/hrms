<?php

namespace App\Console\Commands;

use App\Actions\Notifications\CreateNotificationAction;
use App\Actions\Notifications\ResolveNotificationRecipientsAction;
use App\Models\AppLeave;
use App\Models\AppOvertime;
use App\Models\AppOfficialBusinessTrip;
use App\Models\AppChangeShift;
use Carbon\Carbon;
use Illuminate\Console\Command;

class NotifyPendingApprovalsCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'hrms:notify-pending-approvals';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send daily reminder digest to managers and supervisors with pending approval requests.';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $this->info("Scanning pending approval requests awaiting manager review...");
        $today = Carbon::today()->format('Y-m-d');
        $notifiedCount = 0;

        // 1. Pending Leaves
        $pendingLeaves = AppLeave::where('status', 0)->get();
        foreach ($pendingLeaves as $leave) {
            $approverIds = ResolveNotificationRecipientsAction::execute([
                'scope' => 'approver_tier',
                'application' => $leave,
            ]);

            foreach ($approverIds as $approverId) {
                $dedupKey = "pending_leave_{$leave->id}_{$approverId}_{$today}";
                $notif = CreateNotificationAction::execute(
                    (int) $approverId,
                    'approval.pending',
                    'applications_approvals',
                    'Pending Leave Approval Request',
                    "There is a leave application pending your review for date {$leave->date}.",
                    [
                        'dedup_key' => $dedupKey,
                        'priority' => 'high',
                        'resource_type' => 'leave',
                        'resource_id' => $leave->id,
                        'is_actionable' => true,
                        'action_state' => 'pending',
                    ]
                );

                if ($notif) {
                    $notifiedCount++;
                }
            }
        }

        // 2. Pending Overtimes
        $pendingOvertimes = AppOvertime::where('status', 0)->get();
        foreach ($pendingOvertimes as $ot) {
            $approverIds = ResolveNotificationRecipientsAction::execute([
                'scope' => 'approver_tier',
                'application' => $ot,
            ]);

            foreach ($approverIds as $approverId) {
                $dedupKey = "pending_ot_{$ot->id}_{$approverId}_{$today}";
                $notif = CreateNotificationAction::execute(
                    (int) $approverId,
                    'approval.pending',
                    'applications_approvals',
                    'Pending Overtime Approval Request',
                    "There is an overtime application of {$ot->planhrs} hours pending your review.",
                    [
                        'dedup_key' => $dedupKey,
                        'priority' => 'high',
                        'resource_type' => 'overtime',
                        'resource_id' => $ot->id,
                        'is_actionable' => true,
                        'action_state' => 'pending',
                    ]
                );

                if ($notif) {
                    $notifiedCount++;
                }
            }
        }

        $this->info("Dispatched {$notifiedCount} pending approval reminders to approvers.");
        return Command::SUCCESS;
    }
}
