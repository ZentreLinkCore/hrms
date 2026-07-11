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
