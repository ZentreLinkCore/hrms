<?php

namespace App\Console\Commands;

use App\Models\AccountJob;
use App\Models\SalaryHistory;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class UpdateSalaryEffectiveDate extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:update-salary-effective-date';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Update the status of salary history entries when the effective date is reached.';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $currentDate = now()->toDateString();

        $salaryHistories = SalaryHistory::whereDate('effective_date', $currentDate)->where('status', 2)->get();

        $updatedSalaryRows = 0;
        $updatedAccountjobRows = 0;

        foreach ($salaryHistories as $salaryHistory) {

            $salaryHistory->where("status", 1)->where('idacct', $salaryHistory->idacct)->update(['status' => 0]);

            $salaryHistory->update(['status' => 1]);
            $updatedSalaryRows++;

            $updatedAccountjobRows += AccountJob::where('idacct', $salaryHistory->idacct)
                ->update(['salary' => $salaryHistory->amount]);
        }

        Log::info("Updated $updatedSalaryRows rows in SalaryHistory on $currentDate.");
        Log::info("Updated $updatedAccountjobRows rows in AccountJob on $currentDate.");;
    }
}
