export default [
  {
    path: 'timekeeping/final-pay-processing',
    name: 'finalpay_processing',
    component: () => import('@/src/module/timekeeping/finalpay_processing/pages/FinalPayProcessing.vue'),
    meta: { title: 'Final Pay Processing' }
  },
];