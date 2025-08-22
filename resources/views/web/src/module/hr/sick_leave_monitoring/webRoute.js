export default [
  {
    path: 'hr/sick-leave-monitoring',
    name: 'hr_sick_leave_monitoring',
    component: () => import('@/src/module/hr/sick_leave_monitoring/pages/SickLeaveMonitoring.vue'),
    meta: { title: 'Sick Leave Monitoring' }
  },
];  