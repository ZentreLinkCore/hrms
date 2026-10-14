<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AccountController;
use App\Http\Controllers\BiometricController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\global\GlobalController;
use App\Http\Controllers\global\TransactionLogsController;
use App\Http\Controllers\global\NotificationsController;
use App\Http\Controllers\AI\ChatbotController;
use App\Http\Controllers\BroadcastAuthController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| This file is the orchestrator. Each portal's routes live in its own file
| under routes/api/ and are loaded below with ->group(base_path(...)), which
| makes them inherit the surrounding prefix + auth:sanctum middleware, so
| every URL stays identical to a single flat file.
|
*/

Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:login');
Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:login');

// Biometric Auth Routes (public - no auth required)
Route::prefix('biometric')->group(function () {
    Route::post('/register', [BiometricController::class, 'register']);
    Route::post('/verify-password', [BiometricController::class, 'verifyPassword'])->middleware('throttle:login');
    Route::post('/authenticate', [BiometricController::class, 'authenticate']);
    Route::post('/authenticate-device', [BiometricController::class, 'authenticateByDevice']);
    Route::post('/check-status', [BiometricController::class, 'checkStatus']);
    Route::post('/check-device', [BiometricController::class, 'checkDeviceRegistration']);
});

// Broadcasting public config (for mobile and web clients to connect dynamically)
Route::get('/broadcasting/config', [BroadcastAuthController::class, 'config']);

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

    // Notifications Center & Settings Routes
    Route::prefix('notifications')->group(function () {
        Route::get('/', [NotificationsController::class, 'index']);
        Route::get('/count', [NotificationsController::class, 'count']);
        Route::post('/read-all', [NotificationsController::class, 'markAllRead']);
        Route::get('/settings', [NotificationsController::class, 'getSettings']);
        Route::put('/settings', [NotificationsController::class, 'updateSettings']);
        Route::put('/preferences/{category}', [NotificationsController::class, 'updatePreference']);
        Route::post('/{id}/read', [NotificationsController::class, 'markRead']);
        Route::delete('/{id}', [NotificationsController::class, 'dismiss']);
    });

    // Broadcasting auth for a client that has fallen back off Pusher onto
    // Reverb — see BroadcastAuthController for why the built-in
    // /api/broadcasting/auth route (registered by withBroadcasting() in
    // bootstrap/app.php) can't be reused for this.
    Route::match(['get', 'post'], '/broadcasting/auth/{connection}', [BroadcastAuthController::class, 'authenticate']);

    // Portal route files (each inherits its prefix + auth:sanctum from here)
    Route::prefix('employee')->group(base_path('routes/api/employee.php'));
    Route::prefix('manager')->group(base_path('routes/api/manager.php'));
    Route::prefix('hr')->group(base_path('routes/api/hr.php'));
    Route::prefix('timekeeping')->group(base_path('routes/api/timekeeping.php'));
    Route::prefix('payroll')->group(base_path('routes/api/payroll.php'));
    Route::prefix('admin')->group(base_path('routes/api/admin.php'));

    // AI Chatbot Routes
    Route::prefix('ai')->group(function () {
        Route::post('/chat', [ChatbotController::class, 'chat']);
        // PILOT: Laravel AI SDK agent (HrmsCopilot) using MCP tools — runs alongside /chat.
        Route::post('/agent-chat', [ChatbotController::class, 'agentChat']);
        Route::get('/history/{session_id}', [ChatbotController::class, 'history']);
        Route::delete('/history/{session_id}', [ChatbotController::class, 'clear']);
        Route::get('/attendance-logs', [ChatbotController::class, 'attendanceLogs']);
        Route::get('/timesheet-summary', [ChatbotController::class, 'timesheetSummary']);
    });
});

