<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\admin\MigrationController;
use App\Http\Controllers\admin\PayrollPolicyController;
use App\Http\Controllers\admin\UserManagementController;
use App\Http\Controllers\admin\AccessTypeController;
use App\Http\Controllers\admin\AiHealthController;
use App\Http\Controllers\hr\PreferencesController;

/*
| Admin portal routes — loaded from routes/api.php inside the auth:sanctum
| group under the `admin` prefix (URLs: /api/admin/...).
*/

// Preferences
Route::get('/preferences', [PreferencesController::class, 'index']);
Route::post('/addPreferences', [PreferencesController::class, 'store']);
Route::post('/updatePreferences', [PreferencesController::class, 'update']);
Route::post('/deletePreferences', [PreferencesController::class, 'delete']);

// Database / Migration Control
Route::prefix('database')->group(function () {
    Route::get('/migrations', [MigrationController::class, 'index']);
    Route::post('/migrate', [MigrationController::class, 'migrate']);
    Route::post('/seed', [MigrationController::class, 'seed']);
});

// Payroll Policy Settings
Route::get('/payroll-settings',  [PayrollPolicyController::class, 'index']);
Route::post('/payroll-settings', [PayrollPolicyController::class, 'update']);

// User Management
Route::prefix('users')->group(function () {
    Route::get('/', [UserManagementController::class, 'index']);
    Route::post('/', [UserManagementController::class, 'store']);
    Route::put('/{id}', [UserManagementController::class, 'update']);
    Route::post('/{id}/reset-password', [UserManagementController::class, 'resetPassword']);
});

// Role / Access-Type Management
Route::prefix('access-types')->group(function () {
    Route::get('/', [AccessTypeController::class, 'index']);
    Route::post('/', [AccessTypeController::class, 'store']);
    Route::put('/{id}', [AccessTypeController::class, 'update']);
    Route::delete('/{id}', [AccessTypeController::class, 'destroy']);
});

// AI assistant health — failure, denial, and latency record (roles 1 and 7 only)
Route::get('/ai-health', [AiHealthController::class, 'index']);
