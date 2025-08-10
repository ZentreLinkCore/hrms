export default [
  {
    path: 'timekeeping/timesheet-closing',
    name: 'timesheet_closing',
    component: () => import('@/src/module/timekeeping/timesheet_closing/pages/TimesheetClosing.vue'),
    meta: { title: 'Timesheet Closing' }
  },
];