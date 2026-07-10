export interface PayslipLineItem {
    label: string;
    sub?: string;
    amount: number;
}

export interface PayslipPeriod {
    id: string;
    year: string;
    label: string;
    coverage: string;
    date_issued: string;
    gross: number;
    deductions: number;
    net: number;
    status: string;
    earnings: PayslipLineItem[];
    deduction_items: PayslipLineItem[];
}

export interface PayslipYearSummary {
    gross: number;
    deductions: number;
    net: number;
}