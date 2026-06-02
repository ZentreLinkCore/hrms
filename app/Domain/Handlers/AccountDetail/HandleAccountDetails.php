<?php

namespace App\Domain\Handlers\AccountDetail;

use Carbon\Carbon;
use App\Models\Account;
use App\Models\YtdDetail;
use App\Models\AccountJob;
use App\Models\Attachment;
use App\Domain\Handlers\Handler;
use Illuminate\Support\Facades\DB;
use App\Domain\Handlers\HandleGlobal;
use App\Domain\Queries\AccountDetail\HandleAccountDetailsQuery;
use App\Models\SalaryHistory;

class HandleAccountDetails extends Handler
{
    public static function accountDetails($req = array()){
        $getAccountDetails = HandleAccountDetailsQuery::handleQueryAccountDetails($req);
        
        $filter['employees'] = HandleGlobal::getFilterEmployees();
        $filter['positions'] = HandleGlobal::getFilterPosition();
        $filter['units'] = HandleGlobal::getFilterUnits();
        
        foreach ($getAccountDetails as $employee) {
            if ($employee->status === 1) {
                $employee->status_str = 'active';
            } elseif ($employee->status === 2) {
                $employee->status_str = 'inactive';
            } else {
                $employee->status_str = 'resign';
            }
        }
        
        $account_details = array(
            'list' => $getAccountDetails->total(),
            'employees' => $getAccountDetails,
            'filter' => $filter
        );

        return $account_details;
    }
    
    public static function updateEmployeeDetails($req = array())
    {
    
        $handlers = [
            'both'                  => 'handleBothUpdate',
            'status_update'         => 'handleStatusUpdate',
            'account_type_update'   => 'handleAccountTypeUpdate',
            'configuration'         => 'handleConfigurationUpdate',
            'previous_employer'     => 'handlePreviousEmployerUpdate',
            'salary_update'         => 'handleSalaryHistoryUpdate',
        ];

        $type    = $req['type'] ?? null;
        $handler = $handlers[$type] ?? null;

        if (!$handler) {
            return ['status' => 400, 'message' => 'Invalid update type.'];
        }

        return DB::transaction(fn() => static::$handler($req));
    }

    // ─── Type Handlers ────────────────────────────────────────────────────────

    private static function handleBothUpdate(array $req): array
    {
        $sameAddress = !empty($req['addr_flag']);

        Account::where('id', $req['id'])->update([
            'empid'             => $req['empid']            ?? null,
            'fname'             => $req['fname']            ?? null,
            'lname'             => $req['lname']            ?? null,
            'mname'             => $req['mname']            ?? null,
            'suffix'            => $req['suffix']           ?? null,
            'nickname'          => $req['nickname']         ?? null,
            'salutation'        => $req['salutation']       ?? null,
            'gender'            => $req['gender']           ?? null,
            'bdate'             => $req['bdate']            ?? null,
            'birth_place'       => $req['birth_place']      ?? null,
            'civil_status'      => $req['civil_status']     ?? null,
            'dependents'        => $req['dependents']       ?? null,
            'spouse'            => $req['spouse']           ?? null,
            'nationality'       => $req['nationality']      ?? null,
            'religion'          => $req['religion']         ?? null,
            'bloodtype'         => $req['bloodtype']        ?? null,
            'height_ft'         => $req['height_ft']        ?? null,
            'height_inch'       => $req['height_inch']      ?? null,
            'weight'            => $req['weight']           ?? null,
            'addr_street'       => $req['addr_street']      ?? null,
            'addr_area'         => $req['addr_area']        ?? null,
            'addr_city'         => $req['addr_city']        ?? null,
            'addr_prov'         => $req['addr_prov']        ?? null,
            'addr_code'         => $req['addr_code']        ?? null,
            'addr_flag'         => $req['addr_flag']        ?? null,
            'per_street'        => $sameAddress ? ($req['addr_street'] ?? null) : ($req['per_street'] ?? null),
            'per_area'          => $sameAddress ? ($req['addr_area']   ?? null) : ($req['per_area']   ?? null),
            'per_city'          => $sameAddress ? ($req['addr_city']   ?? null) : ($req['per_city']   ?? null),
            'per_prov'          => $sameAddress ? ($req['addr_prov']   ?? null) : ($req['per_prov']   ?? null),
            'per_code'          => $sameAddress ? ($req['addr_code']   ?? null) : ($req['per_code']   ?? null),
            'email'             => $req['email']            ?? null,
            'cnumber'           => $req['contact_number']   ?? null,
            'emergency_number'  => $req['emergency_number'] ?? null,
            'emergency_name'    => $req['emergency_name']   ?? null,
            'status'            => $req['status']           ?? null,
            'role_access'       => $req['access_type_id']   ?? null,
            'tin'               => $req['tin_no']           ?? null,
            'sss'               => $req['sss_no']           ?? null,
            'philhealth'        => $req['philhealth_no']    ?? null,
            'pag_ibig'          => $req['hdmf_no']          ?? null,
            'tin_date'          => $req['tin_date']         ?? null,
            'sss_date'          => $req['sss_date']         ?? null,
            'philhealth_date'   => $req['philhealth_date']  ?? null,
            'pag_ibig_date'     => $req['pag_ibig_date']    ?? null,
            'bankid'            => $req['bankid']           ?? null,
            'bank_account'      => $req['bank_acc_no']      ?? null,
            'passport'          => $req['passport']         ?? null,
            'driver_licence'    => $req['driver_licence']   ?? null,
            'prc_licence'       => $req['prc_licence']      ?? null,
        ]);

        AccountJob::where('idacct', $req['id'])->update([
            'unitid'    => $req['unit_id']       ?? null,
            'posid'     => $req['pos_id']        ?? null,
            'empstat'   => $req['emptype_id']    ?? null,
            'joblvlid'  => $req['idlvl']         ?? null,
            'wshift'    => $req['wshift_id']     ?? null,
            'laborid'   => $req['laborid']       ?? null,
            'wshifttype'=> $req['wshifttype_id'] ?? null,
            'hdate'     => $req['hire_date']     ?? null,
            'rdate'     => $req['regular_date']  ?? null,
            'sdate'     => ($req['status'] ?? null) === 3 ? ($req['separation_date'] ?? null) : null,
            'site'      => $req['site']          ?? null,
        ]);

        return ['status' => 200, 'message' => 'Employee details updated successfully.'];
    }
    
    private static function handleStatusUpdate(array $req): array
    {
        Account::where('id', $req['id'])->update([
            'status' => $req['status'] ?? null,
        ]);

        AccountJob::where('idacct', $req['id'])->update([
            'sdate' => ($req['status'] ?? null) === 3 ? ($req['separation_date'] ?? null) : null,
        ]);

        return ['status' => 200, 'message' => 'Employee status updated successfully.'];
    }
    
    private static function handleAccountTypeUpdate(array $req): array
    {
        Account::where('id', $req['id'])->update([
            'role_access' => $req['access_type_id'] ?? null,
        ]);

        return ['status' => 200, 'message' => 'Employee account type updated successfully.'];
    }

    private static function handleConfigurationUpdate(array $req): array
    {
        // $encodeIfArray = fn($key) => !empty($req[$key]) && is_array($req[$key]) ? json_encode($req[$key]) : null;

        AccountJob::where('idacct', $req['id'])->update([
            'paygrpid'                      => $req['idpaygrp']           ?? null,
            'sc_stat'                       => $req['sc_stat']            ?? null,
            'cba'                           => $req['cba']                ?? null,
            'daysmonth'                     => $req['daysmonth']          ?? null,
            'payrelease'                    => $req['payrelease']         ?? null,
            // 'basicpay'                      => $req['idbasicpay']         ?? null,
            'absences'                      => $req['idabsences']         ?? null,
            'lates'                         => $req['idlates']            ?? null,
            'undertime'                     => $req['idundertime']        ?? null,
            // 'sss_type'                      => $req['sss_type_id']        ?? null,
            // 'ibig_type'                     => $req['ibig_type_id']       ?? null,
            // 'internal_revenue'              => $req['internal_revenue']   ?? null,
            // 'philhealth_type'               => $req['philhealth_type_id'] ?? null,
            // 'sss_period_type'               => $encodeIfArray('sss_type_arr'),
            // 'ibig_period_type'              => $encodeIfArray('ibig_type_arr'),
            // 'philhealth_period_type'        => $encodeIfArray('philhealth_type_arr'),
            // 'internal_revenue_period_type'  => $encodeIfArray('internal_revenue_type_arr'),
            // 'sss_amount'                    => $req['sss_amount']         ?? null,
            // 'ibig_amount'                   => $req['ibig_amount']        ?? null,
            // 'philhealth_amount'             => $req['philhealth_amount']  ?? null,
        ]);

        return ['status' => 200, 'message' => 'Payroll configuration updated successfully.'];
    }

    private static function handlePreviousEmployerUpdate(array $req): array
    {
        if (!empty($req['prev_employer'])) {
            $hasBIR = Attachment::where('idacct', $req['id'])->where('doc_type', 'BIR 2316')->exists();

            if (!$hasBIR) {
                return [
                    'status'        => 400,
                    'error'         => 'BIR 2316 document not found',
                    'button'        => 'Upload Now',
                    'button_action' => 'upload_bir_2316',
                    'message'       => 'Please upload BIR 2316 document in attachments before adding previous employer details.',
                ];
            }

            $ytdData = [
                'prev_employername'         => $req['employer']           ?? null,
                'prev_regaddr'              => $req['registered_address'] ?? null,
                'prev_tin'                  => $req['tin']                ?? null,
                'prev_code'                 => $req['zip_code']           ?? null,
                'prev_gross_amount'         => $req['gross']              ?? 0.00000,
                'prev_taxincome'            => $req['taxable']            ?? 0.00000,
                'prev_nontaxincome'         => $req['nontax']             ?? 0.00000,
                'prev_additional_exclusion' => $req['additional']         ?? 0.00000,
                'prev_13th_month_pay'       => $req['month13th']          ?? 0.00000,
                'prev_deminimis'            => $req['deminimis']          ?? 0.00000,
                'prev_wtax'                 => $req['taxwithheld']        ?? 0.00000,
            ];

            AccountJob::where('idacct', $req['id'])->update(['prev_employer' => 1]);

            YtdDetail::where('idacct', $req['id'])->exists()
                ? YtdDetail::where('idacct', $req['id'])->update($ytdData)
                : YtdDetail::create(array_merge($ytdData, [
                    'idacct'   => $req['id'],
                    'idpaygrp' => $req['idpaygrp'] ?? null,
                    'type'     => 'Local Employee',
                ]));
        } else {
            AccountJob::where('idacct', $req['id'])->update(['prev_employer' => 0]);
            YtdDetail::where('idacct', $req['id'])->delete();
        }

        return ['status' => 200, 'message' => 'Employee previous employer details updated successfully.'];
    }

    private static function handleSalaryHistoryUpdate(array $req): array
    {
        $idacct = $req['id'] ?? null;
        $currentSalary = AccountJob::select('salary', 'hdate')->where('idacct', $idacct)->first();    
    
        if (empty($req['amount']) || empty($req['effective_date'])) {
            return ['message' => 'Amount and effective date are required.', 'status' => 422];
        }
        
        if (!$currentSalary) {
            return ['message' => 'Employee job details not found.', 'status' => 404];
        }

        // Determine status based on effective date:
        // 1 = Current (today or past), 2 = Pending (future)
        $effectiveDate = Carbon::parse($req['effective_date']);
        $isImmediate = $effectiveDate->lte(now()->startOfDay());
        $newStatus = $isImmediate ? 1 : 2;

        DB::transaction(function () use ($idacct, $req, $currentSalary, $newStatus, $isImmediate) {
            $salaryHistoryExists = SalaryHistory::where('idacct', $idacct)->lockForUpdate()->exists();    
        
            if ($isImmediate) {
                // Mark the previous current record as old
                SalaryHistory::where('idacct', $idacct)
                    ->where('status', 1)
                    ->update(['status' => 0]);
            }
            
            if (!$salaryHistoryExists) {
                SalaryHistory::create([
                    'idacct'                => $idacct,
                    'amount'                => $currentSalary->salary,
                    'effective_date'        => $currentSalary->hdate,
                    'adjustment_type_id'    => $req['adjustment_type_id'] ?? null,
                    'status'                => $isImmediate ? 0 : 1,
                ]);
            }

            // Insert new salary history record
            SalaryHistory::create([
                'idacct'                => $idacct,
                'amount'                => $req['amount'],
                'effective_date'        => $req['effective_date'],
                'adjustment_type_id'    => $req['adjustment_type_id'] ?? null,
                'status'                => $newStatus,
            ]);

            // Only update account_jobs immediately if effective date is now/past
            // Future (Pending) records are activated by the cron on their effective date
            if ($isImmediate) {
                AccountJob::where('idacct', $idacct)->update(['salary' => $req['amount']]);
            }
        });

        $statusLabel = $isImmediate ? 'Current' : 'Pending';

        return [
            'message' => "Salary history saved as {$statusLabel}.",
            'status'  => 200
        ];
    }
}