export default [
  // Primary Consolidated Government Routines Portal Landing
  {
    path: 'payroll/government-routines',
    name: 'payroll_government_routines',
    component: () => import('@/src/module/payroll/government_routines/pages/GovernmentRoutines.vue'),
    meta: { title: 'Government Compliance & Statutory Routines Portal' },
  },

  // Legacy Agency Landing Route Redirects
  {
    path: 'payroll/sss',
    redirect: { path: '/payroll/government-routines', query: { agency: 'sss' } },
  },
  {
    path: 'payroll/phil-health',
    redirect: { path: '/payroll/government-routines', query: { agency: 'philhealth' } },
  },
  {
    path: 'payroll/pag-ibig',
    redirect: { path: '/payroll/government-routines', query: { agency: 'pagibig' } },
  },
  {
    path: 'payroll/bir',
    redirect: { path: '/payroll/government-routines', query: { agency: 'bir' } },
  },

  // Statutory Reports & Master Tables
  {
    path: 'payroll/government-routines/loan-remittance',
    name: 'payroll_government_routines_loan_remittance',
    component: () => import('@/src/module/payroll/government_routines/pages/loan_remittance/LoanRemittanceReport.vue'),
    meta: { title: 'Loan Remittance Consolidation Report' },
  },
  {
    path: 'payroll/loan-remittance',
    name: 'payroll_loan_remittance',
    component: () => import('@/src/module/payroll/government_routines/pages/loan_remittance/LoanRemittanceReport.vue'),
    meta: { title: 'Loan Remittance Report' },
  },
  {
    path: 'payroll/government-routines/monthly-contribution',
    name: 'payroll_government_routines_monthly_contribution',
    component: () => import('@/src/module/payroll/government_routines/pages/monthly_contribution/MonthlyContributionReport.vue'),
    meta: { title: 'Monthly Contribution Compliance Report' },
  },
  {
    path: 'payroll/monthly-contribution',
    name: 'payroll_monthly_contribution',
    component: () => import('@/src/module/payroll/government_routines/pages/monthly_contribution/MonthlyContributionReport.vue'),
    meta: { title: 'Monthly Contribution Report' },
  },

  // SSS Modules
  {
    path: 'payroll/sss/table',
    name: 'payroll_sss_table',
    component: () => import('@/src/module/payroll/government_routines/pages/sss/table/Table.vue'),
    meta: { title: 'SSS - Table' },
  },
  {
    path: 'payroll/sss/monthly-contribution',
    name: 'payroll_sss_monthly_contribution',
    component: () => import('@/src/module/payroll/government_routines/pages/sss/monthly_contribution/MonthlyContribution.vue'),
    meta: { title: 'SSS - Monthly Contribution' },
  },
  {
    path: 'payroll/sss/loan-remittance',
    name: 'payroll_sss_loan_remittance',
    component: () => import('@/src/module/payroll/government_routines/pages/sss/loan_remittance/LoanRemittance.vue'),
    meta: { title: 'SSS - Loan Remittance' },
  },

  // PhilHealth Modules
  {
    path: 'payroll/phil-health/table',
    name: 'payroll_phil_health_table',
    component: () => import('@/src/module/payroll/government_routines/pages/philhealth/table/Table.vue'),
    meta: { title: 'PhilHealth - Table' },
  },
  {
    path: 'payroll/phil-health/monthly-contribution',
    name: 'payroll_phil_health_monthly_contribution',
    component: () => import('@/src/module/payroll/government_routines/pages/philhealth/monthly_contribution/MonthlyContribution.vue'),
    meta: { title: 'PhilHealth - Monthly Contribution' },
  },

  // Pag-IBIG Modules
  {
    path: 'payroll/pag-ibig/table',
    name: 'payroll_pag_ibig_table',
    component: () => import('@/src/module/payroll/government_routines/pages/pagibig/table/Table.vue'),
    meta: { title: 'Pag-IBIG - Table' },
  },
  {
    path: 'payroll/pag-ibig/monthly-contribution',
    name: 'payroll_pag_ibig_monthly_contribution',
    component: () => import('@/src/module/payroll/government_routines/pages/pagibig/monthly_contribution/MonthlyContribution.vue'),
    meta: { title: 'Pag-IBIG - Monthly Contribution' },
  },
  {
    path: 'payroll/pag-ibig/loan-remittance',
    name: 'payroll_pag_ibig_loan_remittance',
    component: () => import('@/src/module/payroll/government_routines/pages/pagibig/loan_remittance/LoanRemittance.vue'),
    meta: { title: 'Pag-IBIG - Loan Remittance' },
  },

  // BIR Tax Table (Unified Periodic & Annual)
  {
    path: 'payroll/bir/tax-table',
    name: 'payroll_bir_tax_table',
    component: () => import('@/src/module/payroll/government_routines/pages/bir/periodic_tax_table/PeriodicTaxTable.vue'),
    meta: { title: 'BIR - Tax Table' },
  },
  {
    path: 'payroll/bir/periodic-tax-table',
    name: 'payroll_bir_periodic_tax_table',
    component: () => import('@/src/module/payroll/government_routines/pages/bir/periodic_tax_table/PeriodicTaxTable.vue'),
    meta: { title: 'BIR - Tax Table' },
  },
  {
    path: 'payroll/government-routines/bir/periodic-tax-table',
    name: 'payroll_government_routines_bir_periodic_tax_table',
    component: () => import('@/src/module/payroll/government_routines/pages/bir/periodic_tax_table/PeriodicTaxTable.vue'),
    meta: { title: 'BIR - Tax Table' },
  },
  {
    path: 'payroll/bir/annual-tax-table',
    name: 'payroll_bir_annual_tax_table',
    component: () => import('@/src/module/payroll/government_routines/pages/bir/periodic_tax_table/PeriodicTaxTable.vue'),
    meta: { title: 'BIR - Tax Table (Annual)' },
  },
  {
    path: 'payroll/government-routines/bir/annual-tax-table',
    name: 'payroll_government_routines_bir_annual_tax_table',
    component: () => import('@/src/module/payroll/government_routines/pages/bir/periodic_tax_table/PeriodicTaxTable.vue'),
    meta: { title: 'BIR - Tax Table (Annual)' },
  },
  {
    path: 'payroll/bir/monthly-ITW',
    name: 'payroll_bir_monthly_ITW',
    component: () => import('@/src/module/payroll/government_routines/pages/bir/monthly_itw/MonthlyITW.vue'),
    meta: { title: 'BIR - Monthly ITW' },
  },
  {
    path: 'payroll/government-routines/bir/monthly-ITW',
    name: 'payroll_government_routines_bir_monthly_ITW',
    component: () => import('@/src/module/payroll/government_routines/pages/bir/monthly_itw/MonthlyITW.vue'),
    meta: { title: 'BIR - Monthly ITW' },
  },

  {
    path: 'payroll/bir/bir-1601C',
    name: 'payroll_bir_bir_1601C',
    component: () => import('@/src/module/payroll/government_routines/pages/bir/bir_1601C/BIR1601C.vue'),
    meta: { title: 'BIR - BIR 1601C' },
  },
  {
    path: 'payroll/bir/bir-form-2316',
    name: 'payroll_bir_bir_form_2316',
    component: () => import('@/src/module/payroll/government_routines/pages/bir/bir_form_2316/BIRForm2316.vue'),
    meta: { title: 'BIR - BIR Form 2316' },
  },
  {
    path: 'payroll/bir/bir-1604C',
    name: 'payroll_bir_bir_1604C',
    component: () => import('@/src/module/payroll/government_routines/pages/bir/bir_1604C/BIR1604C.vue'),
    meta: { title: 'BIR - BIR 1604C' },
  },
  {
    path: 'payroll/bir/schedule-1-alphalist-of-employees',
    name: 'payroll_bir_schedule_1_alphalist_of_employees',
    component: () => import('@/src/module/payroll/government_routines/pages/bir/alphalist_schedule_1/Schedule1AlphalistOfEmployees.vue'),
    meta: { title: 'BIR - Schedule 1 Alphalist of Employees' },
  },
  {
    path: 'payroll/bir/schedule-2-alphalist-of-minimum-wage-earners',
    name: 'payroll_bir_schedule_2_alphalist_of_minimum_wage_earners',
    component: () => import('@/src/module/payroll/government_routines/pages/bir/alphalist_schedule_2/Schedule2AlphalistOfMinimumWageEarners.vue'),
    meta: { title: 'BIR - Schedule 2 Alphalist of Minimum Wage Earners' },
  },
];