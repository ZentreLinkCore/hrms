export interface AdjustmentRequest {
  id: number;
  empid: string;
  employee_name: string;
  date: string;
  adjustment_type: string;
  original_in: string;
  original_out: string;
  adjusted_in: string;
  adjusted_out: string;
  reason: string;
  status: string;
  approver_remarks?: string;
  created_at?: string;
  updated_at?: string;
}

export interface AdjustmentFilters {
  search: string;
  status: string;
  adjustment_type: string;
}

export interface AdjustmentStatistics {
  total: number;
  pending: number;
  approved: number;
  rejected: number;
}

export interface EmployeeBrief {
  empid: string;
  fullname: string;
  position: string;
  unit: string;
}

export interface SaveAdjustmentPayload {
  empid: string;
  date: string;
  adjustment_type: string;
  adjusted_in: string;
  adjusted_out: string;
  reason: string;
}

export interface ApiResponse<T> {
  success: boolean;
  message?: string;
  data: T;
}
