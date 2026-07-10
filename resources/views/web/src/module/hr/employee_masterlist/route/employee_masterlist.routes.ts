import type { RouteRecordRaw } from "vue-router";

const routes: RouteRecordRaw[] = [
    {
        path: "hr/employee-masterlist",
        name: "hr_employee_masterlist",
        component: () => import("../pages/EmployeeMasterlist.vue"),
        meta: { title: "Employee Masterlist" },
    },
];

export default routes;
