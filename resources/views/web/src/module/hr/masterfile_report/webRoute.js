export default [
  {
    path: 'hr/masterfile-report',
    name: 'hr_masterfile_report',
    component: () => import('@/src/module/hr/masterfile_report/pages/MasterfileReport.vue'),
    meta: { title: 'Masterfile Report' }
  },
  {
    path: 'hr/masterfile-report/hiredate',
    name: 'hr_masterfile_report_hiredate',
    component: () => import('@/src/module/hr/masterfile_report/pages/hiredate/HireDate.vue'),
    meta: { title: 'Hired Dates Report' }
  },
  {
    path: 'hr/masterfile-report/birthday',
    name: 'hr_masterfile_report_birthday',
    component: () => import('@/src/module/hr/masterfile_report/pages/birthday/Birthday.vue'),
    meta: { title: 'Birthday Report' }
  },
  {
    path: 'hr/masterfile-report/contacts',
    name: 'hr_masterfile_report_contacts',
    component: () => import('@/src/module/hr/masterfile_report/pages/contacts/Contacts.vue'),
    meta: { title: 'Contacts Report' }
  },
  {
    path: 'hr/masterfile-report/classification',
    name: 'hr_masterfile_report_classification',
    component: () => import('@/src/module/hr/masterfile_report/pages/classification/Classification.vue'),
    meta: { title: 'Classifications Report' }
  },
  {
    path: 'hr/masterfile-report/compensation-benefits',
    name: 'hr_masterfile_report_compensation_benefits',
    component: () => import('@/src/module/hr/masterfile_report/pages/compensation_benefits/CompensationBenefits.vue'),
    meta: { title: 'Compensation & Benefits Report' }
  },
  {
    path: 'hr/masterfile-report/resigned',
    name: 'hr_masterfile_report_resigned',
    component: () => import('@/src/module/hr/masterfile_report/pages/resigned/Resigned.vue'),
    meta: { title: 'Resigned Employees Report' }
  },
];  