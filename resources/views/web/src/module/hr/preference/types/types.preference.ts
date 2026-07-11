export interface PreferenceItem {
  id?: number | string;
  [key: string]: any;
}

export interface PreferenceFilters {
  [key: string]: any;
}

export interface ApiResponse<T> {
  success: boolean;
  message?: string;
  data: T;
}
