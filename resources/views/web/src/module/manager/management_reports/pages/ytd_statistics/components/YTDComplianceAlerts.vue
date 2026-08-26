<template>
  <div class="bg-white dark:bg-slate-800 rounded-2xl p-5 md:p-6 border border-slate-200/70 dark:border-slate-700/80 shadow-xs space-y-4">
    <div>
      <h3 class="text-sm font-black uppercase tracking-wider text-slate-800 dark:text-white flex items-center gap-2">
        <i class="mdi mdi-shield-alert-outline text-teal-600 dark:text-teal-400 text-base"></i>
        <span>Active Compliance & Policy Alerts</span>
      </h3>
      <p class="text-xs text-slate-400 dark:text-slate-500 mt-0.5">
        Automated management triggers for policy thresholds and attendance compliance.
      </p>
    </div>

    <div v-if="alerts && alerts.length > 0" class="space-y-3">
      <div
        v-for="(alert, index) in alerts"
        :key="index"
        :class="[
          alert.type === 'danger'
            ? 'bg-rose-50/70 dark:bg-rose-950/30 border-rose-200/80 dark:border-rose-900/40 text-rose-900 dark:text-rose-200'
            : alert.type === 'warning'
            ? 'bg-amber-50/70 dark:bg-amber-950/30 border-amber-200/80 dark:border-amber-900/40 text-amber-900 dark:text-amber-200'
            : 'bg-teal-50/70 dark:bg-teal-950/30 border-teal-200/80 dark:border-teal-900/40 text-teal-900 dark:text-teal-200',
          'p-3.5 rounded-xl border flex gap-3 items-start transition-all'
        ]"
      >
        <div
          :class="[
            alert.type === 'danger'
              ? 'bg-rose-100 dark:bg-rose-900/60 text-rose-600 dark:text-rose-400'
              : alert.type === 'warning'
              ? 'bg-amber-100 dark:bg-amber-900/60 text-amber-600 dark:text-amber-400'
              : 'bg-teal-100 dark:bg-teal-900/60 text-teal-600 dark:text-teal-400',
            'w-8 h-8 rounded-lg flex items-center justify-center shrink-0 mt-0.5'
          ]"
        >
          <i :class="[alert.icon || 'mdi mdi-alert-circle-outline', 'text-base']"></i>
        </div>
        <div class="space-y-1 min-w-0 flex-1">
          <p class="text-xs font-bold leading-tight">
            {{ alert.title }}
          </p>
          <p class="text-[11px] opacity-90 leading-relaxed font-medium" v-html="alert.message"></p>
        </div>
      </div>
    </div>

    <!-- Empty State -->
    <div v-else class="p-6 rounded-xl bg-slate-50 dark:bg-slate-900/40 border border-slate-200/60 dark:border-slate-800 text-center text-xs text-slate-500 dark:text-slate-400">
      <i class="mdi mdi-shield-check text-2xl text-teal-500 mb-1 block"></i>
      All team members are currently within standard attendance compliance limits.
    </div>

    <!-- Policy info footer -->
    <div class="p-3 bg-slate-50/80 dark:bg-slate-900/40 border border-slate-200/60 dark:border-slate-800 rounded-xl flex items-center justify-between text-[11px] text-slate-500 dark:text-slate-400">
      <span class="flex items-center gap-1.5">
        <i class="mdi mdi-information-outline text-slate-400"></i>
        <span>Need to amend team threshold levels?</span>
      </span>
      <span class="text-teal-600 dark:text-teal-400 font-bold hover:underline cursor-pointer">
        HR Policies & Regulations
      </span>
    </div>
  </div>
</template>

<script setup lang="ts">
import type { YTDAlert } from '../../../types/types.management_reports';

defineProps<{
  alerts?: YTDAlert[];
}>();
</script>
