export interface LeaveTypeConfigItem {
  id: number | string;
  name: string;
  alias: string;
  isConvertible: boolean;
  isFinalPayConvertible: boolean;
  deductBalance: boolean;
  conversionRateMultiplier: number;
  status: 'Active' | 'Inactive';
}

export interface LeaveTypeAuditLog {
  id: number | string;
  idleave: number | string;
  leaveName: string;
  action: string;
  user: string;
  timestamp: string;
}

export interface ApiResponse<T> {
  success: boolean;
  message?: string;
  data: T;
}
