import type { RouteRecordRaw } from "vue-router";

const routes: RouteRecordRaw[] = [
    {
        path: "hr/position",
        name: "hr_position",
        component: () => import("../pages/Position.vue"),
        meta: { title: "Position" },
    },
];

export default routes;
