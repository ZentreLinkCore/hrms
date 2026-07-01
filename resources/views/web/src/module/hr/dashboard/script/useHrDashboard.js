import { ref, computed, onMounted } from 'vue';
import { useApiRequest } from './useApiRequest';

const MOCK_METRICS = {
  totalEmployees: 1284,
  openPositions: 23,
  pendingLeaves: 18,
  attendanceRate: 94.2,
  newHiresYtd: 104,
  growthYoy: 8.8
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

export function useHrDashboard() {
  const api = useApiRequest();

  const isLoading = ref(false);
  const isRefreshing = ref(false);
  const lastUpdated = ref(new Date());
  const formattedPeriod = ref('Jun 16 – Jun 30, 2026');

  const metrics = ref({ ...MOCK_METRICS });
  const headcountChart = ref([]);
  const departments = ref([]);
  const pendingLeaves = ref([]);
  const activities = ref([]);
  const upcomingEvents = ref([]);

  const pendingLeaveCount = computed(() =>
    Array.isArray(pendingLeaves.value)
      ? pendingLeaves.value.filter((l) => l.status === 0).length
      : metrics.value.pendingLeaves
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

      const leaves = extractArray(data.pendingLeaves);
      if (leaves) pendingLeaves.value = leaves;

      const acts = extractArray(data.activities);
      if (acts) activities.value = acts;

      const events = extractArray(data.upcomingEvents);
      if (events) upcomingEvents.value = events;
    } catch (error) {
      console.error('Error loading HR dashboard:', error);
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

  async function approveLeave(id) {
    try {
      const res = await api.approveLeave(id);
      if (res?.success) {
        pendingLeaves.value = pendingLeaves.value.filter((l) => l.id !== id);
        metrics.value.pendingLeaves = Math.max(0, metrics.value.pendingLeaves - 1);
        return { success: true };
      }
    } catch (error) {
      console.error(error);
    }
    return { success: false };
  }

  async function declineLeave(id) {
    try {
      const res = await api.declineLeave(id);
      if (res?.success) {
        pendingLeaves.value = pendingLeaves.value.filter((l) => l.id !== id);
        metrics.value.pendingLeaves = Math.max(0, metrics.value.pendingLeaves - 1);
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
    pendingLeaves,
    activities,
    upcomingEvents,
    pendingLeaveCount,
    refresh,
    approveLeave,
    declineLeave
  };
}
