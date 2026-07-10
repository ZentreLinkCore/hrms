import type { RouteRecordRaw } from "vue-router";

const routes: RouteRecordRaw[] = [
    {
        path: "hr/structure",
        name: "hr_structure",
        component: () => import("../pages/Structure.vue"),
        meta: { title: "Structure" },
    },
];

export default routes;
