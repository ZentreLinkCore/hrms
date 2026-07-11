import type { RouteRecordRaw } from 'vue-router';

const routes: RouteRecordRaw[] = [
  {
    path: 'timekeeping/night-differential',
    name: 'tk_night_differential',
    component: () => import('@/src/module/timekeeping/night_differential/pages/NightDifferential.vue'),
    meta: { title: 'Night Differential' }
  },
];

export default routes;
