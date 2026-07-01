import { ref, computed, onMounted } from 'vue';
import { useApiRequest } from './useApiRequest';

const MOCK_METRICS = {
  employeesIncluded: 1284,
  grossPayroll: 18456230,
  netPayroll: 14231890,
  pendingApprovals: 7,
  payrollProgress: 78,
  costChangeMoM: 3.2,
  employeesExcluded: 12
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

export function usePayrollDashboard() {
  const api = useApiRequest();

  const isLoading = ref(false);
  const isRefreshing = ref(false);
  const lastUpdated = ref(new Date());
  const formattedPeriod = ref('Jun 16 – Jun 30, 2026');
  const payrollStatus = ref('in_review');

  const metrics = ref({ ...MOCK_METRICS });
  const payrollChart = ref([]);
  const departments = ref([]);
  const pendingApprovals = ref([]);
  const activities = ref([]);
  const upcomingDates = ref([]);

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
      if (data.payrollStatus) payrollStatus.value = data.payrollStatus;

      const chart = extractArray(data.payrollChart);
      if (chart) payrollChart.value = chart;

      const depts = extractArray(data.departments);
      if (depts) departments.value = depts;

      const pending = extractArray(data.pendingApprovals);
      if (pending) pendingApprovals.value = pending;

      const acts = extractArray(data.activities);
      if (acts) activities.value = acts;

      const dates = extractArray(data.upcomingDates);
      if (dates) upcomingDates.value = dates;
    } catch (error) {
      console.error('Error loading payroll dashboard:', error);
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
