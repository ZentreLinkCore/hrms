<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\tk\TimesheetController;
use App\Http\Controllers\tk\TimesheetReportsController;
use App\Http\Controllers\tk\TimesheetProcessingController;
use App\Http\Controllers\tk\DutyRosterController;
use App\Http\Controllers\tk\CalendarScheduleController;
use App\Http\Controllers\tk\LeaveConversionController;
use App\Http\Controllers\tk\ResolutionCenterController;
use App\Http\Controllers\tk\HolidaysController;
use App\Http\Controllers\tk\ShiftsController;
use App\Http\Controllers\tk\LeavePoliciesController;
use App\Http\Controllers\tk\NsdController;
use App\Http\Controllers\tk\LeaveRecordsController;
use App\Http\Controllers\tk\TimesheetAdjustmentController;
use App\Http\Controllers\tk\FinalPayProcessingController;
use App\Http\Controllers\tk\ApplicationsController;
use App\Http\Controllers\tk\DailyMonitoringController;
use App\Http\Controllers\tk\TimekeepingDashboardController;
use App\Http\Controllers\global\GlobalController;

/*
| Timekeeping portal routes — loaded from routes/api.php inside the
| auth:sanctum group under the `timekeeping` prefix (URLs: /api/timekeeping/...).
| Note: URL prefix is `timekeeping` while the controller namespace is `tk`.
*/

// Timekeeping Dashboard
Route::get('/dashboard/summary',   [TimekeepingDashboardController::class, 'summary']);
Route::get('/dashboard/analytics', [TimekeepingDashboardController::class, 'analytics']);

Route::get('/timesheet_details', [TimesheetController::class, 'index']);
Route::get('/employees', [GlobalController::class, 'employees']);

// Daily Monitoring Routes
Route::prefix('daily-monitoring')->group(function () {
    Route::get('/dashboard', [DailyMonitoringController::class, 'dashboard']);
    Route::get('/board',     [DailyMonitoringController::class, 'board']);
    Route::get('/dtr',       [DailyMonitoringController::class, 'dtr']);
});

// Timesheet Reports Routes
Route::prefix('timesheet-reports')->group(function() {
    Route::get('/absences', [TimesheetReportsController::class, 'absences']);
    Route::get('/tardiness', [TimesheetReportsController::class, 'tardiness']);
    Route::get('/undertime', [TimesheetReportsController::class, 'undertime']);
    Route::get('/overtime', [TimesheetReportsController::class, 'overtime']);
    Route::get('/night-premium', [TimesheetReportsController::class, 'nightPremium']);
});

// Timesheet Processing Routes
Route::get('/timesheet-processing/roster', [TimesheetProcessingController::class, 'roster']);
Route::post('/timesheet-processing/process', [TimesheetProcessingController::class, 'process']);
Route::post('/timesheet-processing/toggle-lock', [TimesheetProcessingController::class, 'toggleLock']);

// Timesheet Closing / Period Lock Routes
Route::get('/timesheet-closing/status', [TimesheetProcessingController::class, 'closingStatus']);
Route::get('/timesheet-closing/periods', [TimesheetProcessingController::class, 'periods']);
Route::get('/timesheet-closing/exceptions', [TimesheetProcessingController::class, 'exceptions']);
Route::get('/timesheet-closing/history', [TimesheetProcessingController::class, 'lockHistory']);
Route::post('/timesheet-closing/lock', [TimesheetProcessingController::class, 'lockPeriod']);
Route::post('/timesheet-closing/unlock', [TimesheetProcessingController::class, 'unlockPeriod']);

// Duty Roster Dashboard & Lock Console Routes
Route::get('/duty-roster', [DutyRosterController::class, 'index']);
Route::get('/duty-roster/periods', [TimesheetProcessingController::class, 'periods']);
Route::get('/duty-roster/metrics', [DutyRosterController::class, 'metrics']);
Route::get('/duty-roster/shifts', [DutyRosterController::class, 'getShifts']);
Route::get('/duty-roster/locations', [DutyRosterController::class, 'getLocations']);
Route::get('/duty-roster/departments', [DutyRosterController::class, 'getDepartments']);
Route::get('/duty-roster/lock-status', [DutyRosterController::class, 'lockStatus']);
Route::get('/duty-roster/units', [DutyRosterController::class, 'units']);
Route::get('/duty-roster/lock-history', [DutyRosterController::class, 'lockHistory']);
Route::post('/duty-roster/lock', [DutyRosterController::class, 'lock']);
Route::post('/duty-roster/unlock', [DutyRosterController::class, 'unlock']);
Route::post('/duty-roster/save', [DutyRosterController::class, 'store']);
Route::post('/duty-roster/swap', [DutyRosterController::class, 'swap']);
Route::post('/duty-roster/delete', [DutyRosterController::class, 'destroy']);
Route::post('/duty-roster/publish', [DutyRosterController::class, 'publish']);
Route::post('/duty-roster/upload', [DutyRosterController::class, 'upload']);
Route::post('/duty-roster/save-bulk', [DutyRosterController::class, 'storeBulk']);

// Calendar Schedule Routes
Route::get('/calendar-schedule', [CalendarScheduleController::class, 'index']);
Route::get('/calendar-schedule/stats', [CalendarScheduleController::class, 'stats']);

// Leave Conversion Routes
Route::get('/leave-conversion/period', [LeaveConversionController::class, 'getPeriod']);
Route::get('/leave-conversion/period/history', [LeaveConversionController::class, 'getPeriodHistory']);
Route::post('/leave-conversion/period/status', [LeaveConversionController::class, 'updatePeriodStatus']);
Route::get('/leave-conversion/requests', [LeaveConversionController::class, 'getRequests']);
Route::post('/leave-conversion/requests/submit', [LeaveConversionController::class, 'submitRequest']);
Route::post('/leave-conversion/requests/process', [LeaveConversionController::class, 'processRequest']);
Route::get('/leave-conversion/types', [LeaveConversionController::class, 'getLeaveTypes']);
Route::post('/leave-conversion/types/config', [LeaveConversionController::class, 'updateLeaveTypeConfig']);
Route::get('/leave-conversion/types/audit-logs', [LeaveConversionController::class, 'getLeaveTypeAuditLogs']);
Route::get('/leave-conversion/employee-profile', [LeaveConversionController::class, 'getEmployeeProfile']);
Route::get('/leave-conversion/employees', [LeaveConversionController::class, 'getAllEmployees']);

// Resolution Center Routes
Route::get('/resolution-center/exceptions', [ResolutionCenterController::class, 'getExceptions']);
Route::get('/resolution-center/disputes', [ResolutionCenterController::class, 'getDisputes']);
Route::post('/resolution-center/exceptions/{id}/resolve', [ResolutionCenterController::class, 'resolveException']);
Route::post('/resolution-center/disputes/{id}/process', [ResolutionCenterController::class, 'processDispute']);
Route::get('/resolution-center/statistics', [ResolutionCenterController::class, 'getStatistics']);
Route::post('/resolution-center/auto-audit-scan', [ResolutionCenterController::class, 'runAutoAuditScan']);

// Holiday Management Routes
Route::get('/holidays', [HolidaysController::class, 'index']);
Route::post('/holidays/save', [HolidaysController::class, 'store']);
Route::post('/holidays/update', [HolidaysController::class, 'update']);
Route::post('/holidays/delete', [HolidaysController::class, 'destroy']);
Route::post('/holidays/import', [HolidaysController::class, 'import']);
Route::get('/holidays/statistics', [HolidaysController::class, 'statistics']);

// Shift Schedule Routes
Route::get('/shifts', [ShiftsController::class, 'index']);
Route::get('/shifts/stats', [ShiftsController::class, 'stats']);
Route::get('/shifts/policy', [ShiftsController::class, 'getPolicy']);
Route::post('/shifts/policy', [ShiftsController::class, 'updatePolicy']);
Route::post('/shifts/save', [ShiftsController::class, 'store']);
Route::post('/shifts/update', [ShiftsController::class, 'update']);
Route::post('/shifts/toggle-status', [ShiftsController::class, 'toggleStatus']);
Route::post('/shifts/duplicate', [ShiftsController::class, 'duplicate']);
Route::post('/shifts/delete', [ShiftsController::class, 'destroy']);

// Leave Policy Master Routes
Route::get('/leaves/policies', [LeavePoliciesController::class, 'index']);
Route::post('/leaves/policies/save', [LeavePoliciesController::class, 'store']);
Route::post('/leaves/policies/update', [LeavePoliciesController::class, 'update']);
Route::post('/leaves/policies/delete', [LeavePoliciesController::class, 'destroy']);
Route::post('/leaves/policies/toggle-status', [LeavePoliciesController::class, 'toggleStatus']);
Route::get('/leaves/policies/statistics', [LeavePoliciesController::class, 'statistics']);

// Night Differential (NSD) Routes
Route::get('/nsd/logs', [NsdController::class, 'index']);
Route::get('/nsd/stats', [NsdController::class, 'stats']);
Route::get('/nsd/policy', [NsdController::class, 'getPolicy']);
Route::post('/nsd/policy', [NsdController::class, 'updatePolicy']);
Route::post('/nsd/override', [NsdController::class, 'overrideLog']);
Route::get('/nsd/departments', [NsdController::class, 'getDepartments']);

// Transaction Logs Routes
Route::get('/transaction-logs', [\App\Http\Controllers\tk\TransactionLogsController::class, 'index']);

// Leave Records Routes
Route::get('/leave-records/balances', [LeaveRecordsController::class, 'balances']);
Route::get('/leave-records/usage', [LeaveRecordsController::class, 'usage']);
Route::get('/leave-records/ledger-history', [LeaveRecordsController::class, 'ledgerHistory']);
Route::post('/leave-records/adjust', [LeaveRecordsController::class, 'adjust']);

// Timesheet Adjustment Routes
Route::get('/timesheet-adjustments', [TimesheetAdjustmentController::class, 'index']);
Route::get('/timesheet-adjustments/statistics', [TimesheetAdjustmentController::class, 'statistics']);
Route::get('/timesheet-adjustments/employees', [TimesheetAdjustmentController::class, 'employees']);
Route::post('/timesheet-adjustments/save', [TimesheetAdjustmentController::class, 'store']);
Route::post('/timesheet-adjustments/{id}/approve', [TimesheetAdjustmentController::class, 'approve']);
Route::post('/timesheet-adjustments/{id}/reject', [TimesheetAdjustmentController::class, 'reject']);

// Final Pay Processing Routes
Route::get('/final-pay/employees', [FinalPayProcessingController::class, 'index']);
Route::post('/final-pay/checklist', [FinalPayProcessingController::class, 'updateChecklist']);
Route::post('/final-pay/workflow', [FinalPayProcessingController::class, 'updateWorkflow']);
Route::get('/final-pay/export/{empid}', [FinalPayProcessingController::class, 'export']);

// Timekeeping Application Reports (read-only)
Route::prefix('applications')->group(function () {
    Route::get('/departments',         [ApplicationsController::class, 'departments']);
    Route::get('/pay-periods',         [ApplicationsController::class, 'payPeriods']);
    Route::get('/{type}',             [ApplicationsController::class, 'index']);
    Route::get('/{type}/statistics',  [ApplicationsController::class, 'statistics']);
    Route::get('/{type}/{id}',        [ApplicationsController::class, 'show'])->whereNumber('id');
});

