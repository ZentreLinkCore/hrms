import type { RouteRecordRaw } from "vue-router";

const routes: RouteRecordRaw[] = [
    {
        path: "hr/employment-record",
        name: "hr_employment_record",
        component: () => import("../pages/EmploymentRecord.vue"),
        meta: { title: "Employment Record" },
    },
    {
        path: "hr/employment-record/educational-attainment",
        name: "hr_employment_record_educational_attainment",
        component: () => import("../pages/educational_attainment/EducationalAttainment.vue"),
        meta: { title: "Educational Attainment" },
    },
    {
        path: "hr/employment-record/employment-history",
        name: "hr_employment_record_employment_history",
        component: () => import("../pages/employment_history/EmploymentHistory.vue"),
        meta: { title: "Employment History" },
    },
    {
        path: "hr/employment-record/employees-movement",
        name: "hr_employment_record_employees_movement",
        component: () => import("../pages/employees_movement/EmployeesMovement.vue"),
        meta: { title: "Employee Movement" },
    },
    {
        path: "hr/employment-record/examinations-taken",
        name: "hr_employment_record_examinations_taken",
        component: () => import("../pages/examinations_taken/ExaminationsTaken.vue"),
        meta: { title: "Examinations Taken" },
    },
    {
        path: "hr/employment-record/licences",
        name: "hr_employment_record_licences",
        component: () => import("../pages/licences/Licences.vue"),
        meta: { title: "Licences" },
    },
    {
        path: "hr/employment-record/training-taken",
        name: "hr_employment_record_training",
        component: () => import("../pages/training/Training.vue"),
        meta: { title: "Training" },
    },
    {
        path: "hr/employment-record/disciplinary-action",
        name: "hr_employment_record_disciplinary_action",
        component: () => import("../pages/disciplinary_action/DisciplinaryAction.vue"),
        meta: { title: "Disciplinary Action" },
    },
    {
        path: "hr/employment-record/awards",
        name: "hr_employment_record_awards",
        component: () => import("../pages/awards/Awards.vue"),
        meta: { title: "Awards" },
    },
];

export default routes;
