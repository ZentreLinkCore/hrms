export default [
  {
    path: 'payroll/government-routines/loan-remittance',
    name: 'payroll_government_routines_loan_remittance',
    component: () => import('@/src/module/payroll/government_routines/pages/loan_remittance/LoanRemittanceReport.vue'),
    meta: { title: 'Loan Remittance Consolidation Report' }
  },
  {
    path: 'payroll/loan-remittance',
    name: 'payroll_loan_remittance',
    component: () => import('@/src/module/payroll/government_routines/pages/loan_remittance/LoanRemittanceReport.vue'),
    meta: { title: 'Loan Remittance Report' }
  },
  {
    path: 'payroll/government-routines/monthly-contribution',
    name: 'payroll_government_routines_monthly_contribution',
    component: () => import('@/src/module/payroll/government_routines/pages/monthly_contribution/MonthlyContributionReport.vue'),
    meta: { title: 'Monthly Contribution Compliance Report' }
  },
  {
    path: 'payroll/monthly-contribution',
    name: 'payroll_monthly_contribution',
    component: () => import('@/src/module/payroll/government_routines/pages/monthly_contribution/MonthlyContributionReport.vue'),
    meta: { title: 'Monthly Contribution Report' }
  },
  {
    path: 'payroll/sss',
    name: 'payroll_sss',
    component: () => import('@/src/module/payroll/government_routines/pages/sss/SSS.vue'),
    meta: { title: 'SSS' }
  },
  {
    path: 'payroll/sss/employer-details',
    name: 'payroll_sss_employer_details',
    component: () => import('@/src/module/payroll/government_routines/pages/sss/employer_details/EmployerDetails.vue'),
    meta: { title: 'SSS - Employer Details' }
  },
  {
    path: 'payroll/sss/table',
    name: 'payroll_sss_table',
    component: () => import('@/src/module/payroll/government_routines/pages/sss/table/Table.vue'),
    meta: { title: 'SSS - Table' }
  },
  {
    path: 'payroll/sss/monthly-contribution',
    name: 'payroll_sss_monthly_contribution',
    component: () => import('@/src/module/payroll/government_routines/pages/sss/monthly_contribution/MonthlyContribution.vue'),
    meta: { title: 'SSS - Monthly Contribution' }
  },
  {
    path: 'payroll/sss/loan-remittance',
    name: 'payroll_sss_loan_remittance',
    component: () => import('@/src/module/payroll/government_routines/pages/sss/loan_remittance/LoanRemittance.vue'),
    meta: { title: 'SSS - Loan Remittance' }
  },
  {
    path: 'payroll/phil-health',
    name: 'payroll_phil_health',
    component: () => import('@/src/module/payroll/government_routines/pages/philhealth/PhilHealth.vue'),
    meta: { title: 'PhilHealth' }
  },
  {
    path: 'payroll/phil-health/employer-details',
    name: 'payroll_phil_health_employer_details',
    component: () => import('@/src/module/payroll/government_routines/pages/philhealth/employer_details/EmployerDetails.vue'),
    meta: { title: 'PhilHealth - Employer Details' }
  },
  {
    path: 'payroll/phil-health/table',
    name: 'payroll_phil_health_table',
    component: () => import('@/src/module/payroll/government_routines/pages/philhealth/table/Table.vue'),
    meta: { title: 'PhilHealth - Table' }
  },
  {
    path: 'payroll/phil-health/monthly-contribution',
    name: 'payroll_phil_health_monthly_contribution',
    component: () => import('@/src/module/payroll/government_routines/pages/philhealth/monthly_contribution/MonthlyContribution.vue'),
    meta: { title: 'SSS - Monthly Contribution' }
  },
  {
    path: 'payroll/pag-ibig',
    name: 'payroll_pag_ibig',
    component: () => import('@/src/module/payroll/government_routines/pages/pagibig/PagIbig.vue'),
    meta: { title: 'Pag-IBIG' }
  },
  {
    path: 'payroll/pag-ibig/employer-details',
    name: 'payroll_pag_ibig_employer_details',
    component: () => import('@/src/module/payroll/government_routines/pages/pagibig/employer_details/EmployerDetails.vue'),
    meta: { title: 'Pag-IBIG - Employer Details' }
  },
  {
    path: 'payroll/pag-ibig/table',
    name: 'payroll_pag_ibig_table',
    component: () => import('@/src/module/payroll/government_routines/pages/pagibig/table/Table.vue'),
    meta: { title: 'Pag-IBIG - Table' }
  },
  {
    path: 'payroll/pag-ibig/monthly-contribution',
    name: 'payroll_pag_ibig_monthly_contribution',
    component: () => import('@/src/module/payroll/government_routines/pages/pagibig/monthly_contribution/MonthlyContribution.vue'),
    meta: { title: 'Pag-IBIG - Monthly Contribution' }
  },
  {
    path: 'payroll/pag-ibig/loan-remittance',
    name: 'payroll_pag_ibig_loan_remittance',
    component: () => import('@/src/module/payroll/government_routines/pages/pagibig/loan_remittance/LoanRemittance.vue'),
    meta: { title: 'Pag-IBIG - Loan Remittance' }
  },
  {
    path: 'payroll/bir',
    name: 'payroll_bir',
    component: () => import('@/src/module/payroll/government_routines/pages/bir/BIR.vue'),
    meta: { title: 'BIR' }
  },
  {
    path: 'payroll/bir/employer-details',
    name: 'payroll_bir_employer_details',
    component: () => import('@/src/module/payroll/government_routines/pages/bir/employer_details/EmployerDetails.vue'),
    meta: { title: 'BIR - Employer Details' }
  },
  {
    path: 'payroll/bir/periodic-tax-table',
    name: 'payroll_bir_periodic_tax_table',
    component: () => import('@/src/module/payroll/government_routines/pages/bir/periodic_tax_table/PeriodicTaxTable.vue'),
    meta: { title: 'BIR - Periodic Tax Table' }
  },
  {
    path: 'payroll/bir/annual-tax-table',
    name: 'payroll_bir_annual_tax_table',
    component: () => import('@/src/module/payroll/government_routines/pages/bir/annual_tax_table/AnnualTaxTable.vue'),
    meta: { title: 'BIR - Annual Tax Table' }
  },
  {
    path: 'payroll/bir/monthly-ITW',
    name: 'payroll_bir_monthly_ITW',
    component: () => import('@/src/module/payroll/government_routines/pages/bir/monthly_itw/MonthlyITW.vue'),
    meta: { title: 'BIR - Monthly ITW' }
  },
  {
    path: 'payroll/bir/bir-1601C',
    name: 'payroll_bir_bir_1601C',
    component: () => import('@/src/module/payroll/government_routines/pages/bir/bir_1601C/BIR1601C.vue'),
    meta: { title: 'BIR - BIR 1601C' }
  },
  {
    path: 'payroll/bir/bir-form-2316',
    name: 'payroll_bir_bir_form_2316',
    component: () => import('@/src/module/payroll/government_routines/pages/bir/bir_form_2316/BIRForm2316.vue'),
    meta: { title: 'BIR - BIR Form 2316' }
  },
  {
    path: 'payroll/bir/bir-1604C',
    name: 'payroll_bir_bir_1604C',
    component: () => import('@/src/module/payroll/government_routines/pages/bir/bir_1604C/BIR1604C.vue'),
    meta: { title: 'BIR - BIR 1604C' }
  },
  {
    path: 'payroll/bir/schedule-1-alphalist-of-employees',
    name: 'payroll_bir_schedule_1_alphalist_of_employees',
    component: () => import('@/src/module/payroll/government_routines/pages/bir/alphalist_schedule_1/Schedule1AlphalistOfEmployees.vue'),
    meta: { title: 'BIR - Schedule 1 Alphalist of Employees' }
  },
  {
    path: 'payroll/bir/schedule-2-alphalist-of-minimum-wage-earners',
    name: 'payroll_bir_schedule_2_alphalist_of_minimum_wage_earners',
    component: () => import('@/src/module/payroll/government_routines/pages/bir/alphalist_schedule_2/Schedule2AlphalistOfMinimumWageEarners.vue'),
    meta: { title: 'BIR - Schedule 2 Alphalist of Minimum Wage Earners' }
  },
];