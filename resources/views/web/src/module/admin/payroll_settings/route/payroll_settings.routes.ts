export default [
  {
    path: 'admin/payroll-settings',
    name: 'admin_payroll_settings',
    component: () => import('../pages/PayrollSettings.vue'),
    meta: { title: 'Payroll Policy Settings' }
  },
];
