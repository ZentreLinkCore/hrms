import { ref, computed, onMounted } from 'vue';
import { useDashboardApi } from '../api/dashboard.api';
import type {
  DashboardMetrics,
  AlertsSummary,
  HeadcountPoint,
  Department,
  PendingLeave,
  Activity,
  UpcomingEvent
} from '../types/types.dashboard';

const DEFAULT_METRICS: DashboardMetrics = {
  totalEmployees: 0,
  activePositionSlots: 0,
  pendingLeaves: 0,
  attendanceRate: 0,
  newHiresYtd: 0,
  growthYoy: 0,
};

const DEFAULT_ALERTS: AlertsSummary = {
  hasAlerts: false,
  overdueLeaveCount: 0,
  upcomingRegularizationCount: 0,
  upcomingEventCount: 0,
};

export function useHrDashboard() {
  const api = useDashboardApi();

  const isLoading = ref<boolean>(true);
  const isRefreshing = ref<boolean>(false);
  const lastUpdated = ref<Date>(new Date());
  const formattedPeriod = ref<string>('Loading…');
  const selectedYear = ref<number>(new Date().getFullYear());
  const availableYears = ref<number[]>([]);

  const metrics = ref<DashboardMetrics>({ ...DEFAULT_METRICS });
  const alerts = ref<AlertsSummary>({ ...DEFAULT_ALERTS });
  const headcountChart = ref<HeadcountPoint[]>([]);
  const departments = ref<Department[]>([]);
  const pendingLeaves = ref<PendingLeave[]>([]);
  const activities = ref<Activity[]>([]);
  const upcomingEvents = ref<UpcomingEvent[]>([]);

  // Track pending leave IDs currently being approved/declined to prevent double-submit (AC-13)
  const inFlightLeaveIds = ref<number[]>([]);

  const pendingLeaveCount = computed(() => {
    if (Array.isArray(pendingLeaves.value)) {
      return pendingLeaves.value.filter((l) => l.status === 0).length;
    }
    return metrics.value.pendingLeaves || 0;
  });

  function isLeaveActionLoading(id: number): boolean {
    return inFlightLeaveIds.value.includes(id);
  }

  async function fetchDashboard(targetYear?: number): Promise<void> {
    try {
      const yearToFetch = targetYear !== undefined ? targetYear : selectedYear.value;
      const data = await api.getDashboardSummary({ year: yearToFetch });
      if (!data) return;

      if (data.selectedYear) {
        selectedYear.value = Number(data.selectedYear);
      }
      if (Array.isArray(data.availableYears)) {
        availableYears.value = data.availableYears;
      }
      if (data.metrics) {
        metrics.value = { ...data.metrics };
      }
      if (data.alerts) {
        alerts.value = { ...data.alerts };
      }
      if (data.formattedPeriod) {
        formattedPeriod.value = data.formattedPeriod;
      }
      if (Array.isArray(data.headcountChart)) {
        headcountChart.value = data.headcountChart;
      }
      if (Array.isArray(data.departments)) {
        departments.value = data.departments;
      }
      if (Array.isArray(data.pendingLeaves)) {
        pendingLeaves.value = data.pendingLeaves;
      }
      if (Array.isArray(data.activities)) {
        activities.value = data.activities;
      }
      if (Array.isArray(data.upcomingEvents)) {
        upcomingEvents.value = data.upcomingEvents;
      }
    } catch (error) {
      console.error('Failed to load HR dashboard data:', error);
    } finally {
      isLoading.value = false;
      lastUpdated.value = new Date();
    }
  }

  async function setYear(year: number): Promise<void> {
    selectedYear.value = year;
    isRefreshing.value = true;
    try {
      await fetchDashboard(year);
    } finally {
      isRefreshing.value = false;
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

  async function approveLeave(id: number): Promise<{ success: boolean; message?: string }> {
    if (inFlightLeaveIds.value.includes(id)) return { success: false };
    inFlightLeaveIds.value.push(id);

    try {
      const res = await api.approveLeave(id);
      if (res?.success) {
        pendingLeaves.value = pendingLeaves.value.filter((l) => l.id !== id);
        metrics.value.pendingLeaves = Math.max(0, (metrics.value.pendingLeaves || 1) - 1);
        if (alerts.value.overdueLeaveCount > 0) {
          alerts.value.overdueLeaveCount = Math.max(0, alerts.value.overdueLeaveCount - 1);
          alerts.value.hasAlerts =
            alerts.value.overdueLeaveCount > 0 ||
            alerts.value.upcomingRegularizationCount > 0 ||
            alerts.value.upcomingEventCount > 0;
        }
        return { success: true, message: res.message };
      }
      return { success: false, message: res?.message || 'Failed to approve leave.' };
    } catch (error: any) {
      console.error('Error approving leave:', error);
      return { success: false, message: error?.message || 'Approval error.' };
    } finally {
      inFlightLeaveIds.value = inFlightLeaveIds.value.filter((itemId) => itemId !== id);
    }
  }

  async function declineLeave(id: number): Promise<{ success: boolean; message?: string }> {
    if (inFlightLeaveIds.value.includes(id)) return { success: false };
    inFlightLeaveIds.value.push(id);

    try {
      const res = await api.declineLeave(id);
      if (res?.success) {
        pendingLeaves.value = pendingLeaves.value.filter((l) => l.id !== id);
        metrics.value.pendingLeaves = Math.max(0, (metrics.value.pendingLeaves || 1) - 1);
        if (alerts.value.overdueLeaveCount > 0) {
          alerts.value.overdueLeaveCount = Math.max(0, alerts.value.overdueLeaveCount - 1);
          alerts.value.hasAlerts =
            alerts.value.overdueLeaveCount > 0 ||
            alerts.value.upcomingRegularizationCount > 0 ||
            alerts.value.upcomingEventCount > 0;
        }
        return { success: true, message: res.message };
      }
      return { success: false, message: res?.message || 'Failed to decline leave.' };
    } catch (error: any) {
      console.error('Error declining leave:', error);
      return { success: false, message: error?.message || 'Decline error.' };
    } finally {
      inFlightLeaveIds.value = inFlightLeaveIds.value.filter((itemId) => itemId !== id);
    }
  }

  onMounted(() => {
    fetchDashboard();
  });

  return {
    isLoading,
    isRefreshing,
    lastUpdated,
    formattedPeriod,
    selectedYear,
    availableYears,
    metrics,
    alerts,
    headcountChart,
    departments,
    pendingLeaves,
    activities,
    upcomingEvents,
    pendingLeaveCount,
    inFlightLeaveIds,
    isLeaveActionLoading,
    setYear,
    refresh,
    approveLeave,
    declineLeave,
  };
}
