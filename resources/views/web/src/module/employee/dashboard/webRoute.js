export default [
  {
    path: 'employee/dashboard',
    name: 'employee_dashboard',
    component: () => import('@/src/module/employee/dashboard/pages/Dashboard.vue'),
    meta: { title: 'Dashboard' }
  },
];