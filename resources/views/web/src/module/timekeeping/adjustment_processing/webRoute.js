export default [
  {
    path: 'timekeeping/adjustment-processing',
    name: 'adjustment_processing',
    component: () => import('@/src/module/timekeeping/adjustment_processing/pages/AdjustmentProcessing.vue'),
    meta: { title: 'Adjustment Processing' }
  },
];