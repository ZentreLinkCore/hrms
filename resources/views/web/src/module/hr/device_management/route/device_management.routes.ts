import type { RouteRecordRaw } from "vue-router";

const routes: RouteRecordRaw[] = [
    {
        path: "hr/device-management",
        name: "hr_device_management",
        component: () => import("../pages/DeviceManagement.vue"),
        meta: { title: "Device Management" },
    },
];

export default routes;
