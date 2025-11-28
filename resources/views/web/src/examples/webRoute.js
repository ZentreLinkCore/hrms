export default [
  {
    path: 'examples/calendar',
    name: 'calendar_example',
    component: () => import('@/src/examples/CalendarUsageExample.vue'),
    meta: { title: 'Calendar Component Example' }
  },
];