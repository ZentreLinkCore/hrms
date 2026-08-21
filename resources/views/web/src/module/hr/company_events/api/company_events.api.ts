import http from '@/app/axios/axiosInstance';
import type { ApiResponse } from '../types/types.company_events';

export function useCompanyEventsApi() {
    return {
        /**
         * Fetch paginated list of company activities/events with optional filters.
         * Endpoint: GET api/hr/activity-events
         */
        getActivityorEvents: async (params: Record<string, any> = {}): Promise<ApiResponse> => {
            const response = await http.get('api/hr/activity-events', { params });
            return response.data;
        },

        /**
         * Create a new company activity or event.
         * Endpoint: POST api/hr/activity-events
         */
        createActivityorEvent: async (formData: FormData): Promise<ApiResponse> => {
            const response = await http.post('api/hr/activity-events', formData, {
                headers: {
                    'Content-Type': 'multipart/form-data',
                },
            });
            return response.data;
        },

        /**
         * Update an existing company activity or event.
         * Endpoint: POST api/hr/activity-events/{id}?_method=PUT
         * Note: Laravel requires POST with _method=PUT for multipart/form-data payload parsing.
         */
        updateActivityorEvent: async (id: string | number, formData: FormData): Promise<ApiResponse> => {
            const response = await http.post(`api/hr/activity-events/${id}?_method=PUT`, formData, {
                headers: {
                    'Content-Type': 'multipart/form-data',
                },
            });
            return response.data;
        },

        /**
         * Delete an existing company activity or event.
         * Endpoint: DELETE api/hr/activity-events/{id}
         */
        deleteActivityorEvent: async (id: string | number): Promise<ApiResponse> => {
            const response = await http.delete(`api/hr/activity-events/${id}`);
            return response.data;
        },
    };
}
