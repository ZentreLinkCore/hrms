<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\global\GlobalController;
use App\Http\Controllers\hr\EmployeeController;
use App\Http\Controllers\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;


Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']);

Route::middleware(['auth:sanctum'])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/roleChecker', [GlobalController::class, 'roleChecker']);

    // Use in search/filter    
    Route::get('/getEmployeeNames', [GlobalController::class, 'getEmployeeNames']);
    Route::get('/getPosition', [GlobalController::class, 'getPosition']);
    Route::get('/getClassification', [GlobalController::class, 'getClassification']);
    Route::get('/getJoblvl', [GlobalController::class, 'getJoblvl']);
    Route::get('/getEmpStat', [GlobalController::class, 'getEmpStat']);

    Route::post('/getHead', [EmployeeController::class, 'getHead']);
    Route::post('/site', [EmployeeController::class, 'site']);
    
    Route::get('/portalAccess', [GlobalController::class, 'portalAccess']);
    Route::get('/user', [UserController::class, 'index']);

    //Employee Controller
    Route::get('/employees', [EmployeeController::class, 'index']);
    Route::get('/getEmployeeDetails', [EmployeeController::class, 'getEmployeeDetails']);
    Route::get('/getEmployeeMasterlist', [EmployeeController::class, 'getEmployeeMasterlist']);
    Route::get('/getHiredDates', [EmployeeController::class, 'getHiredDates']);
    Route::get('/getBirthdate', [EmployeeController::class, 'getBirthdate']);
    Route::get('/getContacts', [EmployeeController::class, 'getContacts']);
    Route::get('/getBUnits', [EmployeeController::class, 'getBUnits']);

    Route::post('/updateProfile', [EmployeeController::class, 'updateProfile']);
    Route::post('/updateEmployeesDetails', [EmployeeController::class, 'updateEmployee']);
});
