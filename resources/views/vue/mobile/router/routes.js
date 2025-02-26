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
            }
        ],
    },
    {
        path: "/fingerprint-registration",
        name: 'fingerprint',
        beforeEnter: async () => { 
            const fingerprintKey = "fingerprint";
            let fingerprint = getFromCache(fingerprintKey);

            if (!fingerprint) {
                const storedAccess = JSON.parse(localStorage.getItem("access"));
                
                try {
                    fingerprint = await store.dispatch("fingerprint");   
                    saveToCache(fingerprintKey, fingerprint);
                    
                    if(fingerprint.access === true) {
                        return '/admin/dashboard'
                    }
                } catch (error) {
                    return '/login' 
                }
                
                if (storedAccess) {
                    console.log(storedAccess);
                    storedAccess.fingerprint = false;
                    localStorage.setItem("access", JSON.stringify(storedAccess));
                }
            }
        },
        component: () => import("@/mobile/layout/FingerPrint.vue"),
    },
    {
        path: '/',
        component: () => import('@/mobile/layout/DashboardLayout.vue'),
        meta: { requiresAuth: true },
        name: 'dashboard',
        beforeEnter: async () => { 
            const fingerprintKey = "fingerprint";
            let fingerprint = getFromCache(fingerprintKey);

            if (!fingerprint) {                
                try {
                    fingerprint = await store.dispatch("fingerprint");   
                    saveToCache(fingerprintKey, fingerprint);
                    
                    if(fingerprint.access === false) {
                        return '/fingerprint-registration'
                    }
                } catch (error) {
                    return '/admin/dashboard' 
                }
            }
        },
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
];

const router = createRouter({
    history: createWebHistory(import.meta.env.BASE_URL),
    routes,
});

router.beforeEach(async (to, from, next) => {
    const isAuthenticated = store.getters.isAuth;
    const userRole = store.getters.role;
    const isFingerprint = store.getters.fingerprint;

    if (to.matched.some((record) => record.meta.requiresAuth)) {
        if (!isAuthenticated) {
            return next({ name: "login" });
        }

    } else if (to.matched.some(record => record.meta.isGuest) && isAuthenticated) {
        return next({ name: 'admin_dashboard' }); 
    }

    return next();
});

export default router;