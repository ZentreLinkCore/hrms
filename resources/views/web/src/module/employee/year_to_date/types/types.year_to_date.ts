export interface YtdSummary {
    gross: number;
    deductions: number;
    net: number;
    taxes: number;
    sss: number;
    philhealth: number;
    pagibig: number;
    loans: number;
    otherDeductions?: number;
    basicPay?: number;
    allowances?: number;
    bonuses?: number;
    nonTaxable?: number;
    thirteenthMonth?: number;
}

export interface YtdBreakdownItem {
    label: string;
    amount: number;
    percentage: number;
    category?: 'earning' | 'deduction' | 'statutory';
    icon?: string;
    color?: string;
}

export interface YtdMonthlyRecord {
    id?: number;
    month: string;
    monthIndex: number;
    periodLabel?: string;
    dateRange?: string;
    gross: number;
    basic: number;
    allowances: number;
    bonuses: number;
    otPay?: number;
    nightDiffPay?: number;
    holidayPay?: number;
    leavePay?: number;
    deductions: number;
    tax: number;
    sss: number;
    philhealth: number;
    pagibig: number;
    loans: number;
    otherDeductions?: number;
    net: number;
    status: 'Processed' | 'Pending' | 'Draft' | string;
    [key: string]: string | number | undefined;
}

export interface YtdData {
    year: string;
    summary: YtdSummary;
    monthly: YtdMonthlyRecord[];
    earningsBreakdown: YtdBreakdownItem[];
    deductionsBreakdown: YtdBreakdownItem[];
}

export type YtdSortField = 'monthIndex' | 'gross' | 'basic' | 'allowances' | 'bonuses' | 'tax' | 'net' | 'deductions' | 'status' | string;