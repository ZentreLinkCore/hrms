import http from "@/app/axios/axiosInstance";
import type {
    SickLeaveMonitoringResponse,
    SickLeaveMonitoringFilters,
} from "../types/types.sick_leave_monitoring";

export function useSickLeaveMonitoringApi() {
    return {
        /**
         * Fetches sick leave monitoring report data with grouping, pagination, and dashboard stats.
         * Dynamic API Endpoint: GET api/hr/sickLeaveMonitoring
         */
        getSickLeaveReport: async (
            params: SickLeaveMonitoringFilters = {}
        ): Promise<SickLeaveMonitoringResponse> => {
            const response = await http.get("api/hr/sickLeaveMonitoring", { params });
            return response.data;
        },

        /**
         * Fetches list of payroll periods for filtering.
         * Dynamic API Endpoint: GET api/payroll/payPeriod
         */
        getPayPeriods: async (params: Record<string, any> = {}): Promise<any> => {
            const response = await http.get("api/payroll/payPeriod", { params });
            return response.data;
        },
    };
}
