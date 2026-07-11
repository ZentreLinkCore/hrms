export interface CalendarScheduleItem {
  id?: number | string;
  [key: string]: any;
}

export interface CalendarScheduleFilters {
  [key: string]: any;
}

export interface CalendarScheduleStatistics {
  [key: string]: any;
}

export interface ApiResponse<T> {
  success: boolean;
  message?: string;
  data: T;
}
