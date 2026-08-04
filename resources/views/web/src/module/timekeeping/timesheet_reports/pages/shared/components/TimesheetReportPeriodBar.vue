<template>
  <div
    class="px-5 py-4 border-b border-slate-100 dark:border-slate-700/80 bg-slate-50/50 dark:bg-slate-900/10 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
    <!-- Left: title + row count -->
    <div class="flex items-center gap-2 shrink-0">
      <h5 class="text-xs font-black text-slate-800 dark:text-white uppercase tracking-wider">
        {{ label }}
      </h5>
      <span
        class="inline-flex items-center gap-1 bg-blue-500/10 dark:bg-blue-500/15 text-blue-700 dark:text-blue-400 px-2 py-0.5 rounded-lg text-[10px] font-black font-mono">
        <i class="mdi mdi-format-list-bulleted-square text-xs"></i>
        {{ rowCount }} rows
      </span>
    </div>

    <!-- Right: pay period selector -->
    <div class="flex items-center gap-2 w-full sm:w-auto">
      <span v-if="period.tk_process_status == 1"
        class="hidden sm:inline-flex items-center gap-1 text-[10px] font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider shrink-0">
        <i class="mdi mdi-lock text-xs"></i>
        Locked
      </span>
      <div class="w-full sm:w-72">
        <CSelect :modelValue="period.id != null ? String(period.id) : ''"
          @update:modelValue="(val: string) => $emit('select-period', val)" :options="payPeriodOptions"
          placeholder="Select Pay Period" :searchable="true" :clearable="false" />
      </div>
      <button type="button" @click="$emit('reload')" title="Reload current period"
        class="h-10 w-10 shrink-0 flex items-center justify-center rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-500 dark:text-slate-400 hover:text-blue-600 dark:hover:text-blue-400 hover:border-blue-300 dark:hover:border-blue-700 transition-colors cursor-pointer">
        <i class="mdi mdi-reload text-base"></i>
      </button>
    </div>
  </div>
</template>

<script setup lang="ts">
import type { ReportPeriod, FilterOption } from '../types/types.timesheet_reports';

defineProps<{
  period: ReportPeriod;
  payPeriodOptions: FilterOption[];
  rowCount: number;
  label: string;
}>();

defineEmits(['select-period', 'reload']);
</script>

<style scoped></style>
