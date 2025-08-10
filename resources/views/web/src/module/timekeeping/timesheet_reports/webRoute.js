export default [
  {
    path: 'timekeeping/timesheet-reports',
    name: 'timesheet_reports',
    component: () => import('@/src/module/timekeeping/timesheet_reports/pages/TimesheetReports.vue'),
    meta: { title: 'Timesheet Reports' }
  },
];