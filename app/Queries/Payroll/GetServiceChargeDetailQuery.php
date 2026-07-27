<?php

namespace App\Queries\Payroll;

use App\Queries\Query;
use App\Models\AccountDetailVW;
use App\Models\PayrollServiceCharge;
use App\Models\PayrollServiceChargeShare;
use App\Models\TimesheetSummary;

class GetServiceChargeDetailQuery extends Query
{
    /** Standard hours per working day (project rule: hourly rate = daily rate ÷ 8). */
    private const DAY_HOURS = 8;

    /**
     * Per-employee breakdown for a distributed service-charge pool (scShow).
     *
     * EXACT (from payroll_service_charge_share, written at distribution time):
     *   - net_hours          = share.hours  (the weight actually used)
     *   - net_sc_per_employee = share.share_amount  (reconciled so Σ == pool)
     *
     * DERIVED for display from the period's timesheet_summary (informational —
     * does not affect the posted SC amounts):
     *   - default_hours  = reg_hrs
     *   - overtime_hours = ot_hrs            (add)
     *   - absences_hours = absents × 8       (less)
     *   - *_days columns  = respective hours ÷ 8
     *
     * @param int $id  payroll_service_charge.id
     * @return array
     */
    public static function execute($params = [])
    {
        $id = is_array($params) ? ($params['id'] ?? null) : $params;

        $pool = PayrollServiceCharge::with(['payPeriod', 'transactionType'])->findOrFail($id);

        $shares  = PayrollServiceChargeShare::where('idsvcharge', $pool->id)->get();

        if ($shares->count() > 0) {
            $idaccts = $shares->pluck('idacct');
            $accounts = AccountDetailVW::whereIn('id', $idaccts)
                ->get(['id', 'empid', 'fullname', 'unit', 'position'])
                ->keyBy('id');

            $summaries = TimesheetSummary::where('idpayperiod', $pool->idpayperiod)
                ->whereIn('idacct', $idaccts)
                ->get(['idacct', 'reg_hrs', 'ot_hrs', 'absents', 'worked_hrs'])
                ->keyBy('idacct');

            $poolAmount  = (float) $pool->pool_amount;
            $totalWeight = (float) $pool->total_weight > 0
                ? (float) $pool->total_weight
                : (float) $shares->sum('weight');
            if ($totalWeight <= 0) {
                $totalWeight = (float) $shares->sum('hours');
            }

            $employees = $shares->values()->map(function ($share, $i) use ($accounts, $summaries, $poolAmount, $totalWeight) {
                $acct    = $accounts->get($share->idacct);
                $summary = $summaries->get($share->idacct);

                $defaultHours  = $summary ? (float) $summary->reg_hrs : 0.0;
                $overtimeHours = $summary ? (float) $summary->ot_hrs  : 0.0;
                $absencesDays  = $summary ? (float) $summary->absents : 0.0;
                $absencesHours = round($absencesDays * self::DAY_HOURS, 2);

                $shareAmount = (float) $share->share_amount;
                if ($poolAmount > 0 && $shareAmount > 0) {
                    $sharePct = round(($shareAmount / $poolAmount) * 100, 2);
                } elseif ($totalWeight > 0) {
                    $shareWeight = (float) $share->weight > 0 ? (float) $share->weight : (float) $share->hours;
                    $sharePct    = round(($shareWeight / $totalWeight) * 100, 2);
                } else {
                    $sharePct = 0.0;
                }

                return [
                    'no'                 => $i + 1,
                    'idacct'             => (int) $share->idacct,
                    'empid'              => $acct ? $acct->empid : null,
                    'employee_name'      => $acct ? $acct->fullname : 'Unknown',
                    'unit'               => $acct ? ($acct->unit ?? 'General') : 'General',
                    'position'           => $acct ? ($acct->position ?? 'Staff') : 'Staff',
                    'default_hours'      => round($defaultHours, 2),
                    'no_of_days'         => round($defaultHours / self::DAY_HOURS, 2),
                    'overtime_days'      => round($overtimeHours / self::DAY_HOURS, 2),
                    'overtime_hours'     => round($overtimeHours, 2),
                    'add_hours'          => round($overtimeHours, 2),
                    'absences_days'      => round($absencesDays, 2),
                    'absences_hours'     => $absencesHours,
                    'less_hours'         => $absencesHours,
                    'net_hours'          => (float) $share->hours,
                    'share_pct'          => $sharePct,
                    'net_sc_per_employee'=> (float) $share->share_amount,
                ];
            })->all();
        } else {
            // Dynamic fallback for Draft pools (where payroll_service_charge_share rows do not exist yet)
            $eligible = AccountDetailVW::where('sc_stat', 1)
                ->where('status', 1)
                ->get(['id', 'empid', 'fullname', 'unit', 'position']);

            $summaries = TimesheetSummary::where('idpayperiod', $pool->idpayperiod)
                ->whereIn('idacct', $eligible->pluck('id'))
                ->get(['idacct', 'reg_hrs', 'ot_hrs', 'absents', 'worked_hrs'])
                ->keyBy('idacct');

            $poolAmount = (float) $pool->pool_amount;
            $method     = $pool->method ?? 'hours';

            $totalWeight = 0.0;
            $tempList = [];
            foreach ($eligible as $emp) {
                $summary = $summaries->get($emp->id);
                $hrs     = $summary ? (float)($summary->worked_hrs ?: $summary->reg_hrs) : 0.0;
                $weight  = ($method === 'hours') ? $hrs : 1.0;
                $totalWeight += $weight;

                $tempList[] = [
                    'emp' => $emp,
                    'summary' => $summary,
                    'weight' => $weight,
                    'hours' => $hrs,
                ];
            }

            $scRate = ($method === 'hours' && $totalWeight > 0) ? ($poolAmount / $totalWeight) : 0;

            $employees = [];
            foreach ($tempList as $i => $item) {
                $emp     = $item['emp'];
                $summary = $item['summary'];
                $hrs     = $item['hours'];
                $weight  = $item['weight'];

                $defaultHours  = $summary ? (float) $summary->reg_hrs : 0.0;
                $overtimeHours = $summary ? (float) $summary->ot_hrs  : 0.0;
                $absencesDays  = $summary ? (float) $summary->absents : 0.0;
                $absencesHours = round($absencesDays * self::DAY_HOURS, 2);

                if ($method === 'hours') {
                    $estShare = round($hrs * $scRate, 2);
                } else {
                    $estShare = count($tempList) > 0 ? round($poolAmount / count($tempList), 2) : 0;
                }

                $sharePct = $poolAmount > 0 ? round(($estShare / $poolAmount) * 100, 2) : 0;

                $employees[] = [
                    'no'                 => $i + 1,
                    'idacct'             => (int) $emp->id,
                    'empid'              => $emp->empid,
                    'employee_name'      => $emp->fullname,
                    'unit'               => $emp->unit ?? 'General',
                    'position'           => $emp->position ?? 'Staff',
                    'default_hours'      => round($defaultHours, 2),
                    'no_of_days'         => round($defaultHours / self::DAY_HOURS, 2),
                    'overtime_days'      => round($overtimeHours / self::DAY_HOURS, 2),
                    'overtime_hours'     => round($overtimeHours, 2),
                    'add_hours'          => round($overtimeHours, 2),
                    'absences_days'      => round($absencesDays, 2),
                    'absences_hours'     => $absencesHours,
                    'less_hours'         => $absencesHours,
                    'net_hours'          => round($hrs, 2),
                    'share_pct'          => $sharePct,
                    'net_sc_per_employee'=> $estShare,
                ];
            }
        }

        $periodStart = optional($pool->payPeriod)->period_start;
        $periodEnd   = optional($pool->payPeriod)->period_end;

        return [
            'pool' => [
                'id'              => $pool->id,
                'idpayperiod'     => $pool->idpayperiod,
                'cut_off_start'   => $periodStart,
                'cut_off_end'     => $periodEnd,
                'method'          => $pool->method,
                'transtype_name'  => optional($pool->transactionType)->desc,
                'amount'          => (float) $pool->pool_amount,
                'total_man_hours' => (float) $pool->total_workhours,
                'sc_hourly_rate'  => (float) $pool->sc_hourly_rate,
                'total_employees' => (int) $pool->headcount,
                'total_net_sc'    => round(array_sum(array_column($employees, 'net_sc_per_employee')), 2),
                'status'          => (int) $pool->status,
            ],
            'employees' => $employees,
        ];
    }
}
