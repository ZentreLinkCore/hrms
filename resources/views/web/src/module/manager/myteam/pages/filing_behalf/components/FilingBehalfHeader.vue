<script setup>
import { computed } from 'vue';

const props = defineProps({
  stats: {
    type: Object,
    default: () => ({ total: 0, pending: 0, approved: 0, declined: 0 }),
  },
});

const statItems = computed(() => [
  {
    label: 'Total Filings',
    value: props.stats.total,
    icon: 'mdi-file-document-multiple',
    bg: 'bg-teal-50 dark:bg-teal-900/40',
    color: 'text-teal-600 dark:text-teal-400',
  },
  {
    label: 'Pending',
    value: props.stats.pending,
    icon: 'mdi-clock-outline',
    bg: 'bg-amber-50 dark:bg-amber-900/40',
    color: 'text-amber-500 dark:text-amber-400',
  },
  {
    label: 'Approved',
    value: props.stats.approved,
    icon: 'mdi-check-circle',
    bg: 'bg-emerald-50 dark:bg-emerald-900/40',
    color: 'text-emerald-500 dark:text-emerald-400',
  },
  {
    label: 'Declined',
    value: props.stats.declined,
    icon: 'mdi-close-circle',
    bg: 'bg-rose-50 dark:bg-rose-900/40',
    color: 'text-rose-500 dark:text-rose-400',
  },
]);
</script>

<template>
  <header>
    <nav class="mb-3" aria-label="Breadcrumb">
      <ol class="flex items-center gap-2">
        <li>
          <a href="#" class="text-slate-400 dark:text-slate-500 hover:text-teal-600 transition-colors">
            <i class="mdi mdi-home text-base"></i>
          </a>
        </li>
        <li class="text-slate-300 dark:text-slate-600">/</li>
        <li>
          <span class="text-slate-400 dark:text-slate-500 uppercase font-bold tracking-wider text-[10px]">
            Manager Portal
          </span>
        </li>
        <li class="text-slate-300 dark:text-slate-600">/</li>
        <li>
          <span class="text-slate-400 dark:text-slate-500 uppercase font-bold tracking-wider text-[10px]">
            My Team
          </span>
        </li>
        <li class="text-slate-300 dark:text-slate-600">/</li>
        <li>
          <span class="text-slate-700 dark:text-slate-300 font-bold uppercase tracking-wider text-[10px]">
            Filing in Behalf
          </span>
        </li>
      </ol>
    </nav>

    <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4 mb-5">
      <div class="flex items-start gap-4">
        <div class="w-12 h-12 rounded-xl bg-teal-50 dark:bg-teal-900/30 flex items-center justify-center shrink-0 shadow-sm">
          <i class="mdi mdi-account-edit text-2xl text-teal-600 dark:text-teal-400"></i>
        </div>
        <div class="space-y-1">
          <h1 class="text-2xl md:text-3xl font-bold text-slate-900 dark:text-white tracking-tight">
            Filing in Behalf
          </h1>
          <p class="text-slate-500 dark:text-slate-400 text-sm max-w-2xl">
            Submit leaves, shift changes, missed logs, overtime, and OBT applications on behalf of your team members.
          </p>
        </div>
      </div>
      <slot name="actions" />
    </div>

    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 md:gap-6 py-4 px-5 bg-white dark:bg-slate-800 rounded-xl border border-slate-200/60 dark:border-slate-700 shadow-sm">
      <div
        v-for="stat in statItems"
        :key="stat.label"
        class="flex items-center gap-3"
      >
        <div :class="['w-10 h-10 rounded-lg flex items-center justify-center shrink-0', stat.bg]">
          <i :class="['mdi text-xl leading-none', stat.icon, stat.color]"></i>
        </div>
        <div class="min-w-0">
          <p class="text-xl md:text-2xl font-bold text-slate-900 dark:text-white leading-tight">
            {{ stat.value }}
          </p>
          <p class="text-[10px] text-slate-500 dark:text-slate-400 font-semibold uppercase tracking-wider">
            {{ stat.label }}
          </p>
        </div>
      </div>
    </div>
  </header>
</template>
