export default [
  {
    path: 'admin/migrations',
    name: 'admin_migrations',
    component: () => import('@/src/module/admin/database/pages/Migrations.vue'),
    meta: { title: 'Database Migrations' }
  },
];
