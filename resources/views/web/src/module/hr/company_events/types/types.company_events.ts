export interface CompanyEventItem {
    id: number | string;
    title: string;
    description?: string | null;
    start_date: string;
    end_date?: string | null;
    file?: string | null;
    created_by?: number | null;
    seened_by?: string | null;
    prepared_by?: string | null;
    location?: string | null;
    organizer?: string | null;
    time_start?: string | null;
    formatted_time_start?: string | null;
    created_at?: string;
    updated_at?: string;
}

// Backward-compatible alias for existing imports
export type CompanyEventsItem = CompanyEventItem;

export interface CompanyEventForm {
    title: string;
    description: string;
    start_date: string;
    end_date: string;
    time_start: string;
    organizer: string;
    location: string;
    file: File | null;
}

export interface CompanyEventEditForm {
    id?: number | string;
    title: string;
    description: string;
    start_date: string;
    end_date: string;
    time_start: string;
    organizer: string;
    location: string;
    file?: File | string | null;
    prepared_by?: string | null;
    formatted_time_start?: string | null;
}

export interface CompanyEventFilters {
    search: string;
    start_date: string;
    end_date: string;
    organizer?: string;
    has_file?: boolean | string;
    preset?: string;
}

// Backward-compatible alias
export type CompanyEventsFilters = CompanyEventFilters;

export interface CompanyEventsStats {
    total: number;
    upcoming: number;
    thisMonth: number;
}

export interface Paginator<T> {
    data: T[];
    current_page: number;
    last_page: number;
    per_page: number;
    total: number;
    from: number;
    to: number;
}

export interface ApiResponse<T = any> {
    success?: boolean;
    message?: string;
    data?: T;
    activities_events?: Paginator<CompanyEventItem>;
    activity_event?: CompanyEventItem;
    stats?: CompanyEventsStats;
}
