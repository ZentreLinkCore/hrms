export interface UndertimeItem {
  id?: number | string;
  [key: string]: any;
}

export interface UndertimeFilters {
  [key: string]: any;
}

export interface UndertimeStatistics {
  [key: string]: any;
}

export interface ApiResponse<T> {
  success: boolean;
  message?: string;
  data: T;
}
