export interface DashboardMetrics {
  totalEmployees: number;
  activeEmployees: number;
  pendingApprovals: number;
  payrollCost: number;
  newHires: number;
  attendanceRate: number;
}

export interface HeadcountChartPoint {
  month: string;
  value: number;
}

export interface DepartmentHeadcount {
  name: string;
  headcount: number;
  openRoles: number;
}

export interface PendingApprovalItem {
  id: number;
  employeeName: string;
  department: string;
  requestType: string;
  date: string;
  detail: string;
  status: number;
}

export interface ActivityLogItem {
  id: number;
  type: string;
  user: {
    name: string;
    avatar: string;
    role: string;
  };
  action: string;
  description: string;
  time: string;
  icon: string;
  color: string;
  category: string;
}

export interface UpcomingEventItem {
  id: number;
  title: string;
  time: string;
  type: string;
}

export interface AiInsightItem {
  id: number;
  severity: 'critical' | 'high' | 'medium' | 'low';
  confidence: number;
  message: string;
  action: string;
}

export interface DashboardSummary {
  formattedPeriod: string;
  metrics: DashboardMetrics;
  headcountChart: HeadcountChartPoint[];
  departments: DepartmentHeadcount[];
  pendingApprovals: PendingApprovalItem[];
  activities: ActivityLogItem[];
  upcomingEvents: UpcomingEventItem[];
  insights: AiInsightItem[];
}
