export default [
  {
    path: 'timekeeping/timesheet-processing',
    name: 'timesheet_processing',
    component: () => import('@/src/module/timekeeping/timesheet_processing/pages/TimesheetProcessing.vue'),
    meta: { title: 'Timesheet Processing' }
  },
];