export interface HolidaysItem {
  id?: number | string;
  [key: string]: any;
}

export interface HolidaysFilters {
  [key: string]: any;
}

export interface HolidaysStatistics {
  [key: string]: any;
}

export interface ApiResponse<T> {
  success: boolean;
  message?: string;
  data: T;
}
