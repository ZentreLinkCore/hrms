export type EmployeeApplicationType = "cs" | "aa" | "ot" | "obt" | "leave";

export interface TimekeepingDateRange {
    startDate: string | null;
    endDate: string | null;
}

export interface ApplicationViewPage<T = any> {
    from: number;
    to: number;
    total: number;
    data: T[];
    current_page?: number;
    last_page?: number;
}

export interface CutoffPeriod {
    idpayperiod?: number;
    period_start: string;
    period_end: string;
    status: number;
    tk_process_status?: number;
}

export interface ApplicationStatusSummary {
    type: EmployeeApplicationType;
    text: string;
    total: number;
    pending: number;
    approved: number;
    declined: number;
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

export interface HolidayItem {
    idholiday?: number;
    title: string;
    date: string;
    day: string;
    monthname: string;
    dayname: string;
    type: string; // e.g. 'Regular Holiday', 'Special Non-Working'
}

export interface TimekeepingCalendarEvent {
    id: string | number;
    title: string;
    start: string;
    end?: string;
    backgroundColor?: string;
    borderColor?: string;
    textColor?: string;
    allDay?: boolean;
    extendedProps?: {
        isApplication?: boolean;
        type?: EmployeeApplicationType;
        status?: number;
        icon?: string;
        [key: string]: any;
    };
}

export interface ApplicationTypeOption {
    type: EmployeeApplicationType;
    label: string;
    description: string;
    icon: string;
    color: "yellow" | "blue" | "purple" | "pink" | "green";
}

export interface ApplicationDraft {
    date: string | null;
    type: EmployeeApplicationType | null;
    reason: string;
    attachment?: File | null;
}

export interface TimekeepingEventDetails {
    id?: string | number;
    docnumber?: string;
    date?: string | null;
    remarks?: string;
    status?: number;
    approver?: string;
    cancel_at?: string | null;
    date_approve?: string | null;
    // Change Shift fields
    current_shift?: string;
    new_shift?: string;
    // Attendance Adjustment fields
    time_in?: string;
    time_out?: string;
    adjustment_type?: string;
    // Overtime fields
    ot_hours?: number;
    ot_type?: string;
    // OBT fields
    destination?: string;
    purpose?: string;
    // Leave fields
    leave_type?: string;
    days?: number;
    [key: string]: any;
}