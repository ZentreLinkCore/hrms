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

        $dfrom = $items['dfrom'] ?? $items['date'] ?? $items['start'] ?? null;
        $dto = $items['dto'] ?? $items['date'] ?? $items['end'] ?? $dfrom;
        $items['dfrom'] = $dfrom;
        $items['dto'] = $dto;

        $exists = AppOvertime::where('idacct', $idacct)
            ->where('date_from', $dfrom)
            ->whereIn('status', [0, 1])
            ->exists();

        if ($exists) {
            throw new Exception('Overtime request already exists for this date.');
        }

        $planhrs = CalculateOvertimePlanHoursAction::execute($items);

        $details = DB::transaction(function () use ($items, $additional, $approverList, $planhrs, $idacct, $dfrom, $dto) {
            $docnumber = 'OT' . $idacct . strtotime(now());

            $saveOvertime = AppOvertime::create([
                'docnumber' => $docnumber,
                'idacct' => $idacct,
                'idshift' => $items['idshift'] ?? 0,
                'date' => $dfrom,
                'date_from' => $dfrom,
                'date_to' => $dto,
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
