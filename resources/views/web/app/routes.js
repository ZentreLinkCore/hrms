import { createRouter, createWebHistory } from 'vue-router'
import store from '@/app/store';
import { getFromCache, saveToCache } from "@/app/cache";
import timekeepingRoutes from '@/src/module/timekeeping/importWebRoute.js';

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
          meta: { title: 'Login' }
        },
        {
          path: "/register",
          name: "register",
          component: () => import("@/src/auth/Register.vue"),
          meta: { title: 'Register' }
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
              component: () => import('@/src/module/admin/Dashboard.vue'),
              meta: { title: 'Admin Dashboard' }
            }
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
              component: () => import('@/src/module/employee/Dashboard.vue'),
              meta: { title: 'Employee Dashboard' }
            },
            {
              path: 'employee/approvers-menu/applications-request',
              name: 'employee_apprequests',
              component: () => import('@/src/module/approval/approvers_menu/ApplicationRequest.vue'),
              meta: { title: 'Application Requests' }
            },
            {
              path: 'employee/approvers-menu/appcancellation',
              name: 'employee_appcancellation',
              component: () => import('@/src/module/approval/approvers_menu/AppCancellation.vue'),
              meta: { title: 'Application Cancellation' }
            },
            {
              path: 'employee/module/tk-record/calendar',
              name: 'emp_calendar',
              component: () => import('@/src/module/employee/tk_records/Calendar.vue'),
              meta: { title: 'Calendar' }
            },
            {
              path: 'employee/module/tk-record/timesheet-details',
              name: 'emp_timesheetdetails',
              component: () => import('@/src/module/employee/tk_records/TimesheetDetails.vue'),
              meta: { title: 'Timesheet Details' }
            },
            {
              path: 'employee/module/tk-record/tk-applications',
              name: 'emp_tkapplication',
              component: () => import('@/src/module/employee/tk_records/TimekeepingApplication.vue'),
              meta: { title: 'Timekeeping Applications' }
            },
            {
              path: 'employee/module/tk-record/leave-applications',
              name: 'emp_leaveapplication',
              component: () => import('@/src/module/employee/tk_records/LeaveApplication.vue'),
              meta: { title: 'Leave Applications' }
            },
            {
              path: 'employee/status/application-status',
              name: 'emp_appstat',
              component: () => import('@/src/module/employee/ApplicationStatus.vue'),
              meta: { title: 'Application' }
            },
            {
              path: 'employee/status/application-status/logsheet',
              name: 'emp_appstat_logsheet',
              component: () => import('@/src/module/employee/app_status/LogSheet.vue'),
              meta: { title: 'Logsheet' }
            },
            {
              path: 'employee/status/application-status/change-shift',
              name: 'emp_appstat_cs',
              component: () => import('@/src/module/employee/app_status/ChangeShift.vue'),
              meta: { title: 'Change Shift' }
            },
            {
              path: 'employee/status/application-status/overtime',
              name: 'emp_appstat_ot',
              component: () => import('@/src/module/employee/app_status/Overtime.vue'),
              meta: { title: 'Overtime' }
            },
            {
              path: 'employee/status/application-status/obtrip',
              name: 'emp_appstat_obt',
              component: () => import('@/src/module/employee/app_status/ObTrip.vue'),
              meta: { title: 'Official Business Trip' }
            },
            {
              path: 'employee/status/application-status/leaves',
              name: 'emp_appstat_leave',
              component: () => import('@/src/module/employee/app_status/LeavesApp.vue'),
              meta: { title: 'Leaves Application' }
            },
            {
              path: 'employee/module/compensation/pay-slip',
              name: 'emp_comp_payslip',
              component: () => import('@/src/module/employee/compensation/PaySlip.vue'),
              meta: { title: 'Pay Slip' }
            },
            {
              path: 'employee/module/compensation/loans',
              name: 'emp_comp_loans',
              component: () => import('@/src/module/employee/compensation/Loans.vue'),
              meta: { title: 'Loans' }
            },
            {
              path: 'employee/module/compensation/compensation-and-benefits',
              name: 'emp_comp_compben',
              component: () => import('@/src/module/employee/compensation/CompAndBenefits.vue'),
              meta: { title: 'Compensation and Benefits' }
            },
            {
              path: 'employee/module/compensation/year-to=date',
              name: 'emp_comp_yeartodate',
              component: () => import('@/src/module/employee/compensation/YearToDate.vue'),
              meta: { title: 'Year to Date' }
            },
            {
              path: 'employee/module/employee-profile/employee-details',
              name: 'emp_employeedetails',
              component: () => import('@/src/module/employee/emp_profile/EmployeeDetails.vue'),
              meta: { title: 'Employee Details' }
            },
            {
              path: 'employee/module/employee-profile/change-request',
              name: 'emp_change_request',
              component: () => import('@/src/module/employee/emp_profile/ChangeRequest.vue'),
              meta: { title: 'Change Request' }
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
              component: () => import('@/src/module/hr/Dashboard.vue'),
              meta: { title: 'HR Dashboard' }
            },
            {
              path: 'hr/employees',
              name: 'hr_employees',
              component: () => import('@/src/module/hr/Employees.vue'),
              meta: { title: 'Employees' }
            },
            {
              path: 'hr/approvers-menu/applications-request',
              name: 'hr_apprequests',
              component: () => import('@/src/module/approval/approvers_menu/ApplicationRequest.vue'),
              meta: { title: 'Application Request' }
            },
            {
              path: 'hr/approvers-menu/appcancellation',
              name: 'hr_appcancellation',
              component: () => import('@/src/module/approval/approvers_menu/AppCancellation.vue'),
              meta: { title: 'Application Cancellation' } 
            },
            {
              path: 'hr/reports/masterlist',
              name: 'hr_masterlist',
              component: () => import('@/src/module/hr/Emp_MasterList.vue'),
              meta: { title: 'Master List' }
            },
            {
              path: 'hr/reports/master-file-reports/hiredate',
              name: 'hr_hiredate',
              component: () => import('@/src/module/hr/master-file-reports/HireDate.vue'),
              meta: { title: 'Hire Date' }
            },
            {
              path: 'hr/reports/master-file-reports/birthday',
              name: 'hr_birthday',
              component: () => import('@/src/module/hr/master-file-reports/Birthday.vue'),
              meta: { title: 'Birthday' }
            },
            {
              path: 'hr/reports/master-file-reports/contacts',
              name: 'hr_contacts',
              component: () => import('@/src/module/hr/master-file-reports/Contacts.vue'),
              meta: { title: 'Contacts' }
            },
            {
              path: 'hr/reports/master-file-reports/classification',
              name: 'hr_classification',
              component: () => import('@/src/module/hr/master-file-reports/Classification.vue'),
              meta: { title: 'Classification' }
            },
            {
              path: 'hr/reports/master-file-reports/compensation-benefits',
              name: 'hr_comp_benefits',
              component: () => import('@/src/module/hr/master-file-reports/CompBenefits.vue'),
              meta: { title: 'Compensation and Benefits' }
            },
            {
              path: 'hr/reports/master-file-reports/resignee',
              name: 'hr_resignee',
              component: () => import('@/src/module/hr/master-file-reports/ResignedEmp.vue'),
              meta: { title: 'Resigned Employees' }
            },
            {
              path: 'hr/reports/master-file-reports',
              name: 'hr_master_file_reports',
              component: () => import('@/src/module/hr/MasterFileReports.vue'),
              meta: { title: 'Master File Reports' }
            },
            {
              path: 'hr/reports/daily-temperature',
              name: 'hr_daily_temp',
              component: () => import('@/src/module/hr/DailyTemp.vue'),
              meta: { title: 'Daily Temperature' }
            },
            {
              path: 'hr/reports/employment-record/educational-attainment',
              name: 'hr_educ_attain',
              component: () => import('@/src/module/hr/employment-record/EducAttain.vue'),
              meta: { title: 'Educational Attainment' }
            },
            {
              path: 'hr/reports/employment-record/employment-history',
              name: 'hr_emp_history',
              component: () => import('@/src/module/hr/employment-record/EmpHistory.vue'),
              meta: { title: 'Employment History' }
            },
            {
              path: 'hr/reports/employment-record/emp-movement',
              name: 'hr_emp_movement',
              component: () => import('@/src/module/hr/employment-record/EmpMovement.vue'),
              meta: { title: 'Employee Movement' }
            },
            {
              path: 'hr/reports/employment-record/examinations-summary',
              name: 'hr_exam_summ',
              component: () => import('@/src/module/hr/employment-record/ExamSummary.vue'),
              meta: { title: 'Examinations Summary' }
            },
            {
              path: 'hr/reports/employment-record/licences',
              name: 'hr_licences',
              component: () => import('@/src/module/hr/employment-record/Licences.vue'),
              meta: { title: 'Licences' }
            },
            {
              path: 'hr/reports/employment-record/training',
              name: 'hr_training',
              component: () => import('@/src/module/hr/employment-record/Training.vue'),
              meta: { title: 'Training' }
            },
            {
              path: 'hr/reports/employment-record/disciplinary-action',
              name: 'hr_disciplinary_action',
              component: () => import('@/src/module/hr/employment-record/DiscipAction.vue'),
              meta: { title: 'Disciplinary Action' }
            },
            {
              path: 'hr/reports/employment-record/awards',
              name: 'hr_awards',
              component: () => import('@/src/module/hr/employment-record/Awards.vue'),
              meta: { title: 'Awards' }
            },
            {
              path: 'hr/reports/employment-record',
              name: 'hr_employment_record',
              component: () => import('@/src/module/hr/EmploymentRecord.vue'),
              meta: { title: 'Employment Record' }
            },
            {
              path: 'hr/transaction-logs',
              name: 'hr_trans_logs',
              component: () => import('@/src/module/hr/TransLogs.vue'),
              meta: { title: 'Transaction Logs' }
            },
            {
              path: 'hr/preference',
              name: 'hr_preference',
              component: () => import('@/src/module/hr/Preference.vue'),
              meta: { title: 'Preference' }
            },
            {
              path: 'hr/employees/details',
              name: 'hr_employee_details',
              component: () => import('@/src/module/hr/employee/EmployeeDetails.vue'),
              meta: { title: 'Employee Details' }
            },
            {
              path: 'hr/org_data/company',
              name: 'hr_company',
              component: () => import('@/src/module/hr/org_data/Company.vue'),
              meta: { title: 'Company' }
            },
            {
              path: 'hr/org_data/business-units',
              name: 'hr_bunits',
              component: () => import('@/src/module/hr/org_data/BusinessUnits.vue'),
              meta: { title: 'Business Units' }
            },
            {
              path: 'hr/org_data/business-units/approver-matrix',
              name: 'hr_app_matrix',
              component: () => import('@/src/module/hr/org_data/ApproverMatrix.vue'),
              meta: { title: 'Approver Matrix' }
            },
            {
              path: 'hr/org_data/position',
              name: 'hr_position',
              component: () => import('@/src/module/hr/org_data/Position.vue'),
              meta: { title: 'Position' }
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
              component: () => import('@/src/module/manager/Dashboard.vue'),
              meta: { title: 'Manager Dashboard' }
            },
            {
              path: 'manager/myteam/myteam-attendance',
              name: 'manager_myteam_attendance',
              component: () => import('@/src/module/manager/myteam/MyTeamAttendance.vue'),
              meta: { title: 'My Team Attendance' }
            },
            {
              path: 'manager/myteam/myteam-timesheet',
              name: 'manager_myteam_timesheet',
              component: () => import('@/src/module/manager/myteam/MyTeamTimesheet.vue'),
              meta: { title: 'My Team Timesheet' }
            },
            {
              path: 'manager/myteam/filing-in-behalf',
              name: 'manager_filing_in_behalf',
              component: () => import('@/src/module/manager/myteam/FilinginBehalf.vue'),
              meta: { title: 'Filing in Behalf' }
            },
            {
              path: 'manager/approvers-menu/logsheet',
              name: 'manager_logsheet',
              component: () => import('@/src/module/approval/approvers_menu/Logsheet.vue'),
              meta: { title: 'Logsheet' }
            },
            {
              path: 'manager/approvers-menu/applications-request',
              name: 'manager_apprequests',
              component: () => import('@/src/module/approval/approvers_menu/ApplicationRequest.vue'),
              meta: { title: 'Applications Request' }
            },
            {
              path: 'manager/approvers-menu/appcancellation',
              name: 'manager_appcancellation',
              component: () => import('@/src/module/approval/approvers_menu/AppCancellation.vue'),
              meta: { title: 'Application Cancellation' }
            }
          ],
        },
        {
          // timekeeping access
          path: '/',
          meta: { roles: [5], portal: 'tk_portal_access' },
          children: [
            ...timekeepingRoutes,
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
              component: () => import('@/src/module/payroll/Dashboard.vue'),
              meta: { title: 'Payroll Dashboard' }
            },
            {
              path: 'payroll/approvers-menu/applications-request',
              name: 'payroll_apprequests',
              component: () => import('@/src/module/approval/approvers_menu/ApplicationRequest.vue'),
              meta: { title: 'Applications Request' }
            },
            {
              path: 'payroll/approvers-menu/appcancellation',
              name: 'payroll_appcancellation',
              component: () => import('@/src/module/approval/approvers_menu/AppCancellation.vue'),
              meta: { title: 'Application Cancellation' }
            },
            {
              path: 'payroll/pay-entries/entries',
              name: 'payroll_pay_entries',
              component: () => import('@/src/module/payroll/entries/PayrollEntries.vue'),
              meta: { title: 'Payroll Entries' }
            },
            {
              path: 'payroll/reports/tk-reports',
              name: 'payroll_tk_reports',
              component: () => import('@/src/module/payroll/reports/TKReports.vue'),
              meta: { title: 'Timesheet Reports' }
            },
            {
              path: 'payroll/reports/timesheet-adjustment',
              name: 'payroll_timesheet_adjustment',
              component: () => import('@/src/module/payroll/reports/TKAdjustmentReports.vue'),
              meta: { title: 'Timesheet Adjustment' }
            },
            {
              path: 'payroll/reports/preports',
              name: 'payroll_preports',
              component: () => import('@/src/module/payroll/reports/PayrollReports.vue'),
              meta: { title: 'Payroll Reports' }
            },
            {
              path: 'payroll/reports/prooflist',
              name: 'payroll_prooflist',
              component: () => import('@/src/module/payroll/reports/Prooflist.vue'),
              meta: { title: 'Prooflist' }
            },
            {
              path: 'payroll/reports/transaction-logs',
              name: 'payroll_transaction-logs',
              component: () => import('@/src/module/payroll/reports/TransactionLogs.vue'),
              meta: { title: 'Transaction Logs' }
            },
            {
              path: 'payroll/gov-routines/sss',
              name: 'payroll_gov_sss',
              component: () => import('@/src/module/payroll/gov-routines/SSSDashboard.vue'),
              meta: { title: 'SSS' }
            },
            {
              path: 'payroll/gov-routines/philhealth',
              name: 'payroll_gov_philhealth',
              component: () => import('@/src/module/payroll/gov-routines/Philhealth.vue'),
              meta: { title: 'PhilHealth' }
            },
            {
              path: 'payroll/gov-routines/pagibig',
              name: 'payroll_gov_pagibig',
              component: () => import('@/src/module/payroll/gov-routines/Pagibig.vue'),
              meta: { title: 'Pag-IBIG' }
            },
            {
              path: 'payroll/gov-routines/bir',
              name: 'payroll_gov_bir',
              component: () => import('@/src/module/payroll/gov-routines/BIRDashboard.vue'),
              meta: { title: 'BIR' }
            },
            {
              path: 'payroll/maintenance/payroll-periods',
              name: 'payroll_payroll_periods',
              component: () => import('@/src/module/payroll/maintenance/PayrollPeriod.vue'),
              meta: { title: 'Payroll Periods' }
            },
            {
              path: 'payroll/maintenance/pay-group',
              name: 'payroll_pay_group',
              component: () => import('@/src/module/payroll/maintenance/PayGroup.vue'),
              meta: { title: 'Pay Group' }
            },
            {
              path: 'payroll/maintenance/bank-setup',
              name: 'payroll_bank_setup',
              component: () => import('@/src/module/payroll/maintenance/BankSetup.vue'),
              meta: { title: 'Bank Setup' }
            },
            {
              path: 'payroll/maintenance/overtime-rates',
              name: 'payroll_overtime_rates',
              component: () => import('@/src/module/payroll/maintenance/OvertimeRates.vue'),
              meta: { title: 'Overtime Rates' }
            },
            {
              path: 'payroll/acc-classification/loan-type',
              name: 'payroll_loantype',
              component: () => import('@/src/module/payroll/acc-classification/LoanType.vue'),
              meta: { title: 'Loan Type' }
            },
            {
              path: 'payroll/acc-classification/transaction-class',
              name: 'payroll_transactionclass',
              component: () => import('@/src/module/payroll/acc-classification/TransactionClass.vue'),
              meta: { title: 'Transaction Class' }
            },
            {
              path: 'payroll/acc-classification/transaction-type',
              name: 'payroll_transactiontype',
              component: () => import('@/src/module/payroll/acc-classification/TransactionType.vue'),
              meta: { title: 'Transaction Type' }
            },
            {
              path: 'payroll/acc-classification/chart-of-account',
              name: 'payroll_chart_of_account',
              component: () => import('@/src/module/payroll/acc-classification/ChartOfAccount.vue'),
              meta: { title: 'Chart of Account' }
            },
          ],
        },
      ],
    },
    {
      path: '/:pathMatch(.*)*',
      name: '404',
      component: () => import("@/src/errors/404.vue"),
      meta: { title: 'Page Not Found' }
    },
    {
      path: '/401',
      name: '401',
      component: () => import("@/src/errors/401.vue"),
      meta: { title: 'Unauthorized' }
    },
    {
      path: '/500',
      name: '500',
      component: () => import("@/src/errors/500.vue"),
      meta: { title: 'Internal Server Error' }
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

  let prefix = 'SUB'

  if (to.path.startsWith('/admin')) {
    prefix = 'Admin'
  } else if (to.path.startsWith('/hr')) {
    prefix = 'HR'
  } else if (to.path.startsWith('/manager')) {
    prefix = 'Manager'
  } else if (to.path.startsWith('/employee')) {
    prefix = 'Employee'
  } else if (to.path.startsWith('/payroll')) {
    prefix = 'Payroll'
  } else if (to.path.startsWith('/timekeeping')) {
    prefix = 'TK'
  }

  document.title = prefix + ' | ' + (to.meta.title || 'SUB | HRMS');
  return next();
});

export default router;