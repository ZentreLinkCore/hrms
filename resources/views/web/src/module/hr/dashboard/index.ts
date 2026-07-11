export * from './types/types.dashboard';
// Public API for the dashboard module
export { useHrDashboard } from './composables/useDashboard';
export { useDashboardApi } from './api/dashboard.api';
export type { DashboardMetrics, HeadcountPoint, Department, PendingLeave, Activity, UpcomingEvent, DashboardSummary, LeaveActionResult } from './api/dashboard.api';
export { default as dashboardRoutes } from './route/dashboard.routes';
