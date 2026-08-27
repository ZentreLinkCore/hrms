/** Pure TypeScript interfaces for the manager dashboard sub-module. */

export type ApprovalAlias = 'leave' | 'ot' | 'cs' | 'obt' | 'aa';

export interface DashboardPeriod {
    id: number;
    period_start: string;
    period_end: string;
    formatted: string; // e.g. "Jun 16 – Jun 30, 2026"
}

export interface ApprovalStat {
    pending: number; // actionable by ME now (pending === 1 only)
    approved: number;
    declined: number;
}

export interface AttendanceStat {
    total: number;
    present: number;
    late: number;
    absent: number;
    leave: number;
}

/** Mirrors the shared approver-inbox row emitted by every Handle*Query::pendingApproval(). */
export interface PendingApproval {
    id: number;
    alias: ApprovalAlias;
    type: string; // 'Leave' | 'Overtime' | 'Change Shift' | 'OBT' | 'Attendance Adjustment'
    name: string; // "EMP-2018 Maria Santos" — as built by the query
    empid: string | null;
    pic: string | null;
    date: string;
    docnumber: string | null;
    content: string; // pre-rendered HTML summary line from the query
    remarks: string | null;
    pending: 0 | 1; // 1 = my turn → buttons enabled (AC-5)
    count: number; // approvers still pending
    message: string | null; // "Pending Approver 1" when not my turn
    status: number;
}

export interface Holiday {
    id: number;
    name: string;
    date: string;
    formatted_date: string;
    type: string; // 'Regular' | 'Special Non-Working'
    days_away: number;
}

export interface Department {
    id: number;
    name: string;
}

export interface AnnouncementAuthor {
    name: string;
    role: string;
    avatar?: string;
}

export interface Announcement {
    id: number;
    title: string;
    summary: string;
    content: string;
    category: string;
    importance: string;
    pinned: boolean;
    read: boolean;
    published_at: string | null;
    author: AnnouncementAuthor;
    attachments: unknown[];
}

export interface DashboardSummaryResponse {
    period: DashboardPeriod | null;
    period_notice: string | null;
    metrics: {
        teamSize: number;
        approvalStats: ApprovalStat;
    };
    attendance: AttendanceStat;
    pendingApprovals: PendingApproval[];
    departments: Department[];
    holidays: Holiday[];
    announcements: Announcement[];
    lastUpdated: string;
}

export interface ViolatorItem {
    name: string;
    emp_id: string;
    avatar_bg?: string;
    profile: string | null;
    lates: number;
    mins: number;
    rank: string;
}

export interface DashboardAlertItem {
    type: 'danger' | 'warning' | 'info';
    icon: string;
    title: string;
    message: string;
}

/** Deferred — shape is getYTD()'s return, consumed as-is. */
export interface DashboardAnalyticsResponse {
    attendance_rate: number;
    total_late_instances: number;
    avg_late_minutes: number;
    total_undertime_hours: number;
    total_absences: number;
    resolution_rate: number;
    department_stats: Array<Record<string, unknown>>;
    monthly_trends: Array<Record<string, unknown>>;
    top_violators: ViolatorItem[];
    alerts: DashboardAlertItem[];
}

export interface ApprovalActionResult {
    success?: boolean;
    message?: string;
}
