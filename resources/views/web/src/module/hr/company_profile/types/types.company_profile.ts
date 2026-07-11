export interface CompanyProfileItem {
  id?: number | string;
  [key: string]: any;
}

export interface CompanyProfileFilters {
  [key: string]: any;
}

export interface ApiResponse<T> {
  success: boolean;
  message?: string;
  data: T;
}
