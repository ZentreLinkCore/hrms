<?php

namespace App\Console\Commands;

use App\Actions\Notifications\CheckMissingAttendanceAction;
use Illuminate\Console\Command;

class CheckMissingAttendanceCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'hrms:check-missing-attendance {--date= : Target evaluation date (Y-m-d)} {--account= : Target account ID}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Evaluate active employee schedules and attendance logs to send missing time-in and time-out reminders.';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $date = $this->option('date');
        $accountId = $this->option('account') ? (int) $this->option('account') : null;

        $this->info("Evaluating attendance records for date: " . ($date ?: date('Y-m-d')));

        $stats = CheckMissingAttendanceAction::execute($date, $accountId);

        $this->table(
            ['Metric', 'Count / Value'],
            [
                ['Evaluated Employees', $stats['evaluated'] ?? 0],
                ['Missing Time-In Alerts', $stats['time_in_alerts'] ?? 0],
                ['Missing Time-Out Alerts', $stats['time_out_alerts'] ?? 0],
                ['Skipped (Rest/Leave/Holiday/Setting)', $stats['skipped'] ?? 0],
                ['Auto-Resolved Alerts', $stats['auto_resolved'] ?? 0],
                ['Note', $stats['reason'] ?? 'Normal execution'],
            ]
        );

        return Command::SUCCESS;
    }
}
