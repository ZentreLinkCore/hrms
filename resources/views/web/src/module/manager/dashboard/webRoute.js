export default [
  {
    path: 'manager/dashboard',
    name: 'manager_dashboard',
    component: () => import('@/src/module/manager/dashboard/pages/Dashboard.vue'),
    meta: { title: 'Dashboard' }
  },
];