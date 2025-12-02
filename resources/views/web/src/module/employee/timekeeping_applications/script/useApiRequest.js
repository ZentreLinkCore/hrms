import { sub } from "date-fns";

export function useApiRequest() {

  return {
    viewApplication: async (params = {}) => {
      const response = await http.post("api/employee/view_application", params);
      return response.data;
    },
    generateSchedule: async (params = {}) => {
      const response = await http.post("api/employee/generate_schedule", params);
      return response.data;
    },
    submitApplication: async (params = {}) => {
      const response = await http.post("api/employee/submit_application", params);
      return response.data;
    }
  }
}