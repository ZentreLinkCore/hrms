import { createRouter, createWebHistory } from "vue-router";
import store from "@/app/store";
import { getFromCache, saveToCache } from "@/app/cache";
import adminRoutes from "@/src/module/admin/useApiWebRoute.js";
import timekeepingRoutes from "@/src/module/timekeeping/useApiWebRoute.js";
import employeesRoutes from "@/src/module/employee/useApiWebRoute.js";
import hrRoutes from "@/src/module/hr/useApiWebRoute.js";
import managerRoutes from "@/src/module/manager/useApiWebRoute.js";
import payrollRoutes from "@/src/module/payroll/useApiWebRoute.js";
import { Collapse } from "bootstrap";
import { modalRegistry } from "@mobile/src/utils/modalRegistry";

// Global popstate listener for browser back button
window.addEventListener("popstate", () => {
    if (modalRegistry.hasOpenModals()) {
        modalRegistry.handleBack();
    }
});

// Removed useDevice import and its usage

const createApproverRoutes = (portalPrefix) => [
    {
        path: `${portalPrefix}/approvers-menu`,
        name: `${portalPrefix}_menu_approvers`,
        component: () => import('@/src/module/approvers_menu/pages/ApproversMenu.vue'),
        meta: { title: 'Approvers Menu', requiresApprover: true },
    },
    {
        path: `${portalPrefix}/approvers-menu/applications-request`,
        name: `${portalPrefix}_menu_applications_request`,
        component: () => import('@/src/module/approvers_menu/pages/ApplicationRequest.vue'),
        meta: { title: 'Applications Request', requiresApprover: true },
    },
    {
        path: `${portalPrefix}/approvers-menu/appcancellation`,
        alias: `${portalPrefix}/approvers-menu/app-cancellation`,
        name: `${portalPrefix}_menu_app_cancellation`,
        component: () => import('@/src/module/approvers_menu/pages/AppCancellation.vue'),
        meta: { title: 'Application Cancellation', requiresApprover: true },
    },
    {
        path: `${portalPrefix}/approvers-menu/logsheet`,
        name: `${portalPrefix}_menu_logsheet`,
        component: () => import('@/src/module/approvers_menu/pages/Logsheet.vue'),
        meta: { title: 'Logsheet Approvals', requiresApprover: true },
    },
];

const router = createRouter({
    history: createWebHistory(),
    routes: [
        {
            redirect: () => {
                if (typeof window !== "undefined" && window.innerWidth <= 768) {
                    return "/welcome";
                }
                return "/login";
            },
            component: () => import("@/src/layout/AuthLayout.vue"),
            meta: { isGuest: true },
            children: [
                {
                    path: "/welcome",
                    name: "welcome",
                    component: () =>
                        import("@mobile/src/auth/MobileWelcome.vue"),
                    meta: { title: "Welcome", mobileOnly: true },
                },
                {
                    path: "/login",
                    name: "login",
                    component: () => import("@/src/auth/Login.vue"),
                    meta: { title: "Login" },
                },
                {
                    path: "/register",
                    name: "register",
                    component: () => import("@/src/auth/Register.vue"),
                    meta: { title: "Register" },
                },
            ],
        },
        {
            path: "/",
            component: () => import("@/src/layout/DashboardLayout.vue"),
            meta: { requiresAuth: true },
            name: "dashboard",
            children: [
                {
                    path: 'messages',
                    name: 'messages',
                    component: () => import('@/src/module/employee/messages/pages/Messages.vue'),
                    meta: { title: 'Messages & Communication', lockViewport: true, hideSidebar: true, hideFooter: true }
                },
                {
                    // admin access
                    path: "/",
                    meta: { roles: [1, 7], portal: "adm_portal_access" },
                    children: [...adminRoutes],
                },
                {
                    // employee access
                    path: "/",
                    meta: { roles: [3], portal: "employees_portal_access" },
                    children: [...employeesRoutes, ...createApproverRoutes('employee')],
                },
                {
                    // hr access
                    path: "/",
                    meta: { roles: [4], portal: "hr_portal_access" },
                    children: [...hrRoutes, ...createApproverRoutes('hr')],
                },
                {
                    // manager access
                    path: "/",
                    meta: { roles: [2], portal: "manager_portal_access" },
                    children: [...managerRoutes, ...createApproverRoutes('manager')],
                },
                {
                    // timekeeping access
                    path: "/",
                    meta: { roles: [5], portal: "tk_portal_access" },
                    children: [...timekeepingRoutes, ...createApproverRoutes('timekeeping')],
                },
                {
                    // payroll access
                    path: "/",
                    meta: { roles: [6], portal: "payroll_portal_access" },
                    children: [...payrollRoutes, ...createApproverRoutes('payroll')],
                },
            ],
        },
        // Quick Test Route (No auth required for testing)
        {
            path: "/test-calendar",
            name: "test_calendar",
            component: () => import("@/src/examples/CalendarUsageExample.vue"),
            meta: { title: "Calendar Test" },
        },
        {
            path: "/:pathMatch(.*)*",
            name: "404",
            component: () => import("@/src/errors/404.vue"),
            meta: { title: "Page Not Found" },
        },
        {
            path: "/401",
            name: "401",
            component: () => import("@/src/errors/401.vue"),
            meta: { title: "Unauthorized" },
        },
        {
            path: "/500",
            name: "500",
            component: () => import("@/src/errors/500.vue"),
            meta: { title: "Internal Server Error" },
        },
    ],
});

router.beforeEach(async (to, from, next) => {
    const isAuthenticated = store.getters.isAuth;
    const userRole = store.getters.role;

    if (to.matched.some((record) => record.meta.requiresAuth)) {
        if (!isAuthenticated) {
            // Mobile-only route guard
            if (to.meta.mobileOnly && window.innerWidth > 768) {
                return next({ name: "welcome" });
            }

            return next({ name: "login" });
        }

        if (to.matched.some((record) => record.meta.requiresApprover)) {
            let authUser = store.state.authUser;
            if (!authUser) {
                try {
                    authUser = await store.dispatch("user");
                } catch (err) {
                    return next({ name: "login" });
                }
            }
            if (!authUser?.approver) {
                return next({ name: "401" });
            }
        }

        if (Array.isArray(to.meta.roles) && !to.meta.roles.includes(userRole)) {
            const portalAccessKey = "portalAccess";
            let portalAccess = getFromCache(portalAccessKey);

            if (!portalAccess) {
                portalAccess = await store.dispatch("portalAccess");
                saveToCache(portalAccessKey, portalAccess);
            }

            if (
                !userRole ||
                typeof userRole === "string" ||
                portalAccess.last_access_id < userRole
            ) {
                return next({ name: "500" });
            }
            if (portalAccess[to.meta.portal] !== 1) {
                return next({ name: "401" });
            }
        }
    } else if (
        to.matched.some((record) => record.meta.isGuest) &&
        isAuthenticated
    ) {
        const dashboardRoutes = {
            1: "admin_dashboard",
            2: "manager_dashboard",
            3: "employee_dashboard",
            4: "hr_dashboard",
            5: "timekeeping_dashboard",
            6: "payroll_dashboard",
            7: "admin_dashboard",
        };

        const redirectTo = dashboardRoutes[userRole];
        if (redirectTo) {
            return next({ name: redirectTo });
        }
    }

    let prefix = "SUB";

    if (to.path.startsWith("/admin")) {
        prefix = "Admin";
    } else if (to.path.startsWith("/hr")) {
        prefix = "HR";
    } else if (to.path.startsWith("/manager")) {
        prefix = "Manager";
    } else if (to.path.startsWith("/employee")) {
        prefix = "Employee";
    } else if (to.path.startsWith("/payroll")) {
        prefix = "Payroll";
    } else if (to.path.startsWith("/timekeeping")) {
        prefix = "TK";
    }

    document.title = prefix + " | " + (to.meta.title || "SUB | HRMS");
    return next();
});

router.afterEach(() => {
    if (window.innerWidth < 992) {
        const sidebar = document.getElementById("navbarVerticalCollapse");
        if (sidebar) {
            const bsCollapse =
                Collapse.getInstance(sidebar) ||
                new Collapse(sidebar, { toggle: false });
            bsCollapse.hide();
        }
    }
});

export default router;
