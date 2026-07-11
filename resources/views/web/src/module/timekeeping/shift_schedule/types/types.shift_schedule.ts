export interface ShiftScheduleItem {
  id?: number | string;
  [key: string]: any;
}

export interface ShiftScheduleFilters {
  [key: string]: any;
}

export interface ShiftScheduleStatistics {
  [key: string]: any;
}

export interface ApiResponse<T> {
  success: boolean;
  message?: string;
  data: T;
}
