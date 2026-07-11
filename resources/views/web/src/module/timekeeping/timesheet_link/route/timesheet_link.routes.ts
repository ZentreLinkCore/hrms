import type { RouteRecordRaw } from 'vue-router';

const routes: RouteRecordRaw[] = [
  {
    path: 'timekeeping/timesheet-link',
    name: 'timesheet_link',
    component: () => import('@/src/module/timekeeping/timesheet_link/pages/TimesheetLink.vue'),
    meta: { title: 'Timesheet Link' }
  },
];

export default routes;
