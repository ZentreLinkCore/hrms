export interface OvertimeApprover {
  name: string;
  role: string;
  status: 'Approved' | 'Pending' | 'Disapproved';
  date: string;
}

export interface OvertimeRecord {
  id: number;
  docnumber: string;
  idacct: number;
  empid: string;
  fullname: string;
  department: string;
  position: string;
  avatar_url?: string;
  date: string;
  date_from: string;
  date_to: string;
  stime: string;
  etime: string;
  planhrs: number;
  hrs: number;
  shift: string;
  remarks: string;
  approval_status: 'Approved' | 'Pending' | 'Disapproved';
  idpayperiod: number;
  pay_period: string;
  approvers: OvertimeApprover[];
  created_at: string;
}

export interface OvertimeEmployeeSummary {
  idacct: number;
  empid: string;
  fullname: string;
  department: string;
  position: string;
  total_applications: number;
  approved_ot_hrs: number;
  pending_ot_hrs: number;
  disapproved_ot_hrs: number;
  total_ot_hrs: number;
}

export interface OvertimeDepartmentStat {
  department: string;
  total_applications: number;
  total_ot_hrs: number;
  approved_hrs: number;
  pending_hrs: number;
}

export interface OvertimeReportStats {
  total_applications: number;
  total_ot_hours: number;
  approved_ot_hours: number;
  pending_ot_hours: number;
  avg_ot_per_employee: number;
  active_employees_on_ot: number;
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
