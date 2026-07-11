export interface FinalpayProcessingItem {
  id?: number | string;
  empid: string;
  fullname: string;
  status: string;
  [key: string]: any;
}

export interface FinalpayProcessingFilters {
  [key: string]: any;
}

export interface FinalpayProcessingStatistics {
  [key: string]: any;
}

export interface ApiResponse<T> {
  success: boolean;
  message?: string;
  data: T;
}
