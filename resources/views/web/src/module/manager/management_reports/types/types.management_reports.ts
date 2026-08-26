/** Pure TypeScript interfaces for the manager management_reports sub-module. */

export interface PayPeriod {
    id: number;
    label: string;
    start: string;
    end: string;
    status: number;
}

export interface ReportRecord {
    id: number;
    [key: string]: unknown;
}

export interface TardinessRecord extends ReportRecord {
    id: number;
    emp_id: string;
    name: string;
    initials: string;
    avatar_bg: string;
    position: string;
    department: string;
    date: string;
    shift: string;
    actual_in: string;
    late_minutes: number;
    status: 'pending' | 'resolved' | 'excused' | 'deduction' | string;
    reason?: string;
    approver_remarks?: string;
    [key: string]: unknown;
}


export interface UndertimeRecord extends ReportRecord {
    id: number;
    emp_id: string;
    name: string;
    initials: string;
    avatar_bg: string;
    profile?: string | null;
    position: string;
    department: string;
    date: string;
    shift: string;
    actual_out: string;
    ut_minutes: number;
    status: 'pending' | 'resolved' | 'excused' | 'deduction' | string;
    reason?: string;
    [key: string]: unknown;
}

export interface TardinessStatistics {
    total_late?: number;
    avg_minutes?: number;
    pending_count?: number;
    excused_count?: number;
}

export interface UndertimeStatistics {
    total_undertime?: number;
    total_hours?: number | string;
    pending_count?: number;
    excused_count?: number;
}

export interface AbsenceRecord extends ReportRecord {
    id: number;
    emp_id: string;
    name: string;
    initials: string;
    avatar_bg: string;
    profile?: string | null;
    position: string;
    department: string;
    date: string;
    type: 'Excused' | 'Unexcused' | 'AWOL' | string;
    leave_applied?: string;
    status?: string;
    reason?: string;
    [key: string]: unknown;
}

export interface AbsenceStatistics {
    total_absences?: number;
    unexcused_count?: number;
    excused_count?: number;
    awol_count?: number;
}

export interface ResolutionRecord extends ReportRecord {
    id: number;
    emp_id: string;
    name: string;
    initials: string;
    avatar_bg: string;
    profile?: string | null;
    position: string;
    department: string;
    date: string;
    discrepancy_type: string;
    details?: string;
    attached_file?: string | null;
    status: 'pending' | 'approved' | 'rejected' | string;
    submitted_at: string;
    [key: string]: unknown;
}

export interface ResolutionStatistics {
    total_tickets?: number;
    pending_count?: number;
    approved_count?: number;
    rejected_count?: number;
}

export interface ReportStatistics {
    total_late?: number;
    avg_minutes?: number;
    total_undertime?: number;
    total_hours?: number | string;
    pending_count?: number;
    excused_count?: number;
    [key: string]: unknown;
}

export interface ReportResponse {
    data: ReportRecord[];
    total: number;
    statistics?: ReportStatistics;
}

export interface YTDMonthlyTrend {
    month: string;
    rate: number;
    lates: number;
    undertimes: number;
    absences: number;
}

export interface YTDDepartmentStat {
    name: string;
    members: number;
    rate: number;
    lates: number;
    undertime: number;
    absences: number;
}

export interface YTDTopViolator {
    name: string;
    lates: number;
    mins: number;
    rank: string;
    emp_id?: string;
    avatar_bg?: string;
}

export interface YTDAlert {
    type: 'danger' | 'warning' | 'info' | string;
    icon?: string;
    title: string;
    message: string;
}

export interface YTDData {
    attendance_rate: number;
    total_late_instances: number;
    avg_late_minutes: number;
    total_undertime_hours: number;
    total_absences: number;
    resolution_rate: number;
    department_stats: YTDDepartmentStat[];
    monthly_trends: YTDMonthlyTrend[];
    top_violators: YTDTopViolator[];
    alerts: YTDAlert[];
    [key: string]: unknown;
}

export interface ReportFilterParams {
    search?: string;
    department?: string;
    status?: string;
    type?: string;
    page?: number;
    limit?: number | string;
    idperiod?: number | string;
}

export interface ResolveTicketResult {
    success: boolean;
    message?: string;
}

export interface WaiverPayload {
    emp_id?: string | number;
    date?: string;
    reason?: string;
    [key: string]: unknown;
}

export interface WaiverResult {
    success: boolean;
    message?: string;
}

export interface PaginationData {
    from: number;
    to: number;
    total: number;
}

