<?php

namespace App\Handlers\ChangeShift;

use App\Handlers\Handler;
use App\Models\AppChangeShift;
use App\Queries\ChangeShift\HandleChangeShiftQuery;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Exception;

class SubmitChangeShiftApplicationHandler extends Handler
{
    public static function execute($params = [])
    {
        $items = $params['items'] ?? [];
        $additional = $params['additional'] ?? [];
        $approverList = $params['approverList'] ?? [];

        foreach ($items as $item) {
            $exists = AppChangeShift::where('idacct', Auth::id())
                ->where('date', $item['start'] ?? null)
                ->whereIn('status', [0, 1])
                ->exists();

            if ($exists) {
                throw new Exception('Change shift request already exists for this date.');
            }
        }

        $details = DB::transaction(function () use ($items, $additional, $approverList) {
            $ctr = 1;
            $details = [];

            foreach ($items as $item) {
                $docnumber = 'CS' . Auth::id() . strtotime(now()) . $ctr;
                $ctr++;

                $saveShift = AppChangeShift::create([
                    'docnumber' => $docnumber,
                    'idacct' => Auth::id(),
                    'oldshiftid' => $item['oldshift'] ?? 0,
                    'newshiftid' => $item['newshift'] ?? 0,
                    'date' => $item['start'] ?? null,
                    'remarks' => $additional['remarks'] ?? null,
                    'idpayperiod' => $item['idpayperiod'] ?? 0,
                    'approvers' => json_encode($approverList),
                ]);

                if ($saveShift) {
                    $details = HandleChangeShiftQuery::getShiftDetails($saveShift->id);
                }
            }

            return $details;
        });

        return [
            'message' => 'Change shift request submitted successfully.',
            'details' => $details ?? [],
        ];
    }
}
