import type { RouteRecordRaw } from "vue-router";

const routes: RouteRecordRaw[] = [
    {
        path: "hr/employees",
        name: "hr_employees",
        component: () => import("../pages/Employees.vue"),
        meta: { title: "Employees", chatbot: true }, // employee.search / employee.profile
    },
    {
        path: "hr/employees/details",
        name: "hr_employee_details",
        component: () => import("../pages/EmployeeDetails.vue"),
        meta: { title: "Employee Details", chatbot: true }, // employee.profile
    },
];

export default routes;
