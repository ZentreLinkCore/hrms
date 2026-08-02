<template>
  <div v-if="checkpoint"
    class="relative bg-gradient-to-r from-amber-500/10 via-cyan-500/10 to-teal-500/10 dark:from-amber-950/30 dark:via-cyan-950/30 dark:to-teal-950/30 border border-amber-300/80 dark:border-amber-700/60 rounded-2xl p-4 md:p-5 shadow-sm transition-all duration-300">
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">

      <!-- Left Side: Status Icon, Title & Details -->
      <div class="flex items-start gap-3.5 min-w-0">
        <!-- Animated Restore / Checkpoint Icon -->
        <div
          class="w-10 h-10 rounded-xl bg-gradient-to-br from-amber-500 to-cyan-600 text-white flex items-center justify-center shrink-0 shadow-md shadow-cyan-500/20">
          <i class="mdi mdi-restore text-xl animate-pulse"></i>
        </div>

        <div class="min-w-0 grow">
          <div class="flex flex-wrap items-center gap-2">
            <h4 class="text-xs font-black text-slate-800 dark:text-white uppercase tracking-wider">
              Unfinished Run Detected
            </h4>
            <span
              class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-amber-500/15 text-amber-700 dark:text-amber-300 text-[10px] font-black uppercase tracking-wider">
              <i class="mdi mdi-pause-circle text-xs"></i>
              Interrupted at {{ checkpoint.progress_pct }}%
            </span>
          </div>

          <p class="text-xs font-medium text-slate-600 dark:text-slate-300 mt-1 leading-relaxed">
            A previous calculation task was interrupted before completion. You can resume processing from the last saved checkpoint
            <strong>({{ checkpoint.processed_count }} of {{ checkpoint.total_records }} completed)</strong> or discard it to start fresh.
          </p>

          <!-- Metrics badges -->
          <div class="flex flex-wrap items-center gap-2 mt-2.5">
            <span class="inline-flex items-center gap-1.5 text-[10px] font-bold text-slate-500 dark:text-slate-400 bg-white/70 dark:bg-slate-800/80 px-2.5 py-1 rounded-lg border border-slate-200/60 dark:border-slate-700 font-mono">
              <i class="mdi mdi-check-circle-outline text-emerald-500"></i>
              Completed: {{ checkpoint.processed_count }}
            </span>

            <span class="inline-flex items-center gap-1.5 text-[10px] font-bold text-slate-500 dark:text-slate-400 bg-white/70 dark:bg-slate-800/80 px-2.5 py-1 rounded-lg border border-slate-200/60 dark:border-slate-700 font-mono">
              <i class="mdi mdi-clock-outline text-amber-500"></i>
              Remaining: {{ checkpoint.total_records - checkpoint.processed_count }}
            </span>

            <span v-if="checkpoint.last_processed_id" class="inline-flex items-center gap-1.5 text-[10px] font-bold text-slate-500 dark:text-slate-400 bg-white/70 dark:bg-slate-800/80 px-2.5 py-1 rounded-lg border border-slate-200/60 dark:border-slate-700 font-mono">
              <i class="mdi mdi-account-check-outline text-cyan-500"></i>
              Last Record: {{ checkpoint.last_processed_id }}
            </span>
          </div>
        </div>
      </div>

      <!-- Right Side: Action Buttons -->
      <div class="flex flex-wrap items-center gap-2.5 shrink-0 md:self-center">
        <!-- Discard Button -->
        <button type="button" @click="$emit('discard')"
          class="h-10 px-4 rounded-xl border border-slate-300 dark:border-slate-700 bg-white/80 dark:bg-slate-800/80 hover:bg-slate-100 dark:hover:bg-slate-700 text-slate-600 dark:text-slate-300 text-xs font-bold transition-all duration-200 flex items-center gap-1.5 cursor-pointer">
          <i class="mdi mdi-delete-outline text-base text-slate-400"></i>
          <span>Discard & Start Fresh</span>
        </button>

        <!-- Continue Process Primary Action Button -->
        <button type="button" @click="$emit('resume')"
          class="h-10 px-5 rounded-xl bg-gradient-to-r from-cyan-600 to-teal-600 hover:from-cyan-500 hover:to-teal-500 text-white text-xs font-black tracking-wider uppercase flex items-center gap-2 shadow-md shadow-cyan-500/20 hover:shadow-lg hover:shadow-cyan-500/30 transition-all duration-200 cursor-pointer">
          <i class="mdi mdi-play-circle text-base animate-pulse"></i>
          <span>Continue Process ({{ checkpoint.progress_pct }}%)</span>
        </button>
      </div>

    </div>

    <!-- Progress bar track -->
    <div class="w-full bg-slate-200 dark:bg-slate-700/80 rounded-full h-1.5 mt-3.5 overflow-hidden">
      <div class="bg-gradient-to-r from-amber-500 via-cyan-500 to-teal-500 h-1.5 rounded-full transition-all duration-500"
        :style="{ width: `${checkpoint.progress_pct}%` }"></div>
    </div>
  </div>
</template>

<script setup lang="ts">
import type { ProcessingCheckpointData } from '../types/types.checkpoint';

defineProps<{
  checkpoint: ProcessingCheckpointData | null;
}>();

defineEmits<{
  (e: 'resume'): void;
  (e: 'discard'): void;
}>();
</script>
