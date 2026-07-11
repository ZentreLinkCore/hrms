// Public API for the manager dashboard sub-module
export * from './types/types.dashboard';
export { useManagerDashboardStore } from './store/dashboard.store';
export { useManagerDashboard } from './composables/useManagerDashboard';
export { useDashboardApi } from './api/dashboard.api';
export { default as dashboardRoutes } from './route/dashboard.routes';
