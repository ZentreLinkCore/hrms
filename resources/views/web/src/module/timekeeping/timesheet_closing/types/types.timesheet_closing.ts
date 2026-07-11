export interface TimesheetClosingItem {
  id?: number | string;
  [key: string]: any;
}

export interface TimesheetClosingFilters {
  [key: string]: any;
}

export interface TimesheetClosingStatistics {
  [key: string]: any;
}

export interface ApiResponse<T> {
  success: boolean;
  message?: string;
  data: T;
}
