export default [
  {
    path: 'employee/payslip',
    name: 'employee_payslip',
    component: () => import('@/src/module/employee/payslip/pages/Payslip.vue'),
    meta: { title: 'Payslip' }
  },
];