import type { CompanyEventsItem, CompanyEventsFilters, ApiResponse } from '../types/types.company_events';
import http from "@/app/axios/axiosInstance";

export function useCompanyEventsApi() {
    return {
        getActivityorEvents: async (params: Record<string, any> = {}): Promise<any> => {
            const response = await http.get("api/hr/activityorEvent", { params });
            return response.data;
        },

        createActivityorEvent: async (formData: FormData): Promise<any> => {
            const response = await http.post("api/hr/activityorEvent", formData, {
                headers: { "Content-Type": "multipart/form-data" },
            });
            return response.data;
        },

        updateActivityorEvent: async (id: string | number, formData: FormData): Promise<any> => {
            const response = await http.post(`api/hr/activityorEvent/${id}?_method=PUT`, formData, {
                headers: { "Content-Type": "multipart/form-data" },
            });
            return response.data;
        },

        deleteActivityorEvent: async (id: string | number): Promise<any> => {
            const response = await http.delete(`api/hr/activityorEvent/${id}`);
            return response.data;
        }
    };
}
