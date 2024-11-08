<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\global\GlobalController;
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
use App\Http\Controllers\hr\TranslogController;
use App\Http\Controllers\hr\preference\PreferencesController;
use App\Http\Controllers\hr\preference\AddPreferenceController;
use App\Http\Controllers\hr\preference\UpdatePreferenceController;
use App\Http\Controllers\hr\preference\DeletePreferenceController;
use App\Http\Controllers\hr\businessunit\BusinessUnitController;
use App\Http\Controllers\hr\businessunit\UpdateBusinessUnitController;
use App\Http\Controllers\hr\businessunit\AddBusinessUnitController;
use App\Http\Controllers\hr\businessunit\DeleteBusinessUnitController;
use App\Http\Controllers\hr\position\PositionController;
use App\Http\Controllers\hr\position\AddPositionController;
use App\Http\Controllers\hr\position\UpdatePositionController;
use App\Http\Controllers\hr\position\DeletePositionController;
use App\Http\Controllers\hr\appmatrix\ApproverMatrixController;
use App\Http\Controllers\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;


Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']);

Route::middleware(['auth:sanctum'])->group(function () {
    Route::get('/portalAccess', [GlobalController::class, 'portalAccess']);
    Route::get('/user', [UserController::class, 'index']);
    Route::post('/logout', [AuthController::class, 'logout']);

    //HR Controllers
    Route::prefix('hr')->group(function(){
        Route::get('/employees', [EmployeeController::class, 'index']);
        Route::get('/getEmployeeDetails', [EmployeeController::class, 'getEmployeeDetails']);
        Route::get('/getEmployeeMasterlist', [EmployeeController::class, 'getEmployeeMasterlist']);

        Route::post('/getHead', [EmployeeController::class, 'getHead']);
        Route::post('/site', [EmployeeController::class, 'site']);
       
        Route::post('/updateProfile', [EmployeeController::class, 'updateProfile']);
        Route::post('/updateEmployeesDetails', [EmployeeController::class, 'updateEmployee']);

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

        Route::get('/transLogs', [TranslogController::class, 'index']);

        Route::prefix('preference')->group(function(){
            Route::get('/preferences', [PreferencesController::class, 'index']);
    
            Route::post('/addPreferences', [AddPreferenceController::class, 'store']); // Add
            Route::post('/updatePreferences', [UpdatePreferenceController::class, 'update']); // Update
            Route::post('/deletePreferences', [DeletePreferenceController::class, 'delete']); // Delete
             
        });

        Route::prefix('businessunit')->group(function(){
            Route::get('/bunit', [BusinessUnitController::class, 'index']);

            Route::post('/addBusinessUnit', [AddBusinessUnitController::class, 'store']); // Add
            Route::post('/updateBusinessUnit', [UpdateBusinessUnitController::class, 'update']); // Update
            Route::post('/deleteBusinessUnit', [DeleteBusinessUnitController::class, 'delete']); // Delete
            
        });

        Route::prefix('position')->group(function(){
            Route::get('/position', [PositionController::class, 'index']);

            Route::post('/addPosition', [AddPositionController::class, 'store']); // Add
            Route::post('/updatePosition', [UpdatePositionController::class, 'update']); // Update
            Route::post('/deletePosition', [DeletePositionController::class, 'delete']); // Delete
        });

        Route::prefix('appmatrix')->group(function(){
            Route::get('/approverMatrix', [ApproverMatrixController::class, 'index']);
        });
    });
});
