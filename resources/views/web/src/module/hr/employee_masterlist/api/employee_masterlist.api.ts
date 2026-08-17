import type { MasterlistPaginationData } from "../types/types.employee_masterlist";

export const employeeMasterlistApi = {
    async getMasterlist(params: Record<string, any> = {}): Promise<{ empmasterlists: MasterlistPaginationData; filter: any }> {
        const response = await http.get("api/hr/employeeMasterlist", { params });
        return response.data;
    },
};
