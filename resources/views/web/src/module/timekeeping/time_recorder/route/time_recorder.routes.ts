import type { RouteRecordRaw } from 'vue-router';

const routes: RouteRecordRaw[] = [
  {
    path: 'timekeeping/time-recorder',
    name: 'tk_time_recorder',
    component: () => import('@/src/module/timekeeping/time_recorder/pages/TimeRecorder.vue'),
    meta: { title: 'Time Recorder' }
  },
];

export default routes;
