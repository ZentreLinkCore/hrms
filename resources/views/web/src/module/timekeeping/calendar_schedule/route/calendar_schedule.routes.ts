import type { RouteRecordRaw } from 'vue-router';

const routes: RouteRecordRaw[] = [
  {
    path: 'timekeeping/calendar-schedule',
    name: 'calendar_schedule',
    component: () => import('@/src/module/timekeeping/calendar_schedule/pages/CalendarSchedule.vue'),
    meta: { title: 'Calendar Schedule' }
  },
];

export default routes;
