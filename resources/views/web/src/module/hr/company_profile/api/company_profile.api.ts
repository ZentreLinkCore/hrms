import http from '@/app/axios/axiosInstance';
import type { CompanyProfileItem, CompanyProfileResponse } from '../types/types.company_profile';

/**
 * Service layer for the HR company profile page.
 * Endpoints are registered in routes/api/hr.php.
 */
export function useCompanyProfileApi() {
    return {
        getCompanyProfile: async (params: Record<string, any> = {}): Promise<CompanyProfileResponse> => {
            const response = await http.get('api/hr/companyProfile', { params });
            return response.data;
        },

        updateCompanyProfile: async (payload: CompanyProfileItem): Promise<any> => {
            const response = await http.post('api/hr/updateCompanyProfile', payload);
            return response.data;
        },

        uploadProfileImage: async (file: File): Promise<any> => {
            const formData = new FormData();
            formData.append('profile_image', file);
            const response = await http.post('api/hr/uploadProfileImage', formData, {
                headers: { 'Content-Type': 'multipart/form-data' },
            });
            return response.data;
        },

        addCompanyAttachment: async (payload: { doctype: string }): Promise<any> => {
            const response = await http.post('api/hr/addCompanyAttachment', payload);
            return response.data;
        },

        uploadAttachment: async (file: File, id: number | string, doctype: string): Promise<any> => {
            const formData = new FormData();
            formData.append('attachment', file);
            formData.append('id', String(id));
            formData.append('doctype', doctype);
            const response = await http.post('api/hr/uploadAttachment', formData, {
                headers: { 'Content-Type': 'multipart/form-data' },
            });
            return response.data;
        },

        deleteAttachment: async (id: number | string, attachment: string): Promise<any> => {
            const response = await http.post('api/hr/deleteAttachment', { id, attachment });
            return response.data;
        },
    };
}
