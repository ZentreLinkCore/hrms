export interface DailyMonitoringItem {
  id?: number | string;
  [key: string]: any;
}

export interface DailyMonitoringFilters {
  [key: string]: any;
}

export interface DailyMonitoringStatistics {
  headcount: number;
  checkedInRate: number;
  present: number;
  late: number;
  absent: number;
  leave: number;
  underReview: number;
}

export interface ExceptionAlert {
  id: string | number;
  empid: string;
  fullname: string;
  unit?: string;
  issue_type: string;
  date: string;
  description: string;
  severity: 'danger' | 'warning' | 'info';
  status: string;
}

export interface AttendanceBoardItem {
  empid: string;
  fullname: string;
  unit: string;
  position?: string;
  shift: string;
  timein: string;
  timeout: string;
  clock_in?: string;
  clock_out?: string;
  status: string;
  device?: string;
  ip?: string;
  warning?: string;
}

export interface ApiResponse<T> {
  success: boolean;
  message?: string;
  data: T;
}

export interface DtrLog {
  date: string;
  day: string;
  shift: string;
  clock_in: string;
  clock_out: string;
  worked_hrs: number;
  ot_hrs: number;
  late_min: number;
  ut_min: number;
  status: string;
  device: string;
  has_adjustment?: boolean;
  remarks?: string;
}

export interface AttendanceBoardFilters {
  search?: string;
  department?: string;
  status?: string;
  page?: number;
  perPage?: number;
}

