import type { RouteRecordRaw } from "vue-router";

const routes: RouteRecordRaw[] = [
    {
        path: "hr/separations",
        name: "hr_separations",
        component: () => import("../pages/Separations.vue"),
        meta: { title: "Employee Separation" },
    },
];

export default routes;
