export default [
  {
    path: 'employee/messages',
    name: 'employee_messages',
    component: () => import('@/src/module/employee/messages/pages/Messages.vue'),
    meta: { title: 'Messages', hideFooter: true, lockViewport: true }
  },
];
