<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\global\GlobalController;
use App\Http\Controllers\hr\BirthdateController;
use App\Http\Controllers\hr\ContactController;
use App\Http\Controllers\hr\EmployeeController;
use App\Http\Controllers\hr\HiredDateController;
use App\Http\Controllers\hr\UnitsController;
use App\Http\Controllers\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;


Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']);

Route::middleware(['auth:sanctum'])->group(function () {
    Route::get('/roleChecker', [GlobalController::class, 'roleChecker']);

    Route::post('/getHead', [EmployeeController::class, 'getHead']);
    
    Route::get('/portalAccess', [GlobalController::class, 'portalAccess']);
    Route::get('/user', [UserController::class, 'index']);
    Route::post('/logout', [AuthController::class, 'logout']);

    //Employee Controller
    Route::get('/employees', [EmployeeController::class, 'index']);
    Route::get('/getEmployeeDetails', [EmployeeController::class, 'getEmployeeDetails']);
    Route::get('/getEmployeeMasterlist', [EmployeeController::class, 'getEmployeeMasterlist']);
    Route::get('/getHiredDates', [EmployeeController::class, 'getHiredDates']);
    Route::get('/getBirthdate', [EmployeeController::class, 'getBirthdate']);
    Route::get('/getContacts', [EmployeeController::class, 'getContacts']);
    Route::get('/getBUnits', [EmployeeController::class, 'getBUnits']);
    Route::get('/getCompBen', [EmployeeController::class, 'getCompBen']);
    Route::get('/getResigned', [EmployeeController::class, 'getResigned']);

    Route::post('/logout', [AuthController::class, 'logout']);
});
