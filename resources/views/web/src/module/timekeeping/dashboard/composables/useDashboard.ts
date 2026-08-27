import { ref, onMounted, onUnmounted, computed } from 'vue';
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

  // Auto-polling handle for ongoing processing runs
  let pollInterval: ReturnType<typeof setInterval> | null = null;

  function stopPolling() {
    if (pollInterval) {
      clearInterval(pollInterval);
      pollInterval = null;
    }
  }

  function startPollingIfNeeded() {
    stopPolling();
    const pct = summary.value?.closing?.processedPct ?? 0;
    const status = summary.value?.closing?.status ?? 'Open';

    // If cutoff is open and incomplete (< 100%), poll every 3s to reflect live progress
    if (status === 'Open' && pct < 100) {
      pollInterval = setInterval(async () => {
        try {
          const data = extractObject<DashboardSummary>(await api.getSummary({ bust: 1 }));
          if (data) {
            summary.value = data;
            lastUpdated.value = new Date();
            if ((data.closing?.processedPct ?? 0) >= 100 || data.closing?.status === 'Locked') {
              stopPolling();
            }
          }
        } catch {
          // silent error handling during background polling
        }
      }, 3000);
    }
  }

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
  const analytics = computed(() => summary.value?.analytics ?? null);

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
      const data = extractObject<DashboardSummary>(await api.getSummary({ bust: 1, ...params }));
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
      startPollingIfNeeded();
    } finally {
      isRefreshing.value = false;
    }
  }

  onMounted(async () => {
    await fetchSummary();
    startPollingIfNeeded();
  });

  onUnmounted(() => {
    stopPolling();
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
    analytics,
    formattedPeriodLabel,
    queueSearchQuery,
    queueCategoryFilter,
    fetchSummary,
    refresh
  };
}
