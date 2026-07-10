import type { RouteRecordRaw } from "vue-router";

const routes: RouteRecordRaw[] = [
    {
        path: "hr/transaction-logs",
        name: "hr_transaction_logs",
        component: () => import("../pages/TransactionLogs.vue"),
        meta: { title: "Transaction Logs" },
    },
];

export default routes;
