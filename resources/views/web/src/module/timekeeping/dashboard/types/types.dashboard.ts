export interface DashboardMetrics {
  pendingShifts: number;
  attendanceAdjustments: number;
  unresolvedDiscrepancies: number;
  clockedIn: number;
}

export interface ApprovalQueueItem {
  id: number;
  employeeName: string;
  employeeTitle: string;
  avatar: string;
  requestType: string;
  details: string;
  description: string;
  status: string;
  date: string;
}

export interface ClockedInEmployee {
  id: number;
  name: string;
  role: string;
  avatar: string;
  time: string;
  status: string;
}

export interface UrgentAlert {
  id: number;
  employeeName: string;
  avatar: string;
  message: string;
  time: string;
  severity: 'critical' | 'warning';
}

export interface TeamShift {
  date: string;
  name: string;
  shift: string;
  color: string;
}

export interface DashboardData {
  formattedPeriod: string;
  metrics: Omit<DashboardMetrics, 'clockedIn'>;
  approvalQueue: ApprovalQueueItem[];
  clockedIn: ClockedInEmployee[];
  alerts: UrgentAlert[];
  shifts: TeamShift[];
}

export interface GenericActionResponse {
  success: boolean;
  message?: string;
  employeeName?: string;
}
