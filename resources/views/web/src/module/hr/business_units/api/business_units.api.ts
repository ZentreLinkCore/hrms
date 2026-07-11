import type { BusinessUnitsItem, BusinessUnitsFilters, ApiResponse } from '../types/types.business_units';
import http from "@/app/axios/axiosInstance";

export function useBusinessUnitsApi() {
    return {
        getApproverMatrix: async (params: Record<string, any> = {}): Promise<any> => {
            const response = await http.get("api/hr/appmatrix", { params });
            return response.data;
        },

        showFilter: async (): Promise<any> => {
            const response = await http.post("api/hr/showFilter");
            return response.data;
        },

        approverFormControl: async (params: Record<string, any> = {}): Promise<any> => {
            const response = await http.post("api/hr/approverFormControl", params);
            return response.data;
        },

        saveAppMatrix: async (params: Record<string, any> = {}): Promise<any> => {
            const response = await http.post("api/hr/saveAppMatrix", params);
            return response.data;
        },

        getBusinessUnit: async (params: Record<string, any> = {}): Promise<any> => {
            const response = await http.get("api/hr/businessunit", { params });
            return response.data;
        },

        createBusinessUnit: async (params: Record<string, any>): Promise<any> => {
            const response = await http.post("api/hr/businessunit", params);
            return response.data;
        },

        updateBusinessUnit: async (id: string | number, params: Record<string, any>): Promise<any> => {
            const response = await http.post(`api/hr/businessunit/${id}`, {
                _method: "PUT",
                ...params
            });
            return response.data;
        },

        deleteBusinessUnit: async (id: string | number): Promise<any> => {
            const response = await http.delete(`api/hr/businessunit/${id}`);
            return response.data;
        }
    };
}
