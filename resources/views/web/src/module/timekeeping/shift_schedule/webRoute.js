export default [
  {
    path: 'timekeeping/shift-schedule',
    name: 'tk_shift_schedule',
    component: () => import('@/src/module/timekeeping/shift_schedule/pages/ShiftSchedule.vue'),
    meta: { title: 'Shift Schedule' }
  },
];