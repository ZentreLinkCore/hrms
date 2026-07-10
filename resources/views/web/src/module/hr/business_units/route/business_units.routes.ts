import type { RouteRecordRaw } from "vue-router";

const routes: RouteRecordRaw[] = [
    {
        path: "hr/business-units",
        name: "hr_business_units",
        component: () => import("../pages/BusinessUnits.vue"),
        meta: { title: "Business Units" },
    },
    {
        path: "hr/business-units/approver-matrix",
        name: "hr_business_units_approver_matrix",
        component: () => import("../pages/approver_matrix/ApproverMatrix.vue"),
        meta: { title: "Approval Matrix" },
    },
];

export default routes;
