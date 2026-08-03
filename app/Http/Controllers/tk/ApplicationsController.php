<?php

namespace App\Http\Controllers\tk;

use App\Http\Controllers\Controller;
use App\Queries\Timesheet\GetCancelledApplicationsQuery;
use App\Queries\Timesheet\GetApplicationStatisticsQuery;
use App\Queries\Timesheet\GetApplicationDetailQuery;
use App\Queries\Payroll\GetLeaveUsageReportQuery;
use App\Queries\Payroll\GetLogsheetReportQuery;
use App\Queries\Payroll\GetOvertimeReportQuery;
use App\Queries\Payroll\GetOfficialBusinessTripReportQuery;
use App\Queries\Payroll\GetChangeShiftReportQuery;
use App\Models\PayPeriod;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Exception;

class ApplicationsController extends Controller
{
    private const TYPE_MAP = [
        'leaves'                 => GetLeaveUsageReportQuery::class,
        'logsheet'               => GetLogsheetReportQuery::class,
        'overtime'               => GetOvertimeReportQuery::class,
        'obt'                    => GetOfficialBusinessTripReportQuery::class,
        'official_business_trip' => GetOfficialBusinessTripReportQuery::class,
        'change-shift'           => GetChangeShiftReportQuery::class,
        'change_shift'           => GetChangeShiftReportQuery::class,
        'cancelled'              => GetCancelledApplicationsQuery::class,
        'cancelled_applications' => GetCancelledApplicationsQuery::class,
    ];

    /**
     * Get paginated application records for specified report type
     */
    public function index(Request $request, string $type)
    {
        try {
            if (!isset(self::TYPE_MAP[$type])) {
                return response()->json(['message' => 'Unknown application type'], 404);
            }

            $queryClass = self::TYPE_MAP[$type];
            $params = $request->all();

            $result = $queryClass::execute($params);

            // Normalize payload structure if coming from payroll query wrappers
            if (isset($result['records']['data'])) {
                return response()->json([
                    'data'      => $result['records']['data'],
                    'total'     => $result['records']['total'],
                    'page'      => $result['records']['current_page'],
                    'per_page'  => $result['records']['total'] > 0 ? (int)ceil($result['records']['total'] / $result['records']['last_page']) : 10,
                ]);
            }

            return response()->json($result);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    /**
     * Get statistics/metric counts for specified report type
     */
    public function statistics(Request $request, string $type)
    {
        try {
            if (!isset(self::TYPE_MAP[$type])) {
                return response()->json(['message' => 'Unknown application type'], 404);
            }

            $metrics = GetApplicationStatisticsQuery::execute($type, $request->all());
            return response()->json($metrics);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    /**
     * Get single application details & resolved approver chain
     */
    public function show(Request $request, string $type, int $id)
    {
        try {
            if (!isset(self::TYPE_MAP[$type])) {
                return response()->json(['message' => 'Unknown application type'], 404);
            }

            $detail = GetApplicationDetailQuery::execute($type, $id);
            if (!$detail) {
                return response()->json(['message' => 'Application record not found'], 404);
            }

            return response()->json($detail);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    /**
     * Get departments dropdown options for application filters
     */
    public function departments(Request $request)
    {
        try {
            $depts = DB::table('vw_accounts_details')
                ->whereNotNull('unit')
                ->where('unit', '!=', '')
                ->distinct()
                ->orderBy('unit')
                ->pluck('unit')
                ->map(function ($unit) {
                    return ['value' => $unit, 'label' => $unit];
                })
                ->toArray();

            array_unshift($depts, ['value' => 'all', 'label' => 'All Departments']);

            return response()->json($depts);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    /**
     * Get pay periods dropdown options for application filters
     */
    public function payPeriods(Request $request)
    {
        try {
            $periods = PayPeriod::orderBy('period_start', 'desc')
                ->take(12)
                ->get()
                ->map(function ($pp) {
                    $pStart = date('M j, Y', strtotime($pp->period_start));
                    $pEnd   = date('M j, Y', strtotime($pp->period_end));
                    return [
                        'value' => (string)$pp->id,
                        'label' => "{$pStart} - {$pEnd} (PP {$pp->period})",
                    ];
                })
                ->toArray();

            array_unshift($periods, ['value' => 'all', 'label' => 'All Pay Periods']);

            return response()->json($periods);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }
}
