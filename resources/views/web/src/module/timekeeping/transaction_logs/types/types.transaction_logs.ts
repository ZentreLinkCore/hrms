export interface TransactionLogsItem {
  id?: number | string;
  [key: string]: any;
}

export interface TransactionLogsFilters {
  [key: string]: any;
}

export interface TransactionLogsStatistics {
  [key: string]: any;
}

export interface ApiResponse<T> {
  success: boolean;
  message?: string;
  data: T;
}
