<?php

namespace App\Handlers\Payroll;

use App\Handlers\Handler;
use App\Models\PayrollRecurringEntry;
use App\Models\TransactionTypes;
use App\Models\TransactionClass;
use Illuminate\Support\Facades\DB;
use Exception;

class SaveRecurringEntryHandler extends Handler
{
    /**
     * Create or update recurring entry template(s).
     * Supports single employee (idacct) or multiple employees (idaccts array).
     *
     * @param array $params
     * @return PayrollRecurringEntry|array
     * @throws Exception
     */
    public static function execute($params = [])
    {
        return DB::transaction(function () use ($params) {
            $idacct      = $params['idacct']      ?? null;
            $idaccts     = $params['idaccts']     ?? [];
            $idtranstype = $params['idtranstype'] ?? null;
            $amount      = $params['amount']      ?? 0;

            // Normalize employee IDs
            $employeeIds = [];
            if (!empty($idaccts) && is_array($idaccts)) {
                $employeeIds = array_map('intval', array_filter($idaccts));
            } elseif (!empty($idacct)) {
                $employeeIds = [(int)$idacct];
            }

            if (empty($employeeIds)) {
                throw new Exception('At least one target employee must be selected.');
            }
            if (empty($idtranstype)) {
                throw new Exception('Transaction item is required.');
            }
            if ($amount <= 0) {
                throw new Exception('Fixed amount must be greater than zero.');
            }

            $kind = $params['kind'] ?? 'earning';
            $dataTemplate = [
                'idtranstype'  => (int)$idtranstype,
                'kind'         => $kind,
                'amount'       => (float)$amount,
                'frequency'    => $params['frequency'] ?? 'every',
                'start_period' => !empty($params['start_period']) ? (int)$params['start_period'] : null,
                'end_period'   => !empty($params['end_period']) ? (int)$params['end_period'] : null,
                'active'       => isset($params['active']) ? (int)$params['active'] : 1,
                'remarks'      => $params['remarks'] ?? null,
            ];

            if (!empty($params['created_by'])) {
                $dataTemplate['created_by'] = (int)$params['created_by'];
            }

            // Single update by ID
            if (!empty($params['id'])) {
                $entry = PayrollRecurringEntry::findOrFail($params['id']);
                $entry->update(array_merge($dataTemplate, ['idacct' => $employeeIds[0]]));
                return $entry;
            }

            // Bulk create for all target employees
            $createdEntries = [];
            foreach ($employeeIds as $acctId) {
                $createdEntries[] = PayrollRecurringEntry::create(
                    array_merge($dataTemplate, ['idacct' => $acctId])
                );
            }

            return count($createdEntries) === 1 ? $createdEntries[0] : $createdEntries;
        });
    }
}
