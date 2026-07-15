import http from '@/app/axios/axiosInstance';
import type { FinalpayProcessingFilters } from '../types/types.finalpay_processing';

export function useFinalpayProcessingApi() {
  return {
    // Fetch all separated employees
    getSeparatedEmployees: async (filters: FinalpayProcessingFilters = { status: 'All', reason: 'All', search: '' }) => {
      const response = await http.get('api/timekeeping/final-pay/employees', { params: filters });
      return response.data;
    },

    // Fetch detail payload of selected employee
    getEmployeeDetails: async (empid: string) => {
      const response = await http.get('api/timekeeping/final-pay/employees');
      const employees = response.data?.data || [];
      const employee = employees.find((e: any) => e.empid === empid);
      return employee || null;
    },

    // Update checklist parameters
    updateChecklist: async (empid: string, checklist: { attendanceVerified: boolean; leaveBalancesVerified: boolean; missingLogsResolved: boolean; payrollAdjustmentsReviewed: boolean; employeeCleared: boolean; readyForEndorsement: boolean; }) => {
      const response = await http.post('api/timekeeping/final-pay/checklist', { empid, checklist });
      return response.data;
    },

    // Update workflow status & append audit remarks log
    updateWorkflowStatus: async (empid: string, nextStatus: string, remarks: any) => {
      const response = await http.post('api/timekeeping/final-pay/workflow', { empid, nextStatus, remarks });
      return response.data;
    },

    // Export validation data
    exportData: async (empid: string) => {
      const response = await http.get(`api/timekeeping/final-pay/export/${empid}`);
      return {
        success: response.data.success,
        fileUrl: response.data.downloadUrl,
      };
    }
  };
}
