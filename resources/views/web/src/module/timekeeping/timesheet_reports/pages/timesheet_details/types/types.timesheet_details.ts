export interface TimesheetDetailsItem {
  id?: number | string;
  [key: string]: any;
}

export interface TimesheetDetailsFilters {
  [key: string]: any;
}

export interface TimesheetDetailsStatistics {
  [key: string]: any;
}

export interface ApiResponse<T> {
  success: boolean;
  message?: string;
  data: T;
}
