import type { RouteRecordRaw } from 'vue-router';

const routes: RouteRecordRaw[] = [
    {
        path: 'manager/staff-scheduler/duty-roster',
        name: 'manager_staff_scheduler_duty_roster',
        component: () => import('@/src/module/manager/staff_scheduler/pages/duty_roster/DutyRoster.vue'),
        meta: { title: 'Duty Roster' },
    },
    {
        path: 'manager/staff-scheduler/duty-roster-schedule',
        name: 'manager_staff_scheduler_duty_roster_schedule',
        component: () => import('@/src/module/manager/staff_scheduler/pages/duty_roster_schedule/DutyRosterSchedule.vue'),
        meta: { title: 'Duty Roster Schedule' },
    },
    {
        path: 'manager/staff-scheduler/scheduler-uploader',
        name: 'manager_staff_scheduler_scheduler_uploader',
        component: () => import('@/src/module/manager/staff_scheduler/pages/scheduler_uploader/SchedulerUploader.vue'),
        meta: { title: 'Scheduler Uploader' },
    },
];

export default routes;
