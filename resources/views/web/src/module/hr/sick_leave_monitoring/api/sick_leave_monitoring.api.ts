import type { SickLeaveMonitoringItem, SickLeaveMonitoringFilters, ApiResponse } from '../types/types.sick_leave_monitoring';
import http from "@/app/axios/axiosInstance";

export function useSickLeaveMonitoringApi() {
    return {
        getSickLeaveReport: async (params: Record<string, any> = {}): Promise<any> => {
            const response = await http.get("api/hr/sickLeaveMonitoring", { params });
            return response.data;
        },

        getPayPeriods: async (params: Record<string, any> = {}): Promise<any> => {
            const response = await http.get("api/payroll/payPeriod", { params });
            return response.data;
        }
    };
}
