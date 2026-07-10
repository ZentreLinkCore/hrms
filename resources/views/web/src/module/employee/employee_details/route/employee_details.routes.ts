export default [
  {
    path: 'employee/employee-details',
    name: 'employee_employee_details',
    component: () => import('@/src/module/employee/employee_details/pages/EmployeeDetails.vue'),
    meta: { title: 'Employee Details' }
  },
];