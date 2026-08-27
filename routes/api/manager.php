<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\manager\ApprovalRequestController;
use App\Http\Controllers\manager\MyTeamController;
use App\Http\Controllers\manager\ManagementReportsController;
use App\Http\Controllers\manager\ManagerDashboardController;
use App\Http\Controllers\employee\AnnouncementController;

/*
| Manager portal routes — loaded from routes/api.php inside the
| auth:sanctum group under the `manager` prefix (URLs: /api/manager/...).
*/

// Manager Dashboard (spec §4.5)
Route::get('/dashboard/summary',   [ManagerDashboardController::class, 'getSummary']);
Route::get('/dashboard/analytics', [ManagerDashboardController::class, 'getAnalytics']);

// Announcement read-state — same controller the employee portal uses (Decision 8, Option B)
Route::post('/announcements/{id}/read', [AnnouncementController::class, 'markAsRead']);

Route::get('/getApprovalRequest', [ApprovalRequestController::class, 'index']);
Route::post('/approveRequest', [ApprovalRequestController::class, 'store']);
Route::get('/getCancellationRequest', [ApprovalRequestController::class, 'getCancellations']);
Route::post('/approveCancellation', [ApprovalRequestController::class, 'approveCancellation']);

// My Team Dashboard Routes
Route::get('/myteam/departments', [MyTeamController::class, 'getDepartments']);
Route::get('/myteam/attendance', [MyTeamController::class, 'getAttendanceToday']);
Route::get('/myteam/employees', [MyTeamController::class, 'getEmployeesList']);
Route::get('/myteam/timesheet', [MyTeamController::class, 'getTimesheetDetails']);
Route::get('/myteam/recent-filings', [MyTeamController::class, 'getRecentFilings']);
Route::get('/myteam/leaves-credit', [MyTeamController::class, 'getLeavesCredit']);
Route::post('/myteam/generate-schedule', [MyTeamController::class, 'generateSchedule']);
Route::post('/myteam/file-behalf', [MyTeamController::class, 'submitFilingOnBehalf']);
Route::post('/myteam/cancel-filing', [MyTeamController::class, 'cancelFiling']);

// Management Reports
Route::prefix('management-reports')->group(function() {
    Route::get('/tardiness', [ManagementReportsController::class, 'getTardiness']);
    Route::get('/undertime', [ManagementReportsController::class, 'getUndertime']);
    Route::get('/absences', [ManagementReportsController::class, 'getAbsences']);
    Route::get('/resolutions', [ManagementReportsController::class, 'getResolutions']);
    Route::post('/resolve-ticket', [ManagementReportsController::class, 'resolveTicket']);
    Route::post('/file-waiver', [ManagementReportsController::class, 'fileWaiver']);
    Route::get('/ytd', [ManagementReportsController::class, 'getYTD']);
});
