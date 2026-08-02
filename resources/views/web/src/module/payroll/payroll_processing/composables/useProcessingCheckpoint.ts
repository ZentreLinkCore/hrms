import { ref, computed } from 'vue';
import type { ProcessingCheckpointData } from '../types/types.checkpoint';
import { useCheckpointApi } from '../api/checkpoint.api';

export function useProcessingCheckpoint() {
  const checkpointApi = useCheckpointApi();

  const activeCheckpoint = ref<ProcessingCheckpointData | null>(null);
  const isLoadingCheckpoint = ref<boolean>(false);

  const hasActiveCheckpoint = computed(() => {
    return (
      activeCheckpoint.value !== null &&
      (activeCheckpoint.value.status === 'interrupted' || activeCheckpoint.value.status === 'in_progress') &&
      activeCheckpoint.value.processed_count > 0 &&
      activeCheckpoint.value.processed_count < activeCheckpoint.value.total_records
    );
  });

  const progressPercentage = computed(() => {
    if (!activeCheckpoint.value || !activeCheckpoint.value.total_records) return 0;
    return Math.round((activeCheckpoint.value.processed_count / activeCheckpoint.value.total_records) * 100);
  });

  const completedCount = computed(() => activeCheckpoint.value?.processed_count || 0);
  const totalRecordsCount = computed(() => activeCheckpoint.value?.total_records || 0);
  const remainingCount = computed(() => {
    if (!activeCheckpoint.value) return 0;
    return activeCheckpoint.value.total_records - activeCheckpoint.value.processed_count;
  });

  const localStorageKey = (scopeKey: string) => `hrms_active_checkpoint_${scopeKey}`;

  /**
   * Check if an interrupted processing task exists for the given task and scope key.
   * Checks both backend API and local storage fallback.
   */
  async function checkActiveCheckpoint(taskType: string, scopeKey: string) {
    if (!scopeKey) {
      activeCheckpoint.value = null;
      return null;
    }

    isLoadingCheckpoint.value = true;
    try {
      // 1. Try local storage cache for instant offline / page mount detection
      const localCache = localStorage.getItem(localStorageKey(scopeKey));
      if (localCache) {
        try {
          const parsed: ProcessingCheckpointData = JSON.parse(localCache);
          if (parsed && (parsed.status === 'interrupted' || parsed.status === 'in_progress')) {
            activeCheckpoint.value = parsed;
          }
        } catch (_e) {
          localStorage.removeItem(localStorageKey(scopeKey));
        }
      }

      // 2. Fetch ground-truth checkpoint from backend API
      const res = await checkpointApi.getActiveCheckpoint({ task_type: taskType, scope_key: scopeKey });
      if (res && res.checkpoint) {
        activeCheckpoint.value = res.checkpoint;
        localStorage.setItem(localStorageKey(scopeKey), JSON.stringify(res.checkpoint));
      } else if (!localCache) {
        activeCheckpoint.value = null;
      }
    } catch (err) {
      console.error('Failed to check active processing checkpoint', err);
    } finally {
      isLoadingCheckpoint.value = false;
    }
    return activeCheckpoint.value;
  }

  /**
   * Initialize a new checkpoint when a fresh processing run starts.
   */
  async function startCheckpoint(
    taskType: string,
    scopeKey: string,
    allEmpIds: (string | number)[],
    payloadParams: Record<string, any> = {}
  ) {
    const data: ProcessingCheckpointData = {
      task_type: taskType,
      scope_key: scopeKey,
      total_records: allEmpIds.length,
      processed_count: 0,
      progress_pct: 0,
      last_processed_id: null,
      completed_ids: [],
      pending_ids: [...allEmpIds],
      payload_params: payloadParams,
      status: 'in_progress',
      started_at: new Date().toISOString()
    };

    activeCheckpoint.value = data;
    localStorage.setItem(localStorageKey(scopeKey), JSON.stringify(data));

    try {
      const res = await checkpointApi.saveCheckpoint(data);
      if (res && res.checkpoint) {
        activeCheckpoint.value = res.checkpoint;
        localStorage.setItem(localStorageKey(scopeKey), JSON.stringify(res.checkpoint));
      }
    } catch (err) {
      console.error('Failed to initialize checkpoint on backend', err);
    }
  }

  /**
   * Record completion of a processed chunk (e.g. 10 employees) and update progress state.
   */
  async function recordChunkSuccess(chunkEmpIds: (string | number)[], lastProcessedId: string | number) {
    if (!activeCheckpoint.value) return;

    const currentCompleted = new Set(activeCheckpoint.value.completed_ids || []);
    chunkEmpIds.forEach(id => currentCompleted.add(id));

    const completedArray = Array.from(currentCompleted);
    const total = activeCheckpoint.value.total_records;
    const processedCount = completedArray.length;
    const isFinished = processedCount >= total;

    const pendingArray = (activeCheckpoint.value.pending_ids || []).filter(id => !currentCompleted.has(id));

    const updated: ProcessingCheckpointData = {
      ...activeCheckpoint.value,
      completed_ids: completedArray,
      pending_ids: pendingArray,
      processed_count: processedCount,
      progress_pct: Math.round((processedCount / total) * 100),
      last_processed_id: String(lastProcessedId),
      status: isFinished ? 'completed' : 'in_progress',
      last_heartbeat_at: new Date().toISOString(),
      completed_at: isFinished ? new Date().toISOString() : null
    };

    activeCheckpoint.value = updated;
    const key = localStorageKey(updated.scope_key);

    if (isFinished) {
      localStorage.removeItem(key);
    } else {
      localStorage.setItem(key, JSON.stringify(updated));
    }

    try {
      await checkpointApi.saveCheckpoint(updated);
    } catch (err) {
      console.error('Failed to sync chunk checkpoint to server', err);
    }
  }

  /**
   * Mark checkpoint as interrupted if connection drops or page closes during run.
   */
  function markInterrupted() {
    if (activeCheckpoint.value && activeCheckpoint.value.status === 'in_progress') {
      activeCheckpoint.value.status = 'interrupted';
      localStorage.setItem(localStorageKey(activeCheckpoint.value.scope_key), JSON.stringify(activeCheckpoint.value));
    }
  }

  /**
   * Discard/Cancel active checkpoint so user can start fresh from 0%.
   */
  async function discardCheckpoint() {
    if (!activeCheckpoint.value) return;

    const { task_type, scope_key } = activeCheckpoint.value;
    localStorage.removeItem(localStorageKey(scopeKey));
    activeCheckpoint.value = null;

    try {
      await checkpointApi.cancelCheckpoint({ task_type, scope_key });
    } catch (err) {
      console.error('Failed to cancel checkpoint on server', err);
    }
  }

  return {
    activeCheckpoint,
    isLoadingCheckpoint,
    hasActiveCheckpoint,
    progressPercentage,
    completedCount,
    totalRecordsCount,
    remainingCount,
    checkActiveCheckpoint,
    startCheckpoint,
    recordChunkSuccess,
    markInterrupted,
    discardCheckpoint
  };
}
