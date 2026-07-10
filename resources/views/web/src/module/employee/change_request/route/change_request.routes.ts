export default [
  {
    path: 'employee/change-request',
    name: 'employee_change_request',
    component: () => import('@/src/module/employee/change_request/pages/ChangeRequest.vue'),
    meta: { title: 'Change Request' }
  },
];