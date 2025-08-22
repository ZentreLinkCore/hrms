export default [
  {
    path: 'hr/company-events',
    name: 'hr_company_events',
    component: () => import('@/src/module/hr/company_events/pages/CompanyEvents.vue'),
    meta: { title: 'Company Events' }
  },
];