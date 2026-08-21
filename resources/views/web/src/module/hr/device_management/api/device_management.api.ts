import type {
    DeviceItem,
    DeviceStats,
    Paginator,
    DeviceForm,
    DeviceManagementFilters,
} from '../types/types.device_management';
import http from '@/app/axios/axiosInstance';

/**
 * Gate 2: Live API calls for Device Management.
 * Endpoint: GET/POST/PUT/DELETE api/hr/device-management
 *
 * Response shape is identical to the Gate 1 hard-coded stubs so no
 * downstream composable, page, or component logic changes.
 * AC-20: no reference to api/hr/biometrics remains anywhere.
 */

export function useDeviceManagementApi() {
    return {
        /**
         * Fetch biometric devices with optional search, status filter, and pagination.
         * AC-3, AC-4, AC-5, AC-18
         */
        getDevices: async (
            params: DeviceManagementFilters = {}
        ): Promise<{ devices: Paginator<DeviceItem>; stats: DeviceStats }> => {
            const response = await http.get('api/hr/device-management', { params });
            return response.data;
        },

        /**
         * Register a new biometric device.
         * AC-6, AC-7, AC-8, AC-9, AC-16
         */
        createDevice: async (payload: DeviceForm): Promise<{ message: string }> => {
            const response = await http.post('api/hr/device-management', payload);
            return response.data;
        },

        /**
         * Update an existing biometric device.
         * AC-10, AC-11, AC-12, AC-15
         */
        updateDevice: async (
            id: string | number,
            payload: Partial<DeviceForm>
        ): Promise<{ message: string }> => {
            const response = await http.put(`api/hr/device-management/${id}`, payload);
            return response.data;
        },

        /**
         * Remove a biometric device from inventory.
         * AC-13, AC-14, AC-15
         */
        deleteDevice: async (id: string | number): Promise<{ message: string }> => {
            const response = await http.delete(`api/hr/device-management/${id}`);
            return response.data;
        },
    };
}
