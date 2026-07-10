import type { RouteRecordRaw } from "vue-router";

const routes: RouteRecordRaw[] = [
    {
        path: "hr/company-events",
        name: "hr_company_events",
        component: () => import("../pages/CompanyEvents.vue"),
        meta: { title: "Company Events" },
    },
];

export default routes;
