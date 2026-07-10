import type { RouteRecordRaw } from 'vue-router';

export const authRoutes: RouteRecordRaw[] = [
  {
    path: '/login',
    name: 'login',
    component: () => import('../pages/LoginPage.vue'),
    meta: {
      isGuest: true,
      title: 'Login',
    },
  },
  {
    path: '/register',
    name: 'register',
    component: () => import('../pages/RegisterPage.vue'),
    meta: {
      isGuest: true,
      title: 'Register',
    },
  },
  {
    path: '/forgot-password',
    name: 'forgot_password',
    component: () => import('../pages/ForgotPasswordPage.vue'),
    meta: {
      isGuest: true,
      title: 'Forgot Password',
    },
  },
  {
    path: '/reset-password',
    name: 'reset_password',
    component: () => import('../pages/ResetPasswordPage.vue'),
    meta: {
      isGuest: true,
      title: 'Reset Password',
    },
  },
];
