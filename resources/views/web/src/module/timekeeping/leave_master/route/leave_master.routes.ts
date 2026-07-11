import type { RouteRecordRaw } from 'vue-router';

const routes: RouteRecordRaw[] = [
  {
    path: 'timekeeping/leave-master',
    name: 'tk_leave_master',
    component: () => import('@/src/module/timekeeping/leave_master/pages/LeaveMaster.vue'),
    meta: { title: 'Leave Master' }
  },
];

export default routes;
