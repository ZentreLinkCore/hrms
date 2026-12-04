<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\employee\DashboardController;
use App\Http\Controllers\employee\TKApplicationController;
use App\Http\Controllers\employee\ProfileController;
use App\Http\Controllers\employee\MessagesController;
use App\Http\Controllers\employee\ApplicationStatusController;
use App\Http\Controllers\employee\EmployeePayslipController;
use App\Http\Controllers\employee\EmployeeLoansController;
use App\Http\Controllers\employee\CompensationBenefitsController;
use App\Http\Controllers\employee\EmployeeYearToDateController;
use App\Http\Controllers\employee\AnnouncementController;

/*
| Employee portal routes — loaded from routes/api.php inside the
| auth:sanctum group under the `employee` prefix (URLs: /api/employee/...).
*/

// Dashboard
Route::get('/dashboard', [DashboardController::class, 'index']);
Route::get('/dashboard/refresh', [DashboardController::class, 'refresh']);

Route::get('/shift_schedule', [TKApplicationController::class, 'index']);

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
    Route::get('/conversations/{id}', [MessagesController::class, 'getConversation']);
    Route::get('/message-detail/{id}', [MessagesController::class, 'getMessage']);
    // A shared message link: UUIDs only, 60 a minute per user so links cannot be probed in bulk.
    Route::get('/links/{uuid}', [MessagesController::class, 'resolveMessageLink'])->whereUuid('uuid')->middleware('throttle:60,1');
    Route::get('/conversations/{id}/messages', [MessagesController::class, 'getMessages']);
    Route::post('/conversations/{id}/messages', [MessagesController::class, 'sendMessage']);
    Route::post('/conversations/{id}/typing', [MessagesController::class, 'sendTypingEvent']);
    Route::post('/conversations/{id}/read', [MessagesController::class, 'markConversationAsRead']);
    Route::post('/mark-all-read', [MessagesController::class, 'markAllAsRead']);
    Route::get('/recipients', [MessagesController::class, 'getRecipients']);
    Route::get('/mentions/search', [MessagesController::class, 'searchMentions']);
    Route::get('/search', [MessagesController::class, 'searchMessages']);
    Route::post('/conversations', [MessagesController::class, 'createConversation']);
    Route::post('/conversations/{id}/manage', [MessagesController::class, 'updateConversation']);
    Route::put('/conversations/{id}', [MessagesController::class, 'updateConversation']);
    Route::post('/conversations/{id}/archive', [MessagesController::class, 'archiveConversation']);
    Route::post('/conversations/{id}/join', [MessagesController::class, 'joinChannel']);
    Route::get('/conversations/{id}/join-requests', [MessagesController::class, 'getJoinRequests']);
    Route::post('/conversations/{id}/join-requests/{requestId}/approve', [MessagesController::class, 'approveJoinRequest']);
    Route::post('/conversations/{id}/join-requests/{requestId}/decline', [MessagesController::class, 'declineJoinRequest']);
    Route::delete('/conversations/{id}', [MessagesController::class, 'dropConversation']);
    Route::get('/employee-profile/{id}', [MessagesController::class, 'getEmployeeProfile']);
    Route::get('/conversations/{conversationId}/pinned', [MessagesController::class, 'getPinnedMessages']);
    Route::get('/conversations/{conversationId}/messages/{messageId}/replies', [MessagesController::class, 'getThreadReplies']);
    Route::get('/conversations/{conversationId}/messages/{messageId}/seen', [MessagesController::class, 'getMessageSeenReceipts']);
    Route::post('/conversations/{conversationId}/messages/{messageId}/read', [MessagesController::class, 'markThreadAsRead']);
    Route::post('/conversations/{conversationId}/messages/{messageId}/reactions', [MessagesController::class, 'toggleReaction']);
    Route::post('/conversations/{conversationId}/messages/{messageId}/pin', [MessagesController::class, 'togglePin']);
    Route::put('/conversations/{conversationId}/messages/{messageId}', [MessagesController::class, 'editMessage']);
    Route::delete('/conversations/{conversationId}/messages/{messageId}', [MessagesController::class, 'deleteMessage']);
    // A link preview fetches remote pages and an upload stores a file: each costs a PHP worker, so 30 a minute per user.
    Route::post('/upload', [MessagesController::class, 'uploadAttachment'])->middleware('throttle:30,1');
    Route::get('/link-preview', [MessagesController::class, 'getLinkPreview'])->middleware('throttle:30,1');
    Route::post('/conversations/{conversationId}/messages/{messageId}/ticket-status', [MessagesController::class, 'updateTicketStatus']);
    Route::get('/conversations/{id}/members', [MessagesController::class, 'getConversationMembers']);
    Route::delete('/conversations/{id}/members/{memberId}', [MessagesController::class, 'removeConversationMember']);
    Route::post('/conversations/{id}/members', [MessagesController::class, 'addConversationMembers']);
    Route::put('/conversations/{id}/members/{memberId}/role', [MessagesController::class, 'updateMemberRole']);
    Route::post('/conversations/{id}/members/{memberId}/role', [MessagesController::class, 'updateMemberRole']);

    // Channel Sections (DB-persisted custom sections)
    Route::get('/channel-sections', [MessagesController::class, 'getChannelSections']);
    Route::post('/channel-sections', [MessagesController::class, 'saveChannelSection']);
    Route::delete('/channel-sections/{id}', [MessagesController::class, 'deleteChannelSection']);
    Route::post('/channel-sections/delete', [MessagesController::class, 'deleteChannelSection']);
    Route::post('/channel-sections/move', [MessagesController::class, 'moveChannelToSection']);
});


// Payslips
Route::get('/payslips', [EmployeePayslipController::class, 'index']);
Route::get('/payslip/detail', [EmployeePayslipController::class, 'payslipDetail']);

// Company Loans
Route::get('/loans', [EmployeeLoansController::class, 'index']);
Route::post('/loans', [EmployeeLoansController::class, 'store']);

// Compensation & Benefits
Route::get('/compensation-benefits', [CompensationBenefitsController::class, 'index']);
Route::get('/compensation-benefits/claims', [CompensationBenefitsController::class, 'getClaims']);
Route::post('/compensation-benefits/claims', [CompensationBenefitsController::class, 'submitClaim']);

// Year to Date (YTD)
Route::get('/year-to-date', [EmployeeYearToDateController::class, 'index']);

// Announcements
Route::prefix('announcements')->group(function () {
    Route::get('/', [AnnouncementController::class, 'index']);
    // mark-all-read must be declared before /{id}/read to avoid parameter clash
    Route::post('/mark-all-read', [AnnouncementController::class, 'markAllAsRead']);
    Route::post('/{id}/read', [AnnouncementController::class, 'markAsRead']);
});
