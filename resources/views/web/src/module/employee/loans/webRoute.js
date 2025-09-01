export default [
  {
    path: 'employee/loans',
    name: 'employee_loans',
    component: () => import('@/src/module/employee/loans/pages/Loans.vue'),
    meta: { title: 'Loans' }
  },
];