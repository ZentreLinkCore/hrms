import type { RouteRecordRaw } from 'vue-router';

const routes: RouteRecordRaw[] = [
  {
    path: 'timekeeping/leave-conversion',
    name: 'leave_conversion',
    component: () => import('@/src/module/timekeeping/leave_conversion/pages/LeaveConversion.vue'),
    meta: { title: 'Leave Conversion' }
  },
];

export default routes;
