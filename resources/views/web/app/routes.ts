import { createRouter, createWebHistory } from "vue-router";
import type { RouteRecordRaw, RouteMeta } from "vue-router";
import { useAuthStore } from "@/app/store";
import { getFromCache, saveToCache } from "@/app/cache";
import { MESSAGE_LINK_ROUTE_NAME, rememberPendingMessageLink } from "@/src/module/employee/messages/utils/messageLink.utils";
import adminRoutes from '@/src/module/admin/useApiWebRoute';
import timekeepingRoutes from "@/src/module/timekeeping/useApiWebRoute";
import employeesRoutes from "@/src/module/employee/useApiWebRoute.js";
import hrRoutes from "@/src/module/hr/useApiWebRoute";
import managerRoutes from "@/src/module/manager/useApiWebRoute";
import payrollRoutes from '@/src/module/payroll/useApiWebRoute';
import { Collapse } from "bootstrap";
import { modalRegistry } from "@mobile/src/utils/modalRegistry";

// ─── RouteMeta type extension ─────────────────────────────────────────────────
declare module "vue-router" {
    interface RouteMeta {
        title?: string;
        requiresAuth?: boolean;
        isGuest?: boolean;
        mobileOnly?: boolean;
        roles?: number[];
        portal?: string;
        requiresApprover?: boolean;
        lockViewport?: boolean;
        hideSidebar?: boolean;
        hideFooter?: boolean;
    }
}

// Global popstate listener for browser back button
window.addEventListener("popstate", () => {
    if (modalRegistry.hasOpenModals()) {
        modalRegistry.handleBack();
    }
});

// The assistant is switched on for every approver route regardless of the
// portal's default: leave.approve / incident.list genuinely serve these pages.
const createApproverRoutes = (portalPrefix: string): RouteRecordRaw[] => [
    {
        path: `${portalPrefix}/approvers-menu`,
        name: `${portalPrefix}_menu_approvers`,
        component: () => import("@/src/module/approvers_menu/pages/ApproversMenu.vue"),
        meta: { title: "Approvers Menu", requiresApprover: true, chatbot: true },
    },
    {
        path: `${portalPrefix}/approvers-menu/applications-request`,
        name: `${portalPrefix}_menu_applications_request`,
        component: () => import("@/src/module/approvers_menu/pages/ApplicationRequest.vue"),
        meta: { title: "Applications Request", requiresApprover: true, chatbot: true },
    },
    {
        path: `${portalPrefix}/approvers-menu/appcancellation`,
        alias: `${portalPrefix}/approvers-menu/app-cancellation`,
        name: `${portalPrefix}_menu_app_cancellation`,
        component: () => import("@/src/module/approvers_menu/pages/AppCancellation.vue"),
        meta: { title: "Application Cancellation", requiresApprover: true, chatbot: true },
    },
    {
        path: `${portalPrefix}/approvers-menu/logsheet`,
        name: `${portalPrefix}_menu_logsheet`,
        component: () => import("@/src/module/approvers_menu/pages/Logsheet.vue"),
        meta: { title: "Logsheet Approvals", requiresApprover: true, chatbot: true },
    },
];

const router = createRouter({
    history: createWebHistory(),
    routes: [
        {
            path: "/",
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
                    component: () => import("@mobile/src/auth/MobileWelcome.vue"),
                    meta: { title: "Welcome", mobileOnly: true },
                },
                {
                    path: "/register",
                    name: "register",
                    component: () => import("@/src/auth/pages/RegisterPage.vue"),
                    meta: { title: "Register" },
                },
                {
                    path: "/forgot-password",
                    name: "forgot_password",
                    component: () => import("@/src/auth/pages/ForgotPasswordPage.vue"),
                    meta: { title: "Forgot Password" },
                },
                {
                    path: "/reset-password",
                    name: "reset_password",
                    component: () => import("@/src/auth/pages/ResetPasswordPage.vue"),
                    meta: { title: "Reset Password" },
                },
            ],
        },
        {
            // Primary Login page — Enterprise Login layout
            path: "/login",
            alias: "/login-v2",
            name: "login",
            component: () => import("@/src/auth/pages/LoginPage.vue"),
            meta: { title: "Login", isGuest: true },
        },
        {
            path: "/",
            component: () => import("@/src/layout/DashboardLayout.vue"),
            meta: { requiresAuth: true },
            name: "dashboard",
            children: [
                // `chatbot` on each portal record is the assistant's mount switch.
                // Vue Router merges parent meta into every descendant, so one line
                // per portal sets the default and an individual route overrides it
                // with its own `meta.chatbot`. Absent is falsy, so OFF is the
                // default and /messages needs no special case.
                {
                    path: "messages",
                    name: "messages",
                    component: () => import("@/src/module/employee/messages/pages/Messages.vue"),
                    meta: { title: "Messages & Communication", lockViewport: true, hideSidebar: true, hideFooter: true, chatbot: false },
                },
                {
                    // A shared message link ("Copy Message Link"): resolved by the server, then opened in Messages
                    path: "messages/link/:uuid",
                    name: MESSAGE_LINK_ROUTE_NAME,
                    component: () => import("@/src/module/employee/messages/pages/MessageLink.vue"),
                    meta: { title: "Messages & Communication", lockViewport: true, hideSidebar: true, hideFooter: true, chatbot: false },
                },
                {
                    // admin access
                    path: "/",
                    meta: { roles: [1, 7], portal: "adm_portal_access", chatbot: true },
                    children: [...adminRoutes],
                },
                {
                    // employee access
                    path: "/",
                    meta: { roles: [3], portal: "employees_portal_access", chatbot: true },
                    children: [...employeesRoutes, ...createApproverRoutes("employee")],
                },
                {
                    // hr access
                    path: "/",
                    meta: { roles: [4], portal: "hr_portal_access", chatbot: true },
                    children: [...hrRoutes, ...createApproverRoutes("hr")],
                },
                {
                    // manager access
                    path: "/",
                    meta: { roles: [2], portal: "manager_portal_access", chatbot: true },
                    children: [...managerRoutes, ...createApproverRoutes("manager")],
                },
                {
                    // timekeeping access
                    path: "/",
                    meta: { roles: [5], portal: "tk_portal_access", chatbot: true },
                    children: [...timekeepingRoutes, ...createApproverRoutes("timekeeping")],
                },
                {
                    // payroll access
                    path: "/",
                    meta: { roles: [6], portal: "payroll_portal_access", chatbot: true },
                    children: [...payrollRoutes, ...createApproverRoutes("payroll")],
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

// ─── Navigation guards ────────────────────────────────────────────────────────

router.beforeEach(async (to, _from, next) => {
    const authStore = useAuthStore();
    const isAuthenticated = authStore.isAuth;
    const userRole = authStore.role;

    if (to.matched.some((record) => record.meta.requiresAuth)) {
        if (!isAuthenticated) {
            // A message link opened while signed out opens once the viewer has signed in (only that, never a
            // free-form redirect: the path is rebuilt from a validated uuid)
            if (to.name === MESSAGE_LINK_ROUTE_NAME) rememberPendingMessageLink(to.params.uuid);
            return next({ name: "login" });
        }

        if (to.matched.some((record) => record.meta.requiresApprover)) {
            let authUser = authStore.authUser;
            if (!authUser) {
                try {
                    authUser = await authStore.fetchUser();
                } catch {
                    return next({ name: "login" });
                }
            }
            if (!authUser?.approver) {
                return next({ name: "401" });
            }
        }

        if (Array.isArray(to.meta.roles) && (userRole === null || !to.meta.roles.includes(userRole))) {
            const portalAccessKey = "portalAccess";
            let portalAccess = getFromCache(portalAccessKey);

            if (!portalAccess) {
                try {
                    portalAccess = await authStore.portalAccess();
                    saveToCache(portalAccessKey, portalAccess);
                } catch {
                    await authStore.clearAuth();
                    return next({ name: "login" });
                }
            }

            if (
                !userRole ||
                typeof userRole === "string" ||
                // eslint-disable-next-line @typescript-eslint/no-explicit-any
                (portalAccess as any).last_access_id < userRole
            ) {
                return next({ name: "500" });
            }
            // eslint-disable-next-line @typescript-eslint/no-explicit-any
            if ((portalAccess as any)[to.meta.portal as string] !== 1) {
                return next({ name: "401" });
            }
        }
    } else if (to.matched.some((record) => record.meta.isGuest) && isAuthenticated) {
        const dashboardRoutes: Record<number, string> = {
            1: "admin_dashboard",
            2: "manager_dashboard",
            3: "employee_dashboard",
            4: "hr_dashboard",
            5: "timekeeping_dashboard",
            6: "payroll_dashboard",
            7: "admin_dashboard",
        };

        const redirectTo = userRole !== null ? dashboardRoutes[userRole] : undefined;
        if (redirectTo) {
            return next({ name: redirectTo });
        }
    }

    // ── Document title prefix ─────────────────────────────────────────────────
    const prefixMap: [string, string][] = [
        ["/admin", "Admin"],
        ["/hr", "HR"],
        ["/manager", "Manager"],
        ["/employee", "Employee"],
        ["/payroll", "Payroll"],
        ["/timekeeping", "TK"],
    ];

    const prefix = prefixMap.find(([segment]) => to.path.startsWith(segment))?.[1] ?? "SUB";
    document.title = `${prefix} | ${to.meta.title ?? "HRMS"}`;

    return next();
});

router.afterEach(() => {
    if (window.innerWidth < 992) {
        const sidebar = document.getElementById("navbarVerticalCollapse");
        if (sidebar) {
            const bsCollapse =
                Collapse.getInstance(sidebar) || new Collapse(sidebar, { toggle: false });
            bsCollapse.hide();
        }
    }
});

export default router;
