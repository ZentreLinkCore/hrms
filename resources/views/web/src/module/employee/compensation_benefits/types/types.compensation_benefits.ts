export interface ClaimRecord {
    id: string;
    claim_type: string;
    amount: number;
    date_filed: string;
    description: string;
    status: number;
    receipt?: string;
    [key: string]: any;
}

export interface CompensationProfile {
    salary: Record<string, number>;
    allowances: any[];
    contributions: any;
    benefits: any[];
    hmo: any;
    insurance: any;
}

export interface ClaimFormData {
    claim_type: string;
    amount: number | null;
    claim_date: string;
    description: string;
    documents: any[];
}