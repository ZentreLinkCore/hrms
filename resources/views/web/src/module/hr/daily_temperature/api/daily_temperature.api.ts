import http from "@/app/axios/axiosInstance";

export function useDailyTemperatureApi() {
    return {
        /**
         * Fetch paginated daily temperature records.
         * Route: GET /api/hr/dailyTemperature
         */
        getDailyTemperature: async (params: Record<string, any> = {}): Promise<any> => {
            const response = await http.get("api/hr/dailyTemperature", { params });
            return response.data;
        },
    };
}
