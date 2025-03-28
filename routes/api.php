<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\global\GlobalController;
use App\Http\Controllers\global\TransactionLogsController;
use App\Http\Controllers\hr\BirthdateController;
use App\Http\Controllers\hr\ContactController;
use App\Http\Controllers\hr\EmployeeController;
use App\Http\Controllers\hr\ExamsTakenController;
use App\Http\Controllers\hr\HiredDateController;
use App\Http\Controllers\hr\UnitsController;
use App\Http\Controllers\hr\CompAndBenefitsController;
use App\Http\Controllers\hr\ResignedController;
use App\Http\Controllers\hr\DailyTemperatureController;
use App\Http\Controllers\hr\EducAttainController;
use App\Http\Controllers\hr\EmpHistoryController;
use App\Http\Controllers\hr\LicensesController;
use App\Http\Controllers\hr\TrainingsController;
use App\Http\Controllers\hr\DisciplinaryActionController;
use App\Http\Controllers\hr\AwardsController;
use App\Http\Controllers\hr\PreferencesController;
use App\Http\Controllers\hr\CompanyProfileController;
use App\Http\Controllers\hr\BusinessUnitController;
use App\Http\Controllers\hr\PositionController;
use App\Http\Controllers\AccountController;

use App\Http\Controllers\employee\TKApplicationController;
use App\Http\Controllers\employee\LogsheetStatusController;
use App\Http\Controllers\employee\ChangeShiftStatusController;
use App\Http\Controllers\employee\OvertimeStatusController;
use App\Http\Controllers\employee\OBTripStatusController;
use App\Http\Controllers\employee\LeaveStatusController;

use App\Http\Controllers\payroll\ChartofAccountController;
use App\Http\Controllers\payroll\SAPCodeController;
use App\Http\Controllers\payroll\TransactionClassController;
use App\Http\Controllers\payroll\TransactionTypesController;
use App\Http\Controllers\payroll\LoanTypeController;
use App\Http\Controllers\payroll\BankSetupController;
use App\Http\Controllers\payroll\PayGroupController;
use App\Http\Controllers\payroll\PayPeriodController;
use App\Http\Controllers\payroll\OvertimeRateController;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;


Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']);

Route::middleware(['auth:sanctum'])->group(function () {
    Route::get('/portalAccess', [GlobalController::class, 'portalAccess']);
    Route::get('/account', [AccountController::class, 'index']);
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::get('/transLogs', [TransactionLogsController::class, 'index']);
    
    //Employee Controllers
    Route::prefix('employee')->group(function(){
        Route::get('/shift_schedule', [TKApplicationController::class, 'index']);
        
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
    });

    //HR Controllers
    Route::prefix('hr')->group(function(){
        Route::get('/employees', [EmployeeController::class, 'index']);
        Route::get('/getEmployeeDetails', [EmployeeController::class, 'getEmployeeDetails']);
        Route::get('/getEmployeeMasterlist', [EmployeeController::class, 'getEmployeeMasterlist']);
       
        Route::prefix('employeeDetails')->group(function(){
            Route::post('/fetchTableData', [EmployeeController::class, 'fetchTableData']);

            Route::post('/getHead', [EmployeeController::class, 'getHead']);
            Route::post('/site', [EmployeeController::class, 'site']);

            Route::post('/updateProfile', [EmployeeController::class, 'updateProfile']);
            Route::post('/updateEmployeesDetails', [EmployeeController::class, 'updateEmployee']);

            Route::post('/submitEducation', [EmployeeController::class, 'submitEducation']);
            Route::post('/submitExperience', [EmployeeController::class, 'submitExperience']);

            Route::post('/deleteBackground', [EmployeeController::class, 'deleteBackground']);

            Route::post('/showSalaryHistory', [EmployeeController::class, 'showSalaryHistory']);
            Route::post('/showSalary', [EmployeeController::class, 'showSalary']);
            Route::post('/showprevEmployer', [EmployeeController::class, 'showprevEmployer']);

            Route::post('/addTableRow', [EmployeeController::class, 'addTableRow']);
            Route::post('/deleteRow', [EmployeeController::class, 'deleteRow']);
            Route::post('/showBenefits', [EmployeeController::class, 'showBenefits']);
            Route::post('/showLeaves', [EmployeeController::class, 'showLeaves']);
            Route::post('/updateTableRowData', [EmployeeController::class, 'updateTableRowData']);
            
            Route::post('/uploadAttachment', [EmployeeController::class, 'uploadAttachment']);
            Route::delete('/deleteAttachment/{id}', [EmployeeController::class, 'deleteAttachment']);
        });

        Route::get('/hiredDate', [HiredDateController::class, 'index']);

        Route::get('/birthdate', [BirthdateController::class, 'index']);

        Route::get('/contact', [ContactController::class, 'index']);
        
        Route::get('/unitList', [UnitsController::class, 'index']);

        Route::get('/compensationAndBenefits', [CompAndBenefitsController::class, 'index']);

        Route::get('/resignee', [ResignedController::class, 'index']);

        Route::get('/dailyTemperature', [DailyTemperatureController::class, 'index']);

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
        Route::get('/businessunit', [BusinessUnitController::class, 'index']);
        Route::post('/addBusinessUnit', [BusinessUnitController::class, 'store']); // Add
        Route::post('/updateBusinessUnit', [BusinessUnitController::class, 'update']); // Update
        Route::post('/deleteBusinessUnit', [BusinessUnitController::class, 'delete']); // Delete

        // position
        Route::get('/position', [PositionController::class, 'index']);
        Route::post('/addPosition', [PositionController::class, 'store']); // Add
        Route::post('/updatePosition', [PositionController::class, 'update']); // Update
        Route::post('/deletePosition', [PositionController::class, 'delete']); // Delete
    });

    // Payroll Controllers
    Route::prefix('payroll')->group(function() {
        // chart of accounts
        Route::get('/chartOfAccount', [ChartofAccountController::class, 'index']);
        Route::post('/addChartofAccount', [ChartofAccountController::class, 'store']); // Add
        Route::post('/updateChartofAccount', [ChartofAccountController::class, 'update']); // Update
        Route::post('/deleteChartofAccount', [ChartofAccountController::class, 'delete']); // Delete

        //sap codes
        Route::get('/sapCodes', [SAPCodeController::class, 'index']);
        Route::post('/addSAPCodes', [SAPCodeController::class, 'store']); // Add
        Route::post('/updateSAPCodes', [SAPCodeController::class, 'update']); // Update
        Route::post('/deleteSAPCodes', [SAPCodeController::class, 'delete']); // Delete

        // transaction class
        Route::get('/transactionClass', [TransactionClassController::class, 'index']);
        Route::post('/addTransactionClass', [TransactionClassController::class, 'store']); // Add
        Route::post('/updateTransactionClass', [TransactionClassController::class, 'update']); // Update
        Route::post('/deleteTransactionClass', [TransactionClassController::class, 'delete']); // Delete

        // transaction types
        Route::get('/transactionTypes', [TransactionTypesController::class, 'index']);
        Route::post('/addTransactionTypes', [TransactionTypesController::class, 'store']); // Add
        Route::post('/updateTransactionType', [TransactionTypesController::class, 'update']); // Update
        Route::post('/deleteTransactionType', [TransactionTypesController::class, 'delete']); // Delete

        // transaction types
        Route::get('/loanTypes', [LoanTypeController::class, 'index']);
        Route::post('/addLoanTypes', [LoanTypeController::class, 'store']); // Add
        Route::post('/updateLoanType', [LoanTypeController::class, 'update']); // Update
        Route::post('/deleteLoanType', [LoanTypeController::class, 'delete']); // Delete

        // bank list
        Route::get('/bankList', [BankSetupController::class, 'index']);
        Route::post('/addBankList', [BankSetupController::class, 'store']); // Add
        Route::post('/updateBankList', [BankSetupController::class, 'update']); // Update
        Route::post('/deleteBankList', [BankSetupController::class, 'delete']); // Delete
        Route::post('/uploadBankList', [BankSetupController::class, 'uploadBankList']); // Uploader

        // pay group
        Route::get('/payGroup', [PayGroupController::class, 'index']);
        Route::post('/addPayGroup', [PayGroupController::class, 'store']); // Add
        Route::post('/updatePayGroup', [PayGroupController::class, 'update']); // Update
        Route::post('/deletePayGroup', [PayGroupController::class, 'delete']); // Delete
        Route::post('/uploadPayGroup', [PayGroupController::class, 'uploadPayGroup']); // Uploader

        // pay group
        Route::get('/payPeriod', [PayPeriodController::class, 'index']);
        Route::post('/addPayPeriod', [PayPeriodController::class, 'store']); // Add
        Route::post('/updatePayPeriod', [PayPeriodController::class, 'update']); // Update
        Route::post('/deletePayPeriod', [PayPeriodController::class, 'delete']); // Delete
        Route::post('/uploadPayPeriod', [PayPeriodController::class, 'uploadPayPeriod']); // Uploader

        // overtime rates
        Route::get('/overtimeRate', [OvertimeRateController::class, 'index']);
        Route::post('/addOvertimeRate', [OvertimeRateController::class, 'store']); // Add
        Route::post('/updateOvertimeRate', [OvertimeRateController::class, 'update']); // Update
        Route::post('/deleteOvertimeRate', [OvertimeRateController::class, 'delete']); // Delete
        Route::post('/uploadOvertimeRate', [OvertimeRateController::class, 'uploadOvertimeRate']); // Uploader
    });
});