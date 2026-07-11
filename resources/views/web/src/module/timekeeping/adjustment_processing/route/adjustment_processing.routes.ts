import type { RouteRecordRaw } from 'vue-router';

const routes: RouteRecordRaw[] = [
  {
    path: 'timekeeping/adjustment-processing',
    name: 'adjustment_processing',
    component: () => import('@/src/module/timekeeping/adjustment_processing/pages/AdjustmentProcessing.vue'),
    meta: { title: 'Adjustment Processing' }
  },
];

export default routes;
