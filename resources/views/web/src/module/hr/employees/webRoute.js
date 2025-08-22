export default [
  {
    path: 'hr/employees',
    name: 'hr_employees',
    component: () => import('@/src/module/hr/employees/pages/Employees.vue'),
    meta: { title: 'Employees' }
  },
  {
    path: 'hr/employees/details',
    name: 'hr_employee_details',
    component: () => import('@/src/module/hr/employees/pages/EmployeeDetails.vue'),
    meta: { title: 'Employee Details' }
  },
];