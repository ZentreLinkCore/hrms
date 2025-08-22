export default [
  {
    path: 'hr/transaction-logs',
    name: 'hr_transaction_logs',
    component: () => import('@/src/module/hr/transaction_logs/pages/TransactionLogs.vue'),
    meta: { title: 'Transaction Logs' }
  },
];  