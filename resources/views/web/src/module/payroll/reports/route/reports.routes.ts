export default [
  {
    path: 'payroll/timekeeping-reports',
    name: 'payroll_timekeeping_reports',
    component: () => import('@/src/module/payroll/reports/pages/timekeeping_reports/TimekeepingReports.vue'),
    meta: { title: 'Timekeeping Reports' }
  },
  {
    path: 'payroll/timekeeping-reports/leave-usage',
    name: 'payroll_timekeeping_reports_leave_usage',
    component: () => import('@/src/module/payroll/reports/pages/timekeeping_reports/leave_usage/LeaveUsage.vue'),
    meta: { title: 'Leave Usage' }
  },
  {
    path: 'payroll/timekeeping-reports/overtime',
    name: 'payroll_timekeeping_reports_overtime',
    component: () => import('@/src/module/payroll/reports/pages/timekeeping_reports/overtime/Overtime.vue'),
    meta: { title: 'Overtime' }
  },
  {
    path: 'payroll/timekeeping-reports/absences',
    name: 'payroll_timekeeping_reports_absences',
    component: () => import('@/src/module/payroll/reports/pages/timekeeping_reports/absences/Absences.vue'),
    meta: { title: 'Absences' }
  },
  {
    path: 'payroll/timekeeping-reports/tardiness',
    name: 'payroll_timekeeping_reports_tardiness',
    component: () => import('@/src/module/payroll/reports/pages/timekeeping_reports/tardiness/Tardiness.vue'),
    meta: { title: 'Tardiness' }
  },
  {
    path: 'payroll/timekeeping-reports/undertime',
    name: 'payroll_timekeeping_reports_undertime',
    component: () => import('@/src/module/payroll/reports/pages/timekeeping_reports/undertime/Undertime.vue'),
    meta: { title: 'Undertime' }
  },
  {
    path: 'payroll/timekeeping-reports/night-differential',
    name: 'payroll_timekeeping_reports_night_differential',
    component: () => import('@/src/module/payroll/reports/pages/timekeeping_reports/night_differential/NightDifferential.vue'),
    meta: { title: 'Night Differential' }
  },
  {
    path: 'payroll/timesheet-adjustment',
    name: 'payroll_timesheet_adjustment',
    component: () => import('@/src/module/payroll/reports/pages/timesheet_adjustment/TimesheetAdjustment.vue'),
    meta: { title: 'Timesheet Adjustment' }
  },
  {
    path: 'payroll/timesheet-adjustment/change-shift',
    name: 'payroll_timesheet_adjustment_change_shift',
    component: () => import('@/src/module/payroll/reports/pages/timesheet_adjustment/change_shift/ChangeShift.vue'),
    meta: { title: 'Change shift' }
  },
  {
    path: 'payroll/timesheet-adjustment/logsheet',
    name: 'payroll_timesheet_adjustment_logsheet',
    component: () => import('@/src/module/payroll/reports/pages/timesheet_adjustment/logsheet/Logsheet.vue'),
    meta: { title: 'Logsheet' }
  },
  {
    path: 'payroll/timesheet-adjustment/overtime',
    name: 'payroll_timesheet_adjustment_overtime',
    component: () => import('@/src/module/payroll/reports/pages/timesheet_adjustment/overtime/Overtime.vue'),
    meta: { title: 'Overtime' }
  },
  {
    path: 'payroll/timesheet-adjustment/official-business-trip',
    name: 'payroll_timesheet_adjustment_official_business_trip',
    component: () => import('@/src/module/payroll/reports/pages/timesheet_adjustment/official_business_trip/OfficialBusinessTrip.vue'),
    meta: { title: 'Official Business Trip' }
  },
  {
    path: 'payroll/timesheet-adjustment/leaves',
    name: 'payroll_timesheet_adjustment_leaves',
    component: () => import('@/src/module/payroll/reports/pages/timesheet_adjustment/leaves/Leaves.vue'),
    meta: { title: 'Leaves' }
  },
  {
    path: 'payroll/payroll-reports',
    name: 'payroll_payroll_reports',
    component: () => import('@/src/module/payroll/reports/pages/payroll_reports/PayrollReports.vue'),
    meta: { title: 'Payroll Reports' }
  },
  {
    path: 'payroll/payroll-reports/payroll-summary',
    name: 'payroll_payroll_reports_payroll_summary',
    component: () => import('@/src/module/payroll/reports/pages/payroll_reports/payroll_summary/PayrollSummary.vue'),
    meta: { title: 'Payroll Summary' }
  },
  {
    path: 'payroll/payroll-reports/payslip',
    name: 'payroll_payroll_reports_payslip',
    component: () => import('@/src/module/payroll/reports/pages/payroll_reports/payslip/Payslip.vue'),
    meta: { title: 'Payslip', chatbot: true }
  },
  {
    path: 'payroll/payroll-reports/ytd-report',
    name: 'payroll_payroll_reports_ytd_report',
    component: () => import('@/src/module/payroll/reports/pages/payroll_reports/ytd_report/YTDReport.vue'),
    meta: { title: 'YTD Report' }
  },
  {
    path: 'payroll/payroll-reports/13th-month-pro-rate',
    name: 'payroll_payroll_reports_13th_month_pro_rate',
    component: () => import('@/src/module/payroll/reports/pages/payroll_reports/13th_month_pro_rate/13thMonthProRate.vue'),
    meta: { title: '13th Month Pro Rate' }
  },
  {
    path: 'payroll/prooflist',
    name: 'payroll_prooflist',
    component: () => import('@/src/module/payroll/reports/pages/prooflist/ProofList.vue'),
    meta: { title: 'Proof List' }
  },
  {
    path: 'payroll/prooflist/payroll-register',
    name: 'payroll_prooflist_payroll_register',
    component: () => import('@/src/module/payroll/reports/pages/prooflist/payroll_register/PayrollRegister.vue'),
    meta: { title: 'Payroll Register' }
  },
  {
    path: 'payroll/prooflist/deduction-detail',
    name: 'payroll_prooflist_deduction_detail',
    component: () => import('@/src/module/payroll/reports/pages/prooflist/deduction_details/DeductionDetail.vue'),
    meta: { title: 'Deduction Detail' }
  },
  {
    path: 'payroll/prooflist/loan-detail',
    name: 'payroll_prooflist_loan_detail',
    component: () => import('@/src/module/payroll/reports/pages/prooflist/loan_details/LoanDetail.vue'),
    meta: { title: 'Loan Detail' }
  },
  {
    path: 'payroll/prooflist/transaction-detail',
    name: 'payroll_prooflist_transaction_detail',
    component: () => import('@/src/module/payroll/reports/pages/prooflist/transaction_details/TransactionDetail.vue'),
    meta: { title: 'Transaction Detail' }
  },
  {
    path: 'payroll/prooflist/overtime-detail',
    name: 'payroll_prooflist_overtime_detail',
    component: () => import('@/src/module/payroll/reports/pages/prooflist/overtime_details/OvertimeDetail.vue'),
    meta: { title: 'Overtime Detail' }
  },
  {
    path: 'payroll/prooflist/control-total-schedule',
    name: 'payroll_prooflist_control_total_schedule',
    component: () => import('@/src/module/payroll/reports/pages/prooflist/control_total_schedule/ControlTotalSchedule.vue'),
    meta: { title: 'Control Total Schedule' }
  },
  {
    path: 'payroll/prooflist/13th-month-details',
    name: 'payroll_prooflist_13th_month_details',
    component: () => import('@/src/module/payroll/reports/pages/prooflist/13th_month_details/13thMonthDetails.vue'),
    meta: { title: '13th Month Details' }
  },
  {
    path: 'payroll/transaction-logs',
    name: 'payroll_transaction_logs',
    component: () => import('@/src/module/payroll/reports/pages/transaction_logs/TransactionLogs.vue'),
    meta: { title: 'Transaction Logs' }
  },
  {
    path: 'payroll/journal-voucher',
    name: 'payroll_journal_voucher',
    component: () => import('@/src/module/payroll/reports/pages/journal_voucher/JournalVoucher.vue'),
    meta: { title: 'Journal Voucher & SAP Exporter' }
  },
];