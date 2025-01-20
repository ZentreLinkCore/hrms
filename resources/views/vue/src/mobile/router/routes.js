import { createRouter, createWebHistory } from 'vue-router';

const routes = [
    {
        path: "/",
        redirect: "/mobile/login",
    },
    {
        path: "/mobile",
        component: () => import("@/src/mobile/layout/AuthLayout.vue"),
        meta: { isGuest: true },
        children: [
            {
                path: "login",
                name: "login",
                component: () => import("@/src/mobile/auth/Login.vue"),
            },
        ],
    },
    {
        path: '/mobile',
        component: () => import('@/src/mobile/layout/DashboardLayout.vue'),
        meta: { requiresAuth: true },
        name: 'dashboard',
        children: [
            {
                path: "test",
                name: 'test',
                component: () => import("@/src/mobile/pages/employees/Dashboard.vue"),
            }
        ],
    },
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