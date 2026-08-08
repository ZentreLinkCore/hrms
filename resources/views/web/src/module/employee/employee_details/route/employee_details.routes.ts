import type { RouteRecordRaw } from 'vue-router';

const routes: RouteRecordRaw[] = [
  {
    path: 'employee/employee-details',
    name: 'employee_employee_details',
    component: () => import('../pages/EmployeeDetails.vue'),
    meta: { title: 'Employee Details' },
  },
];

export default routes;