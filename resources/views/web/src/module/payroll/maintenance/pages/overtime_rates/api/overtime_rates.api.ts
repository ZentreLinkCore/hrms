import http from '@/app/axios/axiosInstance';
import type { OvertimeRateFormData, OvertimeRatesFilter } from '../types/types.overtime_rates';

export function useOvertimeRatesApi() {
    return {
        getOvertimeRates: async (params: OvertimeRatesFilter = {}): Promise<any> => {
            const response = await http.get('api/payroll/overtimeRate', { params });
            return response.data;
        },

        createOvertimeRate: async (payload: OvertimeRateFormData): Promise<any> => {
            const response = await http.post('api/payroll/overtimeRate', payload);
            return response.data;
        },

        updateOvertimeRate: async (id: number, payload: OvertimeRateFormData): Promise<any> => {
            const response = await http.put(`api/payroll/overtimeRate/${id}`, payload);
            return response.data;
        },

        deleteOvertimeRate: async (id: number): Promise<any> => {
            const response = await http.delete(`api/payroll/overtimeRate/${id}`);
            return response.data;
        },

        uploadOvertimeRates: async (file: File): Promise<any> => {
            const formData = new FormData();
            formData.append('file', file);
            const response = await http.post('api/payroll/uploadOvertimeRate', formData, {
                headers: { 'Content-Type': 'multipart/form-data' }
            });
            return response.data;
        }
    };
}
