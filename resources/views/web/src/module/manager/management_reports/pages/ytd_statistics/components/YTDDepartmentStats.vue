<template>
  <div class="bg-white dark:bg-slate-800 rounded-2xl p-5 md:p-6 border border-slate-200/70 dark:border-slate-700/80 shadow-xs flex flex-col space-y-4">
    <div>
      <h3 class="text-sm font-black uppercase tracking-wider text-slate-800 dark:text-white flex items-center gap-2">
        <i class="mdi mdi-domain text-teal-600 dark:text-teal-400 text-base"></i>
        <span>Department Head-to-Head Comparison</span>
      </h3>
      <p class="text-xs text-slate-400 dark:text-slate-500 mt-0.5">
        Overview of attendance and punctuality across organizational divisions.
      </p>
    </div>

    <div v-if="departments && departments.length > 0" class="space-y-4 flex-1 flex flex-col justify-around">
      <div
        v-for="dept in departments"
        :key="dept.name"
        class="p-3.5 rounded-xl bg-slate-50/60 dark:bg-slate-900/30 border border-slate-200/60 dark:border-slate-800/80 space-y-2"
      >
        <!-- Department Header & Rate -->
        <div class="flex justify-between items-center text-xs font-bold">
          <span class="text-slate-800 dark:text-slate-200 flex items-center gap-2">
            <span class="w-2 h-2 rounded-full bg-teal-500"></span>
            <span>{{ dept.name }}</span>
            <span class="text-[10px] font-normal text-slate-400 font-mono">({{ dept.members }} members)</span>
          </span>
          <span
            :class="[
              dept.rate >= 95 ? 'text-teal-600 dark:text-teal-400' : dept.rate >= 90 ? 'text-amber-600 dark:text-amber-400' : 'text-rose-600 dark:text-rose-400',
              'font-black text-xs'
            ]"
          >
            {{ dept.rate }}% Attendance
          </span>
        </div>

        <!-- Progress Bar -->
        <div class="w-full bg-slate-200/70 dark:bg-slate-700/60 rounded-full h-2 overflow-hidden">
          <div
            :class="[
              dept.rate >= 95 ? 'bg-teal-500' : dept.rate >= 90 ? 'bg-amber-500' : 'bg-rose-500',
              'h-2 rounded-full transition-all duration-500'
            ]"
            :style="{ width: `${Math.min(100, Math.max(0, dept.rate))}%` }"
          ></div>
        </div>

        <!-- Metrics Footer -->
        <div class="flex flex-wrap items-center gap-3 text-[10px] text-slate-500 dark:text-slate-400 pt-0.5">
          <span>Lates: <strong class="text-rose-500 font-bold">{{ dept.lates }}</strong></span>
          <span>•</span>
          <span>Undertime: <strong class="text-amber-500 font-bold">{{ dept.undertime }}h</strong></span>
          <span>•</span>
          <span>Absences: <strong class="text-slate-700 dark:text-slate-300 font-bold">{{ dept.absences }}</strong></span>
        </div>
      </div>
    </div>

    <!-- Empty State if no department stats -->
    <div v-else class="p-8 text-center text-slate-400 dark:text-slate-500 text-xs">
      <i class="mdi mdi-domain-off text-3xl mb-1 block"></i>
      No department statistics available for this period.
    </div>
  </div>
</template>

<script setup lang="ts">
import type { YTDDepartmentStat } from '../../../types/types.management_reports';

defineProps<{
  departments?: YTDDepartmentStat[];
}>();
</script>
