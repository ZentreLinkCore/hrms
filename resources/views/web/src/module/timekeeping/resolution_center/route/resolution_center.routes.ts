import type { RouteRecordRaw } from 'vue-router';

const routes: RouteRecordRaw[] = [
  {
    path: 'timekeeping/resolution-center',
    name: 'resolution_center',
    component: () => import('@/src/module/timekeeping/resolution_center/pages/ResolutionCenter.vue'),
    meta: { title: 'Resolution Center' }
  },
];

export default routes;
