<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\admin\MigrationController;
use App\Http\Controllers\admin\PayrollPolicyController;

/*
| Admin portal routes — loaded from routes/api.php inside the auth:sanctum
| group under the `admin` prefix (URLs: /api/admin/...).
*/

// Database / Migration Control
Route::prefix('database')->group(function () {
    Route::get('/migrations', [MigrationController::class, 'index']);
    Route::post('/migrate', [MigrationController::class, 'migrate']);
    Route::post('/seed', [MigrationController::class, 'seed']);
});

// Payroll Policy Settings
Route::get('/payroll-settings',  [PayrollPolicyController::class, 'index']);
Route::post('/payroll-settings', [PayrollPolicyController::class, 'update']);
