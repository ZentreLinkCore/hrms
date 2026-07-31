export interface OvertimeBreakdownItem {
  id: number | string;
  date: string;
  ot_type: string;
  start_time: string;
  end_time: string;
  rendered_hours: number;
  approved_hours: number;
  hourly_rate: number;
  multiplier: number;
  ot_pay: number;
  remarks?: string | null;
  status: 'Approved' | 'Pending' | 'Rejected';
  approver?: string | null;
}

export interface OvertimeItem {
  id: number;
  empid: string;
  fullname: string;
  department: string;
  position: string;
  total_rendered_hours: number;
  total_approved_hours: number;
  hourly_rate: number;
  total_ot_pay: number;
  status: 'Processed' | 'Pending' | 'Draft';
  breakdown: OvertimeBreakdownItem[];
}

export interface OvertimeSummary {
  total_employees: number;
  total_rendered_hours: number;
  total_approved_hours: number;
  total_ot_pay: number;
}

export interface OvertimePeriodInfo {
  id: number | string;
  code: string;
  description: string;
  start_date: string;
  end_date: string;
  payout_date: string;
  pay_process_status: number;
}

export interface OvertimeDetailsResponse {
  period: OvertimePeriodInfo;
  summary: OvertimeSummary;
  records: OvertimeItem[];
  count: number;
}
