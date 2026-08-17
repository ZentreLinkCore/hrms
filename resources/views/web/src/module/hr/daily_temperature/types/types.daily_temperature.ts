export interface DailyTemperatureItem {
    id?: number;
    idacct?: number;
    empid: string;
    fullname: string;
    unit?: string;
    date: string;
    temp: string | number;
    profile?: string;
    position?: string;
}

export interface DailyTemperatureFilters {
    search: string;
    sort: string;
    entries: number | string;
    datefrom: string;
    dateto: string;
    page?: number;
    statusFilter?: "all" | "normal" | "fever";
}

export interface DailyTemperatureStats {
    totalScans: number;
    normalCount: number;
    feverCount: number;
    avgTemp: number | string;
}

export interface ApiResponse<T> {
    dailytemp: {
        data: T[];
        current_page: number;
        last_page: number;
        total: number;
        from: number;
        to: number;
        per_page: number;
    };
    filter?: {
        employees?: Array<{ id: number; fullname: string }>;
        joblvl?: Array<{ id: number; type: string }>;
        positions?: Array<{ id: number; name: string }>;
        units?: Array<{ id: number; name: string }>;
    };
}
