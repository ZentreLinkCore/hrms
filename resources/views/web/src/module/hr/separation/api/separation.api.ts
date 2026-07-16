// HR — Employee Separation & Clearance API (Gate 2: live calls).
// Endpoints live under the `hr` portal prefix (see routes/api.php). Response shapes
// are unchanged from the Gate-1 design-first stub, so the page/composable are untouched:
//   getSeparations -> { separations: <paginator>, filter: {...} }
//   the rest       -> { message }
// Backend: .agents/specs/subhrms/hr/employee_separation.md §4.
import http from "@/app/axios/axiosInstance";

export function useSeparationApi() {
  return {
    getSeparations: async (params: Record<string, any> = {}): Promise<any> => {
      const response = await http.get("api/hr/separations", { params });
      return response.data; // { separations: paginator, filter }
    },

    createSeparation: async (payload: Record<string, any>): Promise<any> => {
      const response = await http.post("api/hr/separations", payload);
      return response.data;
    },

    updateSeparation: async (id: string | number, payload: Record<string, any>): Promise<any> => {
      const response = await http.put(`api/hr/separations/${id}`, payload);
      return response.data;
    },

    deleteSeparation: async (id: string | number): Promise<any> => {
      const response = await http.delete(`api/hr/separations/${id}`);
      return response.data;
    },

    // Approving sets accounts.status = 3 (Resigned) + accountjob.sdate = effective_date (backend).
    approveSeparation: async (id: string | number): Promise<any> => {
      const response = await http.post(`api/hr/separations/${id}/approve`);
      return response.data;
    },

    // Per-area clearance sign-off. Payload: { status, amount, accountability }.
    signClearance: async (id: string | number, area: string, payload: Record<string, any>): Promise<any> => {
      const response = await http.post(`api/hr/separations/${id}/clearance`, { area, ...payload });
      return response.data;
    },
  };
}
