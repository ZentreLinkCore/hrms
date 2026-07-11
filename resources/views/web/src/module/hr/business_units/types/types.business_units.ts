export interface BusinessUnitsItem {
  id?: number | string;
  [key: string]: any;
}

export interface BusinessUnitsFilters {
  [key: string]: any;
}

export interface ApiResponse<T> {
  success: boolean;
  message?: string;
  data: T;
}
