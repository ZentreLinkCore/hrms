export default [
  {
    path: 'admin/examples',
    name: 'admin_examples_showcase',
    component: () => import('@/src/module/admin/examples/pages/ComponentsShowcase.vue'),
    meta: { title: 'Components Showcase - Admin Only' }
  },
  {
    path: 'admin/examples/calendar',
    name: 'admin_calendar_example',
    component: () => import('@/src/examples/CalendarUsageExample.vue'),
    meta: { title: 'Calendar Component Example - Admin Only' }
  },
  // Add more admin examples here in the future
  // {
  //   path: 'admin/examples/components',
  //   name: 'admin_components_example',
  //   component: () => import('@/src/examples/ComponentsExample.vue'),
  //   meta: { title: 'Components Library Example' }
  // },
];