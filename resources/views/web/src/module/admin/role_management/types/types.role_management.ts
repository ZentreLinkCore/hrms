export interface AccessTypeItem {
  id: number;
  type: string;
  employees_portal_access: boolean | number;
  manager_portal_access: boolean | number;
  hr_portal_access: boolean | number;
  tk_portal_access: boolean | number;
  payroll_portal_access: boolean | number;
  adm_portal_access: boolean | number;
  accounts_count?: number;
  created_at?: string;
  updated_at?: string;
}

export interface ApiResponse<T> {
  success: boolean;
  message?: string;
  data: T;
}
