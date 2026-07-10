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

export interface TimekeepingEventDetails {
    id?: string | number;
    docnumber?: string;
    date?: string | null;
    remarks?: string;
    status?: string | number;
    approver?: string;
    cancel_at?: string | null;
    date_approve?: string | null;
    [key: string]: any;
}

export type EmployeeApplicationType = "cs" | "aa" | "ot" | "obt" | "leave";