export default [
  {
    path: 'hr/employee-masterlist',
    name: 'hr_employee_masterlist',
    component: () => import('@/src/module/hr/employee_masterlist/pages/EmployeeMasterlist.vue'),
    meta: { title: 'Employee Masterlist' }
  },
];