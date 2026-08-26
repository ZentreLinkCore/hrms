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

        DB::transaction(function () use ($schedules, &$count, &$errors) {
            foreach ($schedules as $index => $item) {
                // Skip rows flagged as error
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

                SaveShiftAssignmentHandler::execute($employee->id, $date, [
                    'shiftCode' => $item['shiftCode'] ?? 'MORN',
                    'shiftName' => $item['shiftName'] ?? '',
                    'location'  => $item['location'] ?? 'Main Office',
                    'notes'     => $item['notes'] ?? 'Bulk imported via Roster Uploader',
                    'status'    => 'Draft',
                ]);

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
