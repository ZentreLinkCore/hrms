export default [
  {
    path: 'hr/daily-temperature',
    name: 'hr_daily_temperature',
    component: () => import('@/src/module/hr/daily_temperature/pages/DailyTemperature.vue'),
    meta: { title: 'Daily Temperature' }
  },
];