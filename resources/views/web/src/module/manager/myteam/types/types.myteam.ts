/** Pure TypeScript interfaces for the manager myteam sub-module. */

export interface AttendanceStatistics {
    total: number;
    present: number;
    late: number;
    absent: number;
    leave: number;
}

export interface AttendanceRecord {
    id: number;
    emp_id?: string;
    empid?: string;
    name?: string;
    fullname?: string;
    initials?: string;
    avatar_bg?: string;
    level?: string;
    position?: string;
    unit?: string;
    shift?: string;
    time_in?: string | null;
    time_out?: string | null;
    status: string;
    resolution?: string;
    [key: string]: unknown;
}

export interface AttendanceResponse {
    data: AttendanceRecord[];
    total: number;
    statistics?: AttendanceStatistics;
}

export interface EmployeeListItem {
    id: number;
    empid: string;
    fullname: string;
    position: string;
    unit: string;
    employee_type: string;
    status: number;
}

export interface EmployeeListResponse {
    employees: EmployeeListItem[];
    count: number;
}

export interface TimesheetResponse {
    timesheets?: {
        employee: EmployeeListItem;
        [key: string]: unknown;
    };
    period?: {
        period_start: string;
        period_end: string;
    };
    [key: string]: unknown;
}

export interface FilingRecord {
    id: number;
    status: number;
    status_str: string;
    request_type: string;
    employee_name: string;
    empid: string;
    date: string;
    [key: string]: unknown;
}

export interface FilingResponse {
    data: FilingRecord[];
}

export interface GeneratedEvent {
    start?: string;
    title: string;
    [key: string]: unknown;
}

export interface GenerateScheduleParams {
    type: string;
    date?: {
        startDate: string | null;
        endDate: string | null;
    };
}

export interface GenerateScheduleResult {
    type: string;
    generated_events: GeneratedEvent | GeneratedEvent[];
    shifts?: { id: number; text: string }[];
}

export interface FilingPayload {
    emp_id: string;
    request_type: string;
    startDate: string | null;
    endDate: string | null;
    remarks: string;
    idleave?: number | null;
    idshift?: number | null;
    [key: string]: unknown;
}

export interface FilingSubmitResult {
    success: boolean;
    message?: string;
}

export interface LeavesCredit {
    [key: string]: unknown;
}

export interface PaginationData {
    from: number;
    to: number;
    total: number;
}

export interface DateRange {
    startDate: string | null;
    endDate: string | null;
}

export interface ShiftOption {
    id: number;
    text: string;
}

export interface FilingStats {
    total: number;
    pending: number;
    approved: number;
    declined: number;
}

export interface SubmitResult {
    success: boolean;
    validation?: boolean;
}
