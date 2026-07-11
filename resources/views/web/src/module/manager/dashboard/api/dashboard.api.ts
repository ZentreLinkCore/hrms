import http from '@/app/axios/axiosInstance';
import type {
    DashboardSummary,
    ApprovalStat,
    AttendanceStat,
    PendingApproval,
    Holiday,
    Announcement,
    ApproveDeclineResult,
} from '../types/types.dashboard';

// Re-export for convenience so other files can import from the api layer directly
export type {
    DashboardSummary, ApprovalStat, AttendanceStat,
    PendingApproval, Holiday, Announcement, AnnouncementAuthor, ApproveDeclineResult,
} from '../types/types.dashboard';

// ─── API ──────────────────────────────────────────────────────────────────────

export function useDashboardApi() {
    return {
        getDashboardSummary: async (): Promise<DashboardSummary> => {
            const response = await http.get('api/manager/dashboard/summary');
            return response.data;
        },

        getPendingApprovals: async (params: Record<string, unknown> = {}): Promise<{ data: PendingApproval[] } | PendingApproval[]> => {
            const response = await http.get('api/manager/dashboard/pending-approvals', { params });
            return response.data;
        },

        getApprovalStats: async (): Promise<ApprovalStat> => {
            const response = await http.get('api/manager/dashboard/approval-stats');
            return response.data;
        },

        getTeamAttendanceSnapshot: async (): Promise<AttendanceStat> => {
            const response = await http.get('api/manager/dashboard/team-attendance');
            return response.data;
        },

        getHolidays: async (): Promise<{ data: Holiday[] } | Holiday[]> => {
            const response = await http.get('api/manager/dashboard/holidays');
            return response.data;
        },

        getAnnouncements: async (): Promise<{ data: Announcement[] } | Announcement[]> => {
            const response = await http.get('api/manager/dashboard/announcements');
            return response.data;
        },

        getApprovalDetails: async (id: number, type: string): Promise<PendingApproval> => {
            const response = await http.get(`api/manager/dashboard/approvals/${id}`, { params: { type } });
            return response.data;
        },

        approveRequest: async (id: number, type: string): Promise<ApproveDeclineResult> => {
            const response = await http.post(`api/manager/dashboard/approvals/${id}/approve`, { type });
            return response.data;
        },

        declineRequest: async (id: number, type: string, remarks = ''): Promise<ApproveDeclineResult> => {
            const response = await http.post(`api/manager/dashboard/approvals/${id}/decline`, { type, remarks });
            return response.data;
        },

        markAnnouncementRead: async (id: number): Promise<void> => {
            const response = await http.post(`api/manager/dashboard/announcements/${id}/read`);
            return response.data;
        },
    };
}
