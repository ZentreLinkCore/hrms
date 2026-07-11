export interface EmployeesItem {
  id?: number | string;
  [key: string]: any;
}

export interface EmployeesFilters {
  [key: string]: any;
}

export interface ApiResponse<T> {
  success: boolean;
  message?: string;
  data: T;
}
