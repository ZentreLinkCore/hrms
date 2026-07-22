import http from '@/app/axios/axiosInstance';

export default [
  {
    path: 'payroll/regular-cycle',
    name: 'payroll_regular_cycle',
    component: () => import('@/src/module/payroll/payroll_processing/pages/regular_cycle/RegularCycle.vue'),
    meta: { title: 'Regular Cycle' }
  },
  {
    path: 'payroll/special-pay',
    name: 'payroll_special_pay',
    component: () => import('@/src/module/payroll/payroll_processing/pages/special_pay/SpecialPay.vue'),
    meta: { title: 'Special Pay' }
  },
  {
    path: 'payroll/13th-month-pay',
    name: 'payroll_13th_month_pay',
    component: () => import('@/src/module/payroll/payroll_processing/pages/13thmonth_pay/13thMonthPay.vue'),
    meta: { title: '13th Month Pay' }
  },

  {
    path: 'payroll/retro-active',
    name: 'payroll_retro_active',
    component: () => import('@/src/module/payroll/payroll_processing/pages/retro_active/RetroActive.vue'),
    meta: { title: 'Retro Active' },
    beforeEnter: async (_to: any, _from: any, next: any) => {
      try {
        const response = await http.get('/api/admin/payroll-settings');
        if (response.data?.map?.retro_pay_mode === 'merged') {
          return next({ name: 'payroll_regular_cycle' });
        }
      } catch (e) {
        // Fallback to allowing access if check fails
      }
      next();
    }
  },
  {
    path: 'payroll/final-pay',
    name: 'payroll_final_pay',
    component: () => import('@/src/module/payroll/payroll_processing/pages/final_pay/FinalPay.vue'),
    meta: { title: 'Final Pay' }
  },
  {
    path: 'payroll/year-end',
    name: 'payroll_year_end',
    component: () => import('@/src/module/payroll/payroll_processing/pages/year_end/YearEnd.vue'),
    meta: { title: 'Year End' }
  },
];