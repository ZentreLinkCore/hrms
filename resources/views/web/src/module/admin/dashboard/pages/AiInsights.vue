<script setup>
import { computed } from 'vue';

const props = defineProps({
  insights: { type: Array, default: () => [] },
  loading: { type: Boolean, default: false }
});

defineEmits(['action']);

const safeInsights = computed(() => (Array.isArray(props.insights) ? props.insights : []).slice(0, 4));

const severityStyles = {
  critical: 'border-l-rose-500',
  high: 'border-l-amber-500',
  medium: 'border-l-sky-500',
  low: 'border-l-slate-400'
};

const severityBadge = {
  critical: 'bg-rose-100 text-rose-700 dark:bg-rose-900/40 dark:text-rose-400',
  high: 'bg-amber-100 text-amber-700 dark:bg-amber-900/40 dark:text-amber-400',
  medium: 'bg-sky-100 text-sky-700 dark:bg-sky-900/40 dark:text-sky-400',
  low: 'bg-slate-100 text-slate-600 dark:bg-slate-800 dark:text-slate-400'
};
</script>

<template>
  <div class="card flex flex-col h-full overflow-hidden">
    <div class="p-5 md:p-6 border-b border-slate-100 dark:border-slate-700">
      <div class="flex items-center gap-2.5">
        <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-purple-600 to-indigo-600 flex items-center justify-center shadow-sm shrink-0">
          <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z" />
          </svg>
        </div>
        <div>
          <h3 class="text-lg font-semibold text-slate-900 dark:text-white">AI Admin Assistant</h3>
          <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">Workforce and compliance insights</p>
        </div>
      </div>
    </div>

    <div class="p-4 md:p-6 flex-1 space-y-2.5">
      <div v-if="loading" class="space-y-3">
        <div v-for="i in 3" :key="i" class="h-20 rounded-xl bg-slate-100 dark:bg-slate-800 animate-pulse"></div>
      </div>

      <template v-else>
        <div
          v-for="insight in safeInsights"
          :key="insight.id"
          :class="['p-3 rounded-xl border-l-4 bg-slate-50/50 dark:bg-slate-800/40 border border-slate-100 dark:border-slate-800', severityStyles[insight.severity]]"
        >
          <div class="flex items-center justify-between gap-2 mb-1.5">
            <span :class="['text-[9px] font-bold uppercase px-1.5 py-0.5 rounded-md', severityBadge[insight.severity]]">{{ insight.severity }}</span>
            <span class="text-[10px] font-mono text-slate-400">{{ insight.confidence }}% confidence</span>
          </div>
          <p class="text-xs text-slate-700 dark:text-slate-300 leading-relaxed">{{ insight.message }}</p>
          <button
            class="mt-2 w-full py-1.5 text-[10px] font-bold rounded-lg bg-gradient-to-r from-purple-600 to-indigo-600 text-white hover:shadow-md transition-all"
            @click="$emit('action', insight)"
          >
            {{ insight.action }}
          </button>
        </div>
      </template>
    </div>
  </div>
</template>
