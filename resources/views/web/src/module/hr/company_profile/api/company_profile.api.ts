import type { CompanyProfileItem, CompanyProfileFilters, ApiResponse } from '../types/types.company_profile';
import http from "@/app/axios/axiosInstance";

export function useCompanyProfileApi() {
    return {
        getCompanyProfile: async (): Promise<any> => {
            const response = await http.get("api/hr/companyProfile");
            return response.data;
        },

        saveCompanyProfile: async (formData: FormData): Promise<any> => {
            const response = await http.post("api/hr/companyProfile", formData, {
                headers: { "Content-Type": "multipart/form-data" },
            });
            return response.data;
        }
    };
}
