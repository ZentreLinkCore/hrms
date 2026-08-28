<?php

namespace App\Handlers\Shift;

use App\Handlers\Handler;
use App\Models\AccountDetailVW;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class SaveBulkRosterHandler extends Handler
{
    /**
     * Store bulk imported schedules into RosterDraft
     *
     * @param array $schedules
     * @return array
     */
    public static function execute(array $schedules): array
    {
        if (empty($schedules)) {
            throw new \Exception("No valid schedules provided to import.");
        }

        $count = 0;
        $errors = [];

        // 1. Resolve and validate all valid rows up-front for atomic batch rejection (AC-7, AC-44)
        $validatedRows = [];
        foreach ($schedules as $index => $item) {
            if (($item['status'] ?? '') === 'error') {
                continue;
            }

            $empIdentifier = $item['employeeId'] ?? $item['empId'] ?? null;
            $date = $item['date'] ?? null;

            if (!$empIdentifier || !$date) {
                continue;
            }

            $employee = AccountDetailVW::where('id', $empIdentifier)
                ->orWhere('empid', $empIdentifier)
                ->first();

            if (!$employee) {
                $errors[] = "Row #" . ($index + 1) . ": Employee {$empIdentifier} not found.";
                continue;
            }

            // Up-front guards (will throw immediately and abort entire transaction if any row is locked or unauthorized)
            \App\Actions\Shift\AssertRosterWritableByAction::execute($employee->id);
            \App\Actions\Shift\AssertRosterUnlockedAction::execute($employee->id, $date);

            $validatedRows[] = [
                'employee_id' => $employee->id,
                'date'        => $date,
                'shift_data'  => [
                    'shiftCode' => $item['shiftCode'] ?? 'MORN',
                    'shiftName' => $item['shiftName'] ?? '',
                    'location'  => $item['location'] ?? 'Main Office',
                    'notes'     => $item['notes'] ?? 'Bulk imported via Roster Uploader',
                    'status'    => 'Draft',
                ]
            ];
        }

        // 2. Persist in database transaction
        DB::transaction(function () use ($validatedRows, &$count) {
            foreach ($validatedRows as $row) {
                SaveShiftAssignmentHandler::execute($row['employee_id'], $row['date'], $row['shift_data']);
                $count++;
            }
        });

        return [
            'success' => true,
            'count'   => $count,
            'message' => "Successfully imported {$count} bulk shift schedule(s)." .
                (!empty($errors) ? " (" . count($errors) . " skipped due to missing records)" : "")
        ];
    }
}
