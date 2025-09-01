export default [
  {
    path: 'timekeeping/night-differential',
    name: 'tk_night_differential',
    component: () => import('@/src/module/timekeeping/night_differential/pages/NightDifferential.vue'),
    meta: { title: 'Night Differential' }
  },
];