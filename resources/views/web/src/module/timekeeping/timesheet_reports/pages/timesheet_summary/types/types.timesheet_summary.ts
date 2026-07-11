export interface TimesheetSummaryItem {
  id?: number | string;
  [key: string]: any;
}

export interface TimesheetSummaryFilters {
  [key: string]: any;
}

export interface TimesheetSummaryStatistics {
  [key: string]: any;
}

export interface ApiResponse<T> {
  success: boolean;
  message?: string;
  data: T;
}
