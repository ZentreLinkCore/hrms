import http from '@/app/axios/axiosInstance';
import { prepareRequestData } from '@/src/utils/useFileUpload';
import type {
    AttendanceResponse,
    EmployeeListResponse,
    TimesheetResponse,
    FilingResponse,
    GenerateScheduleParams,
    GenerateScheduleResult,
    FilingPayload,
    FilingSubmitResult,
    LeavesCredit,
} from '../types/types.myteam';

// Re-export for backward compatibility
export type {
    AttendanceStatistics, AttendanceRecord, AttendanceResponse,
    EmployeeListItem, EmployeeListResponse,
    TimesheetResponse, FilingRecord, FilingResponse,
    GeneratedEvent, GenerateScheduleParams, GenerateScheduleResult,
    FilingPayload, FilingSubmitResult, LeavesCredit,
} from '../types/types.myteam';

// ─── API ──────────────────────────────────────────────────────────────────────

export function useMyTeamApi() {
    return {
        getDepartments: async (): Promise<{ departments: { id: number; name: string }[] }> => {
            const response = await http.get('api/manager/myteam/departments');
            return response.data;
        },

        getAttendanceToday: async (params: Record<string, unknown> = {}): Promise<AttendanceResponse> => {
            const response = await http.get('api/manager/myteam/attendance', { params });
            return response.data;
        },

        getEmployeesList: async (): Promise<EmployeeListResponse> => {
            const response = await http.get('api/manager/myteam/employees');
            return response.data;
        },

        getTimesheetDetails: async (params: Record<string, unknown> = {}): Promise<TimesheetResponse> => {
            const response = await http.get('api/manager/myteam/timesheet', { params });
            return response.data;
        },

        getRecentFilings: async (params: Record<string, unknown> = {}): Promise<FilingResponse> => {
            const response = await http.get('api/manager/myteam/recent-filings', { params });
            return response.data;
        },

        getLeavesCredit: async (params: Record<string, unknown> = {}): Promise<LeavesCredit> => {
            const response = await http.get('api/manager/myteam/leaves-credit', { params });
            return response.data;
        },

        generateSchedule: async (params: GenerateScheduleParams): Promise<GenerateScheduleResult> => {
            const response = await http.post('api/manager/myteam/generate-schedule', params);
            return response.data;
        },

        submitFilingOnBehalf: async (payload: FilingPayload): Promise<FilingSubmitResult> => {
            const requestData = payload.file ? prepareRequestData(payload) : payload;
            const response = await http.post('api/manager/myteam/file-behalf', requestData);
            return response.data;
        },

        cancelFiling: async (params: { id: number; type: string }): Promise<FilingSubmitResult> => {
            const response = await http.post('api/manager/myteam/cancel-filing', params);
            return response.data;
        },
    };
}
