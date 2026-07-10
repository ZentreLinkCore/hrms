import type { RouteRecordRaw } from 'vue-router';

const routes: RouteRecordRaw[] = [
    {
        path: 'hr/dashboard',
        name: 'hr_dashboard',
        component: () => import('../pages/Dashboard.vue'),
        meta: { title: 'Dashboard' },
    },
];

export default routes;
