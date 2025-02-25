import { createRouter, createWebHistory } from 'vue-router';
import store from '@/app/store';
import { getFromCache, saveToCache } from "@/app/cache";

const routes = [
    {
        path: "/",
        component: () => import("@/mobile/layout/AuthLayout.vue"),
        meta: { isGuest: true },
        children: [
            {
                path: "login",
                name: "login",
                component: () => import("@/mobile/auth/Login.vue"),
            },
        ],
    },
    {
        path: '/',
        component: () => import('@/mobile/layout/DashboardLayout.vue'),
        meta: { requiresAuth: true },
        name: 'dashboard',
        children: [
            {
                // admin access
                path: '/',
                meta: { roles: [1, 7], portal: 'adm_portal_access' },
                children: [
                    {
                    path: 'admin/dashboard',
                    name: 'admin_dashboard',
                    component: () => import('@/mobile/pages/employees/Dashboard.vue'),
                    }
                ],
            },
        ],
    },
    {
        path: "/fingerprint-registration",
        meta: { requiresAuth: true },
        name: 'fingerprint',
        component: () => import("@/mobile/layout/FingerPrint.vue"),
    }
];

const router = createRouter({
    history: createWebHistory(import.meta.env.BASE_URL),
    routes,
});

router.beforeEach(async (to, from, next) => {
    const isAuthenticated = store.getters.isAuth;
    const userRole = store.getters.role;

    if (to.matched.some((record) => record.meta.requiresAuth)) {
        if (!isAuthenticated) {
            return next({ name: "login" });
        }
        if(!to.meta.roles.includes(userRole)){
            const fingerprintKey = "fingerprint";
            let fingerprint = getFromCache(fingerprintKey);
    
            if (!fingerprint) {
                fingerprint = await store.dispatch("fingerprint");
                saveToCache(fingerprintKey, fingerprint);
            }
    
            if (fingerprint.access === false) {
                return next({ name: 'fingerprint' });
            }
        }
    }

    if (to.matched.some(record => record.meta.isGuest) && isAuthenticated) {
        return next({ name: 'admin_dashboard' });
    }

    return next();
});

export default router;