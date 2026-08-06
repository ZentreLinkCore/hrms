export interface UserAccountItem {
  id: number;
  empid: string;
  fullname: string;
  email: string;
  position?: string;
  unit?: string;
  access_type?: string;
  access_type_id?: number;
  status: number;
  contact_number?: string;
  gender?: string;
  [key: string]: any;
}

export interface FilterOption {
  id: number | string;
  text: string;
}

export interface UserManagementFilters {
  access_types: FilterOption[];
  units: FilterOption[];
}

export interface ApiResponse<T> {
  success: boolean;
  message?: string;
  data: T;
}
