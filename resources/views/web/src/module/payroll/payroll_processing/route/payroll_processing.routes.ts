

export default [
  {
    path: 'payroll/regular-cycle',
    name: 'payroll_regular_cycle',
    component: () => import('@/src/module/payroll/payroll_processing/pages/regular_cycle/RegularCycle.vue'),
    meta: { title: 'Regular Cycle', chatbot: true }
  },

  {
    path: 'payroll/13th-month-pay',
    name: 'payroll_13th_month_pay',
    component: () => import('@/src/module/payroll/payroll_processing/pages/13thmonth_pay/13thMonthPay.vue'),
    meta: { title: '13th Month Pay', chatbot: true }
  },

  {
    path: 'payroll/retro-active',
    name: 'payroll_retro_active',
    component: () => import('@/src/module/payroll/payroll_processing/pages/retro_active/RetroActive.vue'),
    meta: { title: 'Retro Active', chatbot: true }
  },
  {
    path: 'payroll/final-pay',
    name: 'payroll_final_pay',
    component: () => import('@/src/module/payroll/payroll_processing/pages/final_pay/FinalPay.vue'),
    meta: { title: 'Final Pay', chatbot: true }
  },
  {
    path: 'payroll/year-end',
    name: 'payroll_year_end',
    component: () => import('@/src/module/payroll/payroll_processing/pages/year_end/YearEnd.vue'),
    meta: { title: 'Year End', chatbot: true }
  },
];