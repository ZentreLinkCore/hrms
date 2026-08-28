/** Pure TypeScript interfaces for the manager staff_scheduler sub-module. */

export interface ShiftOption {
    id: number;
    name: string;    // shift type label (e.g. "Morning Shift", "Rest Day")
    time: string;    // formatted time range (e.g. "08:00 AM - 05:00 PM")
    reghrs: number;
}

export interface LocationOption {
    id: number;
    name: string;
}

export interface DepartmentOption {
    id: number;
    name: string;
}

export interface PayPeriodOption {
    id: number;
    period_start: string;
    period_end: string;
    tk_process_status?: number;
    [key: string]: unknown;
}

export interface ShiftAssignment {
    shiftName: string;
    location: string;
    notes: string;
    status: 'Draft' | 'Pending' | 'Approved' | 'Disapproved';
}

export interface RosterEmployee {
    id: string | number;
    name: string;
    empid?: string;
    position?: string;
    unit?: string;
    [key: string]: unknown;
}

export interface RosterData {
    [employeeId: string]: {
        [date: string]: ShiftAssignment | null;
    };
}

export interface Pagination {
    current_page: number;
    last_page: number;
    total: number;
    per_page: number;
}

export interface RosterResponse {
    employees: RosterEmployee[];
    roster: RosterData;
    pagination: Pagination;
}

export interface SchedulerMetrics {
    totalScheduled: number;
    workingToday: number;
    onLeave: number;
    restDay: number;
    missingSchedule: number;
    openShifts: number;
}

export interface ShiftsResponse {
    shifts: ShiftOption[];
}

export interface LocationsResponse {
    locations: LocationOption[];
}

export interface DepartmentsResponse {
    departments: DepartmentOption[];
}

export interface SaveShiftResult {
    success: boolean;
    message?: string;
}

export interface PublishResult {
    success: boolean;
    count?: number;
    message?: string;
}

export interface ParseRosterResult {
    success: boolean;
    schedules?: unknown[];
    message?: string;
}

export interface BulkRosterPayload {
    employeeId: string | number;
    date: string;
    shiftName?: string;
    location?: string;
    [key: string]: unknown;
}

export interface RosterFilterParams {
    search?: string;
    department?: string;
    startDate?: string;
    endDate?: string;
    page?: number;
    entries?: number;
    team_only?: number;
}

export interface EditForm {
    employeeId: string | number;
    date: string;
    shiftName: string;
    location: string;
    notes: string;
    status: 'Draft' | 'Pending' | 'Approved' | 'Disapproved';
}

export interface ToastNotification {
    id: string;
    message: string;
    type: string;
}

export interface DragPayload {
    employeeId: string | number;
    date: string;
    shift: ShiftAssignment | null;
}
