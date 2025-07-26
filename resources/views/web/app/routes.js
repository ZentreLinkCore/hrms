import { createRouter, createWebHistory } from 'vue-router'
import store from '@/app/store';
import { getFromCache, saveToCache } from "@/app/cache";

const router = createRouter({
  history: createWebHistory(import.meta.env.BASE_URL),
  routes: [
    {
      redirect: "/login",
      component: () => import("@/src/layout/AuthLayout.vue"),
      meta: { isGuest: true },
      children: [
        {
          path: "/login",
          name: "login",
          component: () => import("@/src/auth/Login.vue"),
        },
        {
          path: "/register",
          name: "register",
          component: () => import("@/src/auth/Register.vue"),
        },
      ],
    },
    {
      path: '/',
      component: () => import('@/src/layout/DashboardLayout.vue'),
      meta: { requiresAuth: true },
      name: 'dashboard',
      children: [
        {
          // admin access
          path: '/',
          meta: { roles: [1, 7], portal: 'adm_portal_access' },
          children: [
            {
              path: 'admin/dashboard',
              name: 'admin_dashboard',
              component: () => import('@/src/pages/admin/Dashboard.vue'),
            },
            {
              path: 'admin/preference',
              name: 'admin_preference',
              component: () => import('@/src/pages/admin/Preference.vue'),
            },
          ],
        },
        {
          // employee access
          path: '/',
          meta: { roles: [3], portal: 'employees_portal_access' },
          children: [
            {
              path: 'employee/dashboard',
              name: 'employee_dashboard',
              component: () => import('@/src/pages/employee/Dashboard.vue'),
            },
            {
              path: 'employee/approvers-menu/applications-request',
              name: 'employee_apprequests',
              component: () => import('@/src/pages/approval/approvers_menu/ApplicationRequest.vue'),
            },
            {
              path: 'employee/approvers-menu/appcancellation',
              name: 'employee_appcancellation',
              component: () => import('@/src/pages/approval/approvers_menu/AppCancellation.vue'),
            },
            {
              path: 'employee/pages/tk-record/calendar',
              name: 'emp_calendar',
              component: () => import('@/src/pages/employee/tk_records/Calendar.vue'),
            },
            {
              path: 'employee/pages/tk-record/timesheet-details',
              name: 'emp_timesheetdetails',
              component: () => import('@/src/pages/employee/tk_records/TimesheetDetails.vue'),
            },
            {
              path: 'employee/pages/tk-record/tk-applications',
              name: 'emp_tkapplication',
              component: () => import('@/src/pages/employee/tk_records/TimekeepingApplication.vue'),
            },
            {
              path: 'employee/pages/tk-record/leave-applications',
              name: 'emp_leaveapplication',
              component: () => import('@/src/pages/employee/tk_records/LeaveApplication.vue'),
            },
            {
              path: 'employee/status/application-status',
              name: 'emp_appstat',
              component: () => import('@/src/pages/employee/ApplicationStatus.vue'),
            },
            {
              path: 'employee/status/application-status/logsheet',
              name: 'emp_appstat_logsheet',
              component: () => import('@/src/pages/employee/app_status/LogSheet.vue'),
            },
            {
              path: 'employee/status/application-status/change-shift',
              name: 'emp_appstat_cs',
              component: () => import('@/src/pages/employee/app_status/ChangeShift.vue'),
            },
            {
              path: 'employee/status/application-status/overtime',
              name: 'emp_appstat_ot',
              component: () => import('@/src/pages/employee/app_status/Overtime.vue'),
            },
            {
              path: 'employee/status/application-status/obtrip',
              name: 'emp_appstat_obt',
              component: () => import('@/src/pages/employee/app_status/ObTrip.vue'),
            },
            {
              path: 'employee/status/application-status/leaves',
              name: 'emp_appstat_leave',
              component: () => import('@/src/pages/employee/app_status/LeavesApp.vue'),
            },
            {
              path: 'employee/pages/compensation/pay-slip',
              name: 'emp_comp_payslip',
              component: () => import('@/src/pages/employee/compensation/PaySlip.vue'),
            },
            {
              path: 'employee/pages/compensation/loans',
              name: 'emp_comp_loans',
              component: () => import('@/src/pages/employee/compensation/Loans.vue'),
            },
            {
              path: 'employee/pages/compensation/compensation-and-benefits',
              name: 'emp_comp_compben',
              component: () => import('@/src/pages/employee/compensation/CompAndBenefits.vue'),
            },
            {
              path: 'employee/pages/compensation/year-to=date',
              name: 'emp_comp_yeartodate',
              component: () => import('@/src/pages/employee/compensation/YearToDate.vue'),
            },
            {
              path: 'employee/pages/employee-profile/employee-details',
              name: 'emp_employeedetails',
              component: () => import('@/src/pages/employee/emp_profile/EmployeeDetails.vue'),
            },
          ],
        },
        {
          // hr access
          path: '/',
          meta: { roles: [4], portal: 'hr_portal_access' },
          children: [
            {
              path: 'hr/dashboard',
              name: 'hr_dashboard',
              component: () => import('@/src/pages/hr/Dashboard.vue'),
            },
            {
              path: 'hr/employees',
              name: 'hr_employees',
              component: () => import('@/src/pages/hr/Employees.vue'),
            },
            {
              path: 'hr/approvers-menu/applications-request',
              name: 'hr_apprequests',
              component: () => import('@/src/pages/approval/approvers_menu/ApplicationRequest.vue'),
            },
            {
              path: 'hr/approvers-menu/appcancellation',
              name: 'hr_appcancellation',
              component: () => import('@/src/pages/approval/approvers_menu/AppCancellation.vue'),
            },
            {
              path: 'hr/change_req_approval',
              name: 'hr_change_req_approval',
              component: () => import('@/src/pages/hr/ChangeReqApproval.vue'),
            },
            {
              path: 'hr/reports/masterlist',
              name: 'hr_masterlist',
              component: () => import('@/src/pages/hr/Emp_MasterList.vue'),
            },
            {
              path: 'hr/reports/master-file-reports/hiredate',
              name: 'hr_hiredate',
              component: () => import('@/src/pages/hr/master-file-reports/HireDate.vue'),
            },
            {
              path: 'hr/reports/master-file-reports/birthday',
              name: 'hr_birthday',
              component: () => import('@/src/pages/hr/master-file-reports/Birthday.vue'),
            },
            {
              path: 'hr/reports/master-file-reports/contacts',
              name: 'hr_contacts',
              component: () => import('@/src/pages/hr/master-file-reports/Contacts.vue'),
            },
            {
              path: 'hr/reports/master-file-reports/classification',
              name: 'hr_classification',
              component: () => import('@/src/pages/hr/master-file-reports/Classification.vue'),
            },
            {
              path: 'hr/reports/master-file-reports/compensation-benefits',
              name: 'hr_comp_benefits',
              component: () => import('@/src/pages/hr/master-file-reports/CompBenefits.vue'),
            },
            {
              path: 'hr/reports/master-file-reports/resignee',
              name: 'hr_resignee',
              component: () => import('@/src/pages/hr/master-file-reports/ResignedEmp.vue'),
            },
            {
              path: 'hr/reports/master-file-reports',
              name: 'hr_master_file_reports',
              component: () => import('@/src/pages/hr/MasterFileReports.vue'),
            },
            {
              path: 'hr/reports/daily-temperature',
              name: 'hr_daily_temp',
              component: () => import('@/src/pages/hr/DailyTemp.vue'),
            },
            {
              path: 'hr/reports/employment-record/educational-attainment',
              name: 'hr_educ_attain',
              component: () => import('@/src/pages/hr/employment-record/EducAttain.vue'),
            },
            {
              path: 'hr/reports/employment-record/employment-history',
              name: 'hr_emp_history',
              component: () => import('@/src/pages/hr/employment-record/EmpHistory.vue'),
            },
            {
              path: 'hr/reports/employment-record/emp-movement',
              name: 'hr_emp_movement',
              component: () => import('@/src/pages/hr/employment-record/EmpMovement.vue'),
            },
            {
              path: 'hr/reports/employment-record/examinations-summary',
              name: 'hr_exam_summ',
              component: () => import('@/src/pages/hr/employment-record/ExamSummary.vue'),
            },
            {
              path: 'hr/reports/employment-record/licences',
              name: 'hr_licences',
              component: () => import('@/src/pages/hr/employment-record/Licences.vue'),
            },
            {
              path: 'hr/reports/employment-record/training',
              name: 'hr_training',
              component: () => import('@/src/pages/hr/employment-record/Training.vue'),
            },
            {
              path: 'hr/reports/employment-record/disciplinary-action',
              name: 'hr_disciplinary_action',
              component: () => import('@/src/pages/hr/employment-record/DiscipAction.vue'),
            },
            {
              path: 'hr/reports/employment-record/awards',
              name: 'hr_awards',
              component: () => import('@/src/pages/hr/employment-record/Awards.vue'),
            },
            {
              path: 'hr/reports/employment-record',
              name: 'hr_employment_record',
              component: () => import('@/src/pages/hr/EmploymentRecord.vue'),
            },
            {
              path: 'hr/transaction-logs',
              name: 'hr_trans_logs',
              component: () => import('@/src/pages/hr/TransLogs.vue'),
            },
            {
              path: 'hr/employees/details',
              name: 'hr_employee_details',
              component: () => import('@/src/pages/hr/employee/EmployeeDetails.vue'),
            },
            {
              path: 'hr/org_data/company',
              name: 'hr_company',
              component: () => import('@/src/pages/hr/org_data/Company.vue'),
            },
            {
              path: 'hr/org_data/business-units',
              name: 'hr_bunits',
              component: () => import('@/src/pages/hr/org_data/BusinessUnits.vue'),
            },
            {
              path: 'hr/org_data/business-units/approver-matrix',
              name: 'hr_app_matrix',
              component: () => import('@/src/pages/hr/org_data/ApproverMatrix.vue'),
            },
            {
              path: 'hr/org_data/position',
              name: 'hr_position',
              component: () => import('@/src/pages/hr/org_data/Position.vue'),
            },
            {
              path: 'hr/activity_events',
              name: 'hr_activity_event',
              component: () => import('@/src/pages/hr/ActivitiesOrEvents.vue'),
            }
          ],
        },
        {
          // manager access
          path: '/',
          meta: { roles: [2], portal: 'manager_portal_access' },
          children: [
            {
              path: 'manager/dashboard',
              name: 'manager_dashboard',
              component: () => import('@/src/pages/manager/Dashboard.vue'),
            },
            {
              path: 'manager/myteam/myteam-attendance',
              name: 'manager_myteam_attendance',
              component: () => import('@/src/pages/manager/myteam/MyTeamAttendance.vue'),
            },
            {
              path: 'manager/myteam/myteam-timesheet',
              name: 'manager_myteam_timesheet',
              component: () => import('@/src/pages/manager/myteam/MyTeamTimesheet.vue'),
            },
            {
              path: 'manager/myteam/filing-in-behalf',
              name: 'manager_filing_in_behalf',
              component: () => import('@/src/pages/manager/myteam/FilinginBehalf.vue'),
            },
            {
              path: 'manager/approvers-menu/logsheet',
              name: 'manager_logsheet',
              component: () => import('@/src/pages/approval/approvers_menu/Logsheet.vue'),
            },
            {
              path: 'manager/approvers-menu/applications-request',
              name: 'manager_apprequests',
              component: () => import('@/src/pages/approval/approvers_menu/ApplicationRequest.vue'),
            },
            {
              path: 'manager/approvers-menu/appcancellation',
              name: 'manager_appcancellation',
              component: () => import('@/src/pages/approval/approvers_menu/AppCancellation.vue'),
            }
          ],
        },
        {
          // timekeeping access
          path: '/',
          meta: { roles: [5], portal: 'tk_portal_access' },
          children: [
            {
              path: 'timekeeping/dashboard',
              name: 'timekeeping_dashboard',
              component: () => import('@/src/pages/timekeeping/Dashboard.vue'),
            },
            {
              path: 'timekeeping/approvers-menu/applications-request',
              name: 'timekeeping_apprequests',
              component: () => import('@/src/pages/approval/approvers_menu/ApplicationRequest.vue'),
            },
            {
              path: 'timekeeping/approvers-menu/appcancellation',
              name: 'timekeeping_appcancellation',
              component: () => import('@/src/pages/approval/approvers_menu/AppCancellation.vue'),
            },
            {
              path: 'timekeeping/applications/app',
              name: 'timekeeping_applications_app',
              component: () => import('@/src/pages/timekeeping/applications/TKApplications.vue'),
            },
            {
              path: 'timekeeping/reports/tsreports',
              name: 'timekeeping_tsreports',
              component: () => import('@/src/pages/timekeeping/reports/TimesheetReport.vue'),
            },
            {
              path: 'timekeeping/reports/tsadjustment',
              name: 'timekeeping_tsadjustment',
              component: () => import('@/src/pages/timekeeping/reports/TimesheetAdjustment.vue'),
            },
            {
              path: 'timekeeping/reports/leaverecords',
              name: 'timekeeping_leaverecords',
              component: () => import('@/src/pages/timekeeping/reports/LeaveRecords.vue'),
            },
            {
              path: 'timekeeping/reports/daily-monitoring',
              name: 'timekeeping_daily_monitoring',
              component: () => import('@/src/pages/timekeeping/reports/DailyMonitoring.vue'),
            },
            {
              path: 'timekeeping/applications/change-shift',
              name: 'tk_app_change_shift',
              component: () => import('@/src/pages/timekeeping/applications/ChangeShift.vue'),
            },
            {
              path: 'timekeeping/reports/transaction-logs',
              name: 'timekeeping_transaction_logs',
              component: () => import('@/src/pages/timekeeping/reports/TransactionLogs.vue'),
            },
          ],
        },
        {
          // payroll access
          path: '/',
          meta: { roles: [6], portal: 'payroll_portal_access' },
          children: [
            {
              path: 'payroll/dashboard',
              name: 'payroll_dashboard',
              component: () => import('@/src/pages/payroll/Dashboard.vue'),
            },
            {
              path: 'payroll/approvers-menu/applications-request',
              name: 'payroll_apprequests',
              component: () => import('@/src/pages/approval/approvers_menu/ApplicationRequest.vue'),
            },
            {
              path: 'payroll/approvers-menu/appcancellation',
              name: 'payroll_appcancellation',
              component: () => import('@/src/pages/approval/approvers_menu/AppCancellation.vue'),
            },
            {
              path: 'payroll/pay-entries/entries',
              name: 'payroll_pay_entries',
              component: () => import('@/src/pages/payroll/entries/PayrollEntries.vue'),
            },
            {
              path: 'payroll/reports/tk-reports',
              name: 'payroll_tk_reports',
              component: () => import('@/src/pages/payroll/reports/TKReports.vue'),
            },
            {
              path: 'payroll/reports/timesheet-adjustment',
              name: 'payroll_timesheet_adjustment',
              component: () => import('@/src/pages/payroll/reports/TKAdjustmentReports.vue'),
            },
            {
              path: 'payroll/reports/preports',
              name: 'payroll_preports',
              component: () => import('@/src/pages/payroll/reports/PayrollReports.vue'),
            },
            {
              path: 'payroll/reports/prooflist',
              name: 'payroll_prooflist',
              component: () => import('@/src/pages/payroll/reports/Prooflist.vue'),
            },
            {
              path: 'payroll/reports/transaction-logs',
              name: 'payroll_transaction-logs',
              component: () => import('@/src/pages/payroll/reports/TransactionLogs.vue'),
            },
            {
              path: 'payroll/gov-routines/sss',
              name: 'payroll_gov_sss',
              component: () => import('@/src/pages/payroll/gov-routines/SSSDashboard.vue'),
            },
            {
              path: 'payroll/gov-routines/philhealth',
              name: 'payroll_gov_philhealth',
              component: () => import('@/src/pages/payroll/gov-routines/Philhealth.vue'),
            },
            {
              path: 'payroll/gov-routines/pagibig',
              name: 'payroll_gov_pagibig',
              component: () => import('@/src/pages/payroll/gov-routines/Pagibig.vue'),
            },
            {
              path: 'payroll/gov-routines/bir',
              name: 'payroll_gov_bir',
              component: () => import('@/src/pages/payroll/gov-routines/BIRDashboard.vue'),
            },
            {
              path: 'payroll/maintenance/payroll-periods',
              name: 'payroll_payroll_periods',
              component: () => import('@/src/pages/payroll/maintenance/PayrollPeriod.vue'),
            },
            {
              path: 'payroll/maintenance/pay-group',
              name: 'payroll_pay_group',
              component: () => import('@/src/pages/payroll/maintenance/PayGroup.vue'),
            },
            {
              path: 'payroll/maintenance/bank-setup',
              name: 'payroll_bank_setup',
              component: () => import('@/src/pages/payroll/maintenance/BankSetup.vue'),
            },
            {
              path: 'payroll/maintenance/overtime-rates',
              name: 'payroll_overtime_rates',
              component: () => import('@/src/pages/payroll/maintenance/OvertimeRates.vue'),
            },
            {
              path: 'payroll/acc-classification/loan-type',
              name: 'payroll_loantype',
              component: () => import('@/src/pages/payroll/acc-classification/LoanType.vue'),
            },
            {
              path: 'payroll/acc-classification/transaction-class',
              name: 'payroll_transactionclass',
              component: () => import('@/src/pages/payroll/acc-classification/TransactionClass.vue'),
            },
            {
              path: 'payroll/acc-classification/transaction-type',
              name: 'payroll_transactiontype',
              component: () => import('@/src/pages/payroll/acc-classification/TransactionType.vue'),
            },
            {
              path: 'payroll/acc-classification/chart-of-account',
              name: 'payroll_chart_of_account',
              component: () => import('@/src/pages/payroll/acc-classification/ChartOfAccount.vue'),
            },
          ],
        },
      ],
    },
    {
      path: '/:pathMatch(.*)*',
      name: '404',
      component: () => import("@/src/errors/404.vue"),
    },
    {
      path: '/401',
      name: '401',
      component: () => import("@/src/errors/401.vue"),
    },
    {
      path: '/500',
      name: '500',
      component: () => import("@/src/errors/500.vue"),
    },
  ]
});

router.beforeEach(async (to, from, next) => {
  const isAuthenticated = store.getters.isAuth;
  const userRole = store.getters.role;

  if (to.matched.some((record) => record.meta.requiresAuth)) {
    if (!isAuthenticated) {
      return next({ name: "login" });
    }

    if ((Array.isArray(to.meta.roles) && !to.meta.roles.includes(userRole))) {
      const portalAccessKey = "portalAccess";
      let portalAccess = getFromCache(portalAccessKey);

      if (!portalAccess) {
        portalAccess = await store.dispatch("portalAccess");
        saveToCache(portalAccessKey, portalAccess);
      }

      if (!userRole || (typeof userRole === 'string') || (portalAccess.last_access_id < userRole)) {
        return next({ name: '500' });
      }
      if (portalAccess[to.meta.portal] !== 1) {
        return next({ name: "401" });
      }
    }
  } else if (to.matched.some(record => record.meta.isGuest) && isAuthenticated) {
    const dashboardRoutes = {
      1: 'admin_dashboard',
      2: 'manager_dashboard',
      3: 'employee_dashboard',
      4: 'hr_dashboard',
      5: 'timekeeping_dashboard',
      6: 'payroll_dashboard',
      7: 'admin_dashboard'
    };

    const redirectTo = dashboardRoutes[userRole];
    if (redirectTo) {
      return next({ name: redirectTo });
    }
  }

  return next();
});

export default router;