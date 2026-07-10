import type { RouteRecordRaw } from "vue-router";

const routes: RouteRecordRaw[] = [
    {
        path: "hr/sick-leave-monitoring",
        name: "hr_sick_leave_monitoring",
        component: () => import("../pages/SickLeaveMonitoring.vue"),
        meta: { title: "Sick Leave Monitoring" },
    },
];

export default routes;
