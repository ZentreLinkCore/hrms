export interface LeaveApprover {
  name: string;
  role: string;
  status: 'Approved' | 'Pending' | 'Rejected';
  date: string;
}

export interface LeaveUsageRecord {
  id: number;
  docnumber: string;
  idacct: number;
  empid: string;
  fullname: string;
  department: string;
  position: string;
  avatar_url?: string;
  idleave: number;
  leave_type: string;
  leavetype_name: string;
  leave_alias: string;
  leavetype_alias: string;
  color_class: string;
  date: string;
  date_from: string;
  date_to?: string;
  days: number;
  hrs: number;
  paid: boolean;
  is_paid: boolean;
  paid_status: 'Paid' | 'Unpaid';
  payroll_status: string;
  approval_status: 'Approved' | 'Pending' | 'Rejected';
  remarks: string;
  reason: string;
  idpayperiod: number;
  pay_period: string;
  entitlement: number;
  used_days: number;
  remaining_balance: number;
  approvers?: LeaveApprover[];
  created_at: string;
}

export interface LeaveUsageSummaryByEmployee {
  idacct: number;
  empid: string;
  fullname: string;
  department: string;
  position: string;
  total_applications: number;
  vl_used: number;
  sl_used: number;
  el_used: number;
  other_used: number;
  total_days_used: number;
  total_paid_days: number;
  total_unpaid_days: number;
  entitlement: number;
  remaining_balance: number;
}

export interface LeaveTypeUsageStat {
  idleave: number;
  leave_type: string;
  leavetype_name: string;
  leave_alias: string;
  leavetype_alias: string;
  color: string;
  total_applications: number;
  total_days_used: number;
  total_hours_used: number;
  paid_count: number;
  unpaid_count: number;
  paid_days: number;
  unpaid_days: number;
  is_paid: boolean;
  total_entitlement?: number;
}

export interface LeaveUsageStats {
  total_applications: number;
  total_days_used: number;
  total_paid_days: number;
  total_unpaid_days: number;
  avg_remaining_balance: number;
  active_employees_on_leave: number;
}

export interface LeaveUsageResponse {
  records: {
    data: LeaveUsageRecord[];
    current_page: number;
    last_page: number;
    from: number;
    to: number;
    total: number;
  };
  employee_summaries: {
    data: LeaveUsageSummaryByEmployee[];
    current_page: number;
    last_page: number;
    from: number;
    to: number;
    total: number;
  };
  type_stats: LeaveTypeUsageStat[];
  stats: LeaveUsageStats;
  departments: string[];
  leave_types: string[];
  pay_periods: { id: number; period_label: string }[];
}
