<script setup>
import { computed } from 'vue';

const props = defineProps({
  alerts: { type: Array, default: () => [] },
  loading: { type: Boolean, default: false }
});

const emit = defineEmits(['resolve']);

const safeAlerts = computed(() => (Array.isArray(props.alerts) ? props.alerts : []));
</script>

<template>
  <div class="card flex flex-col h-full overflow-hidden">
    <div class="p-5 md:p-6 border-b border-slate-100 dark:border-slate-700">
      <div class="flex items-center justify-between">
        <div>
          <h3 class="text-lg font-semibold text-slate-900 dark:text-white">Urgent Alerts</h3>
          <p class="text-sm text-slate-500 dark:text-slate-400 mt-0.5">Roster exceptions requiring attention</p>
        </div>
        <span
          v-if="safeAlerts.length > 0"
          class="inline-flex px-2 py-0.5 rounded-full text-[10px] font-bold bg-rose-100 dark:bg-rose-900/40 text-rose-700 dark:text-rose-400"
        >
          {{ safeAlerts.length }}
        </span>
      </div>
    </div>

    <div class="p-5 md:p-6 flex-1 flex flex-col gap-3 overflow-y-auto max-h-[320px]">
      <div v-if="loading" class="space-y-3">
        <div v-for="i in 2" :key="i" class="animate-pulse p-4 rounded-xl border border-slate-100 dark:border-slate-800">
          <div class="h-3.5 w-3/4 bg-slate-200 dark:bg-slate-700 rounded mb-2"></div>
          <div class="h-3 w-full bg-slate-200 dark:bg-slate-700 rounded"></div>
        </div>
      </div>

      <div v-else-if="safeAlerts.length === 0" class="flex flex-col items-center justify-center py-10 text-center">
        <div class="w-14 h-14 rounded-2xl bg-emerald-50 dark:bg-emerald-900/20 flex items-center justify-center mb-3">
          <svg class="w-7 h-7 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
          </svg>
        </div>
        <p class="text-sm font-semibold text-slate-600 dark:text-slate-400">No unresolved alerts</p>
        <p class="text-xs text-slate-400 mt-1">Roster is healthy</p>
      </div>

      <div
        v-else
        v-for="alert in safeAlerts"
        :key="alert.id"
        class="p-4 rounded-xl border transition-colors"
        :class="alert.severity === 'critical'
          ? 'border-rose-200 dark:border-rose-900/50 bg-rose-50/40 dark:bg-rose-950/20'
          : 'border-amber-200 dark:border-amber-900/50 bg-amber-50/40 dark:bg-amber-950/20'"
      >
        <div class="flex items-start justify-between gap-2">
          <div class="min-w-0 flex-1">
            <p class="text-sm font-semibold text-slate-900 dark:text-white truncate">{{ alert.employeeName }}</p>
            <p class="text-xs text-slate-600 dark:text-slate-400 mt-1 leading-relaxed">{{ alert.message }}</p>
            <div class="flex items-center gap-2 mt-2">
              <span
                :class="[
                  'text-[9px] font-bold uppercase tracking-wider',
                  alert.severity === 'critical' ? 'text-rose-600 dark:text-rose-400' : 'text-amber-600 dark:text-amber-400'
                ]"
              >
                {{ alert.severity }}
              </span>
              <span class="text-[10px] text-slate-400">{{ alert.time }}</span>
            </div>
          </div>
          <button
            @click="emit('resolve', alert.id)"
            class="shrink-0 px-2.5 py-1 text-[10px] font-bold text-emerald-600 dark:text-emerald-400 hover:bg-emerald-50 dark:hover:bg-emerald-900/20 rounded-lg transition-colors"
          >
            Resolve
          </button>
        </div>
      </div>
    </div>
  </div>
</template>
