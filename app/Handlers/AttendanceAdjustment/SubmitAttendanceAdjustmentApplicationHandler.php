<?php

namespace App\Handlers\AttendanceAdjustment;

use App\Handlers\Handler;
use App\Models\AppAdjustment;
use App\Queries\AttendanceAdjustment\HandleAttendanceAdjustmentQuery;
use App\Actions\ApplicationAttachment\StoreApplicationAttachmentAction;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Exception;

class SubmitAttendanceAdjustmentApplicationHandler extends Handler
{
    public static function execute($params = [])
    {
        $items = $params['items'] ?? [];
        $additional = $params['additional'] ?? [];
        $approverList = $params['approverList'] ?? [];
        $file = $params['file'] ?? null;
        $idacct = $params['idacct'] ?? Auth::id();

        if (empty($approverList)) {
            throw new Exception('Cannot submit application: No approval matrix configured for this employee. Please contact HR.');
        }

        foreach ($items as $item) {
            $itemDate = $item['start'] ?? $item['date'] ?? null;
            $exists = AppAdjustment::where('idacct', $idacct)
                ->where('date', $itemDate)
                ->whereIn('status', [0, 1])
                ->exists();

            if ($exists) {
                throw new Exception('Attendance adjustment already exists for this date. Cancel existing request first.');
            }
        }

        $details = DB::transaction(function () use ($items, $additional, $approverList, $file, $idacct) {
            $ctr = 1;
            $details = [];

            foreach ($items as $item) {
                $docnumber = 'AA' . $idacct . strtotime(now()) . $ctr;
                $ctr++;

                $timein = date('H:i:s', strtotime($item['timein']));
                $timeout = date('H:i:s', strtotime($item['timeout']));

                $adjustment = HandleAttendanceAdjustmentQuery::createAdjustment([
                    'docnumber' => $docnumber,
                    'idacct' => $idacct,
                    'idshift' => $item['idshift'] ?? 0,
                    'date' => $item['start'] ?? $item['date'] ?? null,
                    'stime' => $timein,
                    'etime' => $timeout,
                    'hrs' => $item['hrs'] ?? 0.00,
                    'remarks' => $additional['remarks'] ?? null,
                    'idpayperiod' => $item['idpayperiod'] ?? 0,
                    'approvers' => $approverList,
                ]);

                if ($adjustment) {
                    $details = HandleAttendanceAdjustmentQuery::getAdjustmentDetails($adjustment->id);
                    if ($file) {
                        StoreApplicationAttachmentAction::execute($adjustment, $file, 'aa');
                    }
                }
            }

            return $details;
        });

        return [
            'message' => 'Attendance adjustment submitted successfully.',
            'details' => $details ?? [],
        ];
    }
}
