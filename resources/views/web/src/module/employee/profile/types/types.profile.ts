export interface ProfileDataShape {
    employee: Record<string, any>;
    leaves: { data: any[] };
    applications: { data: any[] };
    documents: { data: any[] };
    background: Record<string, any>;
    allowance: any[];
    dependents: any[];
}

export interface ProfileQuickStat {
    label: string;
    value: string;
    suffix: string;
    color: string;
    bgClass: string;
}