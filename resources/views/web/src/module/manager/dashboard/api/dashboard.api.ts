import type {
    DashboardSummaryResponse,
    DashboardAnalyticsResponse,
    ApprovalActionResult,
    ApprovalAlias,
} from '../types/types.dashboard';

// Re-export types for convenience
export * from '../types/types.dashboard';

// ─── API Layer (Gate 2: all methods are live — no MOCK_* data) ──────────────
// Endpoint prefix: /api/manager/... (auth:sanctum group, see routes/api/manager.php)
import http from '@/app/axios/axiosInstance';

export function useDashboardApi() {
    return {
        /**
         * First-paint summary payload: period, metrics, attendance snapshot, pending
         * approvals, departments, holidays, announcements.
         * GET /api/manager/dashboard/summary
         */
        getSummary: async (params: Record<string, unknown> = {}): Promise<DashboardSummaryResponse> => {
            const response = await http.get('api/manager/dashboard/summary', { params });
            return response.data;
        },

        /**
         * Deferred year-to-date team analytics (trends, department stats, top violators, alerts).
         * Fired after first paint so it cannot block the landing page (AC-14).
         * GET /api/manager/dashboard/analytics
         */
        getAnalytics: async (_params: Record<string, unknown> = {}): Promise<DashboardAnalyticsResponse> => {
            const response = await http.get('api/manager/dashboard/analytics');
            return response.data;
        },

        /**
         * Approve or decline pending items via the shared approval engine.
         * Reuses POST /api/manager/approveRequest — NOT a dashboard-specific write path (Decision 3).
         * Body: { data: [{id, alias}], status: 1|2, cancel_reason?: string }
         */
        submitApproval: async (
            items: Array<{ id: number; alias: ApprovalAlias }>,
            status: 1 | 2,
            cancelReason = '',
        ): Promise<ApprovalActionResult> => {
            const response = await http.post('api/manager/approveRequest', {
                data: items,
                status,
                ...(status === 2 ? { cancel_reason: cancelReason } : {}),
            });
            return response.data;
        },

        /**
         * Mark announcement as read.
         * POST /api/manager/announcements/{id}/read — manager-prefixed alias (Decision 8, Option B)
         */
        markAnnouncementRead: async (id: number): Promise<void> => {
            await http.post(`api/manager/announcements/${id}/read`);
        },
    };
}
