export default [
  {
    path: 'timekeeping/daily-monitoring',
    name: 'timekeeping_daily_monitoring',
    component: () => import('@/src/module/timekeeping/daily_monitoring/pages/DailyMonitoring.vue'),
    meta: { title: 'Daily Monitoring' }
  },
];