<template>
  <div class="p-4 sm:p-6 space-y-5">
    <header class="space-y-1">
      <h1 class="text-lg font-black text-slate-900 dark:text-white">AI Assistant Health</h1>
      <p class="text-xs text-slate-500 dark:text-slate-400">
        Failure, denial, and latency record for the HRMS Copilot.
      </p>
    </header>

    <!-- Range picker -->
    <div
      class="bg-white dark:bg-slate-800 border border-slate-200/60 dark:border-slate-700 rounded-2xl shadow-sm p-4 flex flex-wrap items-end gap-3">
      <div class="flex flex-col gap-1">
        <label for="ai-health-start" class="text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">From</label>
        <input id="ai-health-start" v-model="startDate" type="date"
          class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl px-3 py-2 text-xs text-slate-800 dark:text-slate-100 focus:ring-1 focus:ring-red-500 outline-none" />
      </div>
      <div class="flex flex-col gap-1">
        <label for="ai-health-end" class="text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">To</label>
        <input id="ai-health-end" v-model="endDate" type="date"
          class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl px-3 py-2 text-xs text-slate-800 dark:text-slate-100 focus:ring-1 focus:ring-red-500 outline-none" />
      </div>
      <button type="button" @click="fetchHealth" :disabled="isLoading"
        class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white font-bold rounded-xl text-xs transition-colors shadow-sm disabled:opacity-50 disabled:cursor-not-allowed">
        {{ isLoading ? 'Loading…' : 'Apply' }}
      </button>
      <p class="text-[11px] text-slate-400 dark:text-slate-500 ml-auto">Range is capped at 90 days.</p>
    </div>

    <LoadingState :is-visible="isLoading" message="Loading AI health data..." />

    <div v-if="!isLoading && errorMessage"
      class="bg-rose-50 dark:bg-rose-950/20 border border-rose-200/70 dark:border-rose-900/40 rounded-2xl p-4 text-xs text-rose-800 dark:text-rose-200">
      {{ errorMessage }}
    </div>

    <template v-if="!isLoading && !errorMessage && health">
      <!-- Headline metrics -->
      <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div v-for="kpi in kpis" :key="kpi.label"
          class="bg-white dark:bg-slate-800 border border-slate-200/60 dark:border-slate-700 rounded-2xl shadow-sm p-4">
          <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">{{ kpi.label }}</p>
          <p class="mt-1.5 text-2xl font-black" :class="kpi.tone">{{ kpi.value }}</p>
          <p class="text-[11px] text-slate-400 dark:text-slate-500 mt-0.5">{{ kpi.hint }}</p>
        </div>
      </div>

      <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
        <!-- Failures by code -->
        <div class="bg-white dark:bg-slate-800 border border-slate-200/60 dark:border-slate-700 rounded-2xl shadow-sm p-4">
          <h3 class="text-sm font-bold text-slate-900 dark:text-white mb-3">Failures by cause</h3>
          <EmptyState v-if="!failuresByCode.length" title="No failures"
            description="No turn failed in this range." icon="mdi-check-decagram-outline" />
          <ul v-else class="space-y-2">
            <li v-for="row in failuresByCode" :key="row.code"
              class="flex items-center justify-between gap-3 text-xs">
              <StatusBadge :status="row.code" />
              <span class="font-black text-slate-800 dark:text-slate-100">{{ row.count }}</span>
            </li>
          </ul>
        </div>

        <!-- Denials by tool -->
        <div class="bg-white dark:bg-slate-800 border border-slate-200/60 dark:border-slate-700 rounded-2xl shadow-sm p-4">
          <h3 class="text-sm font-bold text-slate-900 dark:text-white mb-3">Permission denials by tool</h3>
          <p class="text-[11px] text-slate-400 dark:text-slate-500 -mt-2 mb-3">
            A spike is either an attack or a policy that is too tight.
          </p>
          <EmptyState v-if="!denialsByTool.length" title="No denials"
            description="No tool call was rejected in this range." icon="mdi-shield-check-outline" />
          <ul v-else class="space-y-2">
            <li v-for="row in denialsByTool" :key="row.tool"
              class="flex items-center justify-between gap-3 text-xs">
              <span class="font-mono text-[11px] font-bold text-slate-700 dark:text-slate-300 whitespace-nowrap">{{ row.tool }}</span>
              <span class="font-black text-slate-800 dark:text-slate-100">{{ row.count }}</span>
            </li>
          </ul>
        </div>
      </div>

      <!-- Recent failures -->
      <div class="bg-white dark:bg-slate-800 border border-slate-200/60 dark:border-slate-700 rounded-2xl shadow-sm p-4">
        <h3 class="text-sm font-bold text-slate-900 dark:text-white mb-1">Recent failures</h3>
        <p class="text-[11px] text-slate-400 dark:text-slate-500 mb-3">
          Newest 20. Message text is never shown here — a failed turn is stored with an empty body.
        </p>
        <EmptyState v-if="!health.recent_failures.length" title="No failures"
          description="No turn failed in this range." icon="mdi-check-decagram-outline" />
        <div v-else class="overflow-x-auto">
          <table class="w-full text-left text-xs">
            <thead>
              <tr class="text-[11px] uppercase tracking-wider text-slate-500 dark:text-slate-400 border-b border-slate-200/60 dark:border-slate-700">
                <th class="py-2 pr-3 font-bold">When</th>
                <th class="py-2 pr-3 font-bold">Session</th>
                <th class="py-2 pr-3 font-bold">Cause</th>
                <th class="py-2 pr-3 font-bold">Portal</th>
                <th class="py-2 font-bold">Page</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="row in health.recent_failures" :key="row.id"
                class="border-b border-slate-100 dark:border-slate-800/80 last:border-0">
                <td class="py-2 pr-3 whitespace-nowrap text-slate-600 dark:text-slate-300">{{ row.created_at }}</td>
                <td class="py-2 pr-3 font-mono text-[11px] text-slate-500">#{{ row.session_id }}</td>
                <td class="py-2 pr-3"><StatusBadge :status="row.error_code || row.status" /></td>
                <td class="py-2 pr-3 text-slate-600 dark:text-slate-300">{{ row.active_portal || '—' }}</td>
                <td class="py-2 text-slate-600 dark:text-slate-300">{{ row.active_page || '—' }}</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </template>
  </div>
</template>

<script setup lang="ts">
import { computed } from 'vue';
import EmptyState from '@/src/components/EmptyState.vue';
import LoadingState from '@/src/components/LoadingState.vue';
import StatusBadge from '@/src/components/StatusBadge.vue';
import { useAiHealth } from '../composables/useAiHealth';

const {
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
} = useAiHealth();

const kpis = computed(() => [
  {
    label: 'Total turns',
    value: String(health.value?.total_turns ?? 0),
    hint: 'Assistant replies, successful or not',
    tone: 'text-slate-900 dark:text-white',
  },
  {
    label: 'Failed turns',
    value: `${totalFailures.value} (${failureRate.value}%)`,
    hint: 'Provider errors, timeouts, and empty generations',
    tone: totalFailures.value > 0 ? 'text-rose-600 dark:text-rose-400' : 'text-slate-900 dark:text-white',
  },
  {
    label: 'Permission denials',
    value: String(totalDenials.value),
    hint: 'Tool calls rejected by McpToolPolicy',
    tone: totalDenials.value > 0 ? 'text-amber-600 dark:text-amber-400' : 'text-slate-900 dark:text-white',
  },
  {
    label: 'p95 tool latency',
    value: health.value?.p95_duration_ms === null || health.value?.p95_duration_ms === undefined
      ? '—'
      : `${health.value.p95_duration_ms} ms`,
    hint: '95th percentile tool wall-clock',
    tone: 'text-slate-900 dark:text-white',
  },
]);
</script>
