<template>
  <div
    v-if="checkpoint?.hasActiveCheckpoint"
    class="bg-gradient-to-r from-amber-500/10 via-orange-500/5 to-transparent dark:from-amber-950/40 dark:via-orange-950/20 border border-amber-300/70 dark:border-amber-700/60 rounded-xl p-5 shadow-sm relative overflow-hidden mb-5"
  >
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
      <div class="flex items-start gap-3.5">
        <div class="p-2.5 rounded-xl bg-amber-500 text-white shrink-0 shadow-sm mt-0.5">
          <svg class="w-6 h-6 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
          </svg>
        </div>
        <div>
          <div class="flex items-center gap-2">
            <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded text-xs font-bold uppercase tracking-wider bg-amber-200 dark:bg-amber-900/80 text-amber-900 dark:text-amber-200">
              Checkpoint Saved
            </span>
            <span class="text-xs text-slate-500 dark:text-slate-400">
              Task: {{ checkpoint.taskType }}
            </span>
          </div>
          <h3 class="text-base font-bold text-slate-900 dark:text-white mt-1">
            Active Payroll Processing Checkpoint Found
          </h3>
          <p class="text-xs text-slate-600 dark:text-slate-300 mt-0.5">
            Calculation interrupted at record {{ checkpoint.processedCount.toLocaleString() }} of {{ checkpoint.totalRecords.toLocaleString() }} ({{ checkpoint.progressPct }}% completed).
          </p>
        </div>
      </div>

      <div class="flex items-center gap-3 self-end sm:self-center shrink-0">
        <button
          type="button"
          class="inline-flex items-center gap-2 px-4 py-2.5 text-xs font-bold text-white bg-gradient-to-r from-amber-600 to-orange-600 hover:from-amber-700 hover:to-orange-700 rounded-lg shadow-sm hover:shadow transition-all duration-200 active:scale-95"
          @click="$emit('resume')"
        >
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z" />
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
          </svg>
          <span>Continue Processing</span>
        </button>
      </div>
    </div>

    <!-- Progress bar -->
    <div class="w-full bg-slate-200/80 dark:bg-slate-700/80 rounded-full h-2 mt-4 overflow-hidden">
      <div
        class="bg-gradient-to-r from-amber-500 to-orange-500 h-2 rounded-full transition-all duration-500"
        :style="{ width: `${checkpoint.progressPct}%` }"
      ></div>
    </div>
  </div>
</template>

<script setup lang="ts">
import type { ProcessingCheckpointSummary } from '../types/types.dashboard';

defineProps<{
  checkpoint: ProcessingCheckpointSummary | null;
}>();

defineEmits<{
  (e: 'resume'): void;
}>();
</script>
