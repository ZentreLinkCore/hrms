export default [
  {
    path: 'timekeeping/holidays',
    name: 'tk_holidays',
    component: () => import('@/src/module/timekeeping/holidays/pages/Holidays.vue'),
    meta: { title: 'Holidays' }
  },
];