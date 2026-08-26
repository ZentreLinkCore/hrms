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
    PayPeriod,
    ReportRecord,
    TardinessRecord,
    TardinessStatistics,
    ReportStatistics,
    ReportResponse,
    YTDData,
    ReportFilterParams,
    ResolveTicketResult,
    WaiverPayload,
    WaiverResult,
    PaginationData,
} from '../types/types.management_reports';

// ─── GATE 2 LIVE BACKEND API LAYER ─────────────────────────────────────────────

export function useManagementReportsApi() {
    return {
        /**
         * Fetch all pay periods for dropdown filter
         */
        getPayPeriods: async (): Promise<{
            payrollperiod?: {
                data: Array<{
                    id: number;
                    period_start: string;
                    period_end: string;
                    status: number;
                }>;
            };
        }> => {
            const response = await http.get('api/payroll/payPeriod', {
                params: { entries: 1000, year: new Date().getFullYear() },
            });
            return response.data;
        },

        /**
         * Fetch tardiness report records, pagination, and KPI metrics
         */
        getTardinessData: async (params: ReportFilterParams = {}): Promise<ReportResponse> => {
            const response = await http.get('api/manager/management-reports/tardiness', { params });
            return response.data;
        },

        /**
         * Fetch undertime report records
         */
        getUndertimeData: async (params: ReportFilterParams = {}): Promise<ReportResponse> => {
            const response = await http.get('api/manager/management-reports/undertime', { params });
            return response.data;
        },

        /**
         * Fetch absences monitoring records
         */
        getAbsencesData: async (params: ReportFilterParams = {}): Promise<ReportResponse> => {
            const response = await http.get('api/manager/management-reports/absences', { params });
            return response.data;
        },

        /**
         * Fetch discrepancy tickets and resolutions
         */
        getResolutionsData: async (params: ReportFilterParams = {}): Promise<ReportResponse> => {
            const response = await http.get('api/manager/management-reports/resolutions', { params });
            return response.data;
        },

        /**
         * Approve (status: 1) or Reject (status: 2) a tardiness/discrepancy ticket
         */
        resolveTicket: async (ticketId: number, status: number, comments = ''): Promise<ResolveTicketResult> => {
            const response = await http.post('api/manager/management-reports/resolve-ticket', {
                ticketId,
                status,
                comments,
            });
            return response.data;
        },

        /**
         * Submit a manager waiver on behalf of a subordinate team member
         */
        fileWaiver: async (payload: WaiverPayload = {}): Promise<WaiverResult> => {
            const response = await http.post('api/manager/management-reports/file-waiver', payload);
            return response.data;
        },

        /**
         * Fetch managed departments/units for the manager's team
         */
        getDepartments: async (): Promise<{ departments: Array<{ id: number; name: string }> }> => {
            const response = await http.get('api/manager/myteam/departments');
            return response.data;
        },

        /**
         * Fetch active subordinate employees in manager's unit
         */
        getTeamEmployees: async (): Promise<{ employees: Array<{ empid: string; fullname: string; position: string; unit: string; db_id: number }> }> => {
            const response = await http.get('api/manager/myteam/employees');
            return response.data;
        },

        /**
         * Fetch Year-To-Date attendance and tardiness analytics
         */
        getYTDData: async (params: Record<string, unknown> = {}): Promise<YTDData> => {
            const response = await http.get('api/manager/management-reports/ytd', { params });
            return response.data;
        },
    };
}
