import { prepareRequestData } from '@/src/utils/useFileUpload';
import http from "@/app/axios/axiosInstance";

export function useTimekeepingApplicationsApi() {

  return {
    getShiftSchedule: async () => {
      const response = await http.get("api/employee/shift_schedule");
      return response.data;
    },
    viewApplication: async (params = {}) => {
      const response = await http.post("api/employee/view_application", params);
      return response.data;
    },
    generateSchedule: async (params = {}) => {
      const response = await http.post("api/employee/generate_schedule", params);
      return response.data;
    },
    submitApplication: async (params = {}) => {
      const requestData = prepareRequestData(params);
      const response = await http.post("api/employee/submit_application", requestData);
      return response.data;
    },
    cancelApplication: async (
      id: string | number | { type: any; id: any } | null | undefined,
      type?: any
    ) => {
      if (typeof id === 'object' && id !== null) {
        type = id.type;
        id = id.id;
      }
      const response = await http.post("api/employee/cancel_application", { id, type });
      return response.data;
    },
    checkExistingLogs: async (params = {}) => {
      const response = await http.post("api/employee/checkExistingLogs", params);
      return response.data;
    },
    leavesCredit: async (params = {}) => {
      const response = await http.post("api/employee/getLeavesCredit", params);
      return response.data;
    },
    getApplicationStatus: async (params = {}) => {
      const response = await http.get("api/employee/application-status", { params });
      return response.data;
    },
    getApplicationDetails: async (id: any, type: any) => {
      const response = await http.post("api/employee/application-details", { app_id: id, type });
      return response.data;
    },
  }
}