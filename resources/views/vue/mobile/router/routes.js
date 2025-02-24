import { createRouter, createWebHistory } from 'vue-router';

const routes = [
    {
        path: "/",
        redirect: "/login",
    },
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
                path: "/admin/dashboard",
                name: 'test',
                component: () => import("@/mobile/pages/employees/Dashboard.vue"),
            }
        ],
    },
    {
        path: "/fingerprint-registration",
        name: 'fingerprint',
        component: () => import("@/mobile/layout/FingerPrint.vue"),
    }
];

const router = createRouter({
    history: createWebHistory(import.meta.env.BASE_URL),
    routes,
});

// router.beforeEach(async (to, from, next) => {
//     if(to.path === '/login' && /Mobi|Android/i.test(navigator.userAgent)){
//         return next('/mobile/login');
//     };
    
//     return next()
// });

export default router;