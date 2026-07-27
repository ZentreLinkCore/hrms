<?php

namespace App\Queries\Payroll;

use App\Queries\Query;
use App\Models\AccountDetailVW;
use App\Models\TimesheetSummary;

class GetServiceChargeEligibleQuery extends Query
{
    /**
     * Eligible employees for a service-charge distribution (scPreview).
     *
     * Eligibility: vw_accounts_details.sc_stat = 1 (service-charge active) AND
     * status = 1 (active employee). Never hardcode the eligible set.
     *
     * Each row matches the EligibleShare (minus weight/share, which the frontend
     * computes reactively):
     *   { idacct, empid, fullname, unit, position, hours }
     *
     *   - hours : worked hours for the period from timesheet_summary (hours method weight)
     *
     * Params:
     *   - idpayperiod : int  — pay period whose worked hours are used for the hours method
     *   - search      : string (optional)
     *
     * @param array $params
     * @return array
     */
    public static function execute($params = [])
    {
        $idpayperiod = $params['idpayperiod'] ?? null;
        $search      = $params['search']      ?? null;

        $query = AccountDetailVW::query()
            ->where('sc_stat', 1)   // service-charge active
            ->where('status', 1)    // active employee
            ->select(['id', 'empid', 'fullname', 'unit', 'position'])
            ->orderBy('fullname');

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('empid', 'like', "%{$search}%")
                  ->orWhere('fullname', 'like', "%{$search}%");
            });
        }

        $employees = $query->get();

        // Worked hours per employee for the selected period (hours-method weight).
        $hoursByAcct = collect();
        if (!empty($idpayperiod)) {
            $hoursByAcct = TimesheetSummary::where('idpayperiod', $idpayperiod)
                ->whereIn('idacct', $employees->pluck('id'))
                ->get(['idacct', 'worked_hrs', 'reg_hrs'])
                ->keyBy('idacct');
        }

        return $employees->map(function ($emp) use ($hoursByAcct) {
            $summary = $hoursByAcct->get($emp->id);
            $hours   = $summary ? (float)($summary->worked_hrs ?: $summary->reg_hrs) : 0.0;

            return [
                'idacct'   => (int)$emp->id,
                'empid'    => $emp->empid,
                'fullname' => $emp->fullname ?? trim("{$emp->empid}"),
                'unit'     => $emp->unit     ?? 'General',
                'position' => $emp->position ?? 'Staff',
                'hours'    => round($hours, 2),
            ];
        })->values()->all();
    }
}
