import http from '@/app/axios/axiosInstance';

export interface ApplicationStatusItem {
  id: number;
  idacct: number;
  docnumber: string;
  date: string;
  status: number; // 0=Pending, 1=Approved, 2=Disapproved, 3=Cancelled
  type: string; // 'cs', 'aa', 'ot', 'obt', 'leave'
  str_type: string;
  created_at: string;
}

export function useApplicationStatusApi() {
  return {
    getApplicationStatus: async (params: Record<string, any> = {}): Promise<any> => {
      const response = await http.get('api/employee/application-status', { params });
      return response.data;
    },

    getLogSheetStatus: async (params: Record<string, any> = {}): Promise<any> => {
      const response = await http.get('api/employee/logSheet', { params });
      return response.data;
    },

    getChangeShiftStatus: async (params: Record<string, any> = {}): Promise<any> => {
      const response = await http.get('api/employee/changeshift', { params });
      return response.data;
    },

    getOvertimeStatus: async (params: Record<string, any> = {}): Promise<any> => {
      const response = await http.get('api/employee/overtime', { params });
      return response.data;
    },

    getObtripStatus: async (params: Record<string, any> = {}): Promise<any> => {
      const response = await http.get('api/employee/obtrip', { params });
      return response.data;
    },

    getLeaveStatus: async (params: Record<string, any> = {}): Promise<any> => {
      const response = await http.get('api/employee/leaves', { params });
      return response.data;
    },
  };
}
