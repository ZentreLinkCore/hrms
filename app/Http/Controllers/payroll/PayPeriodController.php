<?php

namespace App\Http\Controllers\payroll;

use App\Models\PayPeriod;
use Illuminate\Http\Request;
use App\Imports\GenericImport;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use App\Handlers\HandleGlobal;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Validator;
use PhpOffice\PhpSpreadsheet\Shared\Date;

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
        $search = $request->input('search');
        $year = $request->input('year');
        $entries = $request->input('entries', 10);

        $selectedColumns = ['id', 'uuid', 'period', 'period_start', 'period_end', 'paydate', 'month_end', 'year_end', 'hascontri', 'period_type',
                            'grace_hour', 'daysno', 'headno', 'tk_process_status', 'pay_process_status', 'status'];
        
        $query = DB::table('payroll_period')
                ->select($selectedColumns)
                ->orderBy('period_start', 'asc');

        if (isset($startdate) && $startdate !== '') {
            $query->where('period_start', '=', $startdate);
        }
        if (isset($enddate) && $enddate !== '') {
            $query->where('period_end', '=', $enddate);
        }
        if (isset($paydate) && $paydate !== '') {
            $query->where('paydate', '=', $paydate);
        }
        if (isset($status) && $status !== '') {
            $query->where('status', '=', $status);
        }
        if (isset($year) && $year !== '') {
            $query->where(function($q) use ($year) {
                $q->whereYear('period_start', '=', $year)
                  ->orWhere('year_end', '=', $year);
            });
        }
        if (isset($search) && trim($search) !== '') {
            $searchTerm = trim($search);
            $query->where(function($q) use ($searchTerm) {
                $q->where('period', 'like', "%{$searchTerm}%")
                  ->orWhere('period_start', 'like', "%{$searchTerm}%")
                  ->orWhere('period_end', 'like', "%{$searchTerm}%")
                  ->orWhere('paydate', 'like', "%{$searchTerm}%")
                  ->orWhere('year_end', 'like', "%{$searchTerm}%");
            });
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
            ]);
        }

        $startDate = $request->input('startdate');
        $monthEnd = date('Y-m-t', strtotime($startDate));
        $yearEnd = date('Y', strtotime($startDate));

        $newPayPeriod = PayPeriod::create([
            'uuid' => (string) Str::uuid(),
            'period' => $request->input('period'),
            'period_start' => $startDate,
            'period_end' => $request->input('enddate'),
            'paydate' => $request->input('paydate'),
            'month_end' => $monthEnd,
            'year_end' => $yearEnd,
            'hascontri' => $request->input('hascontri', 2),
            'period_type' => $request->input('period_type', 1),
            'grace_hour' => $this->parseGraceHour($request->input('grace_hour')),
            'daysno' => $request->input('daysno', 0),
            'headno' => $request->input('headno', 0),
            'status' => 0,
        ]);
        
        $payPeriodID = $newPayPeriod->id;

        $newpayperiod = PayPeriod::find($payPeriodID);

        HandleGlobal::insertTransLog('Payroll Access',
            'Added pay period.', '',
            'Cut-off Start: ' . $request->input('startdate') . '| Cut-off End: ' .  $request->input('enddate') . '| Pay Date: ' . $request->input('paydate'),
            $this->createdBy, $this->ipAddress
        );

        return response()->json([
            'success' => true,
            'message' => 'Payroll period added successfully.',
            'payperiod' => $newpayperiod,
        ]);
    }

    public function update(Request $request, PayPeriod $payPeriod) {
        $validator = $this->validatePayPeriod($request, $payPeriod->id);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()
            ]);
        }

        $fieldsToCheck = [
            'period' => [
                'current' => $payPeriod->period,
                'new' => $request->period,
                'action' => 'Update pay period for pay date "'.$request->paydate.'".'
            ],
            'startdate' => [
                'current' => $payPeriod->period_start,
                'new' => $request->startdate,
                'action' => 'Update pay period cut-off start for pay date "'.$request->paydate.'".'
            ],
            'enddate' => [
                'current' => $payPeriod->period_end,
                'new' => $request->enddate,
                'action' => 'Update pay period cut-off end for pay date "'.$request->paydate.'".'
            ],
            'paydate' => [
                'current' => $payPeriod->paydate,
                'new' => $request->paydate,
                'action' => 'Update pay period payout date for the cut-off start of "'.$request->startdate.'" and cut-off end of "'.$request->enddate.'".'
            ],
            'month_end' => [
                'current' => $payPeriod->month_end,
                'new' => $request->month_end,
                'action' => 'Update pay period month end for pay date "'.$request->paydate.'".'
            ],
            'year_end' => [
                'current' => $payPeriod->year_end,
                'new' => $request->year_end,
                'action' => 'Update pay period year end for pay date "'.$request->paydate.'".'
            ],
            'hascontri' => [
                'current' => $payPeriod->hascontri == 1 ? 'No Contribution' : 'Has Contribution',
                'new' => $request->hascontri == 1 ? 'No Contribution' : 'Has Contribution',
                'action' => 'Update pay period contribution status for pay date "'.$request->paydate.'".'
            ],
            'period_type' => [
                'current' => $payPeriod->period_type == 1 ? '1st Half' : '2nd Half',
                'new' => $request->period_type == 1 ? '1st Half' : '2nd Half',
                'action' => 'Update pay period period type for pay date "'.$request->paydate.'".'
            ],
            'grace_hour' => [
                'current' => $payPeriod->grace_hour,
                'new' => $request->grace_hour,
                'action' => 'Update pay period grace period for pay date "'.$request->paydate.'".'
            ],
            'daysno' => [
                'current' => $payPeriod->daysno,
                'new' => $request->daysno,
                'action' => 'Update pay period no. of days for pay date "'.$request->paydate.'".'
            ],
            'headno' => [
                'current' => $payPeriod->headno,
                'new' => $request->headno,
                'action' => 'Update pay period headcounts for pay date "'.$request->paydate.'".'
            ]
        ];

        foreach ($fieldsToCheck as $field => $details) {
            if ($request->has($field) && (string) $details['new'] !== (string) $details['current']) {
                HandleGlobal::insertTransLog(
                    'Payroll Access',
                    $details['action'],
                    $details['current'],
                    $details['new'],
                    $this->createdBy,
                    $this->ipAddress
                );
            }
        }

        $startDate = $request->input('startdate', $payPeriod->period_start);
        $monthEnd = date('Y-m-t', strtotime($startDate));
        $yearEnd = date('Y', strtotime($startDate));

        $updated = $payPeriod->update([
            'period' => $request->input('period', $payPeriod->period),
            'period_start' => $startDate,
            'period_end' => $request->input('enddate', $payPeriod->period_end),
            'paydate' => $request->input('paydate', $payPeriod->paydate),
            'month_end' => $monthEnd,
            'year_end' => $yearEnd,
            'hascontri' => $request->input('hascontri', $payPeriod->hascontri),
            'period_type' => $request->input('period_type', $payPeriod->period_type),
            'grace_hour' => $this->parseGraceHour($request->input('grace_hour')),
            'daysno' => $request->input('daysno', $payPeriod->daysno),
            'headno' => $request->input('headno', $payPeriod->headno),
        ]);

        return response()->json([
            'success' => $updated ? true : false,
            'message' => $updated
                ? 'Payroll period updated successfully.'
                : 'Failed to update payroll period. Please try again.'
        ]);
    }

    public function destroy(PayPeriod $payPeriod) {
        $deleted = $payPeriod->delete();

        if (!$deleted) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete payroll period. Please try again.'
            ]);
        }

        HandleGlobal::insertTransLog('Payroll Access',
            'The Payroll Period with Pay Date of "' . $payPeriod->paydate . '" Deleted.',
            '', '', $this->createdBy, $this->ipAddress
        );

        return response()->json([
            'success' => true,
            'message' => 'Payroll period deleted successfully.'
        ]);
    }

    public function uploadPayPeriod(Request $request) {
        $existingPeriodStart = PayPeriod::pluck('period_start')->toArray();
        $existingPeriodEnd = PayPeriod::pluck('period_end')->toArray();
        $existingPayDate = PayPeriod::pluck('paydate')->toArray();

        $import = new GenericImport(function ($rows, $importInstance) use ($existingPeriodStart, $existingPeriodEnd, $existingPayDate) {
            $incoming = [];

            foreach ($rows as $index => $row) {
                $rowNumber = $index + 2;
                $periodStart = $this->parseDate($row, 'period_start');
                $periodEnd = $this->parseDate($row, 'period_end');
                $payDate = $this->parseDate($row, 'paydate');

                if (empty($period) && empty($periodStart) && empty($periodEnd) && empty($payDate)) continue;

                foreach ($incoming as $existingRow) {
                    if ($existingRow['period_start'] === $periodStart || $existingRow['period_end'] === $periodEnd || $existingRow['paydate'] === $payDate) {
                        $importInstance->addDuplicate($rowNumber, $row->toArray(), "Duplicate in uploaded file");
                        continue 2;
                    }
                }

                if (in_array($periodStart, $existingPeriodStart)) {
                    $importInstance->addDuplicate($rowNumber, $row->toArray(), "Duplicate cut-off start found");
                    continue;
                }
                if (in_array($periodEnd, $existingPeriodEnd)) {
                    $importInstance->addDuplicate($rowNumber, $row->toArray(), "Duplicate cut-off end found");
                    continue;
                }
                if (in_array($payDate, $existingPayDate)) {
                    $importInstance->addDuplicate($rowNumber, $row->toArray(), "Duplicate pay date found");
                    continue;
                }

                $incoming[] = ['period_start' => $periodStart, 'period_end' => $periodEnd, 'paydate' => $payDate];

                $importInstance->addValidRow([
                    'period' => data_get($row, 'period', null),
                    'period_start' => $periodStart,
                    'period_end' => $periodEnd,
                    'paydate' => $payDate,
                    'month_end' => $this->parseDate($row, 'month_end'),
                    'year_end' => data_get($row, 'year_end', null),
                    'hascontri' => data_get($row, 'contribution', null),
                    'period_type' => data_get($row, 'period_type', null),
                    'daysno' => data_get($row, 'no_of_days', null),
                    'headno' => data_get($row, 'no_of_days', null),
                    'grace_hour' => $this->parseDateTime($row, 'grace_period'),
                ]);
            }
        });

        Excel::import($import, $request->file('file'));

        if ($import->hasDuplicates()) {
            return response()->json([
                'success' => false,
                'duplicates' => $import->getDuplicateEntries(),
            ]);
        }

        PayPeriod::insert($import->getValidRows());

        foreach ($import->getValidRows() as $pPeriod) {
            HandleGlobal::insertTransLog(
                'Payroll Access',
                'The Payroll Period with Paydate of "' . $pPeriod['paydate'] . '" was imported using file uploader.',
                '',
                'Period Start: "' . $pPeriod['period_start'] . '" | Period End: "' . $pPeriod['period_end'] . '"',
                $this->createdBy,
                $this->ipAddress
            );
        }

        return response()->json([
            'success' => true,
            'message' => 'Payroll periods successfully imported.']
        );
    }

    private function parseDate($row, $key, $format = 'Y-m-d') {
        $value = data_get($row, $key, null);
        return is_numeric($value) ? Date::excelToDateTimeObject($value)->format($format) : trim($value);
    }

    private function parseDateTime($row, $key, $format = 'Y-m-d H:i:s') {
        $value = data_get($row, $key, null);
    
        if (is_null($value) || trim($value) === '') {
            return null;
        }
    
        if (is_numeric($value)) {
            return Date::excelToDateTimeObject($value)->format($format);
        }
    
        $timestamp = strtotime(trim($value));
        return $timestamp ? date($format, $timestamp) : null;
    }

    private function parseGraceHour($graceHourInput) {
        if ($graceHourInput === null || $graceHourInput === '' || $graceHourInput == 0) {
            return null;
        }
        if (is_numeric($graceHourInput) && floatval($graceHourInput) > 0) {
            $hours = floatval($graceHourInput);
            return date('Y-m-d H:i:s', strtotime("+{$hours} hours", strtotime('2000-01-01 00:00:00')));
        }
        if (is_string($graceHourInput) && strtotime($graceHourInput) !== false) {
            return date('Y-m-d H:i:s', strtotime($graceHourInput));
        }
        return null;
    }
}
