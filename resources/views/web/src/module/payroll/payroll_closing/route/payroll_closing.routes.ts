import type { RouteRecordRaw } from 'vue-router';

const routes: RouteRecordRaw[] = [
  {
    path: 'payroll/payroll-closing',
    name: 'payroll_closing',
    component: () => import('@/src/module/payroll/payroll_closing/pages/PayrollClosing.vue'),
    meta: { title: 'Payroll Closing' }
  },
];

export default routes;
