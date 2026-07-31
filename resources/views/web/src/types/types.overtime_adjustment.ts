export interface OvertimeAdjustmentRecord {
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
  stime: string; // OT Start Time (e.g. 05:00 PM)
  etime: string; // OT End Time (e.g. 09:00 PM)
  planhrs: number; // Requested/Planned OT Hours
  hrs: number; // Approved/Actual OT Hours
  eto_stat: number; // 0: Cash Overtime, 1: Earned Time Off / CTO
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

export interface OvertimeAdjustmentEmployeeSummary {
  idacct: number;
  empid: string;
  fullname: string;
  department: string;
  position: string;
  total_ot_requests: number;
  approved_ot_requests: number;
  pending_ot_requests: number;
  total_approved_ot_hrs: number;
  latest_ot_date: string;
}

export interface OvertimeAdjustmentDepartmentStat {
  department: string;
  total_employees: number;
  total_requests: number;
  approved_requests: number;
  pending_requests: number;
  total_approved_ot_hrs: number;
}

export interface OvertimeAdjustmentReportStats {
  total_requests: number;
  total_approved: number;
  total_pending: number;
  total_disapproved: number;
  total_approved_hrs: number;
  unique_employees_count: number;
  processed_payroll_count: number;
}

export interface OvertimeAdjustmentReportResponse {
  records: {
    data: OvertimeAdjustmentRecord[];
    current_page: number;
    last_page: number;
    from: number;
    to: number;
    total: number;
  };
  employee_summaries: {
    data: OvertimeAdjustmentEmployeeSummary[];
    current_page: number;
    last_page: number;
    from: number;
    to: number;
    total: number;
  };
  department_stats: OvertimeAdjustmentDepartmentStat[];
  stats: OvertimeAdjustmentReportStats;
  departments: string[];
  statuses: string[];
  pay_periods: { id: number; period_label: string }[];
}
