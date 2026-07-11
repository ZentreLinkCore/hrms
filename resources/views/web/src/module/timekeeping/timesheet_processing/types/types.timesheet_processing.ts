export interface TimesheetProcessingItem {
  id?: number | string;
  [key: string]: any;
}

export interface TimesheetProcessingFilters {
  [key: string]: any;
}

export interface TimesheetProcessingStatistics {
  [key: string]: any;
}

export interface ApiResponse<T> {
  success: boolean;
  message?: string;
  data: T;
}

export interface TimesheetPeriod {
  id?: number | string;
  period_start: string;
  period_end: string;
  check_period_flag?: boolean;
  [key: string]: any;
}

