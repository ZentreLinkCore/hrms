export default [
  {
    path: 'admin/dashboard',
    name: 'admin_dashboard',
    component: () => import('@/src/module/admin/dashboard/pages/Dashboard.vue'),
    meta: { title: 'Admin Dashboard' }
  },
];  