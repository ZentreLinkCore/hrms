import type { RouteRecordRaw } from 'vue-router';

const routes: RouteRecordRaw[] = [
    {
        path: 'timekeeping/duty-roster',
        name: 'tk_duty_roster',
        component: () => import('@/src/module/timekeeping/duty_roster/pages/DutyRoster.vue'),
        meta: { title: 'Duty Roster' }
    },
];

export default routes;
