export interface NightDifferentialItem {
  id: number | string;
  employeeId: string;
  employeeName: string;
  department: string;
  schedule: string;
  punchIn: string;
  punchOut: string;
  calculatedHours: number;
  overrideHours?: number | null;
  status: 'pending' | 'audited' | 'overridden' | string;
  remarks?: string | null;
}

export interface NightDifferentialFilters {
  search?: string;
  department?: string;
  status?: string;
  page?: number;
  per_page?: number;
}

export interface NightDifferentialStatistics {
  totalNsdHours: number;
  monitoredEmployees: number;
  overriddenCases: number;
  avgNightHours: number;
}

export interface NightDifferentialPolicy {
  nightStart: string;
  nightEnd: string;
  standardRate: number;
  restDaySpecialRate: number;
  regularHolidayRate: number;
}

export interface ApiResponse<T> {
  success: boolean;
  message?: string;
  data: T;
  total?: number;
  current_page?: number;
  last_page?: number;
  per_page?: number;
}
