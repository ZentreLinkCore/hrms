export default [
  {
    path: 'hr/dashboard',
    name: 'hr_dashboard',
    component: () => import('@/src/module/hr/dashboard/pages/Dashboard.vue'),
    meta: { title: 'Dashboard' }
  },
];