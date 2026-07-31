export interface TardinessRecord {
  id: number | string;
  idacct: number;
  empid: string;
  fullname: string;
  department: string;
  position: string;
  avatar_url?: string;
  date: string;
  clock_in: string;
  shift_start: string;
  late_minutes: number;
  late_deduction_hrs: number;
  shift: string;
  payroll_status: 'Processed' | 'Pending';
  idpayperiod: number;
  pay_period: string;
  remarks?: string;
  created_at: string;
}

export interface TardinessEmployeeSummary {
  idacct: number;
  empid: string;
  fullname: string;
  department: string;
  position: string;
  total_tardiness_count: number;
  total_late_minutes: number;
  total_deduction_hrs: number;
}

export interface TardinessDepartmentStat {
  department: string;
  total_employees: number;
  total_tardiness_count: number;
  total_late_minutes: number;
  total_deduction_hrs: number;
}

export interface TardinessReportStats {
  total_tardiness_count: number;
  total_employees_tardy: number;
  total_late_minutes: number;
  total_deduction_hours: number;
  avg_late_minutes_per_employee: number;
  processed_tardiness_count: number;
}

export interface TardinessReportResponse {
  records: {
    data: TardinessRecord[];
    current_page: number;
    last_page: number;
    from: number;
    to: number;
    total: number;
  };
  employee_summaries: {
    data: TardinessEmployeeSummary[];
    current_page: number;
    last_page: number;
    from: number;
    to: number;
    total: number;
  };
  department_stats: TardinessDepartmentStat[];
  stats: TardinessReportStats;
  departments: string[];
  statuses: string[];
  pay_periods: { id: number; period_label: string }[];
}
