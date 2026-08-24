<?php

namespace App\Handlers\Overtime;

use App\Handlers\Handler;
use App\Models\AppOvertime;
use App\Queries\Overtime\HandleOvertimeQuery;
use App\Actions\Overtime\CalculateOvertimePlanHoursAction;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Exception;

class SubmitOvertimeApplicationHandler extends Handler
{
    public static function execute($params = [])
    {
        $items = $params['items'] ?? [];
        $additional = $params['additional'] ?? [];
        $approverList = $params['approverList'] ?? [];
        $idacct = $params['idacct'] ?? Auth::id();

        if (empty($approverList)) {
            throw new Exception('Cannot submit application: No approval matrix configured for this employee. Please contact HR.');
        }

        $exists = AppOvertime::where('idacct', $idacct)
            ->where('date_from', $items['dfrom'] ?? null)
            ->whereIn('status', [0, 1])
            ->exists();

        if ($exists) {
            throw new Exception('Overtime request already exists for this date.');
        }

        $planhrs = CalculateOvertimePlanHoursAction::execute($items);

        $details = DB::transaction(function () use ($items, $additional, $approverList, $planhrs, $idacct) {
            $docnumber = 'OT' . $idacct . strtotime(now());

            $saveOvertime = AppOvertime::create([
                'docnumber' => $docnumber,
                'idacct' => $idacct,
                'idshift' => $items['idshift'] ?? 0,
                'date' => $items['dfrom'] ?? null,
                'date_from' => $items['dfrom'] ?? null,
                'date_to' => $items['dto'] ?? null,
                'stime' => $items['stime'] ?? null,
                'etime' => $items['etime'] ?? null,
                'planhrs' => $planhrs,
                'hrs' => $items['reghrs'] ?? 0.00,
                'remarks' => $additional['remarks'] ?? null,
                'idpayperiod' => $items['idpayperiod'] ?? 0,
                'approvers' => json_encode($approverList),
            ]);

            return $saveOvertime ? HandleOvertimeQuery::getOvertimeDetails($saveOvertime->id) : [];
        });

        return [
            'message' => 'Overtime request submitted successfully.',
            'details' => $details ?? [],
        ];
    }
}
