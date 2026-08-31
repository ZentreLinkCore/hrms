export interface EmployeeUser {
  id: number;
  empid: string;
  fname: string;
  lname: string;
  mname?: string;
  fullname: string;
  email: string;
  profile?: string | null;
  contact_number?: string | null;
  position?: string;
  gender?: string;
}

export interface CutoffPeriod {
  id: number | null;
  period_start: string | null;
  period_end: string | null;
  formatted: string;
  paydate?: string | null;
}

export interface AttendanceToday {
  shift_start: string | null;
  shift_end: string | null;
  shift_type: string;
  is_clocked_in: boolean;
  worked_hours: string;
  total_hours: string;
  progress_percent: number;
  time_in_log: string | null;
  time_in_date: string | null;
  time_in_full: string | null;
  time_out_log: string | null;
  time_out_date: string | null;
  time_out_full: string | null;
  working_day: boolean;
  is_restday: boolean;
  is_holiday: boolean;
  holiday_name?: string | null;
}

export interface LeaveCreditItem {
  id?: number;
  leavetype: string;
  entitle: number | string;
  balance: number | string;
  used: number | string;
  pending: number | string;
}

export interface DashboardMetrics {
  total_leave_balance: number;
  leave_credits: LeaveCreditItem[];
  pending_total: number;
  pending_leave: number;
  pending_overtime: number;
  pending_change_shift: number;
  pending_adjustment: number;
  pending_obt: number;
  approved_total: number;
  declined_total: number;
  active_loan_balance: number;
  monthly_loan_deduction: number;
  active_loans_count: number;
  available_ot_hours: number;
}

export interface RecentApplicationItem {
  id: number;
  type: 'leave' | 'ot' | 'cs' | 'aa' | 'obt';
  str_type: string;
  docnumber: string;
  date: string;
  date_applied: string;
  status: number; // 0: Pending, 1: Approved, 2: Declined, 3: Cancelled
  remarks?: string | null;
  approver?: string | null;
  date_approve?: string | null;
  cancel_at?: string | null;
  // Type-specific fields
  stime?: string;
  etime?: string;
  timein?: string;
  timeout?: string;
  hrs?: number | string;
  planhrs?: number | string;
  old_shift?: string;
  new_shift?: string;
  leave_type?: string;
  obt_type?: string;
}

export interface LatestPayslipSummary {
  id: number | null;
  pay_period: string;
  paydate: string;
  gross_pay: number;
  deductions: number;
  net_pay: number;
  basic_salary: number;
  allowances: number;
  status: string;
}

export interface YtdFinancialSummary {
  year: number;
  gross_earnings: number;
  taxable_income: number;
  non_taxable_earnings: number;
  total_tax_withheld: number;
  sss_ytd: number;
  philhealth_ytd: number;
  pagibig_ytd: number;
  thirteenth_month_accrued: number;
}

export interface ScheduleDayPreview {
  date: string;
  day_name: string;
  day_number: string;
  shift_name: string;
  shift_time: string;
  is_today: boolean;
  is_restday: boolean;
  is_holiday: boolean;
  is_absent?: boolean;
  holiday_name?: string;
  leave_name?: string;
  leave_code?: string;
  status_code?: 'WORK' | 'REST' | 'HOLIDAY' | 'LEAVE' | 'ABSENT' | 'TODAY';
  display_text?: string;
}

export type ScheduleDayItem = ScheduleDayPreview;

export interface HolidayItem {
  id: number;
  name: string;
  date: string;
  formatted_date: string;
  type: string;
  days_away: number;
  days_remaining?: number;
}

export interface AnnouncementAttachment {
  name: string;
  url: string;
  size: string;
}

export interface AnnouncementItem {
  id: number;
  title: string;
  category: string;
  published_at: string;
  content: string;
  read: boolean;
  author?: {
    name: string;
    role: string;
    avatar?: string;
  };
  attachments?: AnnouncementAttachment[];
}

export interface BannerItem {
  id?: number;
  type: string;
  title: string;
  date: string;
  badge?: string;
  image?: string;
  days_away?: number;
  rawAnnouncement?: AnnouncementItem;
}

export interface DashboardResponse {
  user: EmployeeUser;
  cutoff_period: CutoffPeriod;
  attendance: AttendanceToday;
  metrics: DashboardMetrics;
  recent_applications: RecentApplicationItem[];
  latest_payslip: LatestPayslipSummary;
  ytd_summary: YtdFinancialSummary;
  schedule_preview: ScheduleDayPreview[];
  upcoming_holidays: HolidayItem[];
  announcements: AnnouncementItem[];
  banners?: BannerItem[];
  unread_messages_count: number;
}

