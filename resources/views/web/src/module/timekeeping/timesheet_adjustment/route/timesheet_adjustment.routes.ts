import type { RouteRecordRaw } from 'vue-router';

const routes: RouteRecordRaw[] = [
  {
    path: 'timekeeping/timesheet-adjustment',
    alias: ['/timekeeping/timesheet-adjustment', 'timekeeping/timesheet_adjustment', '/timekeeping/timesheet_adjustment'],
    name: 'tk_timesheet_adjustment',
    component: () => import('../pages/TimesheetAdjustment.vue'),
    meta: { title: 'Timesheet Adjustment' },
  },
];

export default routes;
