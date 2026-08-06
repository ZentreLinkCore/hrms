import type { RouteRecordRaw } from 'vue-router';

const routes: RouteRecordRaw[] = [
  {
    path: 'admin/roles',
    name: 'admin_roles',
    component: () => import('@/src/module/admin/role_management/pages/RoleManagement.vue'),
    meta: { title: 'Role Management' }
  },
];

export default routes;
