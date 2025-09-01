export default [
  {
    path: 'employee/compensation-and-benefits',
    name: 'employee_compensation_benefits',
    component: () => import('@/src/module/employee/compensation_benefits/pages/CompensationBenefits.vue'),
    meta: { title: 'Compensation and Benefits' }
  },
];