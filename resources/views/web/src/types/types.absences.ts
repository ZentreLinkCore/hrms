export interface AbsenceRecord {
  id: number;
  idacct: number;
  empid: string;
  fullname: string;
  department: string;
  position: string;
  avatar_url?: string;
  date: string;
  absence_type: string;
  shift: string;
  deduction_hrs: number;
  payroll_status: string;
  idpayperiod: number;
  pay_period: string;
  remarks: string;
  created_at?: string;
}

export interface AbsenceEmployeeSummary {
  idacct: number;
  empid: string;
  fullname: string;
  department: string;
  position: string;
  total_absences: number;
  unexcused_days: number;
  unpaid_leave_days: number;
  total_deduction_hrs: number;
}

export interface AbsenceDepartmentStat {
  department: string;
  total_employees: number;
  total_absences: number;
  total_deduction_hrs: number;
}

export interface AbsenceReportStats {
  total_absences_count: number;
  total_employees_absent: number;
  unexcused_absences_count: number;
  total_deducted_hours: number;
  processed_absences_count: number;
}

export interface AbsencesReportResponse {
  records: {
    data: AbsenceRecord[];
    current_page: number;
    last_page: number;
    from: number;
    to: number;
    total: number;
  };
  employee_summaries: {
    data: AbsenceEmployeeSummary[];
    current_page: number;
    last_page: number;
    from: number;
    to: number;
    total: number;
  };
  department_stats: AbsenceDepartmentStat[];
  stats: AbsenceReportStats;
  departments: string[];
  absence_types: string[];
  statuses: string[];
  pay_periods: { id: number; period_label: string }[];
}
