<template>
  <div class="space-y-4">
    <div class="flex items-center justify-between pb-2 border-b border-slate-100 dark:border-slate-800">
      <h4 class="text-xs font-black uppercase text-slate-800 dark:text-white tracking-wider">File Audit Trail</h4>
      <span class="px-1.5 py-0.5 rounded bg-slate-100 dark:bg-slate-900 text-slate-500 font-extrabold text-[8px] tracking-wider uppercase">Audit Log</span>
    </div>

    <!-- Timeline list -->
    <div class="relative pl-3 border-l-2 border-slate-100 dark:border-slate-800 space-y-5 py-1 text-xs">
      <div v-for="log in auditTrail" :key="log.id" class="relative pl-4">
        <!-- Marker point -->
        <span class="absolute w-2 h-2 rounded-full bg-blue-500 left-[-17px] top-[3.5px] border border-white dark:border-slate-800"></span>

        <!-- Header -->
        <div class="flex items-center justify-between flex-wrap gap-1">
          <span class="font-extrabold text-slate-800 dark:text-slate-200 text-[11px] uppercase tracking-wide">
            {{ log.action }}
          </span>
          <span class="text-[9px] text-slate-400 dark:text-slate-500 font-bold uppercase">
            {{ formatTimestamp(log.timestamp) }}
          </span>
        </div>

        <!-- Actor and remarks -->
        <div class="mt-1 text-[11px] text-slate-600 dark:text-slate-400">
          <span>By <span class="font-semibold text-slate-700 dark:text-slate-300">{{ log.user }}</span></span>
          <p v-if="log.remarks" class="italic mt-1 pl-2 border-l border-slate-250 dark:border-slate-700">
            "{{ log.remarks }}"
          </p>
        </div>
      </div>

      <!-- Empty state -->
      <div v-if="auditTrail.length === 0" class="text-center py-8 text-slate-400">
        <i class="mdi mdi-timeline-text-outline text-3xl opacity-35"></i>
        <p class="font-bold mt-1 uppercase text-[9px] tracking-wider">No history logged yet</p>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import type { AuditTrailItem } from "../types/types.finalpay_processing";

defineProps({
  auditTrail: {
    type: Array as () => AuditTrailItem[],
    required: true
  }
});

function formatTimestamp(ts?: string) {
  if (!ts) return "-";
  // Replace dash with slashes for legacy Safari compatibility
  const normalizedTs = ts.includes('-') && !ts.includes('T') ? ts.replace(/-/g, '/') : ts;
  return new Date(normalizedTs).toLocaleDateString(undefined, {
    month: "short",
    day: "numeric",
    hour: "2-digit",
    minute: "2-digit"
  });
}
</script>
