import { ref, computed, onMounted } from 'vue';
import { useDashboardApi } from '../api/dashboard.api';
import type {
  PayrollMetrics,
  PayrollChartPoint,
  DepartmentCost,
  PendingApprovalItem,
  ActivityLogItem,
  UpcomingDateItem,
  DashboardSummary
} from '../types/types.dashboard';

const MOCK_METRICS: PayrollMetrics = {
  employeesIncluded: 1284,
  grossPayroll: 18456230,
  netPayroll: 14231890,
  pendingApprovals: 7,
  payrollProgress: 78,
  costChangeMoM: 3.2,
  employeesExcluded: 12
};

function isHtmlResponse(value: unknown): boolean {
  if (typeof value !== 'string') return false;
  const trimmed = value.trimStart();
  return trimmed.startsWith('<!DOCTYPE') || trimmed.startsWith('<html');
}

function extractArray<T>(payload: unknown): T[] | null {
  if (payload == null || isHtmlResponse(payload)) return null;
  if (Array.isArray(payload)) return payload as T[];
  if (typeof payload === 'object' && Array.isArray((payload as Record<string, unknown>).data)) {
    return (payload as Record<string, unknown>).data as T[];
  }
  return null;
}

function extractObject<T>(payload: unknown): T | null {
  if (payload == null || isHtmlResponse(payload)) return null;
  if (typeof payload === 'object' && !Array.isArray(payload)) return payload as T;
  return null;
}

export function usePayrollDashboard() {
  const api = useDashboardApi();

  const isLoading = ref<boolean>(false);
  const isRefreshing = ref<boolean>(false);
  const lastUpdated = ref<Date>(new Date());
  const formattedPeriod = ref<string>('Jun 16 – Jun 30, 2026');
  const payrollStatus = ref<string>('in_review');

  const metrics = ref<PayrollMetrics>({ ...MOCK_METRICS });
  const payrollChart = ref<PayrollChartPoint[]>([]);
  const departments = ref<DepartmentCost[]>([]);
  const pendingApprovals = ref<PendingApprovalItem[]>([]);
  const activities = ref<ActivityLogItem[]>([]);
  const upcomingDates = ref<UpcomingDateItem[]>([]);

  const pendingApprovalCount = computed<number>(() =>
    Array.isArray(pendingApprovals.value)
      ? pendingApprovals.value.filter((a) => a.status === 0).length
      : metrics.value.pendingApprovals
  );

  async function fetchDashboard(): Promise<void> {
    isLoading.value = true;
    try {
      const data = extractObject<DashboardSummary>(await api.getDashboardSummary());
      if (!data) return;

      if (data.metrics) metrics.value = { ...metrics.value, ...data.metrics };
      if (data.formattedPeriod) formattedPeriod.value = data.formattedPeriod;
      if (data.payrollStatus) payrollStatus.value = data.payrollStatus;

      const chart = extractArray<PayrollChartPoint>(data.payrollChart);
      if (chart) payrollChart.value = chart;

      const depts = extractArray<DepartmentCost>(data.departments);
      if (depts) departments.value = depts;

      const pending = extractArray<PendingApprovalItem>(data.pendingApprovals);
      if (pending) pendingApprovals.value = pending;

      const acts = extractArray<ActivityLogItem>(data.activities);
      if (acts) activities.value = acts;

      const dates = extractArray<UpcomingDateItem>(data.upcomingDates);
      if (dates) upcomingDates.value = dates;
    } catch (error) {
      console.error('Error loading payroll dashboard:', error);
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

  async function approveItem(id: number): Promise<{ success: boolean }> {
    try {
      const res = await api.approveItem(id);
      if (res?.success) {
        pendingApprovals.value = pendingApprovals.value.filter((a) => a.id !== id);
        metrics.value.pendingApprovals = Math.max(0, metrics.value.pendingApprovals - 1);
        return { success: true };
      }
    } catch (error) {
      console.error(error);
    }
    return { success: false };
  }

  async function declineItem(id: number): Promise<{ success: boolean }> {
    try {
      const res = await api.declineItem(id);
      if (res?.success) {
        pendingApprovals.value = pendingApprovals.value.filter((a) => a.id !== id);
        metrics.value.pendingApprovals = Math.max(0, metrics.value.pendingApprovals - 1);
        return { success: true };
      }
    } catch (error) {
      console.error(error);
    }
    return { success: false };
  }

  onMounted(() => {
    fetchDashboard();
  });

  return {
    isLoading,
    isRefreshing,
    lastUpdated,
    formattedPeriod,
    payrollStatus,
    metrics,
    payrollChart,
    departments,
    pendingApprovals,
    activities,
    upcomingDates,
    pendingApprovalCount,
    refresh,
    approveItem,
    declineItem
  };
}
