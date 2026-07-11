export interface TimeRecorderItem {
  id?: number | string;
  [key: string]: any;
}

export interface TimeRecorderFilters {
  [key: string]: any;
}

export interface TimeRecorderStatistics {
  [key: string]: any;
}

export interface ApiResponse<T> {
  success: boolean;
  message?: string;
  data: T;
}
