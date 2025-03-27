<?php

namespace App\Http\Controllers\payroll;

use App\Http\Controllers\Controller;
use App\Http\Controllers\global\GlobalController;
use App\Imports\PayPeriodImport;
use App\Models\PayPeriod;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Maatwebsite\Excel\Facades\Excel;

class PayPeriodController extends Controller
{
    protected $createdBy;
    protected $ipAddress;

    public function __construct(Request $request) {
        $this->createdBy = Auth::check() ? Auth::id() : null;
        $this->ipAddress = $request->ip();
    }

    public function index(Request $request) {
        $startdate = $request->input(key: 'startdate');
        $enddate = $request->input(key: 'enddate');
        $paydate = $request->input(key: 'paydate');
        $status = $request->input(key: 'status');
        $entries = $request->input('entries', 10);

        $selectedColumns = ['id', 'period', 'period_start', 'period_end', 'paydate', 'month_end', 'year_end', 'hascontri', 'period_type',
                            'grace_hour', 'daysno', 'headno', 'status'];
        
        $query = DB::table('payroll_period')
                ->select($selectedColumns)
                ->orderBy('id');

        if (isset($startdate)) {
            $query->where('period_start', '=', $startdate);
        }
        if (isset($enddate)) {
            $query->where('period_end', '=', $enddate);
        }
        if (isset($paydate)) {
            $query->where('paydate', '=', $paydate);
        }
        if (isset($status)) {
            $query->where('status', '=', $status);
        }
        
        $period = $query->paginate($entries);

        foreach ($period as $payperiod) {
            $payperiod->statname = $payperiod->status == 1 ? 'Processed' : 'Open';
            $payperiod->contribution = $payperiod->hascontri == 1 ? 'No Contribution' : 'Has Contribution';
            $payperiod->periodtype = $payperiod->period_type == 1 ? '1st Half' : '2nd Half';
        }

        return response()->json([
            'list' => $period->total(),
            'payrollperiod' => $period,
            'column' => count($selectedColumns)
        ]);
    }

    private function validatePayPeriod(Request $request, $id = null){
        $rules = [
            'startdate' => 'required|date|unique:payroll_period,period_start' . ($id ? ",$id" : ''),
            'enddate' => 'required|date|unique:payroll_period,period_end' . ($id ? ",$id" : ''),
            'paydate' => 'required|date|unique:payroll_period,paydate' . ($id ? ",$id" : ''),
        ];

        return Validator::make($request->all(), $rules);
    }

    public function store(Request $request) {
        $validator = $this->validatePayPeriod($request);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()
            ], 422);
        }

        $newPayPeriod = PayPeriod::create([
            'period' => $request->input('period'),
            'period_start' => $request->input('startdate'),
            'period_end' => $request->input('enddate'),
            'paydate' => $request->input('paydate'),
            'month_end' => $request->input('monthend'),
            'year_end' => $request->input('yearend'),
            'hascontri' => $request->input('hascontri'),
            'period_type' => $request->input('period_type'),
            'grace_hour' => $request->input('grace_hour'),
            'daysno' => $request->input('daysno'),
            'headno' => $request->input('headno'),
            'status' => 0,
        ]);
        
        $payPeriodID = $newPayPeriod->id;

        $newpayperiod = PayPeriod::find($payPeriodID);

        GlobalController::insertTransLog('Payroll Access',
            'Added pay period.', '',
            'Cut-off Start: ' . $request->input('startdate') . '| Cut-off End: ' .  $request->input('enddate') . '| Pay Date: ' . $request->input('paydate'),
            $this->createdBy, $this->ipAddress
        );

        return response()->json([
            'success' => true,
            'message' => 'Payroll period added successfully.',
            'payperiod' => $newpayperiod,
        ], 201);
    }

    public function update(Request $request) {
        $validator = $this->validatePayPeriod($request, $request->id);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()
            ], 422);
        }

        $currentData = DB::table('payroll_period')->where('id', $request->id)->first();

        $fieldsToCheck = [
            'period' => [
                'current' => $currentData->period,
                'new' => $request->period,
                'action' => 'Update pay period for pay date "'.$request->paydate.'".'
            ],
            'startdate' => [
                'current' => $currentData->period_start,
                'new' => $request->startdate,
                'action' => 'Update pay period cut-off start for pay date "'.$request->paydate.'".'
            ],
            'enddate' => [
                'current' => $currentData->period_end,
                'new' => $request->period_end,
                'action' => 'Update pay period cut-off end for pay date "'.$request->paydate.'".'
            ],
            'paydate' => [
                'current' => $currentData->paydate,
                'new' => $request->paydate,
                'action' => 'Update pay period payout date for the cut-off start of "'.$request->startdate.'" and cut-off end of "'.$request->enddate.'".'
            ],
            'month_end' => [
                'current' => $currentData->month_end,
                'new' => $request->month_end,
                'action' => 'Update pay period month end for pay date "'.$request->paydate.'".'
            ],
            'year_end' => [
                'current' => $currentData->year_end,
                'new' => $request->year_end,
                'action' => 'Update pay period year end for pay date "'.$request->paydate.'".'
            ],
            'hascontri' => [
                'current' => $currentData->hascontri == 1 ? 'No Contribution' : 'Has Contribution',
                'new' => $request->hascontri == 1 ? 'No Contribution' : 'Has Contribution',
                'action' => 'Update pay period contribution status for pay date "'.$request->paydate.'".'
            ],
            'period_type' => [
                'current' => $currentData->period_type == 1 ? '1st Half' : '2nd Half',
                'new' => $request->period_type == 1 ? '1st Half' : '2nd Half',
                'action' => 'Update pay period period type for pay date "'.$request->paydate.'".'
            ],
            'grace_hour' => [
                'current' => $currentData->grace_hour,
                'new' => $request->grace_hour,
                'action' => 'Update pay period grace period for pay date "'.$request->paydate.'".'
            ],
            'daysno' => [
                'current' => $currentData->daysno,
                'new' => $request->daysno,
                'action' => 'Update pay period no. of days for pay date "'.$request->paydate.'".'
            ],
            'headno' => [
                'current' => $currentData->headno,
                'new' => $request->headno,
                'action' => 'Update pay period headcounts for pay date "'.$request->paydate.'".'
            ]
        ];

        foreach ($fieldsToCheck as $field => $details) {
            if ($request->has($field) && (string) $details['new'] !== (string) $details['current']) {
                GlobalController::insertTransLog(
                    'Payroll Access',
                    $details['action'],
                    $details['current'],
                    $details['new'],
                    $this->createdBy,
                    $this->ipAddress
                );
            }
        }

        $updated = DB::table('payroll_period')
            ->where('id', $request->id)
            ->update([
                'period' => $request->period,
                'period_start' => $request->startdate,
                'period_end' => $request->enddate,
                'paydate' => $request->paydate,
                'month_end' => $request->month_end,
                'year_end' => $request->year_end,
                'hascontri' => $request->hascontri,
                'period_type' => $request->period_type,
                'grace_hour' => $request->grace_hour,
                'daysno' => $request->daysno,
                'headno' => $request->headno
            ]);

        if ($updated) {
            return response()->json([
                'success' => true,
                'message' => 'Payroll period updated successfully.'
            ]);
        } else {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update payroll period. Please try again.'
            ]);
        }
    }

    public function delete(Request $request) {
        $deleted = DB::table('payroll_period')->where('id', $request->id)->delete();

        GlobalController::insertTransLog('Payroll Access',
            'The Payroll Period with Pay Date of "' . $request->paydate . '" Deleted.',
            '', '', $this->createdBy, $this->ipAddress
        );

        if ($deleted) {
            return response()->json([
                'success' => true,
                'message' => 'Payroll period deleted successfully.',
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Payroll period not found or could not be deleted.',
        ]);
    }

    public function uploadPayPeriod(Request $request) {
        $file = $request->file('file');
        $import = new PayPeriodImport();
    
        try {
            Excel::import($import, $file);

            if ($import->hasDuplicates()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Some entries already exist. No data was inserted.',
                    'duplicates' => $import->getDuplicateEntries(),
                ]);
            }

            $validRows = $import->getValidRows();

            if (!empty($validRows)) {
                PayPeriod::insert($validRows);

                foreach ($validRows as $row) {
                    GlobalController::insertTransLog(
                        'Payroll Access',
                        'The Payroll Period with Pay Date of "' . $row['paydate'] . '" with cut-off period from "' . $row['period_start'] . '" to "' . $row['period_end'] . '" was added using file uploader.',
                        '', 'Pay Date: "'. $row['paydate'] .'", Cutoff Start: "'.$row['period_start'].'", Cutoff End: "'.$row['period_end'].'", Month End: "'.$row['month_end'].'"',
                        $this->createdBy, $this->ipAddress
                    );
                }
            }
    
            return response()->json([
                'success' => true,
                'message' => 'Payroll period uploaded successfully.',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error uploading file. ' . $e->getMessage(),
            ]);
        }
    }
}
