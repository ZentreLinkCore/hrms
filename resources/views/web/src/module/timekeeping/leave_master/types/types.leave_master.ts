export interface LeaveMasterItem {
  id?: number | string;
  [key: string]: any;
}

export interface LeaveMasterFilters {
  [key: string]: any;
}

export interface LeaveMasterStatistics {
  [key: string]: any;
}

export interface ApiResponse<T> {
  success: boolean;
  message?: string;
  data: T;
}
