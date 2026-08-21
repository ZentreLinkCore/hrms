import type { RouteRecordRaw } from "vue-router";

const routes: RouteRecordRaw[] = [
    {
        path: "admin/preference",
        name: "admin_preference",
        component: () => import("../pages/Preference.vue"),
        meta: { title: "Preference" },
    },
];

export default routes;
