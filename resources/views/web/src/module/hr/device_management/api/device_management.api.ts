import type { DeviceManagementItem, DeviceManagementFilters, ApiResponse } from '../types/types.device_management';
import http from "@/app/axios/axiosInstance";

export function useDeviceManagementApi() {
    return {
        getDevices: async (params: Record<string, any> = {}): Promise<any> => {
            const response = await http.get("api/hr/biometrics", { params });
            return response.data;
        },

        saveDevice: async (params: Record<string, any> = {}): Promise<any> => {
            const response = await http.post("api/hr/biometrics/save", params);
            return response.data;
        },

        deleteDevice: async (id: string | number): Promise<any> => {
            const response = await http.delete(`api/hr/biometrics/delete/${id}`);
            return response.data;
        }
    };
}
