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

export interface ReportStatistics {
    [key: string]: unknown;
}

export interface ReportResponse {
    data: ReportRecord[];
    total: number;
    statistics?: ReportStatistics;
}

export interface YTDData {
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
