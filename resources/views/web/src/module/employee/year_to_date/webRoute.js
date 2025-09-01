export default [
  {
    path: 'employee/year-to-date',
    name: 'employee_year_to_date',
    component: () => import('@/src/module/employee/year_to_date/pages/YearToDate.vue'),
    meta: { title: 'Year to Date' }
  },
];