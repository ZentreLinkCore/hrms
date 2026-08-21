import http from '@/app/axios/axiosInstance';
import type {
  DashboardSummary,
  DashboardMetrics,
  AlertsSummary,
  HeadcountPoint,
  Department,
  PendingLeave,
  Activity,
  UpcomingEvent,
  LeaveActionResult
} from '../types/types.dashboard';

// Re-export types for consumers importing from api layer
export type {
  DashboardSummary,
  DashboardMetrics,
  AlertsSummary,
  HeadcountPoint,
  Department,
  PendingLeave,
  Activity,
  UpcomingEvent,
  LeaveActionResult
};

/**
 * HR Dashboard API
 * Live backend wiring (Gate 2 of design-first flow)
 */
export function useDashboardApi() {
  return {
    /**
     * Get aggregated HR Dashboard summary
     */
    getDashboardSummary: async (params: Record<string, any> = {}): Promise<DashboardSummary> => {
      const response = await http.get('api/hr/dashboard/summary', { params });
      return response.data;
    },

    /**
     * Approve a pending leave application via shared manager approval center endpoint
     */
    approveLeave: async (id: number): Promise<LeaveActionResult> => {
      const response = await http.post('api/manager/approval-requests', {
        data: [{ alias: 'leave', id, count: 1 }]
      });
      return {
        success: true,
        message: response.data?.message || `Leave application #${id} approved successfully.`,
      };
    },

    /**
     * Decline a pending leave application via shared manager approval center endpoint
     */
    declineLeave: async (id: number): Promise<LeaveActionResult> => {
      const response = await http.post('api/manager/approval-requests', {
        data: [{ alias: 'leave', id }],
        status: 2,
        cancel_reason: 'Declined by HR'
      });
      return {
        success: true,
        message: response.data?.message || `Leave application #${id} declined.`,
      };
    },
  };
}
