import type { RouteRecordRaw } from "vue-router";

const routes: RouteRecordRaw[] = [
    {
        path: "hr/daily-temperature",
        name: "hr_daily_temperature",
        component: () => import("../pages/DailyTemperature.vue"),
        meta: { title: "Daily Temperature" },
    },
];

export default routes;
