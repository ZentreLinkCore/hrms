import http from '@/app/axios/axiosInstance';
import type {
    RosterFilterParams,
    RosterResponse,
    SchedulerMetrics,
    ShiftsResponse,
    LocationsResponse,
    DepartmentOption,
    DepartmentsResponse,
    PayPeriodOption,
    ShiftAssignment,
    SaveShiftResult,
    PublishResult,
    ParseRosterResult,
    BulkRosterPayload,
} from '../types/types.staff_scheduler';

// Re-export for backward compatibility
export type {
    ShiftOption, LocationOption, DepartmentOption, DepartmentsResponse, PayPeriodOption, ShiftAssignment,
    RosterEmployee, RosterData, Pagination, RosterResponse,
    SchedulerMetrics, ShiftsResponse, LocationsResponse,
    SaveShiftResult, PublishResult, ParseRosterResult,
    BulkRosterPayload, RosterFilterParams,
    EditForm, ToastNotification, DragPayload,
} from '../types/types.staff_scheduler';

// ─── API ──────────────────────────────────────────────────────────────────────

export function useStaffSchedulerApi() {
    return {
        getPayPeriods: async (year?: string): Promise<{
            periods: PayPeriodOption[];
            years?: string[];
            selected_year?: string;
            current_period?: PayPeriodOption;
            current_period_id?: number;
        }> => {
            const response = await http.get('api/timekeeping/timesheet-closing/periods', {
                params: year ? { year } : {}
            });
            return response.data;
        },

        getRosterData: async (params: RosterFilterParams = {}): Promise<RosterResponse> => {
            const response = await http.get('api/timekeeping/duty-roster', { params });
            return response.data;
        },

        getMetrics: async (params: Record<string, unknown> = {}): Promise<SchedulerMetrics> => {
            const response = await http.get('api/timekeeping/duty-roster/metrics', { params });
            return response.data;
        },

        getShifts: async (): Promise<ShiftsResponse> => {
            const response = await http.get('api/timekeeping/duty-roster/shifts');
            return response.data;
        },

        getLocations: async (): Promise<LocationsResponse> => {
            const response = await http.get('api/timekeeping/duty-roster/locations');
            return response.data;
        },

        getDepartments: async (): Promise<DepartmentsResponse> => {
            const response = await http.get('api/timekeeping/duty-roster/departments');
            return response.data;
        },

        saveShiftAssignment: async (
            employeeId: string | number, date: string,
            shiftData: Partial<ShiftAssignment>
        ): Promise<SaveShiftResult> => {
            const payload = { employeeId, date, ...shiftData };
            const response = await http.post('api/timekeeping/duty-roster/save', payload);
            return response.data;
        },

        deleteShiftAssignment: async (employeeId: string | number, date: string): Promise<SaveShiftResult> => {
            const response = await http.post('api/timekeeping/duty-roster/delete', { employeeId, date });
            return response.data;
        },

        swapShifts: async (
            empId1: string | number, date1: string,
            empId2: string | number, date2: string
        ): Promise<SaveShiftResult> => {
            const response = await http.post('api/timekeeping/duty-roster/swap', { empId1, date1, empId2, date2 });
            return response.data;
        },

        publishDraftSchedules: async (startDate: string, endDate: string): Promise<PublishResult> => {
            const response = await http.post('api/timekeeping/duty-roster/publish', { startDate, endDate });
            return response.data;
        },

        parseRosterFile: async (fileName: string, fileContent: File): Promise<ParseRosterResult> => {
            const formData = new FormData();
            formData.append('file', fileContent);
            formData.append('fileName', fileName);
            const response = await http.post('api/timekeeping/duty-roster/upload', formData, {
                headers: { 'Content-Type': 'multipart/form-data' },
            });
            return response.data;
        },

        saveBulkRoster: async (schedules: BulkRosterPayload[] = []): Promise<SaveShiftResult> => {
            const response = await http.post('api/timekeeping/duty-roster/save-bulk', { schedules });
            return response.data;
        },
    };
}
