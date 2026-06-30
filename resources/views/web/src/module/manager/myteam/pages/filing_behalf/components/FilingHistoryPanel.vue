<script setup>
import { ref, computed } from 'vue';

const props = defineProps({
  filings: { type: Array, default: () => [] },
  isLoading: { type: Boolean, default: false },
});

defineEmits(['refresh', 'cancel']);

const activeFilter = ref('all');
const searchQuery = ref('');

const filters = [
  { id: 'all', label: 'All' },
  { id: 'pending', label: 'Pending' },
  { id: 'approved', label: 'Approved' },
  { id: 'declined', label: 'Declined' },
];

const filteredFilings = computed(() => {
  let list = props.filings;
  const q = searchQuery.value.trim().toLowerCase();
  if (q) {
    list = list.filter(
      (f) =>
        f.name.toLowerCase().includes(q) ||
        f.emp_id.toLowerCase().includes(q) ||
        f.details.toLowerCase().includes(q)
    );
  }
  if (activeFilter.value === 'pending') list = list.filter((f) => f.status === 0);
  else if (activeFilter.value === 'approved') list = list.filter((f) => f.status === 1);
  else if (activeFilter.value === 'declined') list = list.filter((f) => f.status === 2);
  return list;
});

const getTypeBadgeClass = (type) => {
  const base = 'inline-flex items-center text-[10px] font-semibold tracking-wide px-2 py-0.5 rounded-md ';
  const map = {
    ot: base + 'bg-purple-100 text-purple-700 dark:bg-purple-900/40 dark:text-purple-400',
    cs: base + 'bg-amber-100 text-amber-700 dark:bg-amber-900/40 dark:text-amber-400',
    aa: base + 'bg-teal-100 text-teal-700 dark:bg-teal-900/40 dark:text-teal-400',
    obt: base + 'bg-indigo-100 text-indigo-700 dark:bg-indigo-900/40 dark:text-indigo-400',
  };
  return map[type] || base + 'bg-slate-100 text-slate-600 dark:bg-slate-800 dark:text-slate-400';
};

const getShortLabel = (type) => {
  const map = { cs: 'Shift', aa: 'Missed', ot: 'OT', obt: 'OBT' };
  return map[type] || type?.toUpperCase();
};

const getStatusBadgeClass = (status) => {
  const base = 'inline-flex items-center text-[10px] font-semibold px-2.5 py-0.5 rounded-full ';
  if (status === 1) return base + 'bg-emerald-100 text-emerald-700 dark:bg-emerald-900/40 dark:text-emerald-400';
  if (status === 2) return base + 'bg-rose-100 text-rose-700 dark:bg-rose-900/40 dark:text-rose-400';
  if (status === 3) return base + 'bg-slate-100 text-slate-600 dark:bg-slate-800 dark:text-slate-400';
  return base + 'bg-amber-100 text-amber-700 dark:bg-amber-900/40 dark:text-amber-400';
};

const getStatusDot = (status) => {
  if (status === 1) return 'bg-emerald-500';
  if (status === 2) return 'bg-rose-500';
  if (status === 3) return 'bg-slate-400';
  return 'bg-amber-500';
};
</script>

<template>
  <div class="card flex flex-col h-full overflow-hidden">
    <div class="p-5 md:p-6 border-b border-slate-100 dark:border-slate-700">
      <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
          <h2 class="text-lg font-semibold text-slate-900 dark:text-white">Filing History</h2>
          <p class="text-sm text-slate-500 dark:text-slate-400 mt-0.5">Recently submitted on-behalf applications</p>
        </div>
        <div class="flex items-center gap-2 shrink-0">
          <button
            type="button"
            :disabled="isLoading"
            class="inline-flex items-center gap-2 px-3 py-2 text-xs font-semibold rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700 transition-colors disabled:opacity-50"
            @click="$emit('refresh')"
          >
            <svg class="w-4 h-4" :class="{ 'animate-spin': isLoading }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
            </svg>
            Refresh
          </button>
        </div>
      </div>

      <div class="mt-4 flex flex-col sm:flex-row sm:items-center gap-3">
        <div class="relative flex-1">
          <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
          </svg>
          <input
            v-model="searchQuery"
            type="text"
            placeholder="Search by name, ID, or details…"
            class="w-full pl-10 pr-4 py-2 text-sm rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 focus:outline-none focus:ring-2 focus:ring-teal-500/30"
          />
        </div>
        <div class="flex items-center gap-1 overflow-x-auto">
          <button
            v-for="filter in filters"
            :key="filter.id"
            @click="activeFilter = filter.id"
            :class="[
              'px-3 py-1.5 text-xs font-medium rounded-full whitespace-nowrap transition-all',
              activeFilter === filter.id
                ? 'bg-teal-50 dark:bg-teal-900/50 text-teal-700 dark:text-teal-400'
                : 'bg-slate-50 dark:bg-slate-800 text-slate-500 hover:bg-slate-100 dark:hover:bg-slate-700'
            ]"
          >
            {{ filter.label }}
          </button>
        </div>
      </div>
    </div>

    <div class="flex-1 overflow-x-auto min-h-[320px]">
      <!-- Loading -->
      <div v-if="isLoading" class="p-6 space-y-3">
        <div v-for="i in 4" :key="i" class="animate-pulse flex items-center gap-4 py-3">
          <div class="w-10 h-10 bg-slate-200 dark:bg-slate-700 rounded-xl"></div>
          <div class="flex-1 space-y-2">
            <div class="h-3.5 w-32 bg-slate-200 dark:bg-slate-700 rounded"></div>
            <div class="h-3 w-48 bg-slate-200 dark:bg-slate-700 rounded"></div>
          </div>
        </div>
      </div>

      <!-- Empty -->
      <div
        v-else-if="filteredFilings.length === 0"
        class="flex flex-col items-center justify-center py-16 px-6 text-center"
      >
        <div class="w-16 h-16 rounded-2xl bg-slate-50 dark:bg-slate-800 flex items-center justify-center mb-4 border border-slate-200 dark:border-slate-700">
          <svg class="w-8 h-8 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
          </svg>
        </div>
        <p class="text-sm font-semibold text-slate-700 dark:text-slate-300">No filings found</p>
        <p class="text-xs text-slate-400 mt-1">Submit a new application or adjust your filters</p>
      </div>

      <!-- Desktop table -->
      <table v-else class="w-full text-left border-collapse hidden md:table">
        <thead>
          <tr class="bg-slate-50/80 dark:bg-slate-900/40 border-b border-slate-100 dark:border-slate-800 text-[10px] font-semibold uppercase text-slate-500 tracking-wider">
            <th class="px-5 py-3.5">Team Member</th>
            <th class="px-5 py-3.5 text-center">Type</th>
            <th class="px-5 py-3.5">Details</th>
            <th class="px-5 py-3.5 text-center">Status</th>
            <th class="px-5 py-3.5 text-right">Actions</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
          <tr
            v-for="item in filteredFilings"
            :key="item.id"
            class="hover:bg-slate-50/50 dark:hover:bg-slate-800/30 transition-colors group"
          >
            <td class="px-5 py-3.5">
              <div class="flex items-center gap-3">
                <div :class="[item.avatar_bg, 'w-9 h-9 rounded-xl flex items-center justify-center text-white text-[10px] font-bold shrink-0']">
                  {{ item.initials }}
                </div>
                <div class="min-w-0">
                  <p class="text-sm font-medium text-slate-900 dark:text-white truncate max-w-[140px]">{{ item.name }}</p>
                  <p class="text-xs text-slate-400 font-mono">{{ item.emp_id }}</p>
                </div>
              </div>
            </td>
            <td class="px-5 py-3.5 text-center">
              <span :class="getTypeBadgeClass(item.request_type)">{{ getShortLabel(item.request_type) }}</span>
            </td>
            <td class="px-5 py-3.5">
              <p class="text-sm font-medium text-slate-700 dark:text-slate-300">{{ item.details }}</p>
              <p class="text-xs text-slate-400 mt-0.5 flex items-center gap-1">
                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                {{ item.created_at }}
              </p>
            </td>
            <td class="px-5 py-3.5 text-center">
              <span :class="getStatusBadgeClass(item.status)">
                <span :class="['w-1.5 h-1.5 rounded-full mr-1.5', getStatusDot(item.status)]"></span>
                {{ item.status_str }}
              </span>
            </td>
            <td class="px-5 py-3.5 text-right">
              <button
                v-if="item.status === 0"
                type="button"
                @click="$emit('cancel', item.id)"
                class="px-3 py-1.5 rounded-lg text-xs font-semibold bg-rose-50 hover:bg-rose-100 text-rose-600 border border-rose-200/60 dark:bg-rose-900/20 dark:text-rose-400 dark:border-rose-800 transition-colors opacity-0 group-hover:opacity-100"
              >
                Cancel
              </button>
              <span v-else class="text-xs text-slate-400 font-medium">—</span>
            </td>
          </tr>
        </tbody>
      </table>

      <!-- Mobile cards -->
      <div v-if="!isLoading && filteredFilings.length > 0" class="md:hidden divide-y divide-slate-100 dark:divide-slate-800">
        <article v-for="item in filteredFilings" :key="item.id" class="p-4">
          <div class="flex items-start gap-3">
            <div :class="[item.avatar_bg, 'w-10 h-10 rounded-xl flex items-center justify-center text-white text-xs font-bold shrink-0']">
              {{ item.initials }}
            </div>
            <div class="flex-1 min-w-0">
              <div class="flex items-start justify-between gap-2">
                <div>
                  <p class="text-sm font-medium text-slate-900 dark:text-white">{{ item.name }}</p>
                  <p class="text-xs text-slate-400">{{ item.emp_id }}</p>
                </div>
                <span :class="getStatusBadgeClass(item.status)">{{ item.status_str }}</span>
              </div>
              <div class="flex items-center gap-2 mt-2">
                <span :class="getTypeBadgeClass(item.request_type)">{{ getShortLabel(item.request_type) }}</span>
                <span class="text-xs text-slate-400">{{ item.created_at }}</span>
              </div>
              <p class="text-xs text-slate-600 dark:text-slate-400 mt-2">{{ item.details }}</p>
              <button
                v-if="item.status === 0"
                type="button"
                @click="$emit('cancel', item.id)"
                class="mt-3 px-3 py-1.5 rounded-lg text-xs font-semibold bg-rose-50 text-rose-600 border border-rose-200"
              >
                Cancel Request
              </button>
            </div>
          </div>
        </article>
      </div>
    </div>

    <div class="px-5 py-3 border-t border-slate-100 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-900/20 text-xs text-slate-400 text-center">
      Showing {{ filteredFilings.length }} of {{ filings.length }} record{{ filings.length !== 1 ? 's' : '' }}
    </div>
  </div>
</template>
