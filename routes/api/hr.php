<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\hr\EmployeeController;
use App\Http\Controllers\hr\EmpMasterlistController;
use App\Http\Controllers\hr\MasterFileReportController;
use App\Http\Controllers\hr\DailyTemperatureController;
use App\Http\Controllers\hr\SickLeaveMonitoringController;
use App\Http\Controllers\hr\EducAttainController;
use App\Http\Controllers\hr\EmpHistoryController;
use App\Http\Controllers\hr\ExamsTakenController;
use App\Http\Controllers\hr\LicensesController;
use App\Http\Controllers\hr\TrainingsController;
use App\Http\Controllers\hr\DisciplinaryActionController;
use App\Http\Controllers\hr\AwardsController;
use App\Http\Controllers\hr\CompanyProfileController;
use App\Http\Controllers\hr\PreferencesController;
use App\Http\Controllers\hr\BusinessUnitController;
use App\Http\Controllers\hr\ApproverMatrixController;
use App\Http\Controllers\hr\PositionController;
use App\Http\Controllers\hr\ActivityorEventController;
use App\Http\Controllers\hr\OrgStructureController;
use App\Http\Controllers\hr\IncidentReportController;
use App\Http\Controllers\hr\DeviceManagementController;
use App\Http\Controllers\hr\EmployeeSeparationController;
use App\Http\Controllers\hr\EmpMovementController;

/*
| HR portal routes — loaded from routes/api.php inside the
| auth:sanctum group under the `hr` prefix (URLs: /api/hr/...).
*/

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
Route::get('/empMovement', [EmpMovementController::class, 'index']);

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
Route::apiResource('incident-reports', IncidentReportController::class)->only([
    'index', 'show', 'store', 'update'
]);
// custom (non-RESTful) actions
Route::post('/incident-reports/{id}/assign',  [IncidentReportController::class, 'assign']);
Route::post('/incident-reports/{id}/status',  [IncidentReportController::class, 'transition']);
Route::post('/incident-reports/{id}/actions', [IncidentReportController::class, 'logAction']);

// Device Management
Route::get('/device-management', [DeviceManagementController::class, 'index']);

// Employee Separation & Clearance
Route::apiResource('separations', EmployeeSeparationController::class)->only([
    'index', 'store', 'update', 'destroy'
]);
// custom (non-RESTful) actions
Route::post('/separations/{id}/approve', [EmployeeSeparationController::class, 'approve']);
Route::post('/separations/{id}/clearance', [EmployeeSeparationController::class, 'signClearance']);
