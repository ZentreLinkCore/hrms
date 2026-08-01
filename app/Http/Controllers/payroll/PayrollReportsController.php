<?php

namespace App\Http\Controllers\payroll;

use App\Http\Controllers\Controller;
use App\Queries\Payroll\GetPayrollSummaryQuery;
use App\Queries\Payroll\GetPayrollRegisterQuery;
use App\Queries\Payroll\GetPayslipRosterQuery;
use App\Queries\Payroll\GetEmployeePayslipQuery;
use App\Queries\Payroll\GetThirteenthMonthProRateQuery;
use App\Queries\Payroll\GetBir2316RosterQuery;
use App\Queries\Payroll\GetBir2316CertificateQuery;
use App\Handlers\Payroll\ReleasePayslipsHandler;
use App\Handlers\Payroll\GenerateBir2316PdfHandler;
use App\Queries\Payroll\GetYtdReportQuery;
use App\Queries\Payroll\GetAlphalistSchedule1Query;
use App\Queries\Payroll\GetAlphalistSchedule2Query;
use App\Queries\Payroll\GetMonthlyContributionReportQuery;
use App\Handlers\Payroll\ExportMonthlyContributionReportHandler;
use App\Queries\Payroll\GetLoanRemittanceQuery;
use App\Handlers\Payroll\ExportLoanRemittanceHandler;
use App\Queries\Payroll\GetBirMonthlyItwQuery;
use App\Handlers\Payroll\ExportBirMonthlyItwHandler;
use App\Queries\Payroll\GetLeaveUsageReportQuery;
use App\Queries\Payroll\GetOvertimeReportQuery;
use App\Queries\Payroll\GetNightDifferentialReportQuery;
use App\Queries\Payroll\GetAbsenceReportQuery;
use App\Queries\Payroll\GetTardinessReportQuery;
use App\Queries\Payroll\GetUndertimeReportQuery;
use App\Queries\Payroll\GetDeductionDetailsQuery;
use App\Queries\Payroll\GetLoanDetailsQuery;
use App\Queries\Payroll\GetTransactionDetailsQuery;
use App\Queries\Payroll\GetOvertimeDetailsQuery;
use App\Queries\Payroll\GetThirteenthMonthDetailsQuery;
use App\Queries\Payroll\GetControlTotalSchedulePeriodsQuery;
use App\Queries\Payroll\GetControlTotalScheduleQuery;
use App\Queries\Payroll\GetControlTotalScheduleEmployeesQuery;
use Illuminate\Http\Request;
use Exception;

class PayrollReportsController extends Controller
{
    /**
     * Transaction Detail Prooflist (Earnings, Deductions, Allowances, Adjustments)
     *
     * GET /api/payroll/payroll-reports/transaction-details
     * Params: idperiod, year, search, transaction_class, department, page, per_page
     */
    public function transactionDetails(Request $request)
    {
        try {
            $data = GetTransactionDetailsQuery::execute($request->all());
            return response()->json($data);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    /**
     * Overtime Details Prooflist (Itemized per-employee overtime breakdown)
     *
     * GET /api/payroll/payroll-reports/overtime-details
     * Params: idperiod, year, search, ot_type, department, per_page, page
     */
    public function overtimeDetails(Request $request)
    {
        try {
            $data = GetOvertimeDetailsQuery::execute($request->all());
            return response()->json($data);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    public function loanDetails(Request $request)
    {
        try {
            $data = GetLoanDetailsQuery::execute($request->all());
            return response()->json($data);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    public function deductionDetails(Request $request)
    {
        try {
            $data = GetDeductionDetailsQuery::execute($request->all());
            return response()->json($data);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    public function payrollSummary(Request $request)
    {
        try {
            $data = GetPayrollSummaryQuery::execute($request->all());
            return response()->json($data);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    public function payrollRegister(Request $request)
    {
        try {
            $data = GetPayrollRegisterQuery::execute($request->all());
            return response()->json($data);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    public function payslipRoster(Request $request)
    {
        try {
            $data = GetPayslipRosterQuery::execute($request->all());
            return response()->json($data);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    public function payslip(Request $request)
    {
        try {
            $data = GetEmployeePayslipQuery::execute($request->all());
            return response()->json($data);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    public function releasePayslips(Request $request)
    {
        try {
            $params = $request->all();
            $params['officer_id'] = auth()->id();
            $data = ReleasePayslipsHandler::execute($params);
            return response()->json($data);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    public function thirteenthMonthProRate(Request $request)
    {
        try {
            $data = GetThirteenthMonthProRateQuery::execute($request->all());
            return response()->json($data);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    /**
     * 13th Month Details Prooflist
     *
     * GET /api/payroll/payroll-reports/13th-month-details
     * Params: year, search, department, status, page, per_page
     */
    public function thirteenthMonthDetails(Request $request)
    {
        try {
            $data = GetThirteenthMonthDetailsQuery::execute($request->all());
            return response()->json($data);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    public function bir2316Roster(Request $request)
    {
        try {
            $data = GetBir2316RosterQuery::execute($request->all());
            return response()->json($data);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    public function bir2316Certificate(Request $request)
    {
        try {
            $data = GetBir2316CertificateQuery::execute($request->all());
            return response()->json($data);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    public function bir2316Pdf(Request $request)
    {
        try {
            $pdfContent = GenerateBir2316PdfHandler::execute($request->all());
            return response($pdfContent, 200)
                ->header('Content-Type', 'application/pdf')
                ->header('Content-Disposition', 'inline; filename="bir_2316.pdf"');
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    public function ytdReport(Request $request)
    {
        try {
            $data = GetYtdReportQuery::execute($request->all());
            return response()->json($data);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    public function alphalistSchedule1(Request $request)
    {
        try {
            $data = GetAlphalistSchedule1Query::execute($request->all());
            return response()->json($data);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    public function alphalistSchedule2(Request $request)
    {
        try {
            $data = GetAlphalistSchedule2Query::execute($request->all());
            return response()->json($data);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    /**
     * Monthly Contribution Report (SSS, PhilHealth, Pag-IBIG)
     *
     * GET /api/payroll/payroll-reports/monthly-contribution
     * Params: agency, year, month, period_id, department, search, page, per_page, include_draft
     */
    public function monthlyContributionReport(Request $request)
    {
        try {
            $data = GetMonthlyContributionReportQuery::execute($request->all());
            return response()->json($data);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    /**
     * Export Monthly Contribution Report (SSS R-3, PhilHealth EPRS, Pag-IBIG MCRF, or All-agencies CSV)
     *
     * GET /api/payroll/payroll-reports/monthly-contribution/export
     * Params: agency, format, year, month, period_id
     */
    public function exportMonthlyContributionReport(Request $request)
    {
        try {
            return ExportMonthlyContributionReportHandler::execute($request->all());
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    /**
     * Loan Remittance Report (Government, Company, Cooperative loan deductions)
     *
     * GET /api/payroll/payroll-reports/loan-remittance
     * Params: category, loantype_id, period_id, year, month, department, search, per_page, page, include_draft
     */
    public function loanRemittance(Request $request)
    {
        try {
            $data = GetLoanRemittanceQuery::execute($request->all());
            return response()->json($data);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    /**
     * Export Loan Remittance Report (CSV / SSS ML2 / Pag-IBIG STLRF)
     *
     * GET /api/payroll/payroll-reports/loan-remittance/export
     * Params: category, format (csv|sss_txt|pagibig_stlrf), year, month, period_id, loantype_id
     */
    public function exportLoanRemittance(Request $request)
    {
        try {
            return ExportLoanRemittanceHandler::execute($request->all());
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    /**
     * BIR Monthly ITW (Income Tax Withheld) Summary Report
     *
     * GET /api/payroll/payroll-reports/bir-monthly-itw
     * Params: year, month, company_id, paygroup_id, department_id, search, per_page, page, include_draft
     */
    public function birMonthlyItw(Request $request)
    {
        try {
            $data = GetBirMonthlyItwQuery::execute($request->all());
            return response()->json($data);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    /**
     * Export BIR Monthly ITW Summary Report (XLSX, CSV, PDF)
     *
     * GET /api/payroll/payroll-reports/bir-monthly-itw/export
     * Params: format (excel|csv|pdf), year, month, company_id, paygroup_id, department_id
     */
    public function exportBirMonthlyItw(Request $request)
    {
        try {
            return ExportBirMonthlyItwHandler::execute($request->all());
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    /**
     * Leave Usage Report
     *
     * GET /api/payroll/payroll-reports/timekeeping/leave-usage
     * Params: search, department, leave_type, status, pay_period, date_from, date_to, page, per_page
     */
    public function leaveUsageReport(Request $request)
    {
        try {
            $data = GetLeaveUsageReportQuery::execute($request->all());
            return response()->json($data);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    /**
     * Overtime Report
     *
     * GET /api/payroll/payroll-reports/timekeeping/overtime
     * Params: search, department, status, pay_period, page, emp_page, per_page
     */
    public function overtimeReport(Request $request)
    {
        try {
            $data = GetOvertimeReportQuery::execute($request->all());
            return response()->json($data);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    /**
     * Night Differential Report
     *
     * GET /api/payroll/payroll-reports/timekeeping/night-differential
     * Params: search, department, status, nd_type, pay_period, date_from, date_to, page, emp_page, per_page
     */
    public function nightDifferentialReport(Request $request)
    {
        try {
            $data = GetNightDifferentialReportQuery::execute($request->all());
            return response()->json($data);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    /**
     * Absence Report
     *
     * GET /api/payroll/payroll-reports/timekeeping/absences
     * Params: search, department, absence_type, status, pay_period, date_from, date_to, page, emp_page, per_page
     */
    public function absenceReport(Request $request)
    {
        try {
            $data = GetAbsenceReportQuery::execute($request->all());
            return response()->json($data);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    /**
     * Tardiness Report
     *
     * GET /api/payroll/payroll-reports/timekeeping/tardiness
     * Params: search, department, status, pay_period, date_from, date_to, page, emp_page, per_page
     */
    public function tardinessReport(Request $request)
    {
        try {
            $data = GetTardinessReportQuery::execute($request->all());
            return response()->json($data);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    /**
     * Undertime Report
     *
     * GET /api/payroll/payroll-reports/timekeeping/undertime
     * Params: search, department, status, pay_period, date_from, date_to, page, emp_page, per_page
     */
    public function undertimeReport(Request $request)
    {
        try {
            $data = GetUndertimeReportQuery::execute($request->all());
            return response()->json($data);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    /**
     * Change Shift Report
     *
     * GET /api/payroll/payroll-reports/timekeeping/change-shift
     * Params: search, department, status, payroll_status, pay_period, date_from, date_to, page, emp_page, per_page
     */
    public function changeShiftReport(Request $request)
    {
        try {
            $data = \App\Queries\Payroll\GetChangeShiftReportQuery::execute($request->all());
            return response()->json($data);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    /**
     * Logsheet (Attendance Adjustment) Report
     *
     * GET /api/payroll/payroll-reports/timekeeping/logsheet
     * Params: search, department, status, payroll_status, pay_period, date_from, date_to, page, emp_page, per_page
     */
    public function logsheetReport(Request $request)
    {
        try {
            $data = \App\Queries\Payroll\GetLogsheetReportQuery::execute($request->all());
            return response()->json($data);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    /**
     * Overtime Application Adjustment Report
     *
     * GET /api/payroll/payroll-reports/timekeeping/overtime-adjustment
     * Params: search, department, status, payroll_status, pay_period, date_from, date_to, page, emp_page, per_page
     */
    public function overtimeAdjustmentReport(Request $request)
    {
        try {
            $data = \App\Queries\Payroll\GetOvertimeAdjustmentReportQuery::execute($request->all());
            return response()->json($data);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    /**
     * Official Business Trip Adjustment Report
     *
     * GET /api/payroll/payroll-reports/timekeeping/official-business-trip
     * Params: search, department, status, payroll_status, pay_period, date_from, date_to, page, emp_page, per_page
     */
    public function officialBusinessTripReport(Request $request)
    {
        try {
            $data = \App\Queries\Payroll\GetOfficialBusinessTripReportQuery::execute($request->all());
            return response()->json($data);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    /**
     * Leave Application Adjustment Report
     *
     * GET /api/payroll/payroll-reports/timekeeping/leave-adjustment
     * Params: search, department, leave_type, status, payroll_status, pay_period, date_from, date_to, page, emp_page, per_page
     */
    public function leaveAdjustmentReport(Request $request)
    {
        try {
            $data = \App\Queries\Payroll\GetLeaveAdjustmentReportQuery::execute($request->all());
            return response()->json($data);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    // ─── Prooflist: Control Total Schedule ───────────────────────────────────

    /**
     * Available payroll periods for the Control Total Schedule filter dropdown.
     *
     * GET /api/payroll/payroll-reports/prooflist/control-total-schedule/periods
     * Params: limit (default 24)
     */
    public function controlTotalSchedulePeriods(Request $request)
    {
        try {
            $data = GetControlTotalSchedulePeriodsQuery::execute($request->all());
            return response()->json($data);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    /**
     * Control Total Schedule — per-department payroll aggregates.
     *
     * GET /api/payroll/payroll-reports/prooflist/control-total-schedule
     * Params: idperiod, from, to, cycle, department, search
     */
    public function controlTotalSchedule(Request $request)
    {
        try {
            $data = GetControlTotalScheduleQuery::execute($request->all());
            return response()->json($data);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    /**
     * Per-employee payroll line items for a department in the Control Total Schedule.
     *
     * GET /api/payroll/payroll-reports/prooflist/control-total-schedule/{departmentId}/employees
     * Params: idperiod, from, to, cycle, search
     */
    public function controlTotalScheduleEmployees(Request $request, $departmentId)
    {
        try {
            $data = GetControlTotalScheduleEmployeesQuery::execute((int) $departmentId, $request->all());
            return response()->json($data);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }
}
