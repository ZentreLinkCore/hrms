<?php

namespace App\Console\Commands;

use App\Actions\Notifications\CreateNotificationAction;
use App\Models\Account;
use App\Models\PayPeriod;
use Carbon\Carbon;
use Illuminate\Console\Command;

class NotifyFilingDeadlinesCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'hrms:notify-filing-deadlines';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Alert employees and supervisors of upcoming pay period lock deadlines and pending attendance exceptions.';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $today = Carbon::today();
        $this->info("Checking active pay periods approaching cutoff deadlines...");

        // Look for open pay periods where period_end is within the next 2 days or today
        $periods = PayPeriod::where('status', 1)
            ->where('tk_process_status', 0)
            ->whereBetween('period_end', [$today->format('Y-m-d'), $today->copy()->addDays(2)->format('Y-m-d')])
            ->get();

        if ($periods->isEmpty()) {
            $this->info("No active pay periods approaching cutoff deadlines.");
            return Command::SUCCESS;
        }

        $notifiedCount = 0;
        $activeEmployees = Account::where('status', 1)->pluck('id');

        foreach ($periods as $period) {
            $periodEnd = Carbon::parse($period->period_end)->format('M d, Y');
            $dedupKeyPrefix = "cutoff_reminder_{$period->id}_{$today->format('Y-m-d')}";

            foreach ($activeEmployees as $idacct) {
                $notification = CreateNotificationAction::execute(
                    (int) $idacct,
                    'timekeeping.cutoff_reminder',
                    'attendance',
                    'Filing Deadline Approaching',
                    "The attendance cutoff for period {$period->period} ends on {$periodEnd}. Please submit all pending adjustments and leave applications before the period is locked.",
                    [
                        'dedup_key' => "{$dedupKeyPrefix}_{$idacct}",
                        'priority' => 'high',
                        'resource_type' => 'pay_period',
                        'resource_id' => $period->id,
                        'is_actionable' => true,
                        'data' => [
                            'period_id' => $period->id,
                            'period_end' => $period->period_end,
                        ],
                    ]
                );

                if ($notification) {
                    $notifiedCount++;
                }
            }
        }

        $this->info("Dispatched {$notifiedCount} deadline reminders.");
        return Command::SUCCESS;
    }
}
