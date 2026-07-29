<?php

namespace App\Http\Controllers\payroll;

use App\Models\AnnualPeriod;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Handlers\HandleGlobal;
use Illuminate\Support\Facades\Validator;

class PayAnnualPeriodController extends Controller
{
    protected $createdBy;
    protected $ipAddress;

    public function __construct(Request $request) {
        $this->createdBy = Auth::check() ? Auth::id() : null;
        $this->ipAddress = $request->ip();
    }

    public function index(Request $request) {
        $search = $request->input('search');
        $year = $request->input('year');
        $status = $request->input('status');
        $entries = $request->input('entries', 10);

        $query = DB::table('payroll_annual_period')
                ->select([
                    'id', 'uuid', 'year', 'period_start', 'period_end',
                    'paydate_13th', 'pay_process_status_13th', 'pay_process_idacct_13th', 'pay_process_date_13th',
                    'paydate_yearend', 'pay_process_status_yearend', 'pay_process_idacct_yearend', 'pay_process_date_yearend',
                    'status', 'created_at', 'updated_at'
                ])
                ->orderBy('year', 'desc');

        if (isset($status) && $status !== '') {
            $query->where('status', '=', $status);
        }
        if (isset($year) && $year !== '') {
            $query->where('year', '=', $year);
        }
        if (isset($search) && trim($search) !== '') {
            $searchTerm = trim($search);
            $query->where(function($q) use ($searchTerm) {
                $q->where('year', 'like', "%{$searchTerm}%")
                  ->orWhere('period_start', 'like', "%{$searchTerm}%")
                  ->orWhere('period_end', 'like', "%{$searchTerm}%")
                  ->orWhere('paydate_13th', 'like', "%{$searchTerm}%")
                  ->orWhere('paydate_yearend', 'like', "%{$searchTerm}%");
            });
        }

        $period = $query->paginate($entries);

        return response()->json([
            'list' => $period->total(),
            'payrollannualperiod' => $period,
            'annualperiod' => $period
        ]);
    }

    protected function validateAnnualPeriod(Request $request, $id = null) {
        $rules = [
            'year' => 'required|integer|unique:payroll_annual_period,year,' . $id,
            'startdate' => 'required|date',
            'enddate' => 'required|date|after_or_equal:startdate',
            'paydate_13th' => 'nullable|date',
            'paydate_yearend' => 'nullable|date',
        ];

        return Validator::make($request->all(), $rules);
    }

    public function store(Request $request) {
        $validator = $this->validateAnnualPeriod($request);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()
            ]);
        }

        $annualPeriod = AnnualPeriod::create([
            'year' => $request->input('year'),
            'period_start' => $request->input('startdate'),
            'period_end' => $request->input('enddate'),
            'paydate_13th' => $request->input('paydate_13th'),
            'paydate_yearend' => $request->input('paydate_yearend'),
            'status' => $request->input('status', 1),
        ]);

        HandleGlobal::insertTransLog('Payroll Access',
            'Added annual payroll period.', '',
            'Year: ' . $request->input('year') . '| Start: ' . $request->input('startdate') . '| End: ' . $request->input('enddate'),
            $this->createdBy, $this->ipAddress
        );

        return response()->json([
            'success' => true,
            'message' => 'Annual payroll period created successfully.',
            'annualperiod' => $annualPeriod,
        ]);
    }

    public function update(Request $request, AnnualPeriod $payAnnualPeriod) {
        $validator = $this->validateAnnualPeriod($request, $payAnnualPeriod->id);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()
            ]);
        }

        $updated = $payAnnualPeriod->update([
            'year' => $request->input('year', $payAnnualPeriod->year),
            'period_start' => $request->input('startdate', $payAnnualPeriod->period_start),
            'period_end' => $request->input('enddate', $payAnnualPeriod->period_end),
            'paydate_13th' => $request->input('paydate_13th', $payAnnualPeriod->paydate_13th),
            'paydate_yearend' => $request->input('paydate_yearend', $payAnnualPeriod->paydate_yearend),
            'status' => $request->input('status', $payAnnualPeriod->status),
        ]);

        HandleGlobal::insertTransLog('Payroll Access',
            'Updated annual payroll period.',
            'Year: ' . $payAnnualPeriod->year,
            'Year: ' . $request->input('year'),
            $this->createdBy, $this->ipAddress
        );

        return response()->json([
            'success' => $updated ? true : false,
            'message' => $updated
                ? 'Annual payroll period updated successfully.'
                : 'Failed to update annual payroll period.'
        ]);
    }

    public function destroy(AnnualPeriod $payAnnualPeriod) {
        $deleted = $payAnnualPeriod->delete();

        if (!$deleted) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete annual payroll period.'
            ]);
        }

        HandleGlobal::insertTransLog('Payroll Access',
            'Deleted annual payroll period.',
            'Year: ' . $payAnnualPeriod->year, '',
            $this->createdBy, $this->ipAddress
        );

        return response()->json([
            'success' => true,
            'message' => 'Annual payroll period deleted successfully.'
        ]);
    }
}
