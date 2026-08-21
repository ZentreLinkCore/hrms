export interface DashboardItem {
  id?: number | string;
  [key: string]: any;
}

export interface DashboardFilters {
  [key: string]: any;
}

export interface ApiResponse<T> {
  success: boolean;
  message?: string;
  data: T;
}

export interface AlertsSummary {
  hasAlerts: boolean;
  overdueLeaveCount: number;
  upcomingRegularizationCount: number;
  upcomingEventCount: number;
}

export interface DashboardMetrics {
  totalEmployees: number;
  activePositionSlots: number;
  pendingLeaves: number;
  attendanceRate: number;
  newHiresYtd?: number;
  growthYoy?: number;
}

export interface HeadcountPoint {
  month: string;
  value: number;
}

export interface Department {
  id?: number;
  name: string;
  headcount: number;
  openRoles: number;
}

export interface PendingLeave {
  id: number;
  employeeName: string;
  department: string;
  leaveType: string;
  date: string;
  duration: string;
  status: number;
}

export interface ActivityUser {
  name: string;
  avatar: string;
  role: string;
}

export interface Activity {
  id: number;
  type: string;
  user: ActivityUser;
  action: string;
  description: string;
  time: string;
  icon: string;
  color: string;
  category: string;
}

export interface UpcomingEvent {
  id: number;
  title: string;
  time: string;
  type: string;
  date?: string;
  location?: string;
}

export interface DashboardSummary {
  selectedYear?: number;
  availableYears?: number[];
  formattedPeriod: string;
  metrics: DashboardMetrics;
  alerts: AlertsSummary;
  headcountChart: HeadcountPoint[];
  departments: Department[];
  pendingLeaves: PendingLeave[];
  activities: Activity[];
  upcomingEvents: UpcomingEvent[];
}

export interface LeaveActionResult {
  success: boolean;
  message: string;
}
