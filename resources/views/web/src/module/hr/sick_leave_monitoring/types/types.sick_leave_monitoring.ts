export interface SickLeaveApprover {
    order: number;
    approver_name: string;
    role?: string;
    status: 'Pending' | 'Approved' | 'Disapproved' | 'Canceled';
    date_approve?: string | null;
    remarks?: string | null;
}

export interface SickLeaveItem {
    id: number | string;
    docnumber: string;
    empid: string;
    leavetype: string;
    date: string;
    date_formatted: string;
    days: number;
    dy_type: string;
    remarks: string;
    status: number; // 0: Pending, 1: Approved, 2: Disapproved, 3: Canceled
    status_name: 'Pending' | 'Approved' | 'Disapproved' | 'Canceled';
    file?: string | null;
    lvstart?: string | null;
    lvend?: string | null;
    date_approve_formatted?: string | null;
    created_at?: string;
    approvers?: SickLeaveApprover[];
}

export interface SickLeaveEmployee {
    id: number | string;
    empid: string;
    fullname: string;
    profile?: string | null;
    department?: string;
    designation?: string;
    status: number; // 1: Active, 0: Inactive
    sickleaves: SickLeaveItem[];
}

export interface SickLeaveStats {
    total_pending: number;
    total_approved_this_month: number;
    total_today: number;
    total_records?: number;
}

export interface SickLeaveMonitoringFilters {
    page?: number;
    entries?: string | number;
    status?: string | number;
    sort?: 'asc' | 'desc';
    search?: string;
    pay_period_id?: string | number;
}

export interface SickLeaveMonitoringResponse {
    employees: {
        data: SickLeaveEmployee[];
        current_page: number;
        last_page: number;
        from: number;
        to: number;
        total: number;
    };
    stats: SickLeaveStats;
}

export interface ApiResponse<T> {
    success: boolean;
    message?: string;
    data: T;
}

export type SickLeaveMonitoringItem = SickLeaveItem;
