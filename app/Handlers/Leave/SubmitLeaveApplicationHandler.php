<?php

namespace App\Handlers\Leave;

use App\Handlers\Handler;
use App\Models\AppLeave;
use App\Queries\Leave\HandleLeavesQuery;
use App\Actions\ApplicationAttachment\StoreApplicationAttachmentAction;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Exception;

class SubmitLeaveApplicationHandler extends Handler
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
            $exists = AppLeave::where('idacct', $idacct)
                ->where('date', $itemDate)
                ->whereIn('status', [0, 1])
                ->exists();

            if ($exists) {
                throw new Exception('Leave application already exists for this date.');
            }
        }

        $details = DB::transaction(function () use ($items, $additional, $approverList, $file, $idacct) {
            $ctr = 1;
            $details = [];

            foreach ($items as $item) {
                $docnumber = 'LV' . $idacct . strtotime(now()) . $ctr;
                $ctr++;

                $leave = AppLeave::create([
                    'docnumber' => $docnumber,
                    'idacct' => $idacct,
                    'idleave' => $item['idleave'] ?? ($additional['idleave'] ?? 1),
                    'idshift' => $item['idshift'] ?? 0,
                    'date' => $item['start'] ?? $item['date'] ?? null,
                    'idtimeleavetype' => $item['period'] ?? 1,
                    'stime' => $item['stime'] ?? null,
                    'etime' => $item['etime'] ?? null,
                    'hrs' => $item['reghrs'] ?? 0,
                    'days' => $item['days'] ?? 1,
                    'remarks' => $additional['remarks'] ?? null,
                    'idpayperiod' => $item['idpayperiod'] ?? 0,
                    'approvers' => json_encode($approverList),
                ]);

                if ($leave) {
                    $details = HandleLeavesQuery::getLeaveDetails($leave->id);
                    if ($file) {
                        StoreApplicationAttachmentAction::execute($leave, $file, 'leave');
                    }
                }
            }

            return $details;
        });

        return [
            'message' => 'Leave application submitted successfully.',
            'details' => $details ?? [],
        ];
    }
}
