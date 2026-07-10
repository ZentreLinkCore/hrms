export default [
  {
    path: 'employee/calendar',
    name: 'employee_calendar',
    component: () => import('@/src/module/employee/calendar/pages/Calendar.vue'),
    meta: { title: 'Calendar' }
  },
];