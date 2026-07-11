import type { StructureItem, StructureFilters, ApiResponse } from '../types/types.structure';
import http from "@/app/axios/axiosInstance";

export function useStructureApi() {
    return {
        getOrgStructure: async (params: Record<string, any> = {}): Promise<any> => {
            const response = await http.get("api/hr/org-structure", { params });
            return response.data;
        },

        updatePosition: async (params: Record<string, any> = {}): Promise<any> => {
            const response = await http.post("api/hr/org/update-position", params);
            return response.data;
        },

        moveNode: async (params: Record<string, any> = {}): Promise<any> => {
            const response = await http.post("api/hr/org/move-node", params);
            return response.data;
        },

        getFilters: async (params: Record<string, any> = {}): Promise<any> => {
            const response = await http.get("api/hr/org-structure/filters", { params });
            return response.data;
        },
    };
}
