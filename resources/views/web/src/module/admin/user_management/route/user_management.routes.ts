import type { RouteRecordRaw } from 'vue-router';

const routes: RouteRecordRaw[] = [
  {
    path: 'admin/users',
    name: 'admin_users',
    component: () => import('@/src/module/admin/user_management/pages/UserManagement.vue'),
    meta: { title: 'User Management' }
  },
];

export default routes;
