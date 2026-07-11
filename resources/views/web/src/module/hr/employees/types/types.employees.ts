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

export interface GetEmployeesParams {
  page?: string | number;
  empid?: string | null;
  position?: string | null;
  unit?: string | null;
  search?: string | null;
}

export interface EmployeesResponse {
    employees: {
        data: any[];
        current_page: number;
        last_page: number;
        total: number;
        [key: string]: any;
    };
    filter: {
        units: any[];
        positions: any[];
    };
    list: number;
}
