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

export interface TimesheetGrandtotal {
    reghrs?: number | string;
    acthrs?: number | string;
    ot?: number | string;
    late?: number | string;
    ut?: number | string;
    np?: number | string;
    npot?: number | string;
    absent?: number | string;
    excess?: number | string;
}

export interface TimesheetApplication {
    leave?: {
        status?: number;
        statusStr?: string;
        type?: string;
        hrs?: string;
        [key: string]: unknown;
    };
    cs?: {
        status?: number;
        statusStr?: string;
        newshift_str?: string;
        [key: string]: unknown;
    };
    aa?: {
        status?: number;
        statusStr?: string;
        stime?: string;
        etime?: string;
        [key: string]: unknown;
    };
    ot?: {
        status?: number;
        statusStr?: string;
        planhrs?: string | number;
        [key: string]: unknown;
    };
    obt?: {
        status?: number;
        statusStr?: string;
        obt_type?: string;
        [key: string]: unknown;
    };
}

export interface TimesheetRecord {
    monthstr: string;
    daynum: string | number;
    status: string;
    shift: string;
    timein?: string | null;
    timeout?: string | null;
    whrs?: { hrs?: string | number };
    acthrs?: { hrs?: string | number };
    excess?: { hrs?: string | number };
    late?: { hrs?: string | number };
    ut?: { hrs?: string | number };
    np?: { hrs?: string | number };
    npot?: { hrs?: string | number };
    ot?: { hrs?: string | number };
    absent?: string | number;
    application: TimesheetApplication;
    [key: string]: unknown;
}

export interface TimesheetData {
    employee?: EmployeeListItem;
    grandtotal?: TimesheetGrandtotal;
    timesheet_records?: TimesheetRecord[];
    [key: string]: unknown;
}

export interface TimesheetPeriod {
    id?: number;
    period_start: string;
    period_end: string;
    check_period_flag?: boolean;
    [key: string]: unknown;
}

export interface TimesheetResponse {
    timesheets?: TimesheetData;
    period?: TimesheetPeriod;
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
    idacct?: number;
    empid?: string;
}

export interface GenerateScheduleResult {
    type: string;
    generated_events: GeneratedEvent | GeneratedEvent[];
    shifts?: { id: number; text: string }[];
}

export interface FilingPayload {
    emp_id: string;
    request_type?: string;
    startDate?: string | null;
    endDate?: string | null;
    remarks?: string;
    data?: any;
    additional?: any;
    items?: any;
    file?: File | null;
    [key: string]: unknown;
}

export interface FilingSubmitResult {
    success: boolean;
    message?: string;
    details?: any;
}

export interface LeaveCreditItem {
    idleave: number;
    leavetype: string;
    entitle: number;
    used: number;
    pending: number;
    balance: number;
    color?: string;
}

export interface LeavesCreditResponse {
    data: LeaveCreditItem[];
}

export interface LeavesCredit {
    data: LeaveCreditItem[];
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
    message?: string;
}
