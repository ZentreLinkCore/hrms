<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AccountController;
use App\Http\Controllers\hr\AwardsController;
use App\Http\Controllers\hr\EmployeeController;
use App\Http\Controllers\hr\LicensesController;
use App\Http\Controllers\hr\PositionController;
use App\Http\Controllers\hr\ResignedController;
use App\Http\Controllers\hr\TrainingsController;
use App\Http\Controllers\tk\TimesheetController;
use App\Http\Controllers\tk\DutyRosterController;
use App\Http\Controllers\tk\CalendarScheduleController;
use App\Http\Controllers\tk\TimesheetProcessingController;
use App\Http\Controllers\tk\LeaveConversionController;
use App\Http\Controllers\tk\ResolutionCenterController;
use App\Http\Controllers\tk\HolidaysController;
use App\Http\Controllers\tk\ShiftsController;
use App\Http\Controllers\tk\LeavePoliciesController;
use App\Http\Controllers\tk\NsdController;
use App\Http\Controllers\tk\LeaveRecordsController;
use App\Http\Controllers\tk\TimesheetAdjustmentController;
use App\Http\Controllers\tk\TimesheetReportsController;
use App\Http\Controllers\tk\FinalPayProcessingController;
use App\Http\Controllers\global\GlobalController;
use App\Http\Controllers\hr\EducAttainController;
use App\Http\Controllers\hr\EmpHistoryController;
use App\Http\Controllers\hr\ExamsTakenController;
use App\Http\Controllers\hr\PreferencesController;
use App\Http\Controllers\hr\BusinessUnitController;
use App\Http\Controllers\payroll\SAPCodeController;
use App\Http\Controllers\employee\ProfileController;
use App\Http\Controllers\employee\MessagesController;
use App\Http\Controllers\hr\EmpMasterlistController;
use App\Http\Controllers\payroll\LoanTypeController;
use App\Http\Controllers\payroll\PayGroupController;
use App\Http\Controllers\hr\ApproverMatrixController;
use App\Http\Controllers\hr\CompanyProfileController;
use App\Http\Controllers\payroll\BankSetupController;
use App\Http\Controllers\payroll\PayPeriodController;
use App\Http\Controllers\payroll\PayrollProcessingController;
use App\Http\Controllers\payroll\PayrollClosingController;
use App\Http\Controllers\payroll\PayrollReportsController;
use App\Http\Controllers\hr\ActivityorEventController;
use App\Http\Controllers\hr\DailyTemperatureController;
use App\Http\Controllers\hr\MasterFileReportController;
use App\Http\Controllers\hr\SickLeaveMonitoringController;
use App\Http\Controllers\employee\LeaveStatusController;
use App\Http\Controllers\payroll\OvertimeRateController;
use App\Http\Controllers\employee\OBTripStatusController;
use App\Http\Controllers\hr\DisciplinaryActionController;
use App\Http\Controllers\employee\TKApplicationController;
use App\Http\Controllers\global\TransactionLogsController;
use App\Http\Controllers\payroll\ChartofAccountController;
use App\Http\Controllers\employee\LogsheetStatusController;
use App\Http\Controllers\employee\OvertimeStatusController;
use App\Http\Controllers\manager\ApprovalRequestController;
use App\Http\Controllers\manager\MyTeamController;
use App\Http\Controllers\manager\ManagementReportsController;
use App\Http\Controllers\payroll\TransactionClassController;
use App\Http\Controllers\payroll\TransactionTypesController;
use App\Http\Controllers\employee\ApplicationStatusController;
use App\Http\Controllers\employee\ChangeShiftStatusController;
use App\Http\Controllers\employee\DashboardController;
use App\Http\Controllers\employee\EmployeePayslipController;
use App\Http\Controllers\BiometricController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\hr\OrgStructureController;
use App\Http\Controllers\hr\IncidentReportController;
use App\Http\Controllers\hr\DeviceManagementController;
use App\Http\Controllers\AI\ChatbotController;
use App\Http\Controllers\AI\McpInternalController;



Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']);

// Biometric Auth Routes (public - no auth required)
Route::prefix('biometric')->group(function () {
    Route::post('/register', [BiometricController::class, 'register']);
    Route::post('/authenticate', [BiometricController::class, 'authenticate']);
    Route::post('/authenticate-device', [BiometricController::class, 'authenticateByDevice']);
    Route::post('/check-status', [BiometricController::class, 'checkStatus']);
    Route::post('/check-device', [BiometricController::class, 'checkDeviceRegistration']);
});

Route::middleware(['auth:sanctum'])->group(function () {
    Route::get('/portalAccess', [GlobalController::class, 'portalAccess']);
    Route::get('/account', [AccountController::class, 'index']);
    Route::post('/logout', [AuthController::class, 'logout']);

    // Biometric Routes (authenticated)
    Route::prefix('biometric')->group(function () {
        Route::post('/revoke', [BiometricController::class, 'revoke']);
        Route::get('/devices', [BiometricController::class, 'getDevices']);
    });

    // Attendance Routes
    Route::prefix('attendance')->group(function () {
        Route::get('/today', [AttendanceController::class, 'today']);
        Route::post('/record', [AttendanceController::class, 'record']);
        Route::get('/history', [AttendanceController::class, 'history']);
    });

    Route::get('/transLogs', [TransactionLogsController::class, 'index']);
    
    //Employee Controllers
    Route::prefix('employee')->group(function(){
        // Dashboard
        Route::get('/dashboard', [DashboardController::class, 'index']);
        Route::get('/dashboard/refresh', [DashboardController::class, 'refresh']);
        
        Route::get('/shift_schedule', [TKApplicationController::class, 'index']);

        Route::get('/logSheet', [LogsheetStatusController::class, 'index']);
        Route::get('/changeshift', [ChangeShiftStatusController::class, 'index']);
        Route::get('/overtime', [OvertimeStatusController::class, 'index']);
        Route::get('/obtrip', [OBTripStatusController::class, 'index']);
        Route::get('/leaves', [LeaveStatusController::class, 'index']);
        
        Route::get('/logsheet', [LogsheetStatusController::class, 'index']);
        Route::get('/changeshift', [ChangeShiftStatusController::class, 'index']);

        Route::get('/logsheet', [LogsheetStatusController::class, 'index']);
        Route::get('/changeshift', [ChangeShiftStatusController::class, 'index']);
        Route::get('/overtime', [OvertimeStatusController::class, 'index']);
        Route::get('/obtrip', [OBTripStatusController::class, 'index']);
        Route::get('/leaves', [LeaveStatusController::class, 'index']);
        
        Route::post('/view_application', [TKApplicationController::class, 'view_application']);

        Route::post('/generate_schedule', [TKApplicationController::class, 'generate_schedule']);
        Route::post('/leave_page', [TKApplicationController::class, 'leave_page']);
        Route::post('/submit_application', [TKApplicationController::class, 'submit_application']);
        
        Route::post('/checkExistingLogs', [TKApplicationController::class, 'checkExistingLogs']);
        Route::post('/cancel_application', [TKApplicationController::class, 'cancel_application']);

        Route::post('/getLeavesCredit', [TKApplicationController::class, 'leavesCredit']);
        Route::get('/overtime-dashboard', [TKApplicationController::class, 'overtimeDashboard']);

        Route::post('/empOtherDetails', [ProfileController::class, 'fetchTableData']);
        Route::apiResource('profileDetails', ProfileController::class)->only([
            'index', 'store'
        ]);
        Route::post('/uploadProfileImage', [ProfileController::class, 'updateProfileImage']);
        
        Route::get('/application-status', [ApplicationStatusController::class, 'index']);
        
        Route::post('/application-details', [TKApplicationController::class, 'applicationDetails']);

        // Messages & Chats
        Route::prefix('messages')->group(function() {
            Route::get('/unread-count', [MessagesController::class, 'getUnreadCount']);
            Route::get('/conversations', [MessagesController::class, 'getConversations']);
            Route::get('/conversations/{id}/messages', [MessagesController::class, 'getMessages']);
            Route::post('/conversations/{id}/messages', [MessagesController::class, 'sendMessage']);
            Route::post('/conversations/{id}/typing', [MessagesController::class, 'sendTypingEvent']);
            Route::post('/conversations/{id}/read', [MessagesController::class, 'markConversationAsRead']);
            Route::get('/recipients', [MessagesController::class, 'getRecipients']);
            Route::post('/conversations', [MessagesController::class, 'createConversation']);
            Route::get('/employee-profile/{id}', [MessagesController::class, 'getEmployeeProfile']);
            Route::post('/conversations/{conversationId}/messages/{messageId}/reactions', [MessagesController::class, 'toggleReaction']);
        });

        // Payslips
        Route::get('/payslips', [EmployeePayslipController::class, 'index']);
        Route::get('/payslip/detail', [EmployeePayslipController::class, 'payslipDetail']);
    });
    
    //Manager Controllers
    Route::prefix('manager')->group(function(){
        Route::get('/getApprovalRequest', [ApprovalRequestController::class, 'index']);
        Route::post('/approveRequest', [ApprovalRequestController::class, 'store']);
        Route::get('/getCancellationRequest', [ApprovalRequestController::class, 'getCancellations']);
        Route::post('/approveCancellation', [ApprovalRequestController::class, 'approveCancellation']);

        // My Team Dashboard Routes
        Route::get('/myteam/attendance', [MyTeamController::class, 'getAttendanceToday']);
        Route::get('/myteam/employees', [MyTeamController::class, 'getEmployeesList']);
        Route::get('/myteam/timesheet', [MyTeamController::class, 'getTimesheetDetails']);
        Route::get('/myteam/recent-filings', [MyTeamController::class, 'getRecentFilings']);
        Route::get('/myteam/leaves-credit', [MyTeamController::class, 'getLeavesCredit']);
        Route::post('/myteam/file-behalf', [MyTeamController::class, 'submitFilingOnBehalf']);

        // Management Reports
        Route::prefix('management-reports')->group(function() {
            Route::get('/tardiness', [ManagementReportsController::class, 'getTardiness']);
            Route::get('/undertime', [ManagementReportsController::class, 'getUndertime']);
            Route::get('/absences', [ManagementReportsController::class, 'getAbsences']);
            Route::get('/resolutions', [ManagementReportsController::class, 'getResolutions']);
            Route::post('/resolve-ticket', [ManagementReportsController::class, 'resolveTicket']);
            Route::post('/file-waiver', [ManagementReportsController::class, 'fileWaiver']);
            Route::get('/ytd', [ManagementReportsController::class, 'getYTD']);
        });
    });

    //HR Controllers
    Route::prefix('hr')->group(function(){
        Route::get('/employees', [EmployeeController::class, 'index']);
        Route::get('/getEmployeeDetails', [EmployeeController::class, 'getEmployeeDetails']);
        Route::get('/employeeMasterlist', [EmpMasterlistController::class, 'index']);
       
        Route::prefix('employeeDetails')->group(function(){
            Route::post('/fetchTableData', [EmployeeController::class, 'fetchTableData']);

            Route::post('/getHead', [EmployeeController::class, 'getHead']);
            Route::post('/site', [EmployeeController::class, 'site']);

            Route::post('/updateProfile', [EmployeeController::class, 'updateProfile']);
            Route::post('/updateEmployeesDetails', [EmployeeController::class, 'updateEmployee']);
            Route::post('/updateRestrictions', [EmployeeController::class, 'updateRestrictions']);
            Route::post('/updatePrivacyConsent', [EmployeeController::class, 'updatePrivacyConsent']);

            Route::post('/submitEducation', [EmployeeController::class, 'submitEducation']);
            Route::post('/submitExperience', [EmployeeController::class, 'submitExperience']);

            Route::post('/deleteBackground', [EmployeeController::class, 'deleteBackground']);

            Route::post('/showSalary', [EmployeeController::class, 'showSalary']);
            Route::post('/showprevEmployer', [EmployeeController::class, 'showprevEmployer']);

            Route::post('/addTableRow', [EmployeeController::class, 'addTableRow']);
            Route::delete('/deleteRow/{id}', [EmployeeController::class, 'deleteRow']);
            Route::post('/showBenefits', [EmployeeController::class, 'showBenefits']);
            Route::post('/saveBenefits', [EmployeeController::class, 'saveBenefits']);
            Route::post('/showLeaves', [EmployeeController::class, 'showLeaves']);
            Route::put('/updateTableRowData/{id}', [EmployeeController::class, 'updateTableRowData']);
            
            Route::post('/uploadAttachment', [EmployeeController::class, 'uploadAttachment']);
            Route::delete('/deleteAttachment/{id}', [EmployeeController::class, 'deleteAttachment']);
        });

        // Masterfile Reports
        Route::prefix('masterFileReports')->group(function() {
            Route::get('/hireDate', [MasterFileReportController::class, 'hireDate']);
            Route::get('/birthDate', [MasterFileReportController::class, 'birthDate']);
            Route::get('/contacts', [MasterFileReportController::class, 'empContacts']);
            Route::get('/bUnits', [MasterFileReportController::class, 'empClassifications']);
            Route::get('/compBenefits', [MasterFileReportController::class, 'empCompBen']);
            Route::get('/resignee', [MasterFileReportController::class, 'resignedEmp']);
        });

        Route::get('/dailyTemperature', [DailyTemperatureController::class, 'index']);
        Route::get('/sickLeaveMonitoring', [SickLeaveMonitoringController::class, 'index']);

        // Employment Record Report
        Route::get('/educAttainment', [EducAttainController::class, 'index']);
        Route::get('/employmentHistory', [EmpHistoryController::class, 'index']);
        Route::get('/examstaken', [ExamsTakenController::class, 'index']);
        Route::get('/licenses', [LicensesController::class, 'index']);
        Route::get('/trainings', [TrainingsController::class, 'index']);
        Route::get('/disciplinaryAction', [DisciplinaryActionController::class, 'index']);
        Route::get('/awards', [AwardsController::class, 'index']);

        // Company Profile
        Route::get('/companyProfile', [CompanyProfileController::class, 'index']);
        Route::post('/uploadProfileImage', [CompanyProfileController::class, 'updateProfileImage']);
        Route::post('/updateCompanyProfile', [CompanyProfileController::class, 'updateCompanyProfile']);
        Route::post('/addCompanyAttachment', [CompanyProfileController::class, 'addCompanyAttachment']);
        Route::post('/deleteAttachment', [CompanyProfileController::class, 'deleteAttachment']);
        Route::post('/uploadAttachment', [CompanyProfileController::class, 'uploadAttachment']);

        // preferences
        Route::get('/preferences', [PreferencesController::class, 'index']);
        Route::post('/addPreferences', [PreferencesController::class, 'store']);
        Route::post('/updatePreferences', [PreferencesController::class, 'update']);
        Route::post('/deletePreferences', [PreferencesController::class, 'delete']);

        // business unit
        Route::apiResource('businessunit', BusinessUnitController::class)->only([
            'index', 'store', 'update', 'destroy'
        ]);
        
        // approver matrix
        Route::apiResource('appmatrix', ApproverMatrixController::class)->only([
            'index', 'store'
        ]);
        
        Route::post('showFilter', [ApproverMatrixController::class, 'showFilter']);
        Route::post('/approverFormControl', [ApproverMatrixController::class, 'approverFormControl']);
        Route::post('/addSubApprover', [ApproverMatrixController::class, 'addSubApprover']);
        Route::post('/saveAppMatrix', [ApproverMatrixController::class, 'saveAppMatrix']);

        // position
        Route::apiResource('position', PositionController::class)->only([
            'index', 'store', 'update', 'destroy'
        ]);
        Route::post('/uploadPosition', [PositionController::class, 'uploadPosition']); // Uploader
        

        // Activity or Event
        Route::apiResource('activityorEvent', ActivityorEventController::class)->only([
            'index', 'store', 'update', 'destroy'
        ]);

        // Organization Structure
        Route::get('/org-structure', [OrgStructureController::class, 'index']);
        Route::post('/org/move-node', [OrgStructureController::class, 'moveNode']);
        Route::post('/org/update-position', [OrgStructureController::class, 'updatePosition']);

        // Incident Reports
        Route::get('/incident-reports', [IncidentReportController::class, 'index']);
        Route::post('/incident-reports/save', [IncidentReportController::class, 'store']);

        // Device Management
        Route::get('/device-management', [DeviceManagementController::class, 'index']);
    });
    
    // Timekeeping Controllers
    Route::prefix('timekeeping')->group(function() {
        Route::get('/timesheet_details', [TimesheetController::class, 'index']);
        Route::get('/employees', [GlobalController::class, 'employees']);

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

        // Duty Roster Dashboard Routes
        Route::get('/duty-roster', [DutyRosterController::class, 'index']);
        Route::get('/duty-roster/metrics', [DutyRosterController::class, 'metrics']);
        Route::get('/duty-roster/shifts', [DutyRosterController::class, 'getShifts']);
        Route::get('/duty-roster/locations', [DutyRosterController::class, 'getLocations']);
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
        Route::post('/nsd/recalculate', [NsdController::class, 'recalculatePeriod']);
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
    });

    // Payroll Controllers
    Route::prefix('payroll')->group(function() {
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

        // overtime rates
        Route::apiResource('overtimeRate', OvertimeRateController::class);
        Route::post('/uploadOvertimeRate', [OvertimeRateController::class, 'uploadOvertimeRate']); // Uploader

        // payroll processing
        Route::get('/payroll-processing/roster', [PayrollProcessingController::class, 'roster']);
        Route::post('/payroll-processing/process', [PayrollProcessingController::class, 'process']);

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
        Route::get('/payroll-reports/payslip/roster', [PayrollReportsController::class, 'payslipRoster']);
        Route::get('/payroll-reports/payslip/detail', [PayrollReportsController::class, 'payslip']);
        Route::post('/payroll-reports/payslip/release', [PayrollReportsController::class, 'releasePayslips']);
    });

    // AI Chatbot Routes
    Route::prefix('ai')->group(function () {
        Route::post('/chat', [ChatbotController::class, 'chat']);
        Route::get('/history/{session_id}', [ChatbotController::class, 'history']);
        Route::delete('/history/{session_id}', [ChatbotController::class, 'clear']);
    });

    // Admin Database/Migration Control Routes
    Route::prefix('admin/database')->group(function () {
        Route::get('/migrations', [App\Http\Controllers\admin\MigrationController::class, 'index']);
        Route::post('/migrate', [App\Http\Controllers\admin\MigrationController::class, 'migrate']);
        Route::post('/seed', [App\Http\Controllers\admin\MigrationController::class, 'seed']);
    });
});

// Secure internal MCP bridge endpoint (accessible by MCP Server)
Route::post('/mcp/execute', [McpInternalController::class, 'execute']);