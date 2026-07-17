<?php

namespace App\Domain\Handlers\Payroll;

use App\Domain\Handlers\Handler;
use App\Models\PayrollLoan;
use Exception;
use Illuminate\Support\Facades\DB;

class UpdateLoanHandler extends Handler
{
    /**
     * Edit or suspend an existing employee loan.
     *
     * Only editable fields: reference_no, idloantype, amort_amount, start_period,
     * remarks, status ('active' | 'suspended').
     *
     * Business rules:
     *   - Cannot edit a loan with status = 'paid'.
     *   - Cannot reduce amort_amount below remaining balance in a single term
     *     (warning only — left to the caller to validate if needed).
     *
     * @param array $params  Must include 'id'.
     * @return PayrollLoan
     * @throws Exception
     */
    public static function execute($params = [])
    {
        $id = $params['id'] ?? null;
        if (!$id) throw new Exception('Loan ID is required.');

        return DB::transaction(function () use ($params, $id) {
            $loan = PayrollLoan::findOrFail($id);

            if ($loan->status === 'paid') {
                throw new Exception('Cannot edit a fully paid loan.');
            }

            $allowed = ['reference_no', 'idloantype', 'amort_amount', 'start_period', 'remarks', 'status'];
            $updates = array_intersect_key($params, array_flip($allowed));

            // Guard: status can only be set to 'active' or 'suspended' via this handler
            if (isset($updates['status']) && !in_array($updates['status'], ['active', 'suspended'])) {
                throw new Exception("Invalid status value. Allowed: active, suspended.");
            }

            $loan->update($updates);

            return $loan->fresh();
        });
    }
}
