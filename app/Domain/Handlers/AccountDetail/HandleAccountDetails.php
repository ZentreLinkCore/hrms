<?php

namespace App\Domain\Handlers\AccountDetail;

use Carbon\Carbon;
use App\Models\Account;
use App\Models\YtdDetail;
use App\Models\AccountJob;
use App\Models\Attachment;
use App\Models\AccountDetailVW;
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
    
    public static function updateEmployeeDetails($req = array()){
        return DB::transaction(function () use ($req) {
            if(isset($req['type']) && ($req['type'] == 'personal' || $req['type'] == 'both')){
                Account::where('id', $req['id'])->update(
                    [
                        'empid'             => isset($req['empid']) ? $req['empid'] : null, 
                        'fname'             => isset($req['fname']) ? $req['fname'] : null, 
                        'lname'             => isset($req['lname']) ? $req['lname'] : null,
                        'mname'             => isset($req['mname']) ? $req['mname'] : null,
                        'suffix'            => isset($req['suffix']) ? $req['suffix'] : null,
                        'nickname'          => isset($req['nickname']) ? $req['nickname'] : null,
                        'salutation'        => isset($req['salutation']) ? $req['salutation'] : null,
                        'gender'            => isset($req['gender']) ? $req['gender'] : null,
                        'bdate'             => isset($req['bdate']) ? $req['bdate'] : null,
                        'birth_place'       => isset($req['birth_place']) ? $req['birth_place'] : null,
                        'civil_status'      => isset($req['civil_status']) ? $req['civil_status'] : null,
                        'dependents'        => isset($req['dependents']) ? $req['dependents'] : null,
                        'spouse'            => isset($req['spouse']) ? $req['spouse'] : null,
                        'nationality'       => isset($req['nationality']) ? $req['nationality'] : null,
                        'religion'          => isset($req['religion']) ? $req['religion'] : null,
                        'bloodtype'         => isset($req['bloodtype']) ? $req['bloodtype'] : null,
                        'height_ft'         => isset($req['height_ft']) ? $req['height_ft'] : null,
                        'height_inch'       => isset($req['height_inch']) ? $req['height_inch'] : null,
                        'weight'            => isset($req['weight']) ? $req['weight'] : null,
                        'addr_street'       => isset($req['addr_street']) ? $req['addr_street'] : null,
                        'addr_area'         => isset($req['addr_area']) ? $req['addr_area'] : null,
                        'addr_city'         => isset($req['addr_city']) ? $req['addr_city'] : null,
                        'addr_prov'         => isset($req['addr_prov']) ? $req['addr_prov'] : null,
                        'addr_code'         => isset($req['addr_code']) ? $req['addr_code'] : null,
                        'addr_flag'         => isset($req['addr_flag']) ? $req['addr_flag'] : null,
                        'per_street'        => isset($req['addr_flag']) ? $req['addr_street'] : $req['per_street'],
                        'per_area'          => isset($req['addr_flag']) ? $req['addr_area'] : $req['per_area'],
                        'per_city'          => isset($req['addr_flag']) ? $req['addr_city'] : $req['per_city'],
                        'per_prov'          => isset($req['addr_flag']) ? $req['addr_prov'] : $req['per_prov'],
                        'per_code'          => isset($req['addr_flag']) ? $req['addr_code'] : $req['per_code'],
                        'email'             => isset($req['email']) ? $req['email'] : null,
                        'cnumber'           => isset($req['contact_number']) ? $req['contact_number'] : null,
                        'emergency_number'  => isset($req['emergency_number']) ? $req['emergency_number'] : null,
                        'emergency_name'    => isset($req['emergency_name']) ? $req['emergency_name'] : null,
                        'status'            => isset($req['status']) ? $req['status'] : null,
                        'role_access'       => isset($req['access_type_id']) ? $req['access_type_id'] : null,
                        'tin'               => isset($req['tin_no']) ? $req['tin_no'] : null,
                        'sss'               => isset($req['sss_no']) ? $req['sss_no'] : null,
                        'philhealth'        => isset($req['philhealth_no']) ? $req['philhealth_no'] : null,
                        'pag_ibig'          => isset($req['hdmf_no']) ? $req['hdmf_no'] : null,
                        'tin_date'          => isset($req['tin_date']) ? $req['tin_date'] : null,
                        'sss_date'          => isset($req['sss_date']) ? $req['sss_date'] : null,
                        'philhealth_date'   => isset($req['philhealth_date']) ? $req['philhealth_date'] : null,
                        'pag_ibig_date'     => isset($req['pag_ibig_date']) ? $req['pag_ibig_date'] : null,
                        'bankid'            => isset($req['bankid']) ? $req['bankid'] : null,
                        'bank_account'      => isset($req['bank_acc_no']) ? $req['bank_acc_no'] : null,
                        'passport'          => isset($req['passport']) ? $req['passport'] : null,
                        'driver_licence'    => isset($req['driver_licence']) ? $req['driver_licence'] : null,
                        'prc_licence'       => isset($req['prc_licence']) ? $req['prc_licence'] : null,
                    ]
                );
                
                if(isset($req['status']) && $req['status'] !== 3){
                    AccountJob::where('idacct', $req['id'])->update(['sdate' => null]);
                }
            }

            if(isset($req['type']) && ($req['type'] == 'assignment' || $req['type'] == 'both')){
                AccountJob::where('idacct', $req['id'])->update(
                    [
                        'unitid'            => isset($req['unit_id']) ? $req['unit_id'] : null,
                        'posid'             => isset($req['pos_id']) ? $req['pos_id'] : null,
                        'empstat'           => isset($req['emptype_id']) ? $req['emptype_id'] : null,
                        'joblvlid'          => isset($req['idlvl']) ? $req['idlvl'] : null,
                        'wshift'            => isset($req['wshift_id']) ? $req['wshift_id'] : null,
                        'laborid'           => isset($req['laborid']) ? $req['laborid'] : null,
                        'wshifttype'        => isset($req['wshifttype_id']) ? $req['wshifttype_id'] : null,
                        'hdate'             => isset($req['hire_date']) ? $req['hire_date'] : null,
                        'rdate'             => isset($req['regular_date']) ? $req['regular_date'] : null,
                        'sdate'             => isset($req['separation_date']) ? $req['separation_date'] : null,
                        'site'              => isset($req['site']) ? $req['site'] : null,
                    ]
                );
            }
            
            if(isset($req['type']) && $req['type'] == 'remuneration'){
                AccountJob::where('idacct', $req['id'])->update(
                    [
                        'paygrpid'                      => isset($req['idpaygrp']) ? $req['idpaygrp'] : null,
                        'sc_stat'                       => isset($req['sc_stat']) ? $req['sc_stat'] : null,
                        'cba'                           => isset($req['cba']) ? $req['cba'] : null,
                        'daysmonth'                     => isset($req['daysmonth']) ? $req['daysmonth'] : null,
                        'payrelease'                    => isset($req['payrelease']) ? $req['payrelease'] : null,
                        'basicpay'                      => isset($req['idbasicpay']) ? $req['idbasicpay'] : null,
                        'absences'                      => isset($req['idabsences']) ? $req['idabsences'] : null,
                        'lates'                         => isset($req['idlates']) ? $req['idlates'] : null,
                        'undertime'                     => isset($req['idundertime']) ? $req['idundertime'] : null,
                        'sss_type'                      => isset($req['sss_type_id']) ? $req['sss_type_id'] : null,
                        'ibig_type'                     => isset($req['ibig_type_id']) ? $req['ibig_type_id'] : null,
                        'internal_revenue'              => isset($req['internal_revenue']) ? $req['internal_revenue'] : null,
                        'philhealth_type'               => isset($req['philhealth_type_id']) ? $req['philhealth_type_id'] : null,
                        'sss_period_type'               => !empty($req['sss_type_arr']) && is_array($req['sss_type_arr']) ? json_encode($req['sss_type_arr']) : null,
                        'ibig_period_type'              => !empty($req['ibig_type_arr']) && is_array($req['ibig_type_arr']) ? json_encode($req['ibig_type_arr']) : null,
                        'philhealth_period_type'        => !empty($req['philhealth_type_arr']) && is_array($req['philhealth_type_arr']) ? json_encode($req['philhealth_type_arr']) : null,
                        'internal_revenue_period_type'  => !empty($req['internal_revenue_type_arr']) && is_array($req['internal_revenue_type_arr']) ? json_encode($req['internal_revenue_type_arr']) : null,
                        'sss_amount'                    => isset($req['sss_amount']) ? $req['sss_amount'] : null,
                        'ibig_amount'                   => isset($req['ibig_amount']) ? $req['ibig_amount'] : null,
                        'philhealth_amount'             => isset($req['philhealth_amount']) ? $req['philhealth_amount'] : null,
                    ]
                );
            }

            if(isset($req['type']) && $req['type'] == 'previous_employer') {
                
                if(isset($req['prev_employer']) && $req['prev_employer'] == 1){
                    $checkBIRAttachment = Attachment::where('idacct', $req['id'])->where('doc_type', 'BIR 2316')->first();

                    if(isset($checkBIRAttachment) && $checkBIRAttachment){
                        AccountJob::where('idacct', $req['id'])->update([ 'prev_employer' => 1 ]);
                        
                        $checkytddetail = YtdDetail::where('idacct', $req['id'])->exists();

                        if($checkytddetail){
                            YtdDetail::where('idacct', $req['id'])->update([
                                'prev_employername'         => isset($req['employer']) ? $req['employer'] : null,
                                'prev_regaddr'              => isset($req['registered_address']) ? $req['registered_address'] : null,
                                'prev_tin'                  => isset($req['tin']) ? $req['tin'] : null,
                                'prev_code'                 => isset($req['zip_code']) ? $req['zip_code'] : null,
                                'prev_gross_amount'         => isset($req['gross']) ? $req['gross'] : 0.00000,
                                'prev_taxincome'            => isset($req['taxable']) ? $req['taxable'] : 0.00000,
                                'prev_nontaxincome'         => isset($req['nontax']) ? $req['nontax'] : 0.00000,
                                'prev_additional_exclusion' => isset($req['additional']) ? $req['additional'] : 0.00000,
                                'prev_13th_month_pay'       => isset($req['month13th']) ? $req['month13th'] : 0.00000,
                                'prev_deminimis'            => isset($req['deminimis']) ? $req['deminimis'] : 0.00000,
                                'prev_wtax'                 => isset($req['taxwithheld']) ? $req['taxwithheld'] : 0.00000,
                            ]);
                        }else{
                            YtdDetail::create([
                                'idacct'                    =>$req['id'],
                                'idpaygrp'                  =>$req['idpaygrp'],
                                'type'                      =>'Local Employee',
                                'prev_employername'         => isset($req['employer']) ? $req['employer'] : null,
                                'prev_regaddr'              => isset($req['registered_address']) ? $req['registered_address'] : null,
                                'prev_tin'                  => isset($req['tin']) ? $req['tin'] : null,
                                'prev_code'                 => isset($req['zip_code']) ? $req['zip_code'] : null,
                                'prev_gross_amount'         => isset($req['gross']) ? $req['gross'] : 0.00000,
                                'prev_taxincome'            => isset($req['taxable']) ? $req['taxable'] : 0.00000,
                                'prev_nontaxincome'         => isset($req['nontax']) ? $req['nontax'] : 0.00000,
                                'prev_additional_exclusion' => isset($req['additional']) ? $req['additional'] : 0.00000,
                                'prev_13th_month_pay'       => isset($req['month13th']) ? $req['month13th'] : 0.00000,
                                'prev_deminimis'            => isset($req['deminimis']) ? $req['deminimis'] : 0.00000,
                                'prev_wtax'                 => isset($req['taxwithheld']) ? $req['taxwithheld'] : 0.00000,
                            ]);
                        }
                    } else{
                        return array(
                            'status' => 400,
                            'error' => 'BIR 2316 document not found',
                            'button' => 'Upload Now',
                            'button_action' => 'upload_bir_2316',
                            'message' => 'Please upload BIR 2316 document in attachments before adding previous employer details.',
                        );
                    }
                }else{
                    AccountJob::where('idacct', $req['id'])->update([ 'prev_employer' => 0 ]);
                    YtdDetail::where('idacct', $req['id'])->delete();
                }
                
                return array(
                    'status' => 200,
                    'message' => 'Employee previous employer details updated successfully.',
                );
            }
            
            if(isset($req['type']) && $req['type'] == 'salhis'){
                $checkCurrentSalary = AccountJob::select('salary', 'hdate')->where('idacct', $req['id'])->first();            
                $effectiveDate = Carbon::parse($req['effective_date']);
                $status = $effectiveDate->lessThan(now()) ? 1 : 2;

                if ($checkCurrentSalary->salary !== $req['amount']) {
                    // Check if salary history exists
                    $checksalhis = SalaryHistory::where('idacct', $req['id'])->exists();

                    // Insert the current salary into history if no previous record exists
                    if (!$checksalhis) {
                        SalaryHistory::create([
                            'idacct' => $req['id'],
                            'amount' => $checkCurrentSalary->salary,
                            'effective_date' => $checkCurrentSalary->hdate,
                            'status' => $status == 2 ? 1 : 0,
                        ]);
                    }
            
                    // Insert new salary into history
                    $lastInsertedId = SalaryHistory::create([
                        'idacct' => $req['id'],
                        'amount' => $req['amount'],
                        'effective_date' => $req['effective_date'],
                        'status' => $status,
                    ])->id;
            
                    // Update previous salary history records to status 0 if the new record is active
                    if ($status == 1) {
                        SalaryHistory::where('idacct', $req['id'])
                            ->where('id', '<>', $lastInsertedId)
                            ->update(['status' => 0]);
                    }
                    
                    return array(
                        'status' => 200,
                        'message' => 'Employee salary details updated successfully.'
                    );
                }
            }
            
            return array(
                'status' => 200,
                'message' => 'Employee details updated successfully.'
            );
        });
    }
}