import http from "@/app/axios/axiosInstance";

export function useTransactionLogsApi() {
    return {
        getTransactionLogs: async (params: Record<string, any> = {}): Promise<any> => {
            const response = await http.get("api/transLogs", { params });
            return response.data;
        }
    };
}
