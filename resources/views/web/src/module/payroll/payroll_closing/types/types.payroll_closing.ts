export interface PayrollClosingItem {
  id?: number | string;
  [key: string]: any;
}

export interface PayrollClosingFilters {
  [key: string]: any;
}

export interface PayrollClosingStatus {
  status: 'Open' | 'Closed';
  tk_status: 'Open' | 'Closed';
  totalEmployees: number;
  processedCount: number;
  pendingCount: number;
  pendingRetroCount: number;
  exceptionsCount: number;
  totalGross: number;
  totalNet: number;
  period?: {
    id: number | null;
    period_start: string;
    period_end: string;
    tk_process_status: number;
    pay_process_status: number;
  };
}

export interface PayrollException {
  empid?: string;
  fullname?: string;
  position?: string;
  unit?: string;
  issue_type: 'Timekeeping' | 'Unprocessed' | 'No Rate' | 'Negative Net';
  description: string;
  resolve_link: string;
}

export interface ApiResponse<T> {
  success: boolean;
  message?: string;
  data: T;
}
