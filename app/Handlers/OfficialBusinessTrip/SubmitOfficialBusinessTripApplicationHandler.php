<?php

namespace App\Handlers\OfficialBusinessTrip;

use App\Handlers\Handler;
use App\Models\AppOfficialBusinessTrip;
use App\Queries\OfficialBusinessTrip\HandleOfficialBusinessTripQuery;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Exception;

class SubmitOfficialBusinessTripApplicationHandler extends Handler
{
    public static function execute($params = [])
    {
        $items = $params['items'] ?? [];
        $additional = $params['additional'] ?? [];
        $approverList = $params['approverList'] ?? [];

        foreach ($items as $item) {
            $exists = AppOfficialBusinessTrip::where('idacct', Auth::id())
                ->where('date', $item['start'] ?? null)
                ->whereIn('status', [0, 1])
                ->exists();

            if ($exists) {
                throw new Exception('Official business trip request already exists for this date.');
            }
        }

        $details = DB::transaction(function () use ($items, $additional, $approverList) {
            $ctr = 1;
            $details = [];

            foreach ($items as $item) {
                $docnumber = 'OBT' . Auth::id() . strtotime(now()) . $ctr;
                $ctr++;

                $saveOfficialBusinessTrip = AppOfficialBusinessTrip::create([
                    'docnumber' => $docnumber,
                    'idacct' => Auth::id(),
                    'idshift' => $item['idshift'] ?? 0,
                    'date' => $item['start'] ?? null,
                    'stime' => $item['stime'] ?? null,
                    'etime' => $item['ftime'] ?? null,
                    'obt_type' => $additional['obt_type'] ?? null,
                    'hrs' => $item['reghrs'] ?? 0,
                    'remarks' => $additional['remarks'] ?? null,
                    'idpayperiod' => $item['idpayperiod'] ?? 0,
                    'approvers' => json_encode($approverList),
                ]);

                if ($saveOfficialBusinessTrip) {
                    $details = HandleOfficialBusinessTripQuery::getOBTDetails($saveOfficialBusinessTrip->id);
                }
            }

            return $details;
        });

        return [
            'message' => 'Official business trip submitted successfully.',
            'details' => $details ?? [],
        ];
    }
}
