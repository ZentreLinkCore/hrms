import type { RouteRecordRaw } from 'vue-router';

const routes: RouteRecordRaw[] = [
  {
    path: 'timekeeping/timesheet-reports',
    name: 'timesheet_reports',
    component: () => import('@/src/module/timekeeping/timesheet_reports/pages/TimesheetReports.vue'),
    meta: { title: 'Timesheet Reports' }
  },
  {
    path: 'timekeeping/timesheet-reports/timesheet-details',
    name: 'timesheet_reports_timesheet_details',
    component: () => import('@/src/module/timekeeping/timesheet_reports/pages/timesheet_details/TimesheetDetails.vue'),
    meta: { title: 'Timesheet Details' }
  },
  {
    path: 'timekeeping/timesheet-reports/timesheet-summary',
    name: 'timesheet_reports_timesheet_summary',
    component: () => import('@/src/module/timekeeping/timesheet_reports/pages/timesheet_summary/TimesheetSummary.vue'),
    meta: { title: 'Timesheet Summary' }
  },
  {
    path: 'timekeeping/timesheet-reports/absences',
    name: 'timesheet_reports_absences',
    component: () => import('@/src/module/timekeeping/timesheet_reports/pages/absences/Absences.vue'),
    meta: { title: 'Absences' }
  },
  {
    path: 'timekeeping/timesheet-reports/tardiness',
    name: 'timesheet_reports_tardiness',
    component: () => import('@/src/module/timekeeping/timesheet_reports/pages/tardiness/Tardiness.vue'),
    meta: { title: 'Tardiness' }
  },
  {
    path: 'timekeeping/timesheet-reports/undertime',
    name: 'timesheet_reports_undertime',
    component: () => import('@/src/module/timekeeping/timesheet_reports/pages/undertime/Undertime.vue'),
    meta: { title: 'Undertime' }
  },
  {
    path: 'timekeeping/timesheet-reports/overtime',
    name: 'timesheet_reports_overtime',
    component: () => import('@/src/module/timekeeping/timesheet_reports/pages/overtime/Overtime.vue'),
    meta: { title: 'Overtime' }
  },
  {
    path: 'timekeeping/timesheet-reports/night-premium',
    name: 'timesheet_reports_night_premium',
    component: () => import('@/src/module/timekeeping/timesheet_reports/pages/night_premium/NightPremium.vue'),
    meta: { title: 'Night Premium' }
  },
];

export default routes;
