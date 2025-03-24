<?php

namespace App\Http\Controllers\payroll;

use App\Http\Controllers\Controller;
use App\Http\Controllers\global\GlobalController;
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
        // $group = $request->input(key: 'group');
        // $period = $request->input(key: 'period');
        // $status = $request->input(key: 'status');
        $entries = $request->input('entries', 10);

        $selectedColumns = ['id', 'period', 'period_start', 'period_end', 'paydate', 'month_end', 'year_end', 'hascontri', 'period_type',
                            'grace_hour', 'daysno', 'status'];
        
        $query = DB::table('payroll_period')
                ->select($selectedColumns)
                ->orderBy('id');
        
        // if (isset($status)) {
        //     // gamit para filtering
        //     $query->where('flags', '=', $status);
        // }else{
        //     // default
        //     $query->where('flags', '=', 1);
        // }

        // if (isset($group)) {
        //     $query->where('id', '=', $group);
        // }
        // if (isset($period)) {
        //     $query->where('period', 'like', "%$period%");
        // }
        
        $period = $query->paginate($entries);

        // $filter['pay_grp'] = GlobalController::getFilterPayGroup();

        foreach ($period as $payperiod) {
            $payperiod->statname = $payperiod->status == 1 ? 'Processed' : 'Open';
            $payperiod->contribution = $payperiod->hascontri == 1 ? 'No Contribution' : 'Has Contribution';
            $payperiod->periodtype = $payperiod->period_type == 1 ? '1st Half' : '2nd Half';
        }

        return response()->json([
            'list' => $period->total(),
            'payrollperiod' => $period,
            // 'filter' => $filter,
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
            ]);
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
            'status' => 1,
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
}
