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

        foreach ($items as $item) {
            $exists = AppLeave::where('idacct', Auth::id())
                ->where('date', $item['start'] ?? null)
                ->whereIn('status', [0, 1])
                ->exists();

            if ($exists) {
                throw new Exception('Leave application already exists for this date.');
            }
        }

        $details = DB::transaction(function () use ($items, $additional, $approverList, $file) {
            $ctr = 1;
            $details = [];

            foreach ($items as $item) {
                $docnumber = 'LV' . Auth::id() . strtotime(now()) . $ctr;
                $ctr++;

                $leave = AppLeave::create([
                    'docnumber' => $docnumber,
                    'idacct' => Auth::id(),
                    'idleave' => $item['idleave'] ?? 0,
                    'idshift' => $item['idshift'] ?? 0,
                    'date' => $item['start'] ?? null,
                    'idtimeleavetype' => $item['period'] ?? 0,
                    'stime' => $item['stime'] ?? null,
                    'etime' => $item['etime'] ?? null,
                    'hrs' => $item['reghrs'] ?? 0,
                    'days' => $item['days'] ?? 0,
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
