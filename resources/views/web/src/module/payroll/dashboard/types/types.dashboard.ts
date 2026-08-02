export interface PayrollPeriodSummary {
  id: number;
  period: string;
  periodStart: string;
  periodEnd: string;
  payDate: string;
  status: 'not_started' | 'in_progress' | 'calculated' | 'closed';
  statusLabel: string;
}

export interface ProcessingCheckpointSummary {
  hasActiveCheckpoint: boolean;
  taskType: string;
  scopeKey: string;
  progressPct: number;
  processedCount: number;
  totalRecords: number;
  lastHeartbeatAt: string;
}

export interface DashboardMetrics {
  totalActiveEmployees: number;
  employeesProcessed: number;
  pendingBatchesCount: number;
  pendingLoansCount: number;
  missingRequirementsCount: number;
  negativePayExceptionsCount: number;
  currentPeriodGross: number;
  currentPeriodNet: number;
  monthlyTotalNet: number;
  payrollRunsThisMonth: number;
  costChangeMoM: number;
}

export interface CostTrendPoint {
  month: string;
  grossAmount: number;
  netAmount: number;
}

export interface DepartmentDistribution {
  departmentName: string;
  employeeCount: number;
  totalGross: number;
  percentage: number;
}

export interface CalendarEvent {
  id: string;
  title: string;
  date: string;
  category: 'pay_date' | 'cutoff' | 'government' | 'processing';
  isUrgent: boolean;
  daysRemaining: number;
}

export interface RecentActivityItem {
  id: number;
  action: string;
  description: string;
  userName: string;
  userRole: string;
  timeAgo: string;
  category: 'payroll' | 'entry' | 'report' | 'system';
  icon: string;
  color?: string;
}

export interface QuickActionItem {
  id: string;
  label: string;
  description: string;
  icon: string;
  routeName: string;
  category: 'Core Processing' | 'Reports' | 'Adjustments' | 'Compliance' | 'Special Cycles' | 'Period Management' | 'Accounting';
  badge?: string;
  badgeType?: 'amber' | 'cyan' | 'emerald' | 'rose';
  isPrimary?: boolean;
}

export interface DashboardSummaryResponse {
  activePeriod: PayrollPeriodSummary | null;
  checkpoint: ProcessingCheckpointSummary | null;
  metrics: DashboardMetrics;
  costTrends: CostTrendPoint[];
  departmentDistribution: DepartmentDistribution[];
  upcomingEvents: CalendarEvent[];
  recentActivities: RecentActivityItem[];
  lastUpdated: string;
}
