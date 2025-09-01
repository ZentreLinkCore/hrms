export default [
  {
    path: 'manager/menu/applications-request',
    name: 'manager_menu_applications_request',
    component: () => import('@/src/module/manager/approvers_menu/pages/ApplicationRequest.vue'),
    meta: { title: 'Applications Request' }
  },
];