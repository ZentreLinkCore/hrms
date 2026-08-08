import { ref, onMounted, computed } from 'vue';
import { useDashboardApi } from '../api/dashboard.api';
import type { DashboardSummary, ApprovalQueueItem } from '../types/types.dashboard';

function isHtmlResponse(value: unknown): boolean {
  if (typeof value !== 'string') return false;
  const trimmed = value.trimStart();
  return trimmed.startsWith('<!DOCTYPE') || trimmed.startsWith('<html');
}

function extractObject<T>(payload: unknown): T | null {
  if (payload == null || isHtmlResponse(payload)) return null;
  if (typeof payload === 'object' && !Array.isArray(payload)) return payload as T;
  return null;
}

export function useDashboard() {
  const api = useDashboardApi();

  const isLoading = ref<boolean>(false);
  const isRefreshing = ref<boolean>(false);
  const lastUpdated = ref<Date>(new Date());
  const summary = ref<DashboardSummary | null>(null);

  // Filters for approval queue
  const queueSearchQuery = ref<string>('');
  const queueCategoryFilter = ref<string>('all');

  // Computed data slices from summary envelope
  const period = computed(() => summary.value?.period ?? null);
  const asOf = computed(() => summary.value?.asOf ?? null);
  const closing = computed(() => summary.value?.closing ?? null);
  const attendance = computed(() => summary.value?.attendance ?? null);
  const queueCounts = computed(() => summary.value?.queueCounts ?? null);
  const approvalQueue = computed(() => summary.value?.approvalQueue ?? []);
  const clockedIn = computed(() => summary.value?.clockedIn ?? []);
  const alerts = computed(() => summary.value?.alerts ?? null);
  const roster = computed(() => summary.value?.roster ?? null);
  const holidays = computed(() => summary.value?.holidays ?? []);
  const activity = computed(() => summary.value?.activity ?? []);

  const formattedPeriodLabel = computed(() => period.value?.label ?? 'Loading period…');

  const filteredApprovalQueue = computed<ApprovalQueueItem[]>(() => {
    const list = approvalQueue.value;
    return list.filter((item) => {
      const matchesSearch =
        !queueSearchQuery.value ||
        item.employeeName?.toLowerCase().includes(queueSearchQuery.value.toLowerCase()) ||
        item.empId?.toLowerCase().includes(queueSearchQuery.value.toLowerCase()) ||
        item.docNumber?.toLowerCase().includes(queueSearchQuery.value.toLowerCase()) ||
        item.remarks?.toLowerCase().includes(queueSearchQuery.value.toLowerCase());

      const matchesCategory =
        queueCategoryFilter.value === 'all' || item.category === queueCategoryFilter.value;

      return matchesSearch && matchesCategory;
    });
  });

  const pendingTotal = computed(() => queueCounts.value?.pending ?? approvalQueue.value.length);

  async function fetchSummary(params: Record<string, any> = {}): Promise<void> {
    isLoading.value = true;
    try {
      const data = extractObject<DashboardSummary>(await api.getSummary(params));
      if (data) {
        summary.value = data;
      }
    } catch (error) {
      console.error('[TimekeepingDashboard] Error loading summary data:', error);
    } finally {
      isLoading.value = false;
      lastUpdated.value = new Date();
    }
  }

  async function refresh(params: Record<string, any> = {}): Promise<void> {
    isRefreshing.value = true;
    try {
      await fetchSummary(params);
    } finally {
      isRefreshing.value = false;
    }
  }

  onMounted(() => {
    fetchSummary();
  });

  return {
    isLoading,
    isRefreshing,
    lastUpdated,
    summary,
    period,
    asOf,
    closing,
    attendance,
    queueCounts,
    approvalQueue,
    filteredApprovalQueue,
    pendingTotal,
    clockedIn,
    alerts,
    roster,
    holidays,
    activity,
    formattedPeriodLabel,
    queueSearchQuery,
    queueCategoryFilter,
    fetchSummary,
    refresh
  };
}
