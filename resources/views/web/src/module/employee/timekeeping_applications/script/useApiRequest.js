import { sub } from "date-fns";
import { prepareRequestData } from '@/src/utils/useFileUpload';

export function useApiRequest() {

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
    cancelApplication: async (params = {}) => {
      const response = await http.post("api/employee/cancel_application", params);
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
  }
}