export interface OvertimeRateItem {
    id: number;
    code: string;
    desc: string;
    rate: number | string;
    idclass?: number | string | null;
    tclass?: number | string | null;
    tclassdesc?: string | null;
    coaids?: number | string | null;
    coadesc?: string | null;
    status: number;
    statname?: string;
    created_at?: string;
    updated_at?: string;
}

export interface OvertimeRatesFilter {
    search?: string;
    otdesc?: string;
    status?: string | number | null;
    page?: number;
    per_page?: number;
}

export interface OvertimeRateFormData {
    id?: number | null;
    code: string;
    desc: string;
    rate: string | number;
    tclass?: string | number | null;
    coadesc?: string | number | null;
    status: number;
}

export interface OptionItem {
    id: number | string;
    text: string;
    name?: string;
}

export interface PaginationMeta {
    current_page: number;
    last_page: number;
    from: number;
    to: number;
    total: number;
}
