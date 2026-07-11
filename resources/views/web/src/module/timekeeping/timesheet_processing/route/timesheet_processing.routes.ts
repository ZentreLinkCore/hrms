import type { RouteRecordRaw } from 'vue-router';

const routes: RouteRecordRaw[] = [
  {
    path: 'timekeeping/timesheet-processing',
    name: 'timesheet_processing',
    component: () => import('@/src/module/timekeeping/timesheet_processing/pages/TimesheetProcessing.vue'),
    meta: { title: 'Timesheet Processing' }
  },
];

export default routes;
