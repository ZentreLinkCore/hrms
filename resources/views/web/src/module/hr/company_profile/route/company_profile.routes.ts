import type { RouteRecordRaw } from "vue-router";

const routes: RouteRecordRaw[] = [
    {
        path: "hr/company-profile",
        name: "hr_company_profile",
        component: () => import("../pages/CompanyProfile.vue"),
        meta: { title: "Company Profile" },
    },
];

export default routes;
