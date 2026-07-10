import type { RouteRecordRaw } from "vue-router";

const routes: RouteRecordRaw[] = [
    {
        path: "hr/preference",
        name: "hr_preference",
        component: () => import("../pages/Preference.vue"),
        meta: { title: "Preference" },
    },
];

export default routes;
