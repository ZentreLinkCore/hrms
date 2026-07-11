export default [
  {
    path: 'payroll/payroll-periods',
    name: 'payroll_payroll_periods',
    component: () => import('@/src/module/payroll/maintenance/pages/payroll_periods/PayrollPeriods.vue'),
    meta: { title: 'Payroll Periods' }
  },
  {
    path: 'payroll/payroll-groups',
    name: 'payroll_payroll_groups',
    component: () => import('@/src/module/payroll/maintenance/pages/payroll_groups/PayrollGroups.vue'),
    meta: { title: 'Payroll Groups' }
  },
  {
    path: 'payroll/bank-list',
    name: 'payroll_bank_list',
    component: () => import('@/src/module/payroll/maintenance/pages/bank_list/BankList.vue'),
    meta: { title: 'Bank List' }
  },
  {
    path: 'payroll/overtime-rates',
    name: 'payroll_overtime_rates',
    component: () => import('@/src/module/payroll/maintenance/pages/overtime_rates/OvertimeRates.vue'),
    meta: { title: 'Overtime Rates' }
  },
];