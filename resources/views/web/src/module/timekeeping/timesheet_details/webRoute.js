export default [
  {
    path: 'timekeeping/timesheet-details',
    name: 'tk_timesheet_details',
    component: () => import('@/src/module/timekeeping/timesheet_details/pages/TimesheetDetails.vue'),
    meta: { title: 'Timesheet Details' }
  },
];