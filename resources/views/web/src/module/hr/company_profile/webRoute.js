export default [
  {
    path: 'hr/company-profile',
    name: 'hr_company_profile',
    component: () => import('@/src/module/hr/company_profile/pages/CompanyProfile.vue'),
    meta: { title: 'Company Profile' }
  },
];