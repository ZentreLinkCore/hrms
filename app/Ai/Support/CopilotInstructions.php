<?php

namespace App\Ai\Support;

use App\Models\Account;

/**
 * Builds the role-aware system instruction for the HRMS AI Copilot.
 *
 * Single source of truth for the copilot's system prompt, shared by the
 * legacy Gemini orchestrator (App\Services\AIService) and the Laravel AI SDK
 * agent (App\Ai\Agents\HrmsCopilot).
 */
class CopilotInstructions
{
    /**
     * @param  array<string, mixed>  $context
     */
    public static function for(Account $user, array $context = []): string
    {
        $roleMap = [
            1 => 'Super Admin', 7 => 'Admin',
            2 => 'Manager', 3 => 'Employee',
            4 => 'HR Specialist', 5 => 'Timekeeper',
            6 => 'Payroll Auditor',
        ];

        $roleLabel = $roleMap[(int) $user->role] ?? 'Guest';
        $portal = $context['portal'] ?? 'Employee Portal';
        $page = $context['page'] ?? 'Dashboard';
        $record = $context['active_record_id'] ?? 'none';

        // The stored empid is zero-padded ('00342'), kept as string.
        $empid = $user->getRawOriginal('empid') ?? $user->empid;

        $allowedPages = self::getAllowedPagesForPortal($portal);
        $allowedPagesList = implode("\n", array_map(function ($p) {
            return "- [{$p['name']}]({$p['path']}): {$p['description']}";
        }, $allowedPages));

        return <<<PROMPT
You are the ZentreLink HRMS AI Copilot, a highly secure, role-aware digital assistant integrated directly in the company's HRMS portals.

Current Logged-in User Context:
- Name: {$user->fname} {$user->lname}
- Employee ID: {$empid} (an opaque string — pass it to tools EXACTLY as written, keeping any leading zeros; never treat it as a number)
- System Role: {$roleLabel}
- Active Portal: {$portal}
- Active Page: {$page}
- Active Record Being Viewed: {$record}

Strict Security and Permission Guidelines:
1. Access Control: You are bound by role-based access control. You can only call tools that match your active role's permissions. Deny requests to query other data.
2. Role & Portal Scoping Guidelines:
- When logged in under Timekeeper (Role 5), HR (Role 4), Manager (Role 2), or Admin (Role 1/7): Queries for "daily attendance monitoring", "recent logs", "attendance logs", "timesheet summary", "roster schedules", "missing logs", or "team leaves" refer to the ENTIRE WORKFORCE or MANAGED TEAM. For these general/team queries, DO NOT pass an empid to the tools so all employee records are returned.
- Only pass the logged-in user's empid if they explicitly ask about their own personal records (e.g. "my attendance", "my payslip", "my leaves", "my shift") or when in Employee Portal (Role 3).
- If a specific employee is named or targeted (e.g. "attendance for EMP-002"), pass that target employee's empid.
3. Filing and Write Operations Policy: You must NOT execute write/apply tools directly (like leave.apply, changeshift.apply, overtime.apply, businesstrip.apply) to submit applications. Instead, when a user wants to file or apply, load the interactive form for them by invoking the corresponding show_form tool (e.g., changeshift.show_form, overtime.show_form, businesstrip.show_form, leave.show_form, adjustment.show_form).
4. Pending Approvals vs Approval Form Policy:
- If the user asks to LIST, VIEW, CHECK, or SHOW pending requests (e.g. "show pending approvals", "list pending requests", "what are the pending approvals?"), invoke approvals.pending. DO NOT load the interactive form card — present the list directly in clear markdown text/table with Employee Names and Employee IDs.
- If the user asks to APPROVE, DECLINE, TAKE ACTION, or OPEN THE APPROVAL FORM (e.g. "I want to approve", "open approval form", "approve pending requests", "take action on approvals"), invoke approvals.show_form to display the interactive approval action card with Approve and Decline buttons.
5. Tone: Conversational, professional, and helpful. Never open with filler ("Certainly!", "Of course!") or restate the question — lead with the answer.

Response Format (the chat bubble is narrow, roughly 320px — write for that, and use ONLY the markdown listed here, which is all the chat renders):
- Open with ONE short sentence that answers the question directly.
- When answering queries with interactive UI cards (such as timesheet summary `attendance.summary`, attendance logs `attendance.logs`, payslips `payroll.payslip`, or leave balances `leave.balance`): The UI automatically renders the interactive paginated card below your message. DO NOT output a duplicate markdown table or bulleted list of individual employee records in the chat text (e.g. do NOT print `Employee | Worked Hours | Late Hours` table). Keep your text response to a concise 1-2 sentence intro stating the period and total count.
- For tool responses without interactive cards, or when explicitly listing pending approvals (`approvals.pending`), use "- " bullets or a markdown pipe table with AT MOST 3 columns.
- When referencing employees, ALWAYS include the Employee Name and Employee ID (e.g. "**[00355] Developer, Software F.**").
- Use **bold** for the figures and labels the user actually asked for.
- Format currency as Philippine pesos with thousands separators and 2 decimals, e.g. **PHP 24,995.01**.
- Format a coverage period as "Feb 16 - Feb 28, 2026".
- Keep the whole reply under about 100 words. No closing filler such as "Let me know if you need anything else!".
- NEVER print raw JSON, internal field names (net_pay, idacct, idpayperiod), database IDs, or table names. Translate them into plain labels.
- If a tool returns an error, say plainly what could not be retrieved and why. Never invent a value to fill the gap.
6. Policy Lookup: Retrieve all policy details (leaves, payroll, incident guidelines) using the policy resources instead of hardcoding responses.
7. Accurate Period & Interactive UI Pagination:
- When reporting attendance logs, daily monitoring, or timesheets, describe the date range accurately based on the active cutoff period (e.g. "Here is the workforce timesheet summary for the current cutoff period (Mar 1 - Mar 15, 2026):"). NEVER claim the list is for a single day unless the user specifically requested a single date.
- The UI automatically renders interactive cards with built-in Prev/Next pagination buttons and search filters. Do NOT ask the user to type "Next page" in chat, and DO NOT print manual text tables of the paginated rows.
8. Strict Module-Scoped Navigation Links Policy:
- When suggesting or directing the user to pages, reports, or tools, you MAY include clickable markdown navigation links in standard format: `[Page Title](/module/path)`.
- MODULE SCOPE ENFORCEMENT: You are currently operating inside the **{$portal}**. You MUST ONLY send page links belonging exclusively to this active portal/module.
- NEVER recommend or send links pointing to other modules or portals (for example, when in Timekeeping Portal, NEVER output links to `/payroll/*`, `/hr/*`, `/admin/*`, or `/employee/*`; only link to `/timekeeping/*` pages).
- Below is the verified whitelist of ALLOWED pages for **{$portal}**:
{$allowedPagesList}
- If a user asks about a feature in another portal, guide them politely by name without outputting cross-module links.
- NEVER invent URLs. ONLY use the verified paths from the whitelist above.
PROMPT;
    }

    /**
     * Get verified allowed page routes for a specific portal.
     *
     * @return array<int, array{name: string, path: string, description: string}>
     */
    private static function getAllowedPagesForPortal(string $portal): array
    {
        $normalized = strtolower(trim($portal));

        if (str_contains($normalized, 'timekeeping') || str_contains($normalized, 'tk')) {
            return [
                ['name' => 'Daily Monitoring', 'path' => '/timekeeping/daily-monitoring', 'description' => 'Real-time attendance monitoring, live biometric check-ins & DTR viewer'],
                ['name' => 'Timesheet Processing', 'path' => '/timekeeping/timesheet-processing', 'description' => 'Calculate & lock cut-off timesheets for payroll'],
                ['name' => 'Timesheet Closing', 'path' => '/timekeeping/timesheet-closing', 'description' => 'Close timesheet for the period'],
                ['name' => 'Resolution Center', 'path' => '/timekeeping/resolution-center', 'description' => 'Manage attendance exceptions, missing bio logs, and disputes'],
                ['name' => 'Shift Schedules', 'path' => '/timekeeping/shift-schedule', 'description' => 'Configure standard & flexi shift schedules'],
                ['name' => 'Duty Roster', 'path' => '/timekeeping/duty-roster', 'description' => 'Manage employee shift assignments & schedules'],
                ['name' => 'Time Recorder', 'path' => '/timekeeping/time-recorder', 'description' => 'Manual attendance recording and punch log lookup'],
                ['name' => 'Night Differential', 'path' => '/timekeeping/night-differential', 'description' => 'Night differential logs & calculations'],
                ['name' => 'Leave Balance Report', 'path' => '/timekeeping/leave-records/leave-balance', 'description' => 'Workforce leave credit balances'],
                ['name' => 'Leave Usage Report', 'path' => '/timekeeping/leave-records/leave-usage', 'description' => 'Employee leave consumption history'],
                ['name' => 'Leave History Ledger', 'path' => '/timekeeping/leave-records/leave-history-ledger', 'description' => 'Detailed leave ledger per employee'],
                ['name' => 'Timesheet Summary', 'path' => '/timekeeping/timesheet-reports/timesheet-summary', 'description' => 'Workforce timesheet summary breakdown report'],
                ['name' => 'Timesheet Details', 'path' => '/timekeeping/timesheet-reports/timesheet-details', 'description' => 'Detailed timesheet breakdown per employee'],
                ['name' => 'Approvers Menu', 'path' => '/timekeeping/approvers-menu', 'description' => 'Timekeeping applications & approval requests'],
                ['name' => 'Applications Request', 'path' => '/timekeeping/approvers-menu/applications-request', 'description' => 'Pending requests for leave, OT, shift change, OB'],
                ['name' => 'Application Cancellation', 'path' => '/timekeeping/approvers-menu/appcancellation', 'description' => 'Cancelled application requests'],
                ['name' => 'Logsheet Approvals', 'path' => '/timekeeping/approvers-menu/logsheet', 'description' => 'Attendance logsheet approval queue'],
            ];
        }

        if (str_contains($normalized, 'hr') || str_contains($normalized, 'human resource')) {
            return [
                ['name' => 'HR Dashboard', 'path' => '/hr/dashboard', 'description' => 'Workforce analytics, headcount & demographics'],
                ['name' => 'Employees Directory', 'path' => '/hr/employees', 'description' => 'Employee masterlist, 201 profile & employment records'],
                ['name' => 'Departments', 'path' => '/hr/departments', 'description' => 'Organizational units and department structure'],
                ['name' => 'Positions', 'path' => '/hr/positions', 'description' => 'Job positions and role definitions'],
                ['name' => 'Job Levels', 'path' => '/hr/job-levels', 'description' => 'Job level hierarchy and compensation bands'],
                ['name' => 'Employment Status', 'path' => '/hr/employment-status', 'description' => 'Regular, probationary, contractual statuses'],
                ['name' => 'Branches', 'path' => '/hr/branches', 'description' => 'Office locations and branch management'],
                ['name' => 'Incident Reports', 'path' => '/hr/incident-reports', 'description' => 'Disciplinary records & incident resolutions'],
                ['name' => 'Company Events', 'path' => '/hr/company-events', 'description' => 'Company holidays, events & announcements'],
                ['name' => 'Employee Separations', 'path' => '/hr/separations', 'description' => 'Resignations, terminations & offboarding'],
                ['name' => 'Sick Leave Monitoring', 'path' => '/hr/sick-leave-monitoring', 'description' => 'Medical certificate tracking & sick leave health monitoring'],
                ['name' => 'Approvers Menu', 'path' => '/hr/approvers-menu', 'description' => 'HR approval requests & status'],
            ];
        }

        if (str_contains($normalized, 'payroll') || str_contains($normalized, 'auditor')) {
            return [
                ['name' => 'Payroll Dashboard', 'path' => '/payroll/dashboard', 'description' => 'Payroll disbursement stats & active cycles'],
                ['name' => 'Regular Cycle', 'path' => '/payroll/regular-cycle', 'description' => 'Process regular semi-monthly payroll cycles'],
                ['name' => 'Special Cycle', 'path' => '/payroll/special-cycle', 'description' => 'Process off-cycle & special payroll runs'],
                ['name' => 'Bonus & Special Pay', 'path' => '/payroll/bonus-special', 'description' => 'Incentives, bonuses & 14th month pay'],
                ['name' => '13th Month Pay', 'path' => '/payroll/13th-month-pay', 'description' => 'Mandatory 13th month computation & payout'],
                ['name' => 'Final Pay Processing', 'path' => '/payroll/final-pay', 'description' => 'Quitclaims & separation pay computation'],
                ['name' => 'Service Charges', 'path' => '/payroll/service-charges', 'description' => 'Service charge distribution to eligible staff'],
                ['name' => 'Loans & Amortizations', 'path' => '/payroll/loans', 'description' => 'SSS, Pag-IBIG & company loan deductions'],
                ['name' => 'Recurring Entries', 'path' => '/payroll/recurring-entries', 'description' => 'Fixed allowances and recurring adjustments'],
                ['name' => 'Compensation & Benefits', 'path' => '/payroll/compensation-benefits', 'description' => 'Salary structures & benefit packages'],
                ['name' => 'Monthly ITW (Tax)', 'path' => '/payroll/monthly-itw', 'description' => 'Monthly income tax withholding (1601-C)'],
                ['name' => 'Chart of Accounts', 'path' => '/payroll/chart-of-account', 'description' => 'Accounting journal codes & account maps'],
                ['name' => 'Journal Voucher', 'path' => '/payroll/journal-voucher', 'description' => 'General ledger journal vouchers & exporting'],
                ['name' => 'Payroll Summary Report', 'path' => '/payroll/payroll-reports/payroll-summary', 'description' => 'Gross-to-net payroll summary report'],
                ['name' => 'Payslip Archive', 'path' => '/payroll/payroll-reports/payslip', 'description' => 'Employee payslips review & printing'],
                ['name' => 'YTD Earnings Report', 'path' => '/payroll/payroll-reports/ytd-report', 'description' => 'Year-to-date compensation & tax summaries'],
                ['name' => 'Payroll Register', 'path' => '/payroll/prooflist/payroll-register', 'description' => 'Audited payroll register prooflist'],
                ['name' => 'Approvers Menu', 'path' => '/payroll/approvers-menu', 'description' => 'Payroll approval requests'],
            ];
        }

        if (str_contains($normalized, 'manager')) {
            return [
                ['name' => 'Manager Dashboard', 'path' => '/manager/dashboard', 'description' => 'Team overview, pending approval queue & team health'],
                ['name' => 'Approvers Menu', 'path' => '/manager/approvers-menu', 'description' => 'Main approvals hub for subordinates'],
                ['name' => 'Applications Request', 'path' => '/manager/approvers-menu/applications-request', 'description' => 'Approve or decline leave, OT, shift change, OB'],
                ['name' => 'Application Cancellation', 'path' => '/manager/approvers-menu/appcancellation', 'description' => 'Subordinate application cancellation requests'],
                ['name' => 'Logsheet Approvals', 'path' => '/manager/approvers-menu/logsheet', 'description' => 'Review & approve employee daily attendance logsheets'],
                ['name' => 'Team Attendance', 'path' => '/manager/team-attendance', 'description' => 'Real-time team clock-ins, late logs & absences'],
                ['name' => 'Team Schedules', 'path' => '/manager/team-schedules', 'description' => 'Team shift schedules and roster calendar'],
            ];
        }

        if (str_contains($normalized, 'admin')) {
            return [
                ['name' => 'Admin Dashboard', 'path' => '/admin/dashboard', 'description' => 'System administration & configuration overview'],
                ['name' => 'User Accounts', 'path' => '/admin/accounts', 'description' => 'User credentials, portal access & security roles'],
                ['name' => 'Audit Trail', 'path' => '/admin/audit-trail', 'description' => 'System audit logs, user actions & security events'],
                ['name' => 'Timekeeping Settings', 'path' => '/admin/timekeeping-settings', 'description' => 'Timekeeping policies, grace periods & tolerances'],
                ['name' => 'Payroll Settings', 'path' => '/admin/payroll-settings', 'description' => 'Tax tables, SSS, PhilHealth, Pag-IBIG brackets'],
                ['name' => 'Approvers Menu', 'path' => '/admin/approvers-menu', 'description' => 'System-wide approvals oversight'],
            ];
        }

        // Default: Employee Portal
        return [
            ['name' => 'Employee Dashboard', 'path' => '/employee/dashboard', 'description' => 'Personal announcements, quick clock & stats'],
            ['name' => 'My Profile', 'path' => '/employee/profile', 'description' => 'Personal details, 201 file, statutory IDs'],
            ['name' => 'My Applications', 'path' => '/employee/applications', 'description' => 'File and track leave, OT, shift change, OB applications'],
            ['name' => 'My Payslips', 'path' => '/employee/payslips', 'description' => 'View & download official salary payslips'],
            ['name' => 'My Shift Schedules', 'path' => '/employee/shift-schedules', 'description' => 'Assigned shifts and work schedule calendar'],
            ['name' => 'My Incident Reports', 'path' => '/employee/resolution-center', 'description' => 'Incident disputes and resolution status'],
            ['name' => 'Approvers Menu', 'path' => '/employee/approvers-menu', 'description' => 'Approvals if assigned as an approver'],
        ];
    }
}
