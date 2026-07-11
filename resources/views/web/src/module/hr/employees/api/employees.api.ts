import type { EmployeesItem, EmployeesFilters, ApiResponse } from '../types/types.employees';
import http from "@/app/axios/axiosInstance";

export interface GetEmployeesParams {
    search?: string;
    unit?: string;
    position?: string;
    page?: number | string;
    empid?: string | null;
}

export interface EmployeesResponse {
    employees: {
        data: any[];
        current_page: number;
        last_page: number;
        total: number;
        [key: string]: any;
    };
    filter: {
        units: any[];
        positions: any[];
    };
    list: number;
}

export function useEmployeesApi() {
    return {
        getEmployees: async (params: GetEmployeesParams = {}): Promise<EmployeesResponse> => {
            const response = await http.get("api/hr/employees", { params });
            return response.data;
        },

        getEmployeeDetails: async (params: Record<string, any> = {}): Promise<any> => {
            const response = await http.get("api/hr/getEmployeeDetails", { params });
            return response.data;
        },

        updateProfile: async (params: FormData | Record<string, any>): Promise<any> => {
            const response = await http.post("api/hr/employeeDetails/updateProfile", params);
            return response.data;
        },

        showSalary: async (params: Record<string, any> = {}): Promise<any> => {
            const response = await http.post("api/hr/employeeDetails/showSalary", params);
            return response.data;
        },

        getTableData: async (params: Record<string, any> = {}): Promise<any> => {
            const response = await http.post("api/hr/employeeDetails/fetchTableData", params);
            return response.data;
        },

        submitData: async (params: FormData | Record<string, any>): Promise<any> => {
            const response = await http.post("api/hr/employeeDetails/addTableRow", params);
            return response.data;
        },
        
        updateData: async (id: string | number, params: Record<string, any>): Promise<any> => {
            const response = await http.put(`api/hr/employeeDetails/updateTableRowData/${id}`, params);
            return response.data;
        },

        deleteData: async (id: string | number, params: Record<string, any>): Promise<any> => {
            const response = await http.delete(`api/hr/employeeDetails/deleteRow/${id}`, { data: params });
            return response.data;
        },

        updateEmployeeDetails: async (params: Record<string, any> = {}): Promise<any> => {
            const response = await http.post("api/hr/employeeDetails/updateEmployeesDetails", params);
            return response.data;
        },

        changeRequest: async (params: Record<string, any> = {}, type: string): Promise<any> => {
            const response = await http.post(`api/hr/employeeDetails/${type}`, params);
            return response.data;
        },

        showPrevEmployer: async (params: Record<string, any> = {}): Promise<any> => {
            const response = await http.post("api/hr/employeeDetails/showprevEmployer", params);
            return response.data;
        },

        saveBenefits: async (params: Record<string, any> = {}): Promise<any> => {
            const response = await http.post("api/hr/employeeDetails/saveBenefits", params);
            return response.data;
        },

        uploadAttachment: async (formData: FormData): Promise<any> => {
            const response = await http.post("api/hr/employeeDetails/uploadAttachment", formData, {
                headers: {
                    "Content-Type": "multipart/form-data"
                }
            });
            return response.data;
        },

        deleteAttachment: async (id: string | number): Promise<any> => {
            const response = await http.delete(`api/hr/employeeDetails/deleteAttachment/${id}`);
            return response.data;
        },

        updateRestrictions: async (params: Record<string, any> = {}): Promise<any> => {
            const response = await http.post("api/hr/employeeDetails/updateRestrictions", params);
            return response.data;
        },

        updatePrivacyConsent: async (formData: FormData): Promise<any> => {
            const response = await http.post("api/hr/employeeDetails/updatePrivacyConsent", formData, {
                headers: {
                    "Content-Type": "multipart/form-data"
                }
            });
            return response.data;
        },
    };
}
