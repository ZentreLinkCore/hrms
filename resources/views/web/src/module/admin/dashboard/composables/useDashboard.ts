import { ref, computed, onMounted } from 'vue';
import { useDashboardApi } from '../api/dashboard.api';
import type {
  DashboardMetrics,
  HeadcountChartPoint,
  DepartmentHeadcount,
  PendingApprovalItem,
  ActivityLogItem,
  UpcomingEventItem,
  AiInsightItem,
  DashboardSummary
} from '../types/types.dashboard';

const MOCK_METRICS: DashboardMetrics = {
  totalEmployees: 2847,
  activeEmployees: 2712,
  pendingApprovals: 47,
  payrollCost: 18456230,
  newHires: 48,
  attendanceRate: 94.2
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

export function useAdminDashboard() {
  const api = useDashboardApi();

  const isLoading = ref<boolean>(false);
  const isRefreshing = ref<boolean>(false);
  const lastUpdated = ref<Date>(new Date());
  const formattedPeriod = ref<string>('Jun 16 – Jun 30, 2026');

  const metrics = ref<DashboardMetrics>({ ...MOCK_METRICS });
  const headcountChart = ref<HeadcountChartPoint[]>([]);
  const departments = ref<DepartmentHeadcount[]>([]);
  const pendingApprovals = ref<PendingApprovalItem[]>([]);
  const activities = ref<ActivityLogItem[]>([]);
  const upcomingEvents = ref<UpcomingEventItem[]>([]);
  const insights = ref<AiInsightItem[]>([]);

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

      const chart = extractArray<HeadcountChartPoint>(data.headcountChart);
      if (chart) headcountChart.value = chart;

      const depts = extractArray<DepartmentHeadcount>(data.departments);
      if (depts) departments.value = depts;

      const pending = extractArray<PendingApprovalItem>(data.pendingApprovals);
      if (pending) pendingApprovals.value = pending;

      const acts = extractArray<ActivityLogItem>(data.activities);
      if (acts) activities.value = acts;

      const events = extractArray<UpcomingEventItem>(data.upcomingEvents);
      if (events) upcomingEvents.value = events;

      const ins = extractArray<AiInsightItem>(data.insights);
      if (ins) insights.value = ins;
    } catch (error) {
      console.error('Error loading admin dashboard:', error);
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
    metrics,
    headcountChart,
    departments,
    pendingApprovals,
    activities,
    upcomingEvents,
    insights,
    pendingApprovalCount,
    refresh,
    approveItem,
    declineItem
  };
}
