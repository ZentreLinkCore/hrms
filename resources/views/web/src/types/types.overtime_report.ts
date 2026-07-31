export interface OvertimeRecord {
  id: string;
  idacct: number;
  empid: string;
  fullname: string;
  department: string;
  position: string;
  avatar_url?: string;
  date: string;
  time_range: string;
  ot_hours: number;
  shift: string;
  payroll_status: 'Processed' | 'Pending';
  idpayperiod: number;
  pay_period: string;
  remarks: string;
  created_at: string;
}

export interface OvertimeEmployeeSummary {
  idacct: number;
  empid: string;
  fullname: string;
  department: string;
  position: string;
  total_ot_count: number;
  total_ot_hours: number;
}

export interface OvertimeDepartmentStat {
  department: string;
  total_employees: number;
  total_ot_count: number;
  total_ot_hours: number;
}

export interface OvertimeReportStats {
  total_ot_count: number;
  total_employees_ot: number;
  total_ot_hours: number;
  avg_ot_hours_per_employee: number;
  processed_ot_count: number;
}

export interface OvertimeReportResponse {
  records: {
    data: OvertimeRecord[];
    current_page: number;
    last_page: number;
    from: number;
    to: number;
    total: number;
  };
  employee_summaries: {
    data: OvertimeEmployeeSummary[];
    current_page: number;
    last_page: number;
    from: number;
    to: number;
    total: number;
  };
  department_stats: OvertimeDepartmentStat[];
  stats: OvertimeReportStats;
  departments: string[];
  statuses: string[];
  pay_periods: { id: number; period_label: string }[];
}
