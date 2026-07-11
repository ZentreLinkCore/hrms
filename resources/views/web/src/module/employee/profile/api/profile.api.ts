import http from "@/app/axios/axiosInstance";

export function useProfileApi() {
  return {
    /**
     * GET api/employee/profileDetails
     * Returns: { user, background, leave, allowance, dependents }
     */
    getProfile: async (params = {}) => {
      const response = await http.get("api/employee/profileDetails", { params });
      return response.data;
    },

    /**
     * POST api/employee/uploadProfileImage
     * Expects: FormData with `pic` field
     */
    updateProfileImage: async (formData: any) => {
      const response = await http.post("api/employee/uploadProfileImage", formData, {
        headers: { 'Content-Type': 'multipart/form-data' }
      });
      return response.data;
    },

    /**
     * POST api/employee/profileDetails
     * Expects: FormData with `changes`, `remarks`, and optional `file`
     */
    submitChangeRequest: async (formData: any) => {
      const response = await http.post("api/employee/profileDetails", formData, {
        headers: { 'Content-Type': 'multipart/form-data' }
      });
      return response.data;
    },
  };
}
