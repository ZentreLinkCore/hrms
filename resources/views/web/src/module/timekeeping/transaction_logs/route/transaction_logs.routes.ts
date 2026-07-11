import type { RouteRecordRaw } from 'vue-router';

const routes: RouteRecordRaw[] = [
  {
    path: 'timekeeping/transaction-logs',
    name: 'transaction_logs',
    component: () => import('@/src/module/timekeeping/transaction_logs/pages/TransactionLogs.vue'),
    meta: { title: 'Transaction Logs' }
  },
];

export default routes;
