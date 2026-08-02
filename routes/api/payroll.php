<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\payroll\ChartofAccountController;
use App\Http\Controllers\payroll\SAPCodeController;
use App\Http\Controllers\payroll\TransactionClassController;
use App\Http\Controllers\payroll\TransactionTypesController;
use App\Http\Controllers\payroll\LoanTypeController;
use App\Http\Controllers\payroll\BankSetupController;
use App\Http\Controllers\payroll\PayGroupController;
use App\Http\Controllers\payroll\PayPeriodController;
use App\Http\Controllers\payroll\PayAnnualPeriodController;
use App\Http\Controllers\payroll\OvertimeRateController;
use App\Http\Controllers\payroll\PayrollProcessingController;
use App\Http\Controllers\payroll\PayrollCheckpointController;
use App\Http\Controllers\payroll\PayrollClosingController;
use App\Http\Controllers\payroll\PayrollReportsController;
use App\Http\Controllers\payroll\PayrollEntriesController;
use App\Http\Controllers\payroll\SssContributionController;
use App\Http\Controllers\payroll\PhilhealthContributionController;
use App\Http\Controllers\payroll\PagibigContributionController;
use App\Http\Controllers\Payroll\BirTaxController;
use App\Http\Controllers\payroll\JournalVoucherController;
use App\Http\Controllers\payroll\PayrollDashboardController;
use App\Http\Controllers\hr\CompanyProfileController;

/*
| Payroll portal routes — loaded from routes/api.php inside the
| auth:sanctum group under the `payroll` prefix (URLs: /api/payroll/...).
*/

// payroll dashboard
Route::get('/dashboard/summary', [PayrollDashboardController::class, 'getSummary']);

// chart of accounts
Route::apiResource('chartOfAccount', ChartofAccountController::class);
Route::post('/uploadChartOfAccount', [ChartofAccountController::class, 'uploadChartOfAccount']); // Uploader

//sap codes
Route::apiResource('sapCodes', SAPCodeController::class);
Route::post('/uploadSapCodes', [SAPCodeController::class, 'uploadSapCodes']); // Uploader

// transaction class
Route::apiResource('transactionClass', TransactionClassController::class);
Route::post('/uploadTransactionClass', [TransactionClassController::class, 'uploadTransactionClass']); // Uploader

// transaction types
Route::apiResource('transactionTypes', TransactionTypesController::class);
Route::post('/uploadTransactionType', [TransactionTypesController::class, 'uploadTransactionType']); // Uploader

// loan types
Route::apiResource('loanTypes', LoanTypeController::class);
Route::post('/uploadLoanTypes', [LoanTypeController::class, 'uploadLoanType']); // Uploader

// bank list
Route::apiResource('bankList', BankSetupController::class);
Route::post('/uploadBankList', [BankSetupController::class, 'uploadBankList']); // Uploader

// pay group
Route::apiResource('payGroup', PayGroupController::class);
Route::post('/uploadPayGroup', [PayGroupController::class, 'uploadPayGroup']); // Uploader

// pay period
Route::apiResource('payPeriod', PayPeriodController::class);
Route::post('/uploadPayPeriod', [PayPeriodController::class, 'uploadPayPeriod']); // Uploader
Route::apiResource('payAnnualPeriod', PayAnnualPeriodController::class);

// overtime rates
Route::apiResource('overtimeRate', OvertimeRateController::class);
Route::post('/uploadOvertimeRate', [OvertimeRateController::class, 'uploadOvertimeRate']); // Uploader

// payroll entries — loans
// NOTE: Route::post('/loans/generate') must be defined BEFORE the {id} routes
//       to prevent Laravel from matching 'generate' as a loan ID.
Route::post('/loans/generate',       [PayrollEntriesController::class, 'loanGenerate']);
Route::get('/loans',                 [PayrollEntriesController::class, 'loanIndex']);
Route::post('/loans',                [PayrollEntriesController::class, 'loanStore']);
Route::put('/loans/{id}',            [PayrollEntriesController::class, 'loanUpdate']);
Route::delete('/loans/{id}',         [PayrollEntriesController::class, 'loanDestroy']);
Route::get('/loans/{id}/ledger',     [PayrollEntriesController::class, 'loanLedger']);

// ─── Bonus / Special Pay (payroll_bonus_run) ──────────────────────────────
Route::get('/bonus-special/candidates',  [PayrollEntriesController::class, 'bonusCandidates']);
Route::get('/bonus-special',             [PayrollEntriesController::class, 'bonusIndex']);
Route::post('/bonus-special',            [PayrollEntriesController::class, 'bonusStore']);
Route::get('/bonus-special/{id}',        [PayrollEntriesController::class, 'bonusShow']);
Route::put('/bonus-special/{id}',        [PayrollEntriesController::class, 'bonusUpdate']);
Route::delete('/bonus-special/{id}',     [PayrollEntriesController::class, 'bonusDestroy']);

// ─── Service Charges (payroll_service_charge) ─────────────────────────────
Route::get('/service-charges',              [PayrollEntriesController::class, 'scIndex']);
Route::post('/service-charges/preview',     [PayrollEntriesController::class, 'scPreview']);
Route::post('/service-charges/distribute',  [PayrollEntriesController::class, 'scDistribute']);
Route::get('/service-charges/{id}',         [PayrollEntriesController::class, 'scShow'])->whereNumber('id');
Route::delete('/service-charges/{id}',      [PayrollEntriesController::class, 'scDestroy'])->whereNumber('id');

// ─── Batch Entries (payroll_entry_batch) ─────────────────────────────────
Route::get('/batch-entries/pay-periods',       [PayrollEntriesController::class, 'batchPayPeriods']);
Route::get('/batch-entries/transaction-types', [PayrollEntriesController::class, 'batchTransactionTypes']);
Route::get('/batch-entries',                    [PayrollEntriesController::class, 'batchIndex']);
Route::post('/batch-entries/upload',            [PayrollEntriesController::class, 'batchUpload']);
Route::post('/batch-entries/commit',            [PayrollEntriesController::class, 'batchCommit']);
Route::get('/batch-entries/{id}',               [PayrollEntriesController::class, 'batchShow']);
Route::delete('/batch-entries/{id}',            [PayrollEntriesController::class, 'batchDestroy']);

// ─── Recurring Entries (payroll_recurring_entry) ─────────────────────────
Route::get('/recurring-entries/employees',   [PayrollEntriesController::class, 'recurringEmployees']);
Route::post('/recurring-entries/generate',   [PayrollEntriesController::class, 'recurringGenerate']);
Route::get('/recurring-entries',             [PayrollEntriesController::class, 'recurringIndex']);
Route::post('/recurring-entries',            [PayrollEntriesController::class, 'recurringStore']);
Route::put('/recurring-entries/{id}',        [PayrollEntriesController::class, 'recurringUpdate']);
Route::delete('/recurring-entries/{id}',     [PayrollEntriesController::class, 'recurringDestroy']);

// payroll processing (regular cycle)
Route::get('/payroll-processing/roster', [PayrollProcessingController::class, 'roster']);
Route::post('/payroll-processing/process', [PayrollProcessingController::class, 'process']);

// final pay processing (cycle='final')
Route::get('/final-pay/roster', [PayrollProcessingController::class, 'finalPayRoster']);
Route::post('/final-pay/process', [PayrollProcessingController::class, 'processFinalPay']);

// 13th month pay processing (cycle='13th')
Route::get('/13th-month/roster', [PayrollProcessingController::class, 'thirteenthMonthRoster']);
Route::post('/13th-month/process', [PayrollProcessingController::class, 'processThirteenthMonth']);
Route::get('/13th-month/years', [PayrollProcessingController::class, 'years']);

// year-end pay processing (cycle='year_end') — annual tax annualization
Route::get('/year-end/roster', [PayrollProcessingController::class, 'yearEndRoster']);
Route::post('/year-end/process', [PayrollProcessingController::class, 'processYearEnd']);
Route::get('/year-end/years', [PayrollProcessingController::class, 'yearEndYears']);

// retro-active pay processing (cycle='retro')
Route::get('/retro-active/roster', [PayrollProcessingController::class, 'retroActiveRoster']);
Route::post('/retro-active/process', [PayrollProcessingController::class, 'processRetroActive']);





// payroll closing
Route::get('/payroll-closing/status', [PayrollClosingController::class, 'status']);
Route::get('/payroll-closing/periods', [PayrollClosingController::class, 'periods']);
Route::get('/payroll-closing/exceptions', [PayrollClosingController::class, 'exceptions']);
Route::get('/payroll-closing/history', [PayrollClosingController::class, 'lockHistory']);
Route::post('/payroll-closing/lock', [PayrollClosingController::class, 'lockPeriod']);
Route::post('/payroll-closing/unlock', [PayrollClosingController::class, 'unlockPeriod']);

// payroll reports
Route::get('/payroll-reports/payroll-summary', [PayrollReportsController::class, 'payrollSummary']);
Route::get('/payroll-reports/payroll-register', [PayrollReportsController::class, 'payrollRegister']);
Route::get('/payroll-reports/deduction-details',  [PayrollReportsController::class, 'deductionDetails']);
Route::get('/payroll-reports/loan-details',        [PayrollReportsController::class, 'loanDetails']);
Route::get('/payroll-reports/transaction-details', [PayrollReportsController::class, 'transactionDetails']);
Route::get('/payroll-reports/overtime-details',    [PayrollReportsController::class, 'overtimeDetails']);
Route::get('/payroll-reports/payslip/roster', [PayrollReportsController::class, 'payslipRoster']);
Route::get('/payroll-reports/payslip/detail', [PayrollReportsController::class, 'payslip']);
Route::post('/payroll-reports/payslip/release', [PayrollReportsController::class, 'releasePayslips']);
Route::get('/payroll-reports/13th-month-pro-rate', [PayrollReportsController::class, 'thirteenthMonthProRate']);
Route::get('/payroll-reports/13th-month-details',  [PayrollReportsController::class, 'thirteenthMonthDetails']);
Route::get('/payroll-reports/ytd', [PayrollReportsController::class, 'ytdReport']);
Route::get('/payroll-reports/alphalist/schedule-1', [PayrollReportsController::class, 'alphalistSchedule1']);
Route::get('/payroll-reports/alphalist/schedule-2', [PayrollReportsController::class, 'alphalistSchedule2']);

// BIR Form 2316 (Certificate of Compensation Payment/Tax Withheld)
Route::get('/payroll-reports/bir-2316/roster', [PayrollReportsController::class, 'bir2316Roster']);
Route::get('/payroll-reports/bir-2316/detail', [PayrollReportsController::class, 'bir2316Certificate']);
Route::get('/payroll-reports/bir-2316/pdf', [PayrollReportsController::class, 'bir2316Pdf']);

// Monthly Contribution Report (SSS, PhilHealth, Pag-IBIG Government Remittances)
Route::get('/payroll-reports/monthly-contribution',        [PayrollReportsController::class, 'monthlyContributionReport']);
Route::get('/payroll-reports/monthly-contribution/export', [PayrollReportsController::class, 'exportMonthlyContributionReport']);

// Loan Remittance Report (SSS, Pag-IBIG, Company & Cooperative Loan Deductions)
Route::get('/payroll-reports/loan-remittance',        [PayrollReportsController::class, 'loanRemittance']);
Route::get('/payroll-reports/loan-remittance/export', [PayrollReportsController::class, 'exportLoanRemittance']);

// BIR Monthly ITW (Income Tax Withheld) Summary Report
Route::get('/payroll-reports/bir-monthly-itw',        [PayrollReportsController::class, 'birMonthlyItw']);
Route::get('/payroll-reports/bir-monthly-itw/export', [PayrollReportsController::class, 'exportBirMonthlyItw']);

// Timekeeping Leave Usage, Overtime, Night Differential, Absences & Tardiness Reports
Route::get('/payroll-reports/timekeeping/leave-usage',       [PayrollReportsController::class, 'leaveUsageReport']);
Route::get('/payroll-reports/timekeeping/overtime',          [PayrollReportsController::class, 'overtimeReport']);
Route::get('/payroll-reports/timekeeping/night-differential', [PayrollReportsController::class, 'nightDifferentialReport']);
Route::get('/payroll-reports/timekeeping/absences',           [PayrollReportsController::class, 'absenceReport']);
Route::get('/payroll-reports/timekeeping/tardiness',          [PayrollReportsController::class, 'tardinessReport']);
Route::get('/payroll-reports/timekeeping/undertime',          [PayrollReportsController::class, 'undertimeReport']);
Route::get('/payroll-reports/timekeeping/change-shift',       [PayrollReportsController::class, 'changeShiftReport']);
Route::get('/payroll-reports/timekeeping/logsheet',           [PayrollReportsController::class, 'logsheetReport']);
Route::get('/payroll-reports/timekeeping/overtime-adjustment', [PayrollReportsController::class, 'overtimeAdjustmentReport']);
Route::get('/payroll-reports/timekeeping/official-business-trip', [PayrollReportsController::class, 'officialBusinessTripReport']);
Route::get('/payroll-reports/timekeeping/leave-adjustment',       [PayrollReportsController::class, 'leaveAdjustmentReport']);

// ─── Prooflist: Control Total Schedule ───────────────────────────────────────
Route::get('/payroll-reports/prooflist/control-total-schedule/periods',                          [PayrollReportsController::class, 'controlTotalSchedulePeriods']);
Route::get('/payroll-reports/prooflist/control-total-schedule',                                  [PayrollReportsController::class, 'controlTotalSchedule']);
Route::get('/payroll-reports/prooflist/control-total-schedule/{departmentId}/employees',         [PayrollReportsController::class, 'controlTotalScheduleEmployees'])->whereNumber('departmentId');

// ─── Government Routines: SSS Contribution Table ─────────────────────────
Route::get('/sss-contribution-table/lookup', [SssContributionController::class, 'lookup']);
Route::apiResource('sss-contribution-table', SssContributionController::class);

// ─── Government Routines: PhilHealth Contribution Table ──────────────────
Route::get('/philhealth-contribution-table/lookup', [PhilhealthContributionController::class, 'lookup']);
Route::apiResource('philhealth-contribution-table', PhilhealthContributionController::class);

// ─── Government Routines: Pag-IBIG Contribution Table ────────────────────
Route::get('/pagibig-contribution-table/lookup', [PagibigContributionController::class, 'lookup']);
Route::apiResource('pagibig-contribution-table', PagibigContributionController::class);

// ─── Government Routines: BIR Tax Table ──────────────────────────────────
Route::get('/bir-tax-table/lookup', [BirTaxController::class, 'lookup']);
Route::apiResource('bir-tax-table', BirTaxController::class);
Route::get('/bir-periodic-tax-table/lookup', [BirTaxController::class, 'lookup']);
Route::apiResource('bir-periodic-tax-table', BirTaxController::class);

// ─── Employer Details (Master Registration Setup) ────────────────────────
Route::get('/employer-details',  [CompanyProfileController::class, 'employerDetails']);
Route::post('/employer-details', [CompanyProfileController::class, 'updateCompanyProfile']);

// ─── Journal Voucher (JV) & SAP Exporter ─────────────────────────────────
Route::get('/journalVoucher',                   [JournalVoucherController::class, 'index']);
Route::get('/journalVoucher/pay-periods',       [JournalVoucherController::class, 'getPayPeriods']);
Route::get('/journalVoucher/eligible-runs',     [JournalVoucherController::class, 'getEligiblePayRuns']);
Route::post('/journalVoucher/generate',         [JournalVoucherController::class, 'generate']);
Route::get('/journalVoucher/{id}',              [JournalVoucherController::class, 'show'])->whereNumber('id');
Route::get('/journalVoucher/{id}/export-excel', [JournalVoucherController::class, 'exportExcel'])->whereNumber('id');
Route::get('/journalVoucher/{id}/export-sap',   [JournalVoucherController::class, 'exportSap'])->whereNumber('id');

// ─── Processing Checkpoint & Resume Management ───────────────────────────
Route::prefix('checkpoint')->group(function () {
    Route::get('/active', [PayrollCheckpointController::class, 'getActiveCheckpoint']);
    Route::post('/save', [PayrollCheckpointController::class, 'saveCheckpoint']);
    Route::post('/cancel', [PayrollCheckpointController::class, 'cancelCheckpoint']);
});


