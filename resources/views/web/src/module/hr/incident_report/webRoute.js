export default [
  {
    path: 'hr/incident-report',
    name: 'hr_incident_report',
    component: () => import('@/src/module/hr/incident_report/pages/IncidentReport.vue'),
    meta: { title: 'Incident Report' }
  },
];  