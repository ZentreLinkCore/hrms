export interface AbsencesItem {
  id?: number | string;
  [key: string]: any;
}

export interface AbsencesFilters {
  [key: string]: any;
}

export interface AbsencesStatistics {
  [key: string]: any;
}

export interface ApiResponse<T> {
  success: boolean;
  message?: string;
  data: T;
}
