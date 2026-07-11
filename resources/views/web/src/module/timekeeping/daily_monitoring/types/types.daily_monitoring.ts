export interface DailyMonitoringItem {
  id?: number | string;
  [key: string]: any;
}

export interface DailyMonitoringFilters {
  [key: string]: any;
}

export interface DailyMonitoringStatistics {
  [key: string]: any;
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
  remarks?: string;
}

export interface AttendanceBoardFilters {
  search?: string;
  department?: string;
  status?: string;
}
