import http from '@/app/axios/axiosInstance';
import type {
    ReportFilterParams,
    ReportResponse,
    YTDData,
    ResolveTicketResult,
    WaiverPayload,
    WaiverResult,
} from '../types/types.management_reports';

// Re-export for backward compatibility
export type {
    PayPeriod, ReportRecord, ReportStatistics, ReportResponse,
    YTDData, ReportFilterParams, ResolveTicketResult,
    WaiverPayload, WaiverResult,
} from '../types/types.management_reports';

// ─── API ──────────────────────────────────────────────────────────────────────

export function useManagementReportsApi() {
    return {
        getPayPeriods: async (): Promise<{ payrollperiod?: { data: Array<{
            id: number; period_start: string; period_end: string; status: number;
        }> } }> => {
            const response = await http.get('api/payroll/payPeriod', {
                params: { entries: 1000, year: new Date().getFullYear() },
            });
            return response.data;
        },

        getTardinessData: async (params: ReportFilterParams = {}): Promise<ReportResponse> => {
            const response = await http.get('api/manager/management-reports/tardiness', { params });
            return response.data;
        },

        getUndertimeData: async (params: ReportFilterParams = {}): Promise<ReportResponse> => {
            const response = await http.get('api/manager/management-reports/undertime', { params });
            return response.data;
        },

        getAbsencesData: async (params: ReportFilterParams = {}): Promise<ReportResponse> => {
            const response = await http.get('api/manager/management-reports/absences', { params });
            return response.data;
        },

        getResolutionsData: async (params: ReportFilterParams = {}): Promise<ReportResponse> => {
            const response = await http.get('api/manager/management-reports/resolutions', { params });
            return response.data;
        },

        resolveTicket: async (ticketId: number, status: number, comments = ''): Promise<ResolveTicketResult> => {
            const response = await http.post('api/manager/management-reports/resolve-ticket', {
                ticketId, status, comments,
            });
            return response.data;
        },

        fileWaiver: async (payload: WaiverPayload = {}): Promise<WaiverResult> => {
            const response = await http.post('api/manager/management-reports/file-waiver', payload);
            return response.data;
        },

        getYTDData: async (params: Record<string, unknown> = {}): Promise<YTDData> => {
            const response = await http.get('api/manager/management-reports/ytd', { params });
            return response.data;
        },
    };
}
