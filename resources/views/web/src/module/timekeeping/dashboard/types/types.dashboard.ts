export interface PeriodInfo {
  id: number;
  periodStart: string;
  periodEnd: string;
  label: string;
  tkProcessStatus: number; // 0 = Open, 1 = Locked
}

export interface AsOfInfo {
  date: string;
  isFallback: boolean;
  generatedAt: string;
}

export interface ClosingInfo {
  status: 'Open' | 'Locked';
  totalEmployees: number;
  processedCount: number;
  lockedCount: number;
  exceptionsCount: number;
  processedPct: number;
}

export interface AttendanceInfo {
  headcount: number;
  present: number;
  late: number;
  absent: number;
  leave: number;
  underReview: number;
  checkedInRate: number;
}

export interface QueueCounts {
  total: number;
  pending: number;
  approved: number;
  rejected: number;
  byCategory: {
    logsheet: number;
    'change-shift': number;
    overtime: number;
    obt: number;
    leaves: number;
  };
}

export interface ApprovalQueueItem {
  id: number;
  category: 'logsheet' | 'change-shift' | 'overtime' | 'obt' | 'leaves';
  categoryLabel: string;
  docNumber: string;
  empId: string;
  employeeName: string;
  position: string;
  unit: string;
  profile: string | null;
  date: string;
  remarks: string;
  status: number; // 0 = Pending, 1 = Approved, 2 = Rejected
  filedAt: string;
  routeName: string;
}

export interface ClockedInEmployee {
  empId: string;
  fullname: string;
  position: string;
  unit: string;
  profile: string | null;
  shift: string;
  timein: string;
  timeout: string;
  status: string;
  warning: string | null;
}

export interface AlertItem {
  id: number;
  empId: string;
  employeeName: string;
  profile: string | null;
  issueType: string;
  severity: 'Critical' | 'High' | 'Medium' | 'Low';
  createdAt: string;
}

export interface UrgentAlertsData {
  unresolvedExceptions: number;
  pendingDisputes: number;
  slaRate: number;
  items: AlertItem[];
}

export interface RosterShift {
  name: string;
  color: string;
  count: number;
}

export interface RosterDay {
  date: string;
  dayLabel: string;
  total: number;
  shifts: RosterShift[];
  isHoliday: boolean;
  holidayName: string | null;
}

export interface RosterData {
  weekStart: string;
  days: RosterDay[];
}

export interface HolidayItem {
  date: string;
  name: string;
  type: string;
  daysAway: number;
}

export interface ActivityItem {
  id: number;
  module: string;
  action: string;
  description: string;
  user: string;
  createdAt: string;
}

export interface VelocityDay {
  date: string;
  dayLabel: string;
  attendanceRate: number;
  presentCount: number;
  rosterTotal: number;
  lateCount: number;
  absentCount: number;
  hasLogs?: boolean;
  isHoliday: boolean;
  holidayName?: string | null;
}

export interface ShiftDistributionItem {
  name: string;
  count: number;
  percentage: number;
  color: string;
}

export interface UnitHealthItem {
  name: string;
  headcount: number;
  present: number;
  rate: number;
}

export interface AnalyticsKpi {
  attendanceRate: number;
  punctualityRate: number;
  activeRosterSlots: number;
  slaRate: number;
}

export interface TimekeepingAnalyticsData {
  kpis: AnalyticsKpi;
  weeklyVelocity: VelocityDay[];
  shiftDistribution: ShiftDistributionItem[];
  unitHealth: UnitHealthItem[];
}

export interface DashboardSummary {
  period: PeriodInfo;
  asOf: AsOfInfo;
  closing: ClosingInfo;
  attendance: AttendanceInfo;
  queueCounts: QueueCounts;
  approvalQueue: ApprovalQueueItem[];
  clockedIn: ClockedInEmployee[];
  alerts: UrgentAlertsData;
  roster: RosterData;
  holidays: HolidayItem[];
  activity: ActivityItem[];
  analytics?: TimekeepingAnalyticsData;
}

