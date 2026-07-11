import type { PreferenceItem, PreferenceFilters, ApiResponse } from '../types/types.preference';
import http from "@/app/axios/axiosInstance";

export function usePreferenceApi() {
    return {
        getPreference: async (params: Record<string, any> = {}): Promise<any> => {
            const response = await http.get("api/hr/preferences", { params });
            return response.data;
        },

        savePreference: async (params: Record<string, any> = {}): Promise<any> => {
            const response = await http.post("/api/hr/updatePreferences", params);
            return response.data;
        },

        addPreference: async (params: Record<string, any> = {}): Promise<any> => {
            const response = await http.post("api/hr/addPreferences", params);
            return response.data;
        },

        deletePreference: async (params: Record<string, any> = {}): Promise<any> => {
            const response = await http.post("/api/hr/deletePreferences", params);
            return response.data;
        }
    };
}
