export interface CompanyEventsItem {
  id?: number | string;
  [key: string]: any;
}

export interface CompanyEventsFilters {
  [key: string]: any;
}

export interface ApiResponse<T> {
  success: boolean;
  message?: string;
  data: T;
}
