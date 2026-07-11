import type { IncidentReportItem, IncidentReportFilters, ApiResponse } from '../types/types.incident_report';
import http from "@/app/axios/axiosInstance";

export function useIncidentReportApi() {
    return {
        getIncidentReports: async (params: Record<string, any> = {}): Promise<any> => {
            const response = await http.get("api/hr/incident-reports", { params });
            return response.data;
        },

        saveIncidentReport: async (params: Record<string, any> = {}): Promise<any> => {
            const response = await http.post("api/hr/incident-reports/save", params);
            return response.data;
        }
    };
}
