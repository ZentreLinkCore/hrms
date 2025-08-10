export default [
  {
    path: 'timekeeping/applications',
    name: 'tk_applications',
    component: () => import('@/src/module/timekeeping/applications/pages/Applications.vue'),
    meta: { title: 'Timekeeping Applications' }
  },
];