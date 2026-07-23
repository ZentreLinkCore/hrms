import { ref, onMounted } from 'vue';
import http from '@/app/axios/axiosInstance';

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
            { name: "Incident Report", icon: "fas fa-exclamation-triangle", route: "/hr/incident-report" },
          ]
        },
        {
          name: "Settings",
          items: [
            { name: "Preference", icon: "fas fa-cogs", route: "/hr/preference" },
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
            { name: "Adjustment Processing", icon: "fas fa-edit", route: "/timekeeping/adjustment-processing" },
            { name: "Final Pay Processing", icon: "fas fa-money-check-alt", route: "/timekeeping/final-pay-processing" },
            { name: "Timesheet Closing", icon: "fas fa-folder", route: "/timekeeping/timesheet-closing" },
            { name: "Timesheet Link", icon: "fas fa-link", route: "/timekeeping/timesheet-link" },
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
            { name: "Special Pay", icon: "fas fa-gift", route: "/payroll/special-pay" },
            { name: "13th Month Pay", icon: "fas fa-calendar-check", route: "/payroll/13th-month-pay" },
            // Retro Active is intentionally NOT a sidebar item — it is reached
            // contextually via the "Retro Adjustment Pending" prompt shown after a
            // regular run (separate mode). The route still exists for that redirect.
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
          ]
        },
        {
          name: "Government Routines",
          items: [
            { name: "SSS", icon: "fas fa-shield-alt", route: "/payroll/sss" },
            { name: "Philhealth", icon: "fas fa-heartbeat", route: "/payroll/phil-health" },
            { name: "Pagibig", icon: "fas fa-home", route: "/payroll/pag-ibig" },
            { name: "BIR", icon: "fas fa-receipt", route: "/payroll/bir" },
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
          name: "Main",
          items: [
            { name: "Dashboard", icon: "fas fa-home", route: "/admin/dashboard" },
          ]
        },
        {
          name: "System Settings",
          items: [
            { name: "Payroll Policy Settings", icon: "fas fa-sliders-h", route: "/admin/payroll-settings" },
          ]
        },
        {
          name: "Development",
          items: [
            { name: "Database Migrations", icon: "fas fa-database", route: "/admin/migrations" },
          ]
        }
      ]
    }
  });

  async function checkPolicySettings() {
    try {
      const res = await http.get('/api/admin/payroll-settings');
      if (res.data?.map?.retro_pay_mode === 'merged') {
        const payrollMenu = sidebarLinks.value.payroll?.menu;
        if (payrollMenu) {
          const processingSection = payrollMenu.find(s => s.name === 'Payroll Processing');
          if (processingSection) {
            processingSection.items = processingSection.items.filter(
              item => item.route !== '/payroll/retro-active'
            );
          }
        }
      }
    } catch (e) {
      // Fallback: keep default links if network fails
    }
  }

  onMounted(() => {
    checkPolicySettings();
  });

  return {
    sidebarLinks
  };
}
