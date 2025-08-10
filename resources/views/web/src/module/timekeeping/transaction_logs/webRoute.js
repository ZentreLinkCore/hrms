export default [
  {
    path: 'timekeeping/transaction-logs',
    name: 'transaction_logs',
    component: () => import('@/src/module/timekeeping/transaction_logs/pages/TransactionLogs.vue'),
    meta: { title: 'Transaction Logs' }
  },
];