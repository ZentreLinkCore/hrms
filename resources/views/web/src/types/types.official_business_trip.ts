export interface ObTripRecord {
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
  stime: string; // Trip Start Time (e.g. 09:00 AM)
  etime: string; // Trip End Time (e.g. 04:00 PM)
  obt_type: 'Client Meeting' | 'Site Inspection' | 'Government Agency Visit' | 'Branch Transfer' | 'Training/Seminar';
  hrs: number; // Credited OB Hours
  remarks: string; // Purpose / Destination
  status: number; // 0: Pending, 1: Approved, 2: Disapproved
  status_label: 'Approved' | 'Pending' | 'Disapproved';
  payroll_status: 'Processed' | 'Pending';
  idpayperiod: number;
  pay_period: string;
  approved_by?: string;
  date_approve?: string;
  created_at: string;
}

export interface ObTripEmployeeSummary {
  idacct: number;
  empid: string;
  fullname: string;
  department: string;
  position: string;
  total_ob_requests: number;
  approved_ob_requests: number;
  pending_ob_requests: number;
  total_approved_ob_hrs: number;
  latest_ob_date: string;
}

export interface ObTripDepartmentStat {
  department: string;
  total_employees: number;
  total_requests: number;
  approved_requests: number;
  pending_requests: number;
  total_approved_ob_hrs: number;
}

export interface ObTripReportStats {
  total_requests: number;
  total_approved: number;
  total_pending: number;
  total_disapproved: number;
  total_approved_hrs: number;
  unique_employees_count: number;
  processed_payroll_count: number;
}

export interface ObTripReportResponse {
  records: {
    data: ObTripRecord[];
    current_page: number;
    last_page: number;
    from: number;
    to: number;
    total: number;
  };
  employee_summaries: {
    data: ObTripEmployeeSummary[];
    current_page: number;
    last_page: number;
    from: number;
    to: number;
    total: number;
  };
  department_stats: ObTripDepartmentStat[];
  stats: ObTripReportStats;
  departments: string[];
  statuses: string[];
  pay_periods: { id: number; period_label: string }[];
}
