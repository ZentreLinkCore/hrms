export interface SickLeaveMonitoringItem {
  id?: number | string;
  [key: string]: any;
}

export interface SickLeaveMonitoringFilters {
  [key: string]: any;
}

export interface ApiResponse<T> {
  success: boolean;
  message?: string;
  data: T;
}
