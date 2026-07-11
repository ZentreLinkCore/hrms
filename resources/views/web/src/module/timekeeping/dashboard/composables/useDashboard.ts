import { ref, onMounted, computed } from 'vue';
import { useDashboardApi } from '../api/dashboard.api';
import type {
  DashboardMetrics,
  ApprovalQueueItem,
  ClockedInEmployee,
  UrgentAlert,
  TeamShift,
  DashboardData,
  GenericActionResponse
} from '../types/types.dashboard';

const MOCK_METRICS: DashboardMetrics = {
  pendingShifts: 14,
  attendanceAdjustments: 6,
  unresolvedDiscrepancies: 3,
  clockedIn: 4
};

const MOCK_FORMATTED_PERIOD = 'Jun 16 – Jun 30, 2026';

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

export function useDashboard() {
  const apiRequest = useDashboardApi();

  const isLoading = ref<boolean>(false);
  const isRefreshing = ref<boolean>(false);
  const lastUpdated = ref<Date>(new Date());
  const formattedPeriod = ref<string>(MOCK_FORMATTED_PERIOD);

  const metrics = ref<DashboardMetrics>({ ...MOCK_METRICS });
  const approvalQueue = ref<ApprovalQueueItem[]>([]);
  const clockedIn = ref<ClockedInEmployee[]>([]);
  const alerts = ref<UrgentAlert[]>([]);
  const shifts = ref<TeamShift[]>([]);

  const selectedDate = ref<string>('2026-06-19');
  const searchQuery = ref<string>('');
  const selectedFilterType = ref<string>('all');

  const pendingTotal = computed<number>(() => approvalQueue.value.length);

  const queueBreakdown = computed(() => {
    const list = Array.isArray(approvalQueue.value) ? approvalQueue.value : [];
    return {
      shiftSwaps: list.filter((i) => i.requestType?.includes('Shift Swap')).length,
      adjustments: list.filter((i) => i.requestType === 'Missed Punch-In').length,
      overtime: list.filter((i) => i.requestType === 'Overtime Request').length
    };
  });

  const filteredQueue = computed<ApprovalQueueItem[]>(() => {
    const list = Array.isArray(approvalQueue.value) ? approvalQueue.value : [];
    return list.filter((item) => {
      const matchesSearch =
        !searchQuery.value ||
        item.employeeName?.toLowerCase().includes(searchQuery.value.toLowerCase()) ||
        item.employeeTitle?.toLowerCase().includes(searchQuery.value.toLowerCase()) ||
        item.details?.toLowerCase().includes(searchQuery.value.toLowerCase());
      const matchesType = selectedFilterType.value === 'all' || item.requestType === selectedFilterType.value;
      return matchesSearch && matchesType;
    });
  });

  const enrichedMetrics = computed<DashboardMetrics>(() => ({
    ...metrics.value,
    clockedIn: Array.isArray(clockedIn.value) ? clockedIn.value.length : metrics.value.clockedIn
  }));

  async function fetchDashboardData(): Promise<void> {
    isLoading.value = true;
    try {
      const data = extractObject<DashboardData>(await apiRequest.getDashboardData());
      if (!data) return;

      if (data.metrics) {
        metrics.value = { 
          ...metrics.value, 
          ...data.metrics 
        };
      }
      if (data.formattedPeriod) formattedPeriod.value = data.formattedPeriod;

      const queue = extractArray<ApprovalQueueItem>(data.approvalQueue);
      if (queue) approvalQueue.value = queue;

      const active = extractArray<ClockedInEmployee>(data.clockedIn);
      if (active) clockedIn.value = active;

      const alertList = extractArray<UrgentAlert>(data.alerts);
      if (alertList) alerts.value = alertList;

      const shiftList = extractArray<TeamShift>(data.shifts);
      if (shiftList) shifts.value = shiftList;
    } catch (error) {
      console.error('Error loading dashboard data:', error);
    } finally {
      isLoading.value = false;
      lastUpdated.value = new Date();
    }
  }

  async function refresh(): Promise<void> {
    isRefreshing.value = true;
    try {
      await fetchDashboardData();
    } finally {
      isRefreshing.value = false;
    }
  }

  async function approveRequest(id: number): Promise<GenericActionResponse> {
    try {
      const res = await apiRequest.approveRequest(id);
      if (res?.success) {
        const req = approvalQueue.value.find((r) => r.id === id);
        if (req?.requestType === 'Shift Swap' || req?.requestType?.includes('Shift Swap')) {
          metrics.value.pendingShifts = Math.max(0, metrics.value.pendingShifts - 1);
        } else if (req?.requestType === 'Missed Punch-In') {
          metrics.value.attendanceAdjustments = Math.max(0, metrics.value.attendanceAdjustments - 1);
        }
        approvalQueue.value = approvalQueue.value.filter((r) => r.id !== id);
        return { success: true, employeeName: req?.employeeName };
      }
    } catch (error) {
      console.error(error);
    }
    return { success: false };
  }

  async function rejectRequest(id: number): Promise<GenericActionResponse> {
    try {
      const res = await apiRequest.rejectRequest(id);
      if (res?.success) {
        const req = approvalQueue.value.find((r) => r.id === id);
        if (req?.requestType === 'Shift Swap' || req?.requestType?.includes('Shift Swap')) {
          metrics.value.pendingShifts = Math.max(0, metrics.value.pendingShifts - 1);
        } else if (req?.requestType === 'Missed Punch-In') {
          metrics.value.attendanceAdjustments = Math.max(0, metrics.value.attendanceAdjustments - 1);
        }
        approvalQueue.value = approvalQueue.value.filter((r) => r.id !== id);
        return { success: true, employeeName: req?.employeeName };
      }
    } catch (error) {
      console.error(error);
    }
    return { success: false };
  }

  function resolveAlert(id: number): void {
    alerts.value = alerts.value.filter((a) => a.id !== id);
    metrics.value.unresolvedDiscrepancies = Math.max(0, metrics.value.unresolvedDiscrepancies - 1);
  }

  onMounted(() => {
    fetchDashboardData();
  });

  return {
    isLoading,
    isRefreshing,
    lastUpdated,
    formattedPeriod,
    metrics,
    enrichedMetrics,
    approvalQueue,
    filteredQueue,
    pendingTotal,
    queueBreakdown,
    clockedIn,
    alerts,
    shifts,
    selectedDate,
    searchQuery,
    selectedFilterType,
    fetchDashboardData,
    refresh,
    approveRequest,
    rejectRequest,
    resolveAlert
  };
}
