export default [
    {
        path: 'manager/menu/approvers',
        name: 'manager_menu_approvers',
        component: () => import('@/src/module/manager/approvers_menu/pages/ApproversMenu.vue'),
        meta: { title: 'Approvers Menu', requiresApprover: true },
    },
    {
        path: 'manager/menu/applications-request',
        name: 'manager_menu_applications_request',
        component: () => import('@/src/module/manager/approvers_menu/pages/ApplicationRequest.vue'),
        meta: { title: 'Applications Request', requiresApprover: true },
    },
    {
        path: 'manager/menu/app-cancellation',
        name: 'manager_menu_app_cancellation',
        component: () => import('@/src/module/manager/approvers_menu/pages/AppCancellation.vue'),
        meta: { title: 'Application Cancellation', requiresApprover: true },
    },
    {
        path: 'manager/menu/logsheet',
        name: 'manager_menu_logsheet',
        component: () => import('@/src/module/manager/approvers_menu/pages/Logsheet.vue'),
        meta: { title: 'Logsheet Approvals', requiresApprover: true },
    },
];