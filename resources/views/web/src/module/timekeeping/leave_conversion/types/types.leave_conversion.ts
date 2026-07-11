export interface LeaveConversionItem {
  id?: number | string;
  [key: string]: any;
}

export interface LeaveConversionFilters {
  [key: string]: any;
}

export interface LeaveConversionStatistics {
  [key: string]: any;
}

export interface ApiResponse<T> {
  success: boolean;
  message?: string;
  data: T;
}
