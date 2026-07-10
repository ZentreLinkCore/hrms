export interface YtdSummary {
    gross: number;
    deductions: number;
    net: number;
    taxes: number;
    sss: number;
    philhealth: number;
    pagibig: number;
    loans: number;
}

export interface YtdBreakdownItem {
    label?: string;
    name?: string;
    amount: number;
    [key: string]: string | number | undefined;
}

export interface YtdMonthlyRecord {
    month: string;
    status: string;
    gross: number;
    net: number;
    monthIndex: number;
    [key: string]: string | number | undefined;
}

export interface YtdData {
    summary: YtdSummary;
    monthly: YtdMonthlyRecord[];
    earningsBreakdown: YtdBreakdownItem[];
    deductionsBreakdown: YtdBreakdownItem[];
}

export type YtdSortField = keyof YtdMonthlyRecord | string;