import { ref, computed, onMounted } from 'vue';
import { useDashboardApi } from '../api/dashboard.api';
import type {
  DashboardSummaryResponse,
  PayrollPeriodSummary,
  ProcessingCheckpointSummary,
  DashboardMetrics,
  CostTrendPoint,
  DepartmentDistribution,
  CalendarEvent,
  RecentActivityItem,
  QuickActionItem
} from '../types/types.dashboard';

export const QUICK_ACTIONS: QuickActionItem[] = [
  {
    id: 'process_payroll',
    label: 'Start Payroll Processing',
    description: 'Calculate regular pay, deductions & taxes for active pay period',
    icon: 'play-circle',
    routeName: 'payroll_regular_cycle',
    category: 'Core Processing',
    isPrimary: true
  },
  {
    id: 'resume_checkpoint',
    label: 'Continue Processing',
    description: 'Resume interrupted payroll batch calculation checkpoint',
    icon: 'refresh-cw',
    routeName: 'payroll_regular_cycle',
    category: 'Core Processing',
    badge: 'Resume Available',
    badgeType: 'amber',
    isPrimary: true
  },
  {
    id: 'payroll_register',
    label: 'Payroll Register',
    description: 'Detailed master breakdown of gross, net & deductions by employee',
    icon: 'file-text',
    routeName: 'payroll_prooflist_payroll_register',
    category: 'Reports',
    isPrimary: true
  },
  {
    id: 'payslips',
    label: 'Generate Payslips',
    description: 'Compile, preview, and release digital payslips to employee portal',
    icon: 'credit-card',
    routeName: 'payroll_payroll_reports_payslip',
    category: 'Reports',
    isPrimary: true
  },
  {
    id: 'payroll_summary',
    label: 'Payroll Summary',
    description: 'High-level cost summary per department, pay group & branch',
    icon: 'bar-chart-2',
    routeName: 'payroll_payroll_reports_payroll_summary',
    category: 'Reports'
  },
  {
    id: 'payroll_entries',
    label: 'Payroll Entries',
    description: 'Individual employee earnings, allowances, and custom adjustments',
    icon: 'edit-3',
    routeName: 'payroll_payroll_entries',
    category: 'Adjustments'
  },
  {
    id: 'batch_entries',
    label: 'Batch Entries Upload',
    description: 'Bulk CSV/Excel entry import for allowances, bonuses & penalties',
    icon: 'layers',
    routeName: 'payroll_batch_entries',
    category: 'Adjustments',
    badge: '3 Unposted',
    badgeType: 'amber'
  },
  {
    id: 'recurring_entries',
    label: 'Recurring Entries',
    description: 'Manage auto-recurring monthly earnings and payroll deductions',
    icon: 'repeat',
    routeName: 'payroll_recurring_entries',
    category: 'Adjustments'
  },
  {
    id: 'retro_pay',
    label: 'Retro Active Pay',
    description: 'Compute salary increase differentials and backpay items',
    icon: 'rewind',
    routeName: 'payroll_retro_active',
    category: 'Core Processing'
  },
  {
    id: 'service_charge',
    label: 'Service Charge Distribution',
    description: 'Distribute collected service charge pools to eligible staff',
    icon: 'pie-chart',
    routeName: 'payroll_service_charges',
    category: 'Adjustments'
  },
  {
    id: 'loans',
    label: 'Employee Loans & Amortization',
    description: 'Track SSS, Pag-IBIG, HDMF, emergency and company loans',
    icon: 'dollar-sign',
    routeName: 'payroll_loans',
    category: 'Adjustments',
    badge: '5 Pending',
    badgeType: 'cyan'
  },
  {
    id: 'govt_contributions',
    label: 'Government Contributions',
    description: 'Manage SSS, PhilHealth, and Pag-IBIG contribution brackets',
    icon: 'shield',
    routeName: 'payroll_government_routines',
    category: 'Compliance'
  },
  {
    id: 'withholding_tax',
    label: 'Withholding Tax Tables',
    description: 'Configure BIR TRAIN tax tables and periodic tax schedules',
    icon: 'file-plus',
    routeName: 'payroll_bir_tax_table',
    category: 'Compliance'
  },
  {
    id: 'thirteenth_month',
    label: '13th Month & Special Pay',
    description: 'Calculate pro-rated 13th month pay, bonuses, and special runs',
    icon: 'gift',
    routeName: 'payroll_13th_month_pay',
    category: 'Special Cycles'
  },
  {
    id: 'year_end',
    label: 'Year-End Tax Annualization',
    description: 'Annual tax reconciliation, BIR 2316 compilation & Alphalist',
    icon: 'calendar',
    routeName: 'payroll_year_end',
    category: 'Special Cycles'
  },
  {
    id: 'payroll_closing',
    label: 'Payroll Closing & Period Lock',
    description: 'Lock processed pay periods to prevent retroactive alterations',
    icon: 'lock',
    routeName: 'payroll_closing',
    category: 'Period Management'
  },
  {
    id: 'journal_voucher',
    label: 'Journal Voucher & SAP Export',
    description: 'Generate JV accounting entries and SAP financial exports',
    icon: 'book-open',
    routeName: 'payroll_journal_voucher',
    category: 'Accounting'
  }
];

export function usePayrollDashboard() {
  const api = useDashboardApi();

  const isLoading = ref<boolean>(false);
  const isRefreshing = ref<boolean>(false);
  const lastUpdated = ref<Date>(new Date());
  const searchQuery = ref<string>('');
  const selectedCategory = ref<string>('All');

  const activePeriod = ref<PayrollPeriodSummary | null>(null);
  const checkpoint = ref<ProcessingCheckpointSummary | null>(null);
  const metrics = ref<DashboardMetrics>({
    totalActiveEmployees: 0,
    employeesProcessed: 0,
    pendingBatchesCount: 0,
    pendingLoansCount: 0,
    missingRequirementsCount: 0,
    negativePayExceptionsCount: 0,
    currentPeriodGross: 0,
    currentPeriodNet: 0,
    monthlyTotalNet: 0,
    payrollRunsThisMonth: 0,
    costChangeMoM: 0
  });

  const costTrends = ref<CostTrendPoint[]>([]);
  const departmentDistribution = ref<DepartmentDistribution[]>([]);
  const upcomingEvents = ref<CalendarEvent[]>([]);
  const recentActivities = ref<RecentActivityItem[]>([]);

  // Search & category filtered quick actions
  const filteredQuickActions = computed(() => {
    return QUICK_ACTIONS.filter((action) => {
      const matchesSearch =
        action.label.toLowerCase().includes(searchQuery.value.toLowerCase()) ||
        action.description.toLowerCase().includes(searchQuery.value.toLowerCase());
      const matchesCategory =
        selectedCategory.value === 'All' || action.category === selectedCategory.value;
      return matchesSearch && matchesCategory;
    });
  });

  const primaryActions = computed(() => QUICK_ACTIONS.filter((a) => a.isPrimary));

  const categories = computed(() => [
    'All',
    'Core Processing',
    'Reports',
    'Adjustments',
    'Compliance',
    'Special Cycles',
    'Period Management',
    'Accounting'
  ]);

  const hasUrgentAlerts = computed(() => {
    return (
      metrics.value.negativePayExceptionsCount > 0 ||
      metrics.value.missingRequirementsCount > 0 ||
      metrics.value.pendingBatchesCount > 0
    );
  });

  async function fetchDashboard(): Promise<void> {
    isLoading.value = true;
    try {
      const res: DashboardSummaryResponse = await api.getDashboardSummary();
      if (res) {
        activePeriod.value = res.activePeriod;
        checkpoint.value = res.checkpoint;
        if (res.metrics) metrics.value = res.metrics;
        if (res.costTrends) costTrends.value = res.costTrends;
        if (res.departmentDistribution) departmentDistribution.value = res.departmentDistribution;
        if (res.upcomingEvents) upcomingEvents.value = res.upcomingEvents;
        if (res.recentActivities) recentActivities.value = res.recentActivities;
      }
    } catch (error) {
      console.error('Error fetching payroll dashboard summary:', error);
    } finally {
      isLoading.value = false;
      lastUpdated.value = new Date();
    }
  }

  async function refresh(): Promise<void> {
    isRefreshing.value = true;
    try {
      await fetchDashboard();
    } finally {
      isRefreshing.value = false;
    }
  }

  onMounted(() => {
    fetchDashboard();
  });

  return {
    isLoading,
    isRefreshing,
    lastUpdated,
    searchQuery,
    selectedCategory,
    activePeriod,
    checkpoint,
    metrics,
    costTrends,
    departmentDistribution,
    upcomingEvents,
    recentActivities,
    filteredQuickActions,
    primaryActions,
    categories,
    hasUrgentAlerts,
    refresh
  };
}
