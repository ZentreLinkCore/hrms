import http from "@/app/axios/axiosInstance";
import type {
    IncidentForm,
    IncidentStatusPayload,
    IncidentAssignPayload,
    IncidentActionPayload,
    ApiResponse,
} from "../types/types.incident_report";

export function useIncidentReportApi() {
    return {
        getIncidentReports: async (params: Record<string, any> = {}): Promise<ApiResponse> => {
            const response = await http.get("api/hr/incident-reports", { params });
            return response.data;
        },

        getIncidentReport: async (id: number | string): Promise<ApiResponse> => {
            const response = await http.get(`api/hr/incident-reports/${id}`);
            return response.data;
        },

        createIncidentReport: async (payload: IncidentForm): Promise<ApiResponse> => {
            const response = await http.post("api/hr/incident-reports", payload);
            return response.data;
        },

        updateIncidentReport: async (id: number | string, payload: Partial<IncidentForm>): Promise<ApiResponse> => {
            const response = await http.put(`api/hr/incident-reports/${id}`, payload);
            return response.data;
        },

        assignIncidentReport: async (id: number | string, payload: IncidentAssignPayload): Promise<ApiResponse> => {
            const response = await http.post(`api/hr/incident-reports/${id}/assign`, payload);
            return response.data;
        },

        transitionIncidentReport: async (id: number | string, payload: IncidentStatusPayload): Promise<ApiResponse> => {
            const response = await http.post(`api/hr/incident-reports/${id}/status`, payload);
            return response.data;
        },

        logIncidentAction: async (id: number | string, payload: IncidentActionPayload): Promise<ApiResponse> => {
            const response = await http.post(`api/hr/incident-reports/${id}/actions`, payload);
            return response.data;
        },
    };
}
