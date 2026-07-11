export interface LeaveRecordsItem {
  id?: number | string;
  [key: string]: any;
}

export interface LeaveRecordsFilters {
  [key: string]: any;
}

export interface LeaveRecordsStatistics {
  [key: string]: any;
}

export interface ApiResponse<T> {
  success: boolean;
  message?: string;
  data: T;
}
