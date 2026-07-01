import { ref, onMounted, computed } from 'vue';
import { useApiRequest } from './useApiRequest';

const MOCK_METRICS = {
  pendingShifts: 14,
  attendanceAdjustments: 6,
  unresolvedDiscrepancies: 3,
  clockedIn: 4
};

const MOCK_FORMATTED_PERIOD = 'Jun 16 – Jun 30, 2026';

function isHtmlResponse(value) {
  if (typeof value !== 'string') return false;
  const trimmed = value.trimStart();
  return trimmed.startsWith('<!DOCTYPE') || trimmed.startsWith('<html');
}

function extractArray(payload) {
  if (payload == null || isHtmlResponse(payload)) return null;
  if (Array.isArray(payload)) return payload;
  if (typeof payload === 'object' && Array.isArray(payload.data)) return payload.data;
  return null;
}

function extractObject(payload) {
  if (payload == null || isHtmlResponse(payload)) return null;
  if (typeof payload === 'object' && !Array.isArray(payload)) return payload;
  return null;
}

export function useDashboard() {
  const apiRequest = useApiRequest();

  const isLoading = ref(false);
  const isRefreshing = ref(false);
  const lastUpdated = ref(new Date());
  const formattedPeriod = ref(MOCK_FORMATTED_PERIOD);

  const metrics = ref({ ...MOCK_METRICS });
  const approvalQueue = ref([]);
  const clockedIn = ref([]);
  const alerts = ref([]);
  const shifts = ref([]);

  const selectedDate = ref('2026-06-19');
  const searchQuery = ref('');
  const selectedFilterType = ref('all');

  const pendingTotal = computed(() => approvalQueue.value.length);

  const queueBreakdown = computed(() => {
    const list = Array.isArray(approvalQueue.value) ? approvalQueue.value : [];
    return {
      shiftSwaps: list.filter((i) => i.requestType?.includes('Shift Swap')).length,
      adjustments: list.filter((i) => i.requestType === 'Missed Punch-In').length,
      overtime: list.filter((i) => i.requestType === 'Overtime Request').length
    };
  });

  const filteredQueue = computed(() => {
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

  const enrichedMetrics = computed(() => ({
    ...metrics.value,
    clockedIn: Array.isArray(clockedIn.value) ? clockedIn.value.length : metrics.value.clockedIn
  }));

  async function fetchDashboardData() {
    isLoading.value = true;
    try {
      const data = extractObject(await apiRequest.getDashboardData());
      if (!data) return;

      if (data.metrics) metrics.value = { ...metrics.value, ...data.metrics };
      if (data.formattedPeriod) formattedPeriod.value = data.formattedPeriod;

      const queue = extractArray(data.approvalQueue);
      if (queue) approvalQueue.value = queue;

      const active = extractArray(data.clockedIn);
      if (active) clockedIn.value = active;

      const alertList = extractArray(data.alerts);
      if (alertList) alerts.value = alertList;

      const shiftList = extractArray(data.shifts);
      if (shiftList) shifts.value = shiftList;
    } catch (error) {
      console.error('Error loading dashboard data:', error);
    } finally {
      isLoading.value = false;
      lastUpdated.value = new Date();
    }
  }

  async function refresh() {
    isRefreshing.value = true;
    try {
      await fetchDashboardData();
    } finally {
      isRefreshing.value = false;
    }
  }

  async function approveRequest(id) {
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

  async function rejectRequest(id) {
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

  function resolveAlert(id) {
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
