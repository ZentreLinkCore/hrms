export type DeviceStatus = 'online' | 'offline';

export interface DeviceItem {
    id: number;
    location: string;
    serial_no: string;
    serialNo?: string;
    status: DeviceStatus;
    last_update?: string | null;
    lastUpdate?: string | null;
    created_at?: string;
    updated_at?: string;
}

export interface DeviceStats {
    total: number;
    online: number;
    offline: number;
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

export interface DeviceForm {
    location: string;
    serial_no: string;
    status: DeviceStatus;
}

export interface DeviceManagementFilters {
    search?: string;
    status?: string;
    entries?: string | number;
    page?: number;
}

export interface DeviceApiResponse<T = any> {
    message?: string;
    devices?: Paginator<DeviceItem> | DeviceItem[];
    stats?: DeviceStats;
    errors?: Record<string, string[]>;
    data?: T;
}
