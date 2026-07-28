<?php

namespace App\Handlers\Payroll;

use App\Handlers\Handler;
use App\Models\PayPeriod;
use App\Models\PayrollRecurringEntry;
use App\Models\PayrollEntry;
use App\Models\TransactionTypes;
use Illuminate\Support\Facades\DB;
use Exception;

class GenerateRecurringEntriesHandler extends Handler
{
    /**
     * Materialize active recurring entry templates into payroll_entry rows for a given pay period.
     * Idempotent: skips templates already generated for the target period.
     *
     * @param array $params ['idperiod' => int, 'created_by' => int]
     * @return array ['generated_count' => int, 'skipped_count' => int, 'period_name' => string]
     * @throws Exception
     */
    public static function execute($params = [])
    {
        return DB::transaction(function () use ($params) {
            $idperiod  = $params['idperiod']  ?? null;
            $createdBy = $params['created_by'] ?? null;

            if (empty($idperiod)) {
                throw new Exception('Target pay period is required.');
            }

            $period = PayPeriod::findOrFail($idperiod);

            // Block if period is closed/processed
            $isClosed = (int)$period->pay_process_status === 1 || (int)$period->status === 1;
            if ($isClosed) {
                throw new Exception('Pay period is closed. Materializing new recurring entries for closed periods is blocked.');
            }

            // Determine period name & cutoff half
            $periodName = $period->period;
            if (empty($periodName) && !empty($period->period_start) && !empty($period->period_end)) {
                $periodName = date('M d, Y', strtotime($period->period_start)) . ' - ' . date('M d, Y', strtotime($period->period_end));
            }
            $periodName = $periodName ?? "Pay Period #{$idperiod}";

            // Determine cutoff half (1st half vs 2nd half)
            $cutoffHalf = null;

            // Method A: Check period_type field if populated
            $rawType = strtolower(trim((string)($period->period_type ?? '')));
            if (in_array($rawType, ['2', '2nd', 'second', 'second_half', '2nd_half', '16-30', '16-31'])) {
                $cutoffHalf = 'second_half';
            } elseif (in_array($rawType, ['1', '1st', 'first', 'first_half', '1st_half', '1-15'])) {
                $cutoffHalf = 'first_half';
            }

            // Method B: Check period field if populated (e.g. 1 vs 2, or "1st Half", "2nd Half")
            if (!$cutoffHalf && isset($period->period)) {
                $rawPeriodStr = strtolower(trim((string)$period->period));
                if (in_array($rawPeriodStr, ['2', '2nd', 'second', 'second_half', '2nd_half'])) {
                    $cutoffHalf = 'second_half';
                } elseif (in_array($rawPeriodStr, ['1', '1st', 'first', 'first_half', '1st_half'])) {
                    $cutoffHalf = 'first_half';
                }
            }

            // Method C: Check period_start / period_end dates
            if (!$cutoffHalf && !empty($period->period_start)) {
                $startDay = (int)date('d', strtotime($period->period_start));
                $cutoffHalf = $startDay > 15 ? 'second_half' : 'first_half';
            } elseif (!$cutoffHalf && !empty($period->period_end)) {
                $endDay = (int)date('d', strtotime($period->period_end));
                $cutoffHalf = $endDay > 15 ? 'second_half' : 'first_half';
            }

            // Default fallback
            $cutoffHalf = $cutoffHalf ?? 'first_half';

            // Fetch active templates
            $templates = PayrollRecurringEntry::where('active', 1)->get();
            $transactionTypes = TransactionTypes::all()->keyBy('id');

            $generatedCount = 0;
            $skippedCount   = 0;

            foreach ($templates as $template) {
                // 1. Window bounds check
                if ($template->start_period && (int)$template->start_period > (int)$idperiod) {
                    $skippedCount++;
                    continue; // template starts in a future period
                }
                if ($template->end_period && (int)$template->end_period < (int)$idperiod) {
                    $skippedCount++;
                    continue; // template has expired
                }

                // 2. Frequency vs cutoff half check
                if ($template->frequency === 'first_half' && $cutoffHalf !== 'first_half') {
                    $skippedCount++;
                    continue; // 1st half template should ONLY generate on 1st half period
                }
                if ($template->frequency === 'second_half' && $cutoffHalf !== 'second_half') {
                    $skippedCount++;
                    continue; // 2nd half template should ONLY generate on 2nd half period
                }
                if ($template->frequency === 'monthly' && $cutoffHalf !== 'first_half') {
                    $skippedCount++;
                    continue; // monthly template applies on 1st cutoff
                }

                // 3. Extract target employees for this template
                $targetEmpIds = !empty($template->idaccts) && is_array($template->idaccts)
                    ? array_map('intval', $template->idaccts)
                    : ($template->idacct ? [(int)$template->idacct] : []);

                if (empty($targetEmpIds)) {
                    $skippedCount++;
                    continue;
                }

                // Resolve transaction type details
                $tt = $transactionTypes->get($template->idtranstype);
                $description = $tt ? $tt->desc : "Recurring Item #{$template->idtranstype}";
                $taxable     = isset($tt->istax) ? (bool)$tt->istax : true;

                $templateGenerated = false;

                foreach ($targetEmpIds as $targetAcctId) {
                    // Idempotency check per employee for this period
                    $alreadyExists = PayrollEntry::where('idpayperiod', $idperiod)
                        ->where('source', 'recurring')
                        ->where('source_ref', $template->id)
                        ->where('idacct', $targetAcctId)
                        ->exists();

                    if ($alreadyExists) {
                        continue;
                    }

                    // Create payroll_entry row
                    PayrollEntry::create([
                        'idacct'      => $targetAcctId,
                        'idpayperiod' => $idperiod,
                        'description' => $description,
                        'kind'        => $template->kind,
                        'source'      => 'recurring',
                        'source_ref'  => $template->id,
                        'idtranstype' => $template->idtranstype,
                        'amount'      => $template->amount,
                        'taxable'     => $taxable,
                        'remarks'     => $template->remarks,
                        'status'      => 1,
                        'created_by'  => $createdBy,
                    ]);

                    $generatedCount++;
                    $templateGenerated = true;
                }

                if (!$templateGenerated) {
                    $skippedCount++;
                }
            }

            return [
                'generated_count' => $generatedCount,
                'skipped_count'   => $skippedCount,
                'period_name'     => $periodName,
            ];
        });
    }
}
