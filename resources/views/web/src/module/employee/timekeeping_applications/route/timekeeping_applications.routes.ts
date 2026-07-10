export default [
  {
    path: 'employee/timekeeping-applications',
    name: 'employee_timekeeping_applications',
    component: () => import('@/src/module/employee/timekeeping_applications/pages/TimekeepingApplications.vue'),
    meta: { title: 'Timekeeping Applications' }
  },
];