import http from '@/app/axios/axiosInstance';

export function useApiRequest() {
  return {
    getDashboardSummary: async () => {
      const response = await http.get('api/manager/dashboard/summary');
      return response.data;
    },

    getPendingApprovals: async (params = {}) => {
      const response = await http.get('api/manager/dashboard/pending-approvals', { params });
      return response.data;
    },

    getApprovalStats: async () => {
      const response = await http.get('api/manager/dashboard/approval-stats');
      return response.data;
    },

    getTeamAttendanceSnapshot: async () => {
      const response = await http.get('api/manager/dashboard/team-attendance');
      return response.data;
    },

    getHolidays: async () => {
      const response = await http.get('api/manager/dashboard/holidays');
      return response.data;
    },

    getAnnouncements: async () => {
      const response = await http.get('api/manager/dashboard/announcements');
      return response.data;
    },

    getApprovalDetails: async (id, type) => {
      const response = await http.get(`api/manager/dashboard/approvals/${id}`, { params: { type } });
      return response.data;
    },

    approveRequest: async (id, type) => {
      const response = await http.post(`api/manager/dashboard/approvals/${id}/approve`, { type });
      return response.data;
    },

    declineRequest: async (id, type, remarks = '') => {
      const response = await http.post(`api/manager/dashboard/approvals/${id}/decline`, { type, remarks });
      return response.data;
    },

    markAnnouncementRead: async (id) => {
      const response = await http.post(`api/manager/dashboard/announcements/${id}/read`);
      return response.data;
    }
  };
}
