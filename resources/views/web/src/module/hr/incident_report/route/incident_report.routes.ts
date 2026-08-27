import type { RouteRecordRaw } from "vue-router";

const routes: RouteRecordRaw[] = [
    {
        path: "hr/incident-reports",
        name: "hr_incident_reports",
        component: () => import("../pages/IncidentReport.vue"),
        meta: { title: "Incident Reports", chatbot: true },
    },
];

export default routes;
