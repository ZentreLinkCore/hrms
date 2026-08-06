import type { RouteRecordRaw } from 'vue-router';

const routes: RouteRecordRaw[] = [
  {
    path: 'admin/transaction-logs',
    name: 'admin_transaction_logs',
    component: () => import('@/src/module/admin/transaction_logs/pages/TransactionLogs.vue'),
    meta: { title: 'Transaction Logs' }
  },
];

export default routes;
