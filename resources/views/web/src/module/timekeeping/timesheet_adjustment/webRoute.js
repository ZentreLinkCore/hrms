export default [
  {
    path: 'timekeeping/timesheet-adjustment',
    name: 'timesheet_adjustment',
    component: () => import('@/src/module/timekeeping/timesheet_adjustment/pages/TimesheetAdjustment.vue'),
    meta: { title: 'Timesheet Adjustment' }
  },
];