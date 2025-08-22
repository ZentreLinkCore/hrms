export default [
  {
    path: 'manager/myteam/attendance',
    name: 'manager_myteam_attendance',
    component: () => import('@/src/module/manager/myteam/pages/attendance/Attendance.vue'),
    meta: { title: 'My Team Attendance' }
  },
  {
    path: 'manager/myteam/timesheet',
    name: 'manager_myteam_timesheet',
    component: () => import('@/src/module/manager/myteam/pages/timesheet/Timesheet.vue'),
    meta: { title: 'My Team Timesheet' }
  },
  {
    path: 'manager/myteam/filing-in-behalf',
    name: 'manager_myteam_filing_in_behalf',
    component: () => import('@/src/module/manager/myteam/pages/filing_behalf.vue/FilingInBehalf.vue'),
    meta: { title: 'My Team Filing In Behalf' }
  },
];