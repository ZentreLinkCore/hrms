export interface LeaveAdjustmentRecord {
  id: number | string;
  docnumber: string;
  idacct: number;
  empid: string;
  fullname: string;
  department: string;
  position: string;
  avatar_url?: string;
  date: string;
  idleave: number;
  leave_name: string; // Vacation Leave, Sick Leave, Emergency Leave, etc.
  idtimeleavetype: number; // 1: Whole Day, 2: Half Day AM, 3: Half Day PM, 4: Undertime Leave
  duration_label: string; // e.g. "Whole Day (8.0 hrs)", "Half Day AM (4.0 hrs)"
  hrs: number;
  days: number;
  with_pay: boolean;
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

export interface LeaveAdjustmentEmployeeSummary {
  idacct: number;
  empid: string;
  fullname: string;
  department: string;
  position: string;
  total_leave_requests: number;
  approved_leave_requests: number;
  pending_leave_requests: number;
  total_leave_days: number;
  latest_leave_date: string;
}

export interface LeaveAdjustmentDepartmentStat {
  department: string;
  total_employees: number;
  total_requests: number;
  approved_requests: number;
  pending_requests: number;
  total_leave_days: number;
}

export interface LeaveAdjustmentReportStats {
  total_requests: number;
  total_approved: number;
  total_pending: number;
  total_disapproved: number;
  total_approved_days: number;
  unique_employees_count: number;
  processed_payroll_count: number;
}

export interface LeaveAdjustmentReportResponse {
  records: {
    data: LeaveAdjustmentRecord[];
    current_page: number;
    last_page: number;
    from: number;
    to: number;
    total: number;
  };
  employee_summaries: {
    data: LeaveAdjustmentEmployeeSummary[];
    current_page: number;
    last_page: number;
    from: number;
    to: number;
    total: number;
  };
  department_stats: LeaveAdjustmentDepartmentStat[];
  stats: LeaveAdjustmentReportStats;
  departments: string[];
  leave_types: string[];
  statuses: string[];
  pay_periods: { id: number; period_label: string }[];
}
