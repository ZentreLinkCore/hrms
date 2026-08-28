import { ref } from 'vue';

export interface SidebarItem {
  name: string;
  icon?: string;
  route?: string;
  id?: string;
  routePrefix?: string;
  startsWith?: string;
  children?: { name: string; route: string }[];
}

export interface SidebarMenuSection {
  name: string;
  condition?: (user: any) => boolean;
  items: SidebarItem[];
}

export function useSidebarLinks() {
  const sidebarLinks = ref<Record<string, { menu: SidebarMenuSection[] }>>({
    employee: {
      menu: [
        {
          name: "Main",
          items: [
            { name: "Dashboard", icon: "fas fa-home", route: "/employee/dashboard" },
          ]
        },
        {
          name: "Profile",
          items: [
            { name: "Profile & Account", icon: "fas fa-id-card", route: "/employee/profile" },
          ]
        },
        {
          name: "Approvals List",
          condition: (user: any) => user?.approver === true,
          items: [
            {
              name: "Approvers Menu",
              icon: "fas fa-check-circle",
              id: "appmenu",
              routePrefix: "/employee/approvers-menu",
              children: [
                { name: "Logsheet", route: "/employee/approvers-menu/logsheet" },
                { name: "Applications Request", route: "/employee/approvers-menu/applications-request" },
                { name: "Cancellation", route: "/employee/approvers-menu/appcancellation" },
              ]
            }
          ]
        },
        {
          name: "Timekeeping Records",
          items: [
            { name: "Calendar", icon: "fas fa-calendar", route: "/employee/calendar" },
            { name: "Timesheet Details", icon: "fas fa-clock", route: "/employee/timesheet-details" },
            { name: "Timekeeping Applications", icon: "fas fa-file-alt", route: "/employee/timekeeping-applications" },
          ]
        },
        {
          name: "Status",
          items: [
            { name: "Application Status", icon: "fas fa-info-circle", route: "/employee/application-status" },
          ]
        },
        {
          name: "Compensation",
          items: [
            { name: "Pay Slip", icon: "fas fa-money-check-alt", route: "/employee/payslip" },
            { name: "Loans", icon: "fas fa-hand-holding-usd", route: "/employee/loans" },
            { name: "Compensation and Benefits", icon: "fas fa-gift", route: "/employee/compensation-and-benefits" },
            { name: "Year to Date", icon: "fas fa-calendar-check", route: "/employee/year-to-date" },
          ]
        },
        {
          name: "Announcement",
          items: [
            { name: "Announcement", icon: "fas fa-bullhorn", route: "/employee/announcement" },
          ]
        },
      ]
    },
    manager: {
      menu: [
        {
          name: "Main",
          items: [
            { name: "Dashboard", icon: "fas fa-home", route: "/manager/dashboard" },
          ]
        },
        {
          name: "Approvals List",
          condition: (user: any) => user?.approver === true,
          items: [
            {
              name: "Approvers Menu", icon: "fas fa-check-circle",
              id: "appmenu", routePrefix: "/manager/approvers-menu",
              children: [
                { name: "Logsheet", route: "/manager/approvers-menu/logsheet" },
                { name: "Applications Request", route: "/manager/approvers-menu/applications-request" },
                { name: "Cancellation", route: "/manager/approvers-menu/appcancellation" },
              ]
            }
          ]
        },
        {
          name: "Manager Access",
          items: [
            {
              name: "My Team", icon: "fas fa-user-friends",
              id: "myTeam", routePrefix: "/manager/myteam",
              children: [
                { name: "My Team Attendance", route: "/manager/myteam/attendance" },
                { name: "My Team Timesheet", route: "/manager/myteam/timesheet" },
                { name: "Filing in Behalf", route: "/manager/myteam/filing-in-behalf" },
              ]
            },
            {
              name: "Staff Schedule", icon: "fas fa-users",
              id: "staffMenu", routePrefix: "/manager/staff-schedule",
              children: [
                { name: "Duty Roster", route: "/manager/staff-scheduler/duty-roster" },
                { name: "Duty Roster Scheduler", route: "/manager/staff-scheduler/duty-roster-schedule" },
                { name: "Scheduler Uploader", route: "/manager/staff-scheduler/scheduler-uploader" },
              ]
            },
            {
              name: "Management Reports", icon: "fas fa-chart-line",
              id: "managementReport", routePrefix: "/manager/management-reports",
              children: [
                { name: "Tardiness Report", route: "/manager/management-reports/tardiness-report" },
                { name: "Undertime Report", route: "/manager/management-reports/undertime-report" },
                { name: "Absences Report", route: "/manager/management-reports/absences-report" },
                { name: "Resolution Center", route: "/manager/management-reports/resolution-report" },
                { name: "YTD Statistics", route: "/manager/management-reports/ytd-statistics" },
              ]
            },
          ]
        },
      ]
    },
    hr: {
      menu: [
        {
          name: "Main",
          items: [
            { name: "Dashboard", icon: "fas fa-home", route: "/hr/dashboard" },
            { name: "Employees", icon: "fas fa-user-friends", route: "/hr/employees", startsWith: "/hr/employees" },
          ]
        },
        {
          name: "Employee Records",
          items: [
            { name: "Separation", icon: "fas fa-user-slash", route: "/hr/separations" },
          ]
        },
        {
          name: "Approvals List",
          condition: (user: any) => user?.approver === true,
          items: [
            {
              name: "Approvers Menu",
              icon: "fas fa-check-circle",
              id: "appmenu",
              routePrefix: "/hr/approvers-menu",
              children: [
                { name: "Logsheet", route: "/hr/approvers-menu/logsheet" },
                { name: "Applications Request", route: "/hr/approvers-menu/applications-request" },
                { name: "Cancellation", route: "/hr/approvers-menu/appcancellation" },
              ]
            }
          ]
        },
        {
          name: "Reports",
          items: [
            { name: "Employee Masterlist", icon: "fas fa-list", route: "/hr/employee-masterlist" },
            { name: "Masterfile Reports", icon: "fas fa-file-alt", route: "/hr/masterfile-report" },
            { name: "Employment Record", icon: "fas fa-id-card", route: "/hr/employment-record" },
            { name: "Daily Temperature", icon: "fa fa-thermometer-empty", route: "/hr/daily-temperature" },
          ]
        },
        {
          name: "Organizational Data",
          items: [
            { name: "Structure", icon: "fas fa-sitemap", route: "/hr/structure" },
            { name: "Company Profile", icon: "fas fa-building", route: "/hr/company-profile" },
            { name: "Business Units", icon: "fas fa-briefcase", route: "/hr/business-units" },
            { name: "Position", icon: "fas fa-user-tie", route: "/hr/position" },
          ]
        },
        {
          name: "Transaction",
          items: [
            { name: "Transaction Logs", icon: "fas fa-exchange-alt", route: "/hr/transaction-logs" },
          ]
        },
        {
          name: "Health & Safety",
          items: [
            { name: "Sick Leave Monitoring", icon: "fas fa-notes-medical", route: "/hr/sick-leave-monitoring" },
            { name: "Incident Report", icon: "fas fa-exclamation-triangle", route: "/hr/incident-reports" },
          ]
        },
        {
          name: "Maintenance",
          items: [
            { name: "Device Management", icon: "fas fa-tools", route: "/hr/device-management" },
          ]
        },
        {
          name: "Activity",
          items: [
            { name: "Company Activities/Events", icon: "fas fa-calendar-alt", route: "/hr/company-events" },
          ]
        },
      ]
    },
    timekeeping: {
      menu: [
        {
          name: "Main",
          items: [
            { name: "Dashboard", icon: "fas fa-home", route: "/timekeeping/dashboard" },
          ]
        },
        {
          name: "Approvals List",
          condition: (user: any) => user?.approver === true,
          items: [
            {
              name: "Approvers Menu", icon: "fas fa-check-circle",
              id: "appmenu", routePrefix: "/timekeeping/approvers-menu",
              children: [
                { name: "Logsheet", route: "/timekeeping/approvers-menu/logsheet" },
                { name: "Applications Request", route: "/timekeeping/approvers-menu/applications-request" },
                { name: "Cancellation", route: "/timekeeping/approvers-menu/appcancellation" },
              ]
            }
          ]
        },
        {
          name: "Timekeeping Processing",
          items: [
            { name: "Timesheet Processing", icon: "fas fa-clock", route: "/timekeeping/timesheet-processing" },
            { name: "Final Pay Processing", icon: "fas fa-money-check-alt", route: "/timekeeping/final-pay-processing" },
            { name: "Timesheet Closing", icon: "fas fa-folder", route: "/timekeeping/timesheet-closing" },
            { name: "Duty Roster", icon: "fas fa-calendar-alt", route: "/timekeeping/duty-roster" },
            { name: "Leave Conversion", icon: "fas fa-calendar-alt", route: "/timekeeping/leave-conversion" },
          ]
        },
        {
          name: "Application",
          items: [
            { name: "Applications", icon: "fas fa-clipboard", route: "/timekeeping/applications" },
          ]
        },
        {
          name: "Reports",
          items: [
            { name: "Timesheet Reports", icon: "fas fa-file-alt", route: "/timekeeping/timesheet-reports" },
            { name: "Timesheet Adjustment", icon: "fas fa-edit", route: "/timekeeping/timesheet-adjustment" },
            { name: "Leave Records", icon: "fas fa-calendar-alt", route: "/timekeeping/leave-records" },
            { name: "Daily Monitoring", icon: "fas fa-chart-line", route: "/timekeeping/daily-monitoring" },
            { name: "Resolution Center", icon: "fas fa-tools", route: "/timekeeping/resolution-center" },
            { name: "Transaction Logs", icon: "fas fa-exchange-alt", route: "/timekeeping/transaction-logs" },
          ]
        },
        {
          name: "Timekeeping Setup",
          items: [
            { name: "Calendar Schedule", icon: "fas fa-calendar", route: "/timekeeping/calendar-schedule" },
            { name: "Holidays", icon: "fas fa-holly-berry", route: "/timekeeping/holidays" },
            { name: "Shift Schedule", icon: "fas fa-clock", route: "/timekeeping/shift-schedule" },
            { name: "Leave Master", icon: "fas fa-user-clock", route: "/timekeeping/leave-master" },
            { name: "Night Differential", icon: "fas fa-moon", route: "/timekeeping/night-differential" },
            { name: "Time Recorder", icon: "fas fa-stopwatch", route: "/timekeeping/time-recorder" },
          ]
        },
      ]
    },
    payroll: {
      menu: [
        {
          name: "Main",
          items: [
            { name: "Dashboard", icon: "fas fa-home", route: "/payroll/dashboard" },
          ]
        },
        {
          name: "Approvals List",
          condition: (user: any) => user?.approver === true,
          items: [
            {
              name: "Approvers Menu", icon: "fas fa-check-circle",
              id: "appmenu", routePrefix: "/payroll/approvers-menu",
              children: [
                { name: "Logsheet", route: "/payroll/approvers-menu/logsheet" },
                { name: "Applications Request", route: "/payroll/approvers-menu/applications-request" },
                { name: "Cancellation", route: "/payroll/approvers-menu/appcancellation" },
              ]
            }
          ]
        },
        {
          name: "Payroll Processing",
          items: [
            { name: "Regular Cycle", icon: "fas fa-sync-alt", route: "/payroll/regular-cycle" },
            { name: "Payroll Closing", icon: "fas fa-lock", route: "/payroll/payroll-closing" },
            { name: "13th Month Pay", icon: "fas fa-calendar-check", route: "/payroll/13th-month-pay" },
            // Retro Active and Special Pay are intentionally embedded inside the Regular Cycle tab bar
            // instead of separate sidebar items. The underlying routes still exist for direct links.
            { name: "Final Pay", icon: "fas fa-hand-holding-usd", route: "/payroll/final-pay" },
            { name: "Year End", icon: "fas fa-calendar-alt", route: "/payroll/year-end" },
          ]
        },
        {
          name: "Entries",
          items: [
            { name: "Payroll Entries", icon: "fas fa-file-signature", route: "/payroll/payroll-entries" },
          ]
        },
        {
          name: "Reports",
          items: [
            { name: "Timekeeping Reports", icon: "fas fa-clock", route: "/payroll/timekeeping-reports" },
            { name: "Timesheet Adjustment", icon: "fas fa-edit", route: "/payroll/timesheet-adjustment" },
            { name: "Payroll Reports", icon: "fas fa-file-alt", route: "/payroll/payroll-reports" },
            { name: "Prooflist", icon: "fas fa-list-alt", route: "/payroll/prooflist" },
            { name: "Transaction Logs", icon: "fas fa-exchange-alt", route: "/payroll/transaction-logs" },
            { name: "Journal Voucher", icon: "fas fa-book", route: "/payroll/journal-voucher" },
          ]
        },
        {
          name: "Government Routines",
          items: [
            { name: "Government Compliance", icon: "fas fa-landmark", route: "/payroll/government-routines" },
          ]
        },
        {
          name: "Maintenance",
          items: [
            { name: "Payroll Periods", icon: "fas fa-calendar-alt", route: "/payroll/payroll-periods" },
            { name: "Payroll Groups", icon: "fas fa-users", route: "/payroll/payroll-groups" },
            { name: "Bank List", icon: "fas fa-university", route: "/payroll/bank-list" },
            { name: "Overtime Rates", icon: "fas fa-business-time", route: "/payroll/overtime-rates" },
          ]
        },
        {
          name: "Account Classification",
          items: [
            { name: "Loan Types", icon: "fas fa-hand-holding", route: "/payroll/loan-types" },
            { name: "Transaction Class", icon: "fas fa-exchange-alt", route: "/payroll/transaction-class" },
            { name: "Transaction Types", icon: "fas fa-tags", route: "/payroll/transaction-types" },
            { name: "Chart of Account", icon: "fas fa-chart-pie", route: "/payroll/chart-of-account" },
          ]
        },
      ]
    },
    admin: {
      menu: [
        {
          name: "Dashboard",
          items: [
            { name: "Admin Dashboard", icon: "fas fa-tachometer-alt", route: "/admin/dashboard" },
            { name: "System Overview", icon: "fas fa-chart-pie", route: "/admin/dashboard/system-overview" },
            { name: "Recent Activities", icon: "fas fa-history", route: "/admin/dashboard/recent-activities" },
            { name: "System Status", icon: "fas fa-server", route: "/admin/dashboard/system-status" },
            { name: "Quick Actions", icon: "fas fa-bolt", route: "/admin/dashboard/quick-actions" },
          ]
        },
        {
          name: "User & Access Management",
          items: [
            { name: "Users", icon: "fas fa-users", route: "/admin/users" },
            { name: "Roles", icon: "fas fa-user-shield", route: "/admin/roles" },
            { name: "Permissions", icon: "fas fa-key", route: "/admin/permissions" },
            { name: "Portal Access", icon: "fas fa-door-open", route: "/admin/portal-access" },
            { name: "Login History", icon: "fas fa-user-clock", route: "/admin/login-history" },
            { name: "Active Sessions", icon: "fas fa-desktop", route: "/admin/active-sessions" },
          ]
        },
        {
          name: "Organization Setup",
          items: [
            { name: "Company Information", icon: "fas fa-building", route: "/admin/organization/company-info" },
            { name: "Branches", icon: "fas fa-code-branch", route: "/admin/organization/branches" },
            { name: "Departments", icon: "fas fa-sitemap", route: "/admin/organization/departments" },
            { name: "Sections", icon: "fas fa-layer-group", route: "/admin/organization/sections" },
            { name: "Teams", icon: "fas fa-users-cog", route: "/admin/organization/teams" },
            { name: "Cost Centers", icon: "fas fa-calculator", route: "/admin/organization/cost-centers" },
            { name: "Job Positions", icon: "fas fa-user-tie", route: "/admin/organization/job-positions" },
            { name: "Job Levels", icon: "fas fa-level-up-alt", route: "/admin/organization/job-levels" },
            { name: "Employment Types", icon: "fas fa-briefcase", route: "/admin/organization/employment-types" },
            { name: "Employment Status", icon: "fas fa-user-check", route: "/admin/organization/employment-status" },
            { name: "Employee Categories", icon: "fas fa-tags", route: "/admin/organization/employee-categories" },
            { name: "Work Locations", icon: "fas fa-map-marker-alt", route: "/admin/organization/work-locations" },
          ]
        },
        {
          name: "Policy Management",
          items: [
            {
              name: "Timekeeping Policies",
              icon: "fas fa-clock",
              id: "tkPolicies",
              routePrefix: "/admin/policies/timekeeping",
              children: [
                { name: "Attendance Policy", route: "/admin/policies/timekeeping/attendance" },
                { name: "Shift Policy", route: "/admin/policies/timekeeping/shift" },
                { name: "Break Policy", route: "/admin/policies/timekeeping/break" },
                { name: "Grace Period Policy", route: "/admin/policies/timekeeping/grace-period" },
                { name: "Late Policy", route: "/admin/policies/timekeeping/late" },
                { name: "Undertime Policy", route: "/admin/policies/timekeeping/undertime" },
                { name: "Overtime Policy", route: "/admin/policies/timekeeping/overtime" },
                { name: "Night Premium Policy", route: "/admin/policies/timekeeping/night-premium" },
                { name: "Holiday Work Policy", route: "/admin/policies/timekeeping/holiday-work" },
                { name: "Rest Day Policy", route: "/admin/policies/timekeeping/rest-day" },
                { name: "Missing Log Policy", route: "/admin/policies/timekeeping/missing-log" },
                { name: "Schedule Change Policy", route: "/admin/policies/timekeeping/schedule-change" },
              ]
            },
            {
              name: "Leave Policies",
              icon: "fas fa-calendar-minus",
              id: "leavePolicies",
              routePrefix: "/admin/policies/leave",
              children: [
                { name: "Leave Types", route: "/admin/policies/leave/types" },
                { name: "Leave Accrual Rules", route: "/admin/policies/leave/accrual-rules" },
                { name: "Leave Credit Rules", route: "/admin/policies/leave/credit-rules" },
                { name: "Leave Conversion Rules", route: "/admin/policies/leave/conversion-rules" },
                { name: "Leave Carry Over Rules", route: "/admin/policies/leave/carry-over-rules" },
                { name: "Leave Expiration Rules", route: "/admin/policies/leave/expiration-rules" },
                { name: "Leave Eligibility Rules", route: "/admin/policies/leave/eligibility-rules" },
              ]
            },
            {
              name: "Payroll Policies",
              icon: "fas fa-file-invoice-dollar",
              id: "payrollPolicies",
              routePrefix: "/admin/policies/payroll",
              children: [
                { name: "Payroll Calendar", route: "/admin/policies/payroll/calendar" },
                { name: "Payroll Frequency", route: "/admin/policies/payroll/frequency" },
                { name: "Pay Period Rules", route: "/admin/policies/payroll/pay-period-rules" },
                { name: "Payroll Processing Rules", route: "/admin/policies/payroll/processing-rules" },
                { name: "Salary Computation Rules", route: "/admin/policies/payroll/salary-computation-rules" },
                { name: "Overtime Computation Rules", route: "/admin/policies/payroll/overtime-computation-rules" },
                { name: "Tax Rules", route: "/admin/policies/payroll/tax-rules" },
                { name: "Contribution Rules", route: "/admin/policies/payroll/contribution-rules" },
                { name: "Deduction Rules", route: "/admin/policies/payroll/deduction-rules" },
                { name: "Allowance Rules", route: "/admin/policies/payroll/allowance-rules" },
                { name: "Benefit Rules", route: "/admin/policies/payroll/benefit-rules" },
                { name: "Loan Rules", route: "/admin/policies/payroll/loan-rules" },
                { name: "13th Month Pay Rules", route: "/admin/policies/payroll/13th-month-pay-rules" },
                { name: "Final Pay Rules", route: "/admin/policies/payroll/final-pay-rules" },
              ]
            },
            {
              name: "Employee Policies",
              icon: "fas fa-id-badge",
              id: "empPolicies",
              routePrefix: "/admin/policies/employee",
              children: [
                { name: "Probation Policy", route: "/admin/policies/employee/probation" },
                { name: "Regularization Policy", route: "/admin/policies/employee/regularization" },
                { name: "Promotion Policy", route: "/admin/policies/employee/promotion" },
                { name: "Transfer Policy", route: "/admin/policies/employee/transfer" },
                { name: "Resignation Policy", route: "/admin/policies/employee/resignation" },
                { name: "Separation Policy", route: "/admin/policies/employee/separation" },
                { name: "Rehire Policy", route: "/admin/policies/employee/rehire" },
              ]
            }
          ]
        },
        {
          name: "Workflow Management",
          items: [
            { name: "Approval Workflow", icon: "fas fa-project-diagram", route: "/admin/workflows/approval-workflow" },
            { name: "Approval Levels", icon: "fas fa-layer-group", route: "/admin/workflows/approval-levels" },
            { name: "Approval Rules", icon: "fas fa-gavel", route: "/admin/workflows/approval-rules" },
            { name: "Leave Approval Flow", icon: "fas fa-calendar-check", route: "/admin/workflows/leave-approval-flow" },
            { name: "Overtime Approval Flow", icon: "fas fa-business-time", route: "/admin/workflows/overtime-approval-flow" },
            { name: "Schedule Change Flow", icon: "fas fa-calendar-alt", route: "/admin/workflows/schedule-change-flow" },
            { name: "Loan Approval Flow", icon: "fas fa-hand-holding-usd", route: "/admin/workflows/loan-approval-flow" },
            { name: "Employee Update Flow", icon: "fas fa-user-edit", route: "/admin/workflows/employee-update-flow" },
            { name: "Approval Delegation", icon: "fas fa-user-friends", route: "/admin/workflows/approval-delegation" },
            { name: "Escalation Rules", icon: "fas fa-level-up-alt", route: "/admin/workflows/escalation-rules" },
            { name: "Reminder Rules", icon: "fas fa-bell", route: "/admin/workflows/reminder-rules" },
          ]
        },
        {
          name: "Calendar & Schedule Setup",
          items: [
            { name: "Company Calendar", icon: "fas fa-calendar", route: "/admin/schedules/company-calendar" },
            { name: "Working Days", icon: "fas fa-calendar-day", route: "/admin/schedules/working-days" },
            { name: "Holidays", icon: "fas fa-holly-berry", route: "/admin/schedules/holidays" },
            { name: "Special Holidays", icon: "fas fa-glass-cheers", route: "/admin/schedules/special-holidays" },
            { name: "Shift Templates", icon: "fas fa-clock", route: "/admin/schedules/shift-templates" },
            { name: "Work Schedules", icon: "fas fa-tasks", route: "/admin/schedules/work-schedules" },
            { name: "Rest Day Rules", icon: "fas fa-bed", route: "/admin/schedules/rest-day-rules" },
            { name: "Flexible Schedule Rules", icon: "fas fa-sliders-h", route: "/admin/schedules/flexible-schedule-rules" },
          ]
        },
        {
          name: "Master Data / Reference Data",
          items: [
            {
              name: "Employee Reference Data",
              icon: "fas fa-address-book",
              id: "empRefData",
              routePrefix: "/admin/master-data/employee",
              children: [
                { name: "Civil Status", route: "/admin/master-data/employee/civil-status" },
                { name: "Gender", route: "/admin/master-data/employee/gender" },
                { name: "Nationality", route: "/admin/master-data/employee/nationality" },
                { name: "Religion", route: "/admin/master-data/employee/religion" },
                { name: "Blood Type", route: "/admin/master-data/employee/blood-type" },
                { name: "Education Level", route: "/admin/master-data/employee/education-level" },
                { name: "Skills", route: "/admin/master-data/employee/skills" },
                { name: "Certifications", route: "/admin/master-data/employee/certifications" },
              ]
            },
            {
              name: "Payroll Reference Data",
              icon: "fas fa-coins",
              id: "payrollRefData",
              routePrefix: "/admin/master-data/payroll",
              children: [
                { name: "Allowance Types", route: "/admin/master-data/payroll/allowance-types" },
                { name: "Deduction Types", route: "/admin/master-data/payroll/deduction-types" },
                { name: "Loan Types", route: "/admin/master-data/payroll/loan-types" },
                { name: "Benefit Types", route: "/admin/master-data/payroll/benefit-types" },
                { name: "Contribution Types", route: "/admin/master-data/payroll/contribution-types" },
              ]
            },
            {
              name: "Timekeeping Reference Data",
              icon: "fas fa-user-clock",
              id: "tkRefData",
              routePrefix: "/admin/master-data/timekeeping",
              children: [
                { name: "Attendance Status", route: "/admin/master-data/timekeeping/attendance-status" },
                { name: "Leave Status", route: "/admin/master-data/timekeeping/leave-status" },
                { name: "Overtime Types", route: "/admin/master-data/timekeeping/overtime-types" },
                { name: "Holiday Types", route: "/admin/master-data/timekeeping/holiday-types" },
              ]
            }
          ]
        },
        {
          name: "Notification Management",
          items: [
            { name: "Notification Settings", icon: "fas fa-sliders-h", route: "/admin/notifications/settings" },
            { name: "Notification Rules", icon: "fas fa-tasks", route: "/admin/notifications/rules" },
            { name: "Notification Events", icon: "fas fa-calendar-check", route: "/admin/notifications/events" },
            { name: "Notification Channels", icon: "fas fa-broadcast-tower", route: "/admin/notifications/channels" },
            { name: "Email Templates", icon: "fas fa-envelope", route: "/admin/notifications/email-templates" },
            { name: "SMS Templates", icon: "fas fa-sms", route: "/admin/notifications/sms-templates" },
            { name: "Push Notification Templates", icon: "fas fa-mobile-alt", route: "/admin/notifications/push-templates" },
          ]
        },
        {
          name: "Security Management",
          items: [
            { name: "Password Policy", icon: "fas fa-key", route: "/admin/security/password-policy" },
            { name: "Session Policy", icon: "fas fa-user-clock", route: "/admin/security/session-policy" },
            { name: "Login Policy", icon: "fas fa-shield-alt", route: "/admin/security/login-policy" },
            { name: "Multi-Factor Authentication Settings", icon: "fas fa-mobile-alt", route: "/admin/security/mfa-settings" },
            { name: "Audit Trail", icon: "fas fa-clipboard-list", route: "/admin/security/audit-trail" },
            { name: "User Activity Logs", icon: "fas fa-history", route: "/admin/security/user-activity-logs" },
            { name: "Data Change Logs", icon: "fas fa-exchange-alt", route: "/admin/security/data-change-logs" },
            { name: "Deleted Records", icon: "fas fa-trash-alt", route: "/admin/security/deleted-records" },
          ]
        },
        {
          name: "Integration Management",
          items: [
            { name: "API Management", icon: "fas fa-cogs", route: "/admin/integrations/api-management" },
            { name: "API Keys", icon: "fas fa-key", route: "/admin/integrations/api-keys" },
            { name: "API Clients", icon: "fas fa-laptop-code", route: "/admin/integrations/api-clients" },
            { name: "API Logs", icon: "fas fa-terminal", route: "/admin/integrations/api-logs" },
            { name: "Email Configuration", icon: "fas fa-mail-bulk", route: "/admin/integrations/email-config" },
            { name: "SMS Gateway", icon: "fas fa-comment-dots", route: "/admin/integrations/sms-gateway" },
            { name: "Storage Configuration", icon: "fas fa-hdd", route: "/admin/integrations/storage-config" },
            { name: "Third-Party Integrations", icon: "fas fa-plug", route: "/admin/integrations/third-party" },
          ]
        },
        {
          name: "File & Document Management",
          items: [
            { name: "File Storage Settings", icon: "fas fa-cog", route: "/admin/documents/storage-settings" },
            { name: "Document Categories", icon: "fas fa-folder-open", route: "/admin/documents/categories" },
            { name: "Upload Rules", icon: "fas fa-file-upload", route: "/admin/documents/upload-rules" },
            { name: "Storage Usage", icon: "fas fa-chart-bar", route: "/admin/documents/storage-usage" },
            { name: "Document Retention Policy", icon: "fas fa-archive", route: "/admin/documents/retention-policy" },
          ]
        },
        {
          name: "System Maintenance",
          items: [
            { name: "Cache Management", icon: "fas fa-memory", route: "/admin/maintenance/cache" },
            { name: "Queue Monitoring", icon: "fas fa-tasks", route: "/admin/maintenance/queue-monitoring" },
            { name: "Scheduler Monitoring", icon: "fas fa-clock", route: "/admin/maintenance/scheduler-monitoring" },
            { name: "System Logs", icon: "fas fa-file-code", route: "/admin/maintenance/system-logs" },
            { name: "Database Backup", icon: "fas fa-download", route: "/admin/maintenance/database-backup" },
            { name: "Database Restore", icon: "fas fa-upload", route: "/admin/maintenance/database-restore" },
            { name: "Database Status", icon: "fas fa-database", route: "/admin/maintenance/database-status" },
            { name: "Database Migrations", icon: "fas fa-database", route: "/admin/migrations" },
          ]
        },
        {
          name: "Feature Management",
          items: [
            { name: "Feature Flags", icon: "fas fa-flag", route: "/admin/features/flags" },
            { name: "Module Activation", icon: "fas fa-toggle-on", route: "/admin/features/module-activation" },
            { name: "Client Configuration", icon: "fas fa-sliders-h", route: "/admin/features/client-config" },
            { name: "Subscription Plan", icon: "fas fa-credit-card", route: "/admin/features/subscription-plan" },
            { name: "License Management", icon: "fas fa-certificate", route: "/admin/features/license-management" },
          ]
        },
        {
          name: "Settings",
          items: [
            { name: "Preference", icon: "fas fa-cogs", route: "/admin/preference" },
          ]
        },
        {
          name: "Reports",
          items: [
            { name: "User Report", icon: "fas fa-user-shield", route: "/admin/reports/user-report" },
            { name: "Access Report", icon: "fas fa-file-signature", route: "/admin/reports/access-report" },
            { name: "Login Report", icon: "fas fa-sign-in-alt", route: "/admin/reports/login-report" },
            { name: "Audit Report", icon: "fas fa-file-contract", route: "/admin/reports/audit-report" },
            { name: "System Usage Report", icon: "fas fa-chart-line", route: "/admin/reports/system-usage-report" },
            { name: "Configuration Report", icon: "fas fa-file-alt", route: "/admin/reports/configuration-report" },
          ]
        }
      ]
    }
  });

  return {
    sidebarLinks
  };
}
