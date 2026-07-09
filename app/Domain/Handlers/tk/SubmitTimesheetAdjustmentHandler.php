<?php

namespace App\Domain\Handlers\tk;

use App\Domain\Handlers\Handler;
use App\Models\AppAdjustment;
use App\Models\AppChangeShift;
use App\Models\AppOvertime;
use App\Models\AppOfficialBusinessTrip;
use App\Models\AppLeave;
use App\Models\AccountDetailVW;
use Illuminate\Support\Facades\DB;
use Exception;

class SubmitTimesheetAdjustmentHandler extends Handler
{
    public static function execute($params = [])
    {
        return DB::transaction(function () use ($params) {
            $empid = $params['empid'] ?? null;
            $type = $params['adjustment_type'] ?? null;
            $date = $params['date'] ?? null;
            $details = $params['details'] ?? '';
            $reason = $params['reason'] ?? '';

            if (!$empid) {
                throw new Exception("Employee ID is required.");
            }
            if (!$type) {
                throw new Exception("Adjustment type is required.");
            }
            if (!$date) {
                throw new Exception("Date is required.");
            }

            // Resolve empid to account ID (idacct) and get name/unit details
            $employee = AccountDetailVW::where('empid', $empid)->first();
            if (!$employee) {
                throw new Exception("Employee with ID {$empid} not found.");
            }
            $idacct = $employee->id;

            // Generate document number and unique prefixes
            $prefixMap = [
                'Logsheet' => 'AA',
                'Change Shift' => 'CS',
                'Overtime' => 'OT',
                'Official Business Trip' => 'OB',
                'Leaves' => 'LV',
            ];
            $prefix = $prefixMap[$type] ?? 'ADJ';
            $docnumber = $prefix . $idacct . time();

            // Combined remarks/details for the database record
            $remarks = $details . ($reason ? ' - ' . $reason : '');

            // Create record in the respective table
            switch ($type) {
                case 'Logsheet':
                    $record = AppAdjustment::create([
                        'docnumber' => $docnumber,
                        'idacct' => $idacct,
                        'idshift' => 0,
                        'date' => $date,
                        'stime' => '00:00:00',
                        'etime' => '00:00:00',
                        'hrs' => '0',
                        'remarks' => $remarks,
                        'idpayperiod' => 0,
                        'status' => 0,
                    ]);
                    break;

                case 'Change Shift':
                    $record = AppChangeShift::create([
                        'docnumber' => $docnumber,
                        'idacct' => $idacct,
                        'oldshiftid' => 0,
                        'newshiftid' => 0,
                        'date' => $date,
                        'remarks' => $remarks,
                        'idpayperiod' => 0,
                        'status' => 0,
                    ]);
                    break;

                case 'Overtime':
                    $record = AppOvertime::create([
                        'docnumber' => $docnumber,
                        'idacct' => $idacct,
                        'idshift' => 0,
                        'date' => $date,
                        'date_from' => $date,
                        'date_to' => $date,
                        'stime' => '00:00:00',
                        'etime' => '00:00:00',
                        'planhrs' => '0',
                        'hrs' => '0',
                        'remarks' => $remarks,
                        'idpayperiod' => 0,
                        'status' => 0,
                    ]);
                    break;

                case 'Official Business Trip':
                    $record = AppOfficialBusinessTrip::create([
                        'docnumber' => $docnumber,
                        'idacct' => $idacct,
                        'idshift' => 0,
                        'date' => $date,
                        'stime' => '00:00:00',
                        'etime' => '00:00:00',
                        'obt_type' => 'OB',
                        'hrs' => '0',
                        'remarks' => $remarks,
                        'idpayperiod' => 0,
                        'status' => 0,
                    ]);
                    break;

                case 'Leaves':
                    $record = AppLeave::create([
                        'docnumber' => $docnumber,
                        'idacct' => $idacct,
                        'idleave' => 0,
                        'idshift' => 0,
                        'date' => $date,
                        'idtimeleavetype' => 0,
                        'stime' => '00:00:00',
                        'etime' => '00:00:00',
                        'hrs' => '0',
                        'days' => '0',
                        'remarks' => $remarks,
                        'idpayperiod' => 0,
                        'status' => 0,
                    ]);
                    break;

                default:
                    throw new Exception("Invalid adjustment type: {$type}");
            }

            // Return newly created request formatted matching frontend
            return [
                'id' => "{$prefix}-{$record->id}",
                'empid' => $employee->empid,
                'fullname' => $employee->fullname ?? 'Employee',
                'unit' => $employee->unit ?? 'Operations',
                'adjustment_type' => $type,
                'date' => $date,
                'details' => $remarks,
                'status' => 'Pending',
                'submitted_at' => $record->created_at ? date('Y-m-d H:i:s', strtotime($record->created_at)) : date('Y-m-d H:i:s'),
                'reason' => $reason,
                'approved_by' => null,
                'approved_at' => null,
                'comments' => '',
            ];
        });
    }
}
