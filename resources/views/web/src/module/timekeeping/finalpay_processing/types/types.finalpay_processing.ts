export interface DailyLog {
  date: string | null;
  day: string | null;
  timeIn: string | null;
  timeOut: string | null;
  timeIn2: string | null;
  timeOut2: string | null;
  actualHours: number;
  late: number;
  undertime: number;
  absent: number;
}

export interface AttendanceInfo {
  lastAttendanceDate: string;
  cutoffStart?: string | null;
  cutoffEnd?: string | null;
  lastWorkingDay?: string | null;
  missingLogs: number;
  exceptions: number;
  tardiness: number;
  undertime: number;
  absences: number;
  overtime: number;
  nightDiff: number;
  holidayWork: number;
  dailyLogs?: DailyLog[];
}

export interface LeaveBalance {
  code: string;
  name: string;
  balance: number;
  eligible: boolean;
}

export interface LeaveUsage {
  date: string;
  type: string;
  days: number;
  status: string;
}

export interface LeavesInfo {
  balances: LeaveBalance[];
  usageHistory: LeaveUsage[];
  pendingRequests: number;
  approvedRequests: number;
}

export interface OutstandingAdjustment {
  id: number;
  description: string;
  amount: number;
}

export interface PayrollInfo {
  lwopDays: number;
  deductions: number;
  outstandingAdjustments: OutstandingAdjustment[];
  pendingCorrections: number;
  cutoffCoverage: string;
}

export interface ChecklistInfo {
  attendanceVerified: boolean;
  leaveBalancesVerified: boolean;
  missingLogsResolved: boolean;
  payrollAdjustmentsReviewed: boolean;
  employeeCleared: boolean;
  readyForEndorsement: boolean;
}

export interface AuditTrailItem {
  id: string;
  user: string;
  action: string;
  timestamp: string;
  remarks: string | null;
}

export interface FinalpayProcessingItem {
  id?: number | string;
  empid: string;
  fullname: string;
  position: string;
  unit: string;
  status: string;
  separationType: string;
  lastWorkingDate: string;
  effectiveDate: string;
  dailyRate?: number;
  attendance?: AttendanceInfo;
  leaves?: LeavesInfo;
  payroll?: PayrollInfo;
  checklist?: ChecklistInfo;
  auditTrail?: AuditTrailItem[];
  [key: string]: any;
}

export interface FinalpayProcessingFilters {
  status: string;
  separationType: string;
}

export interface FinalpayProcessingStatistics {
  [key: string]: any;
}

export interface ApiResponse<T> {
  success: boolean;
  message?: string;
  data: T;
}
