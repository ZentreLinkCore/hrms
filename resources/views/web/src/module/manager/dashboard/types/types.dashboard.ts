/** Pure TypeScript interfaces for the manager dashboard sub-module. */

export interface ApprovalStat {
    pending: number;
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

export interface DashboardSummary {
    teamSize: number;
    formattedPeriod: string;
    approvalStats: ApprovalStat;
    attendance: AttendanceStat;
}

export interface PendingApproval {
    id: number;
    type: string;
    str_type: string;
    employee_name: string;
    empid: string;
    date: string;
    sub_text: string;
    reason: string;
    status: number;
}

export interface Holiday {
    title: string;
    monthname: string;
    day: string;
    type: string;
}

export interface AnnouncementAuthor {
    name: string;
    role: string;
}

export interface Announcement {
    id: number;
    title: string;
    summary: string;
    content: string;
    category: string;
    importance: string;
    published_at: string;
    pinned: boolean;
    read: boolean;
    author: AnnouncementAuthor;
    attachments: unknown[];
}

export interface ApproveDeclineResult {
    success: boolean;
    message?: string;
}
