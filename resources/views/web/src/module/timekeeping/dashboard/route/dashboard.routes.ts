import type { RouteRecordRaw } from 'vue-router';

const routes: RouteRecordRaw[] = [
  {
    path: 'timekeeping/dashboard',
    name: 'timekeeping_dashboard',
    component: () => import('@/src/module/timekeeping/dashboard/pages/Dashboard.vue'),
    meta: { title: 'Timekeeping Dashboard' }
  },
];

export default routes;
