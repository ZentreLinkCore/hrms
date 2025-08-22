export default [
  {
    path: 'payroll/dashboard',
    name: 'payroll_dashboard',
    component: () => import('@/src/module/payroll/dashboard/pages/Dashboard.vue'),
    meta: { title: 'Dashboard' }
  },
];