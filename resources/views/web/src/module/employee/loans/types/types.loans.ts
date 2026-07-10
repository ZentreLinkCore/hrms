export interface LoanRecord {
    id: string;
    loan_type: string;
    amount_requested: number;
    tenure: number;
    interest_rate: number;
    monthly_deduction: number;
    start_date: string;
    reason: string;
    status: number;
    created_at: string;
    documents?: string[];
    paid_amount?: number;
    [key: string]: any;
}

export interface LoanFormDocument {
    name: string;
    size: string;
    type: string;
    progress: number;
    status: string;
    file: File;
}

export interface LoanFormData {
    loan_type: string;
    amount_requested: number | null;
    reason: string;
    tenure: number | null;
    start_date: string;
    agree_to_terms: boolean;
    documents: LoanFormDocument[];
}

export interface LoanMetrics {
    activeBalance: number;
    totalApprovedCount: number;
    totalPendingCount: number;
    nextDeductionAmount: number;
}