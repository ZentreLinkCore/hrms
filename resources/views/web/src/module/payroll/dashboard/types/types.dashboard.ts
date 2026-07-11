export interface PayrollMetrics {
  employeesIncluded: number;
  grossPayroll: number;
  netPayroll: number;
  pendingApprovals: number;
  payrollProgress: number;
  costChangeMoM: number;
  employeesExcluded: number;
}

export interface PayrollChartPoint {
  month: string;
  value: number;
}

export interface DepartmentCost {
  name: string;
  amount: number;
  employees: number;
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

export interface UpcomingDateItem {
  id: number;
  title: string;
  time: string;
  type: string;
}

export interface DashboardSummary {
  formattedPeriod: string;
  payrollStatus: string;
  metrics: PayrollMetrics;
  payrollChart: PayrollChartPoint[];
  departments: DepartmentCost[];
  pendingApprovals: PendingApprovalItem[];
  activities: ActivityLogItem[];
  upcomingDates: UpcomingDateItem[];
}
