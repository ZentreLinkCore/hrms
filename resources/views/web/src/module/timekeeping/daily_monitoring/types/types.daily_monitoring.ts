export interface DailyMonitoringItem {
  id?: number | string;
  [key: string]: any;
}

export interface DailyMonitoringFilters {
  [key: string]: any;
}

export interface DailyMonitoringStatistics {
  [key: string]: any;
}

export interface ApiResponse<T> {
  success: boolean;
  message?: string;
  data: T;
}
