import type { RouteRecordRaw } from 'vue-router';

const routes: RouteRecordRaw[] = [
    {
        path: 'manager/management-reports/tardiness-report',
        name: 'manager_management_reports_tardiness',
        component: () => import('@/src/module/manager/management_reports/pages/tardiness_report/TardinessReport.vue'),
        meta: { title: 'Tardiness Report' },
    },
    {
        path: 'manager/management-reports/undertime-report',
        name: 'manager_management_reports_undertime',
        component: () => import('@/src/module/manager/management_reports/pages/undertime_report/UndertimeReport.vue'),
        meta: { title: 'Undertime Report' },
    },
    {
        path: 'manager/management-reports/absences-report',
        name: 'manager_management_reports_absences',
        component: () => import('@/src/module/manager/management_reports/pages/absences_report/AbsencesReport.vue'),
        meta: { title: 'Absences Report' },
    },
    {
        path: 'manager/management-reports/resolution-report',
        name: 'manager_management_reports_resolution',
        component: () => import('@/src/module/manager/management_reports/pages/resolution_report/ResolutionReport.vue'),
        meta: { title: 'Resolution Report' },
    },
    {
        path: 'manager/management-reports/ytd-statistics',
        name: 'manager_management_reports_ytd_statistics',
        component: () => import('@/src/module/manager/management_reports/pages/ytd_statistics/YTDStatistics.vue'),
        meta: { title: 'YTD Statistics' },
    },
];

export default routes;
