import type { RouteRecordRaw } from "vue-router";

const routes: RouteRecordRaw[] = [
    {
        path: "hr/incident-report",
        name: "hr_incident_report",
        component: () => import("../pages/IncidentReport.vue"),
        meta: { title: "Incident Report", chatbot: true },
    },
];

export default routes;
