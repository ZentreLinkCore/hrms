import type { RouteRecordRaw } from 'vue-router';

const routes: RouteRecordRaw[] = [
  {
    path: 'timekeeping/leave-records',
    name: 'leave_records',
    component: () => import('@/src/module/timekeeping/leave_records/pages/LeaveRecords.vue'),
    meta: { title: 'Leave Records' }
  },
];

export default routes;
