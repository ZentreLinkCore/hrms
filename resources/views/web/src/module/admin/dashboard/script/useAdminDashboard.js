import { ref, computed, onMounted } from 'vue';
import { useApiRequest } from './useApiRequest';

const MOCK_METRICS = {
  totalEmployees: 2847,
  activeEmployees: 2712,
  pendingApprovals: 47,
  payrollCost: 18456230,
  newHires: 48,
  attendanceRate: 94.2
};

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

export function useAdminDashboard() {
  const api = useApiRequest();

  const isLoading = ref(false);
  const isRefreshing = ref(false);
  const lastUpdated = ref(new Date());
  const formattedPeriod = ref('Jun 16 – Jun 30, 2026');

  const metrics = ref({ ...MOCK_METRICS });
  const headcountChart = ref([]);
  const departments = ref([]);
  const pendingApprovals = ref([]);
  const activities = ref([]);
  const upcomingEvents = ref([]);
  const insights = ref([]);

  const pendingApprovalCount = computed(() =>
    Array.isArray(pendingApprovals.value)
      ? pendingApprovals.value.filter((a) => a.status === 0).length
      : metrics.value.pendingApprovals
  );

  async function fetchDashboard() {
    isLoading.value = true;
    try {
      const data = extractObject(await api.getDashboardSummary());
      if (!data) return;

      if (data.metrics) metrics.value = { ...metrics.value, ...data.metrics };
      if (data.formattedPeriod) formattedPeriod.value = data.formattedPeriod;

      const chart = extractArray(data.headcountChart);
      if (chart) headcountChart.value = chart;

      const depts = extractArray(data.departments);
      if (depts) departments.value = depts;

      const pending = extractArray(data.pendingApprovals);
      if (pending) pendingApprovals.value = pending;

      const acts = extractArray(data.activities);
      if (acts) activities.value = acts;

      const events = extractArray(data.upcomingEvents);
      if (events) upcomingEvents.value = events;

      const ins = extractArray(data.insights);
      if (ins) insights.value = ins;
    } catch (error) {
      console.error('Error loading admin dashboard:', error);
    } finally {
      isLoading.value = false;
      lastUpdated.value = new Date();
    }
  }

  async function refresh() {
    isRefreshing.value = true;
    try {
      await fetchDashboard();
    } finally {
      isRefreshing.value = false;
    }
  }

  async function approveItem(id) {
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

  async function declineItem(id) {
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
