export default [
  {
    path: 'employee/timesheet-details',
    name: 'employee_timesheet_details',
    component: () => import('@/src/module/employee/timesheet_details/pages/TimesheetDetails.vue'),
    meta: { title: 'Timesheet Details' }
  },
];