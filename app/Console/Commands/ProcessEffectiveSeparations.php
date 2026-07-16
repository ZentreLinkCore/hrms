<?php

namespace App\Console\Commands;

use App\Domain\Handlers\AccountDetail\HandleAccountDetails;
use App\Models\Account;
use App\Models\EmployeeSeparation;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class ProcessEffectiveSeparations extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:process-effective-separations';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Mark approved employees as separated once their separation effective date is reached (ends the rendering / notice period).';

    /**
     * Execute the console command.
     *
     * Finds approved separations whose effective date has arrived and whose
     * employee is not yet separated, then flips accounts.status = 3 (Resigned)
     * + accountjob.sdate = effective_date via the shared handleStatusUpdate path.
     *
     * Uses `<= today` (not `= today`) so a day the scheduler was down is still
     * caught the next run. The account.status check keeps it idempotent.
     */
    public function handle()
    {
        $today = now()->toDateString();

        // Approved and still in-flight (not just Filed, not cancelled — soft-deleted rows are excluded).
        $due = EmployeeSeparation::whereNotNull('effective_date')
            ->whereDate('effective_date', '<=', $today)
            ->whereIn('status', ['Approved', 'For Clearance', 'Cleared', 'Endorsed'])
            ->get();

        $separated = 0;

        foreach ($due as $separation) {
            $account = Account::find($separation->idacct);

            // Skip if the employee is missing or already separated (idempotent).
            if (!$account || (int) $account->status === 3) {
                continue;
            }

            HandleAccountDetails::updateEmployeeDetails([
                'type'            => 'status_update',
                'id'              => $separation->idacct,
                'status'          => 3, // Resigned
                'separation_date' => $separation->effective_date,
            ]);

            $separated++;
        }

        Log::info("ProcessEffectiveSeparations: separated $separated employee(s) effective on or before $today.");
        $this->info("Separated $separated employee(s) effective on or before $today.");

        return self::SUCCESS;
    }
}
