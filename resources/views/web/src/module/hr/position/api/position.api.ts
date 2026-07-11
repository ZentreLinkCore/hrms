import type { PositionItem, PositionFilters, ApiResponse } from '../types/types.position';
import http from "@/app/axios/axiosInstance";

export function usePositionApi() {
    return {
        getPosition: async (params: Record<string, any> = {}): Promise<any> => {
            const response = await http.get("api/hr/position", { params });
            return response.data;
        },

        createPosition: async (params: Record<string, any>): Promise<any> => {
            const response = await http.post("api/hr/position", params);
            return response;
        },

        updatePosition: async (id: string | number, params: Record<string, any>): Promise<any> => {
            const response = await http.put(`api/hr/position/${id}`, params);
            return response;
        },

        deletePosition: async (id: string | number): Promise<any> => {
            const response = await http.delete(`api/hr/position/${id}`);
            return response;
        },

        uploadPosition: async (formData: FormData): Promise<any> => {
            const response = await http.post("/api/hr/uploadPosition", formData, {
                headers: { "Content-Type": "multipart/form-data" },
            });
            return response;
        }
    };
}
