import type { RouteRecordRaw } from 'vue-router';

const routes: RouteRecordRaw[] = [
  {
    path: 'timekeeping/shift-schedule',
    name: 'tk_shift_schedule',
    component: () => import('@/src/module/timekeeping/shift_schedule/pages/ShiftSchedule.vue'),
    meta: { title: 'Shift Schedule' }
  },
];

export default routes;
