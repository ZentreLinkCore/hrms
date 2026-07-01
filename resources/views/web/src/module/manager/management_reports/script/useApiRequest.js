import http from '@/app/axios/axiosInstance';

export function useApiRequest() {
  return {
    getPayPeriods: async () => {
      const response = await http.get("api/payroll/payPeriod", {
        params: { entries: 1000, year: new Date().getFullYear() }
      });
      return response.data;
    },

    getTardinessData: async (params = {}) => {
      const response = await http.get("api/manager/management-reports/tardiness", { params });
      return response.data;
    },

    getUndertimeData: async (params = {}) => {
      const response = await http.get("api/manager/management-reports/undertime", { params });
      return response.data;
    },

    getAbsencesData: async (params = {}) => {
      const response = await http.get("api/manager/management-reports/absences", { params });
      return response.data;
    },

    getResolutionsData: async (params = {}) => {
      const response = await http.get("api/manager/management-reports/resolutions", { params });
      return response.data;
    },

    resolveTicket: async (ticketId, status, comments = '') => {
      const response = await http.post("api/manager/management-reports/resolve-ticket", {
        ticketId,
        status,
        comments
      });
      return response.data;
    },

    fileWaiver: async (payload = {}) => {
      const response = await http.post("api/manager/management-reports/file-waiver", payload);
      return response.data;
    },

    getYTDData: async (params = {}) => {
      const response = await http.get("api/manager/management-reports/ytd", { params });
      return response.data;
    }
  };
}
