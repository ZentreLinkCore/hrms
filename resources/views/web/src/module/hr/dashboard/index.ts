export * from './types/types.dashboard';
export { useHrDashboard } from './composables/useDashboard';
export { useDashboardApi } from './api/dashboard.api';
export type {
  DashboardMetrics,
  AlertsSummary,
  HeadcountPoint,
  Department,
  PendingLeave,
  Activity,
  UpcomingEvent,
  DashboardSummary,
  LeaveActionResult,
} from './types/types.dashboard';
export { default as dashboardRoutes } from './route/dashboard.routes';
