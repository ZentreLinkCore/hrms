export default [
  {
    path: 'payroll/payroll-entries',
    name: 'payroll_payroll_entries',
    component: () => import('@/src/module/payroll/payroll_entries/pages/Entries.vue'),
    meta: { title: 'Payroll Entries' }
  },
  {
    path: 'payroll/timesheet-summary',
    name: 'payroll_timesheet_summary',
    component: () => import('@/src/module/payroll/payroll_entries/pages/timesheet_summary/TimesheetSummary.vue'),
    meta: { title: 'Timesheet Summary' }
  },
  {
    path: 'payroll/batch-entries',
    name: 'payroll_batch_entries',
    component: () => import('@/src/module/payroll/payroll_entries/pages/batch_entries/BatchEntries.vue'),
    meta: { title: 'Batch Entries' }
  },
  {
    path: 'payroll/recurring-entries',
    name: 'payroll_recurring_entries',
    component: () => import('@/src/module/payroll/payroll_entries/pages/recurring_entries/RecurringEntries.vue'),
    meta: { title: 'Recurring Entries' }
  },
  {
    path: 'payroll/service-charges',
    name: 'payroll_service_charges',
    component: () => import('@/src/module/payroll/payroll_entries/pages/service_charges/ServiceCharges.vue'),
    meta: { title: 'Service Charges' }
  },
  {
    path: 'payroll/loans',
    name: 'payroll_loans',
    component: () => import('@/src/module/payroll/payroll_entries/pages/loans/Loans.vue'),
    meta: { title: 'Loans' }
  },
  {
    path: 'payroll/bonus-special',
    name: 'payroll_bonus_special',
    component: () => import('@/src/module/payroll/payroll_entries/pages/bonus_special/BonusSpecial.vue'),
    meta: { title: 'Bonus Special' }
  },
];