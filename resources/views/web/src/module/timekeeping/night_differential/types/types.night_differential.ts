export interface NightDifferentialItem {
  id?: number | string;
  [key: string]: any;
}

export interface NightDifferentialFilters {
  [key: string]: any;
}

export interface NightDifferentialStatistics {
  [key: string]: any;
}

export interface ApiResponse<T> {
  success: boolean;
  message?: string;
  data: T;
}
