export default [
  {
    path: 'payroll/loan-types',
    name: 'payroll_loan_types',
    component: () => import('@/src/module/payroll/account_classification/pages/loan_types/LoanTypes.vue'),
    meta: { title: 'Loan Types' }
  },
  {
    path: 'payroll/transaction-class',
    name: 'payroll_transaction_class',
    component: () => import('@/src/module/payroll/account_classification/pages/transaction_class/TransactionClass.vue'),
    meta: { title: 'Transaction Class' }
  },
  {
    path: 'payroll/transaction-types',
    name: 'payroll_transaction_types',
    component: () => import('@/src/module/payroll/account_classification/pages/transaction_types/TransactionTypes.vue'),
    meta: { title: 'Transaction Types' }
  },
  {
    path: 'payroll/chart-of-account',
    name: 'payroll_chart_of_account',
    component: () => import('@/src/module/payroll/account_classification/pages/chart_of_account/ChartOfAccount.vue'),
    meta: { title: 'Chart of Account' }
  },
];