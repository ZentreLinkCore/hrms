<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\employee\DashboardController;
use App\Http\Controllers\employee\TKApplicationController;
use App\Http\Controllers\employee\LogsheetStatusController;
use App\Http\Controllers\employee\ChangeShiftStatusController;
use App\Http\Controllers\employee\OvertimeStatusController;
use App\Http\Controllers\employee\OBTripStatusController;
use App\Http\Controllers\employee\LeaveStatusController;
use App\Http\Controllers\employee\ProfileController;
use App\Http\Controllers\employee\MessagesController;
use App\Http\Controllers\employee\ApplicationStatusController;
use App\Http\Controllers\employee\EmployeePayslipController;

/*
| Employee portal routes — loaded from routes/api.php inside the
| auth:sanctum group under the `employee` prefix (URLs: /api/employee/...).
*/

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
