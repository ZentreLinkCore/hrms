export default [
  {
    path: 'employee/profile',
    name: 'employee_profile',
    component: () => import('@/src/module/employee/profile/pages/Profile.vue'),
    meta: { title: 'Employee Profile' }
  },
];