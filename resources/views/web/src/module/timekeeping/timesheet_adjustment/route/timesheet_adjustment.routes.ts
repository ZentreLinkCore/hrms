import type { RouteRecordRaw } from 'vue-router';

const routes: RouteRecordRaw[] = [
  {
    path: 'timekeeping/timesheet-adjustment',
    name: 'tk_timesheet_adjustment',
    component: () => import('@/src/module/timekeeping/timesheet_adjustment/pages/TimesheetAdjustment.vue'),
    meta: { title: 'Timesheet Adjustment' }
  },
];

export default routes;