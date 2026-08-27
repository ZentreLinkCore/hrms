import { computed, onMounted, ref } from 'vue';
import { useAiHealthApi } from '../api/ai_health.api';
import type { AiHealth } from '../types/types.ai_health';

/** The endpoint caps the range at 90 days; keep the default well inside it. */
const DEFAULT_RANGE_DAYS = 7;

const toDateInput = (date: Date): string => date.toISOString().slice(0, 10);

export function useAiHealth() {
  const api = useAiHealthApi();

  const isLoading = ref<boolean>(false);
  const errorMessage = ref<string>('');
  const health = ref<AiHealth | null>(null);

  const today = new Date();
  const weekAgo = new Date(today);
  weekAgo.setDate(weekAgo.getDate() - DEFAULT_RANGE_DAYS);

  const startDate = ref<string>(toDateInput(weekAgo));
  const endDate = ref<string>(toDateInput(today));

  const fetchHealth = async (): Promise<void> => {
    isLoading.value = true;
    errorMessage.value = '';

    try {
      health.value = await api.getAiHealth({ start: startDate.value, end: endDate.value });
    } catch (err: any) {
      // The panel exists to make failures visible, so its own failure is shown
      // rather than swallowed into an empty-looking dashboard.
      errorMessage.value = err?.message || 'The AI health data could not be loaded.';
      health.value = null;
    } finally {
      isLoading.value = false;
    }
  };

  const totalFailures = computed<number>(() =>
    Object.values(health.value?.failures_by_code ?? {}).reduce((sum, n) => sum + n, 0)
  );

  const totalDenials = computed<number>(() =>
    Object.values(health.value?.denials_by_tool ?? {}).reduce((sum, n) => sum + n, 0)
  );

  /** Share of turns that failed, as a percentage of total turns. */
  const failureRate = computed<number>(() => {
    const turns = health.value?.total_turns ?? 0;
    if (!turns) return 0;
    return Math.round((totalFailures.value / turns) * 1000) / 10;
  });

  const failuresByCode = computed(() =>
    Object.entries(health.value?.failures_by_code ?? {})
      .map(([code, count]) => ({ code: code || 'unknown', count }))
      .sort((a, b) => b.count - a.count)
  );

  const denialsByTool = computed(() =>
    Object.entries(health.value?.denials_by_tool ?? {})
      .map(([tool, count]) => ({ tool, count }))
      .sort((a, b) => b.count - a.count)
  );

  onMounted(fetchHealth);

  return {
    isLoading,
    errorMessage,
    health,
    startDate,
    endDate,
    fetchHealth,
    totalFailures,
    totalDenials,
    failureRate,
    failuresByCode,
    denialsByTool,
  };
}
