export interface LogsheetRecord {
  id: number | string;
  docnumber: string;
  idacct: number;
  empid: string;
  fullname: string;
  department: string;
  position: string;
  avatar_url?: string;
  date: string;
  idshift: number;
  shift_name: string;
  original_stime: string;
  original_etime: string;
  stime: string; // Corrected Time In
  etime: string; // Corrected Time Out
  hrs: number;
  adjustment_type: 'Missed Punch (In/Out)' | 'Time In Correction' | 'Time Out Correction' | 'Biometric Failure';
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

export interface LogsheetEmployeeSummary {
  idacct: number;
  empid: string;
  fullname: string;
  department: string;
  position: string;
  total_adjustment_count: number;
  approved_count: number;
  pending_count: number;
  total_hrs_adjusted: number;
  latest_adjustment_date: string;
}

export interface LogsheetDepartmentStat {
  department: string;
  total_employees: number;
  total_requests: number;
  approved_requests: number;
  pending_requests: number;
}

export interface LogsheetReportStats {
  total_requests: number;
  total_approved: number;
  total_pending: number;
  total_disapproved: number;
  unique_employees_count: number;
  processed_payroll_count: number;
}

export interface LogsheetReportResponse {
  records: {
    data: LogsheetRecord[];
    current_page: number;
    last_page: number;
    from: number;
    to: number;
    total: number;
  };
  employee_summaries: {
    data: LogsheetEmployeeSummary[];
    current_page: number;
    last_page: number;
    from: number;
    to: number;
    total: number;
  };
  department_stats: LogsheetDepartmentStat[];
  stats: LogsheetReportStats;
  departments: string[];
  statuses: string[];
  pay_periods: { id: number; period_label: string }[];
}
