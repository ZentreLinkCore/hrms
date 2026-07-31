export interface ChangeShiftRecord {
  id: number | string;
  docnumber: string;
  idacct: number;
  empid: string;
  fullname: string;
  department: string;
  position: string;
  avatar_url?: string;
  date: string;
  oldshiftid: number;
  old_shift_code: string;
  old_shift_name: string;
  old_shift_time: string;
  newshiftid: number;
  new_shift_code: string;
  new_shift_name: string;
  new_shift_time: string;
  remarks: string;
  status: number; // 0: Pending, 1: Approved, 2: Disapproved
  status_label: 'Approved' | 'Pending' | 'Disapproved';
  payroll_status: 'Processed' | 'Pending';
  idpayperiod: number;
  pay_period: string;
  approved_by?: string;
  date_approve?: string;
  created_at: string;
}

export interface ChangeShiftEmployeeSummary {
  idacct: number;
  empid: string;
  fullname: string;
  department: string;
  position: string;
  total_change_shift_count: number;
  approved_count: number;
  pending_count: number;
  latest_change_date: string;
}

export interface ChangeShiftDepartmentStat {
  department: string;
  total_employees: number;
  total_requests: number;
  approved_requests: number;
  pending_requests: number;
}

export interface ChangeShiftReportStats {
  total_requests: number;
  total_approved: number;
  total_pending: number;
  total_disapproved: number;
  unique_employees_count: number;
  processed_payroll_count: number;
}

export interface ChangeShiftReportResponse {
  records: {
    data: ChangeShiftRecord[];
    current_page: number;
    last_page: number;
    from: number;
    to: number;
    total: number;
  };
  employee_summaries: {
    data: ChangeShiftEmployeeSummary[];
    current_page: number;
    last_page: number;
    from: number;
    to: number;
    total: number;
  };
  department_stats: ChangeShiftDepartmentStat[];
  stats: ChangeShiftReportStats;
  departments: string[];
  statuses: string[];
  pay_periods: { id: number; period_label: string }[];
}
