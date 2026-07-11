export interface OvertimeItem {
  id?: number | string;
  [key: string]: any;
}

export interface OvertimeFilters {
  [key: string]: any;
}

export interface OvertimeStatistics {
  [key: string]: any;
}

export interface ApiResponse<T> {
  success: boolean;
  message?: string;
  data: T;
}
