/** Pure TypeScript interfaces for the manager staff_scheduler sub-module. */

export interface ShiftOption {
    id: number;
    text: string;
}

export interface LocationOption {
    id: number;
    name: string;
}

export interface ShiftAssignment {
    shiftName: string;
    location: string;
    notes: string;
    status: string;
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
    status: string;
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
