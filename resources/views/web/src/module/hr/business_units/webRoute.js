export default [
  {
    path: 'hr/business-units',
    name: 'hr_business_units',
    component: () => import('@/src/module/hr/business_units/pages/BusinessUnits.vue'),
    meta: { title: 'Business Units' }
  },
  {
    path: 'hr/business-units/approver-matrix',
    name: 'hr_business_units_approver_matrix',
    component: () => import('@/src/module/hr/business_units/pages/approver_matrix/ApproverMatrix.vue'),
    meta: { title: 'Approval Matrix' }
  },
];