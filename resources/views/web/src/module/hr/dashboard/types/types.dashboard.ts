export interface DashboardItem {
  id?: number | string;
  [key: string]: any;
}

export interface DashboardFilters {
  [key: string]: any;
}

export interface ApiResponse<T> {
  success: boolean;
  message?: string;
  data: T;
}
