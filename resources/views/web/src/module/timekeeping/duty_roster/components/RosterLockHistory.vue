<template>
  <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm overflow-hidden flex flex-col min-h-65">
    <!-- Header -->
    <div class="p-4 border-b border-slate-100 dark:border-slate-700/80 bg-slate-50/50 dark:bg-slate-900/20 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
      <div class="flex items-center gap-2.5">
        <div class="w-8 h-8 rounded-lg bg-blue-50 dark:bg-blue-950/50 border border-blue-200/60 dark:border-blue-800/40 flex items-center justify-center text-blue-600 dark:text-blue-400">
          <i class="mdi mdi-history text-lg"></i>
        </div>
        <div>
          <h4 class="text-xs font-black text-slate-850 dark:text-white uppercase tracking-wider">
            Roster Lock Audit Logs
          </h4>
          <p class="text-[11px] font-semibold text-slate-400 dark:text-slate-400">
            Historical records of unit duty roster lock and unlock actions
          </p>
        </div>
      </div>

      <!-- Search Filter Input -->
      <div class="relative w-full sm:w-64">
        <i class="mdi mdi-magnify absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-base pointer-events-none"></i>
        <input
          v-model="searchQuery"
          type="text"
          placeholder="Search logs by unit, user, action..."
          class="w-full h-8.5 pl-8.5 pr-8 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl text-xs font-medium text-slate-700 dark:text-slate-200 placeholder:text-slate-400 focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500 transition-all"
        />
        <button
          v-if="searchQuery"
          type="button"
          class="absolute right-2.5 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 cursor-pointer"
          @click="searchQuery = ''"
        >
          <i class="mdi mdi-close-circle text-xs"></i>
        </button>
      </div>
    </div>

    <!-- Table Container -->
    <div class="grow overflow-x-auto scrollbar-thin">
      <table v-if="filteredHistory.length > 0" class="w-full text-left border-collapse min-w-175">
        <thead>
          <tr class="border-b border-slate-200/80 dark:border-slate-700 bg-slate-50/80 dark:bg-slate-900/40">
            <th class="p-3.5 text-left text-[11px] font-black uppercase text-slate-400 dark:text-slate-400 tracking-wider w-44">
              Target Period
            </th>
            <th class="p-3.5 text-left text-[11px] font-black uppercase text-slate-400 dark:text-slate-400 tracking-wider w-40">
              Unit
            </th>
            <th class="p-3.5 text-center text-[11px] font-black uppercase text-slate-400 dark:text-slate-400 tracking-wider w-36">
              Action
            </th>
            <th class="p-3.5 text-left text-[11px] font-black uppercase text-slate-400 dark:text-slate-400 tracking-wider w-36">
              User
            </th>
            <th class="p-3.5 text-left text-[11px] font-black uppercase text-slate-400 dark:text-slate-400 tracking-wider min-w-50">
              Comments
            </th>
            <th class="p-3.5 text-center text-[11px] font-black uppercase text-slate-400 dark:text-slate-400 tracking-wider w-40">
              Timestamp
            </th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100 dark:divide-slate-700/60 bg-white dark:bg-slate-800">
          <tr
            v-for="log in paginatedLogs"
            :key="log.id"
            class="hover:bg-slate-50/50 dark:hover:bg-slate-700/20 transition-colors"
          >
            <!-- Target Period -->
            <td class="p-3.5 whitespace-nowrap">
              <div class="flex items-center gap-1.5 text-xs font-bold text-slate-800 dark:text-slate-200">
                <i class="mdi mdi-calendar-range text-blue-500/80 text-sm"></i>
                <span>{{ formatPeriodDisplay(log.period_start, log.period_end) }}</span>
              </div>
            </td>

            <!-- Unit -->
            <td class="p-3.5 text-xs font-bold text-slate-850 dark:text-white">
              {{ log.unit || 'All Units' }}
            </td>

            <!-- Action -->
            <td class="p-3.5 text-center">
              <span
                class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider border"
                :class="getActionBadgeClass(log.action)"
              >
                <i
                  class="mdi text-xs"
                  :class="log.action.toLowerCase().includes('unlock') ? 'mdi-lock-open-variant' : 'mdi-lock'"
                ></i>
                <span>{{ log.action }}</span>
              </span>
            </td>

            <!-- User -->
            <td class="p-3.5 text-xs font-semibold text-slate-700 dark:text-slate-300">
              {{ log.user }}
            </td>

            <!-- Comments -->
            <td
              class="p-3.5 text-xs text-slate-600 dark:text-slate-450 leading-relaxed max-w-sm truncate"
              :title="log.comments || ''"
            >
              {{ log.comments || '—' }}
            </td>

            <!-- Timestamp -->
            <td class="p-3.5 text-center whitespace-nowrap">
              <div class="inline-flex flex-col items-center">
                <span class="text-xs font-bold text-slate-800 dark:text-slate-200">
                  {{ formatTimestampDisplay(log.timestamp).date }}
                </span>
                <span
                  v-if="formatTimestampDisplay(log.timestamp).time"
                  class="text-[11px] font-mono font-medium text-slate-600 dark:text-slate-400 flex items-center gap-1 mt-0.5"
                >
                  <i class="mdi mdi-clock-outline text-xs text-blue-500"></i>
                  {{ formatTimestampDisplay(log.timestamp).time }}
                </span>
              </div>
            </td>
          </tr>
        </tbody>
      </table>

      <!-- Empty State -->
      <EmptyState
        v-else
        :title="searchQuery ? 'No Matching Audit Logs' : 'No Lock History Logs'"
        :description="searchQuery ? 'No audit records match your search query.' : 'No unit lock or unlock actions have been recorded yet.'"
        icon="mdi mdi-clipboard-text-search-outline"
      />
    </div>

    <!-- Pager if more than 5 logs -->
    <div
      v-if="filteredHistory.length > perPage"
      class="p-3 border-t border-slate-100 dark:border-slate-700/80 bg-slate-50/50 dark:bg-slate-900/20 flex items-center justify-between text-xs"
    >
      <span class="text-slate-500 dark:text-slate-400 text-[11px]">
        Showing {{ (currentPage - 1) * perPage + 1 }} to {{ Math.min(currentPage * perPage, filteredHistory.length) }} of {{ filteredHistory.length }} audit records
      </span>
      <div class="flex items-center gap-1">
        <button
          type="button"
          :disabled="currentPage === 1"
          @click="currentPage--"
          class="px-2.5 py-1 rounded-lg border border-slate-200 dark:border-slate-700 disabled:opacity-30 text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700 text-xs font-bold transition-all cursor-pointer"
        >
          Previous
        </button>
        <button
          type="button"
          :disabled="currentPage >= totalPages"
          @click="currentPage++"
          class="px-2.5 py-1 rounded-lg border border-slate-200 dark:border-slate-700 disabled:opacity-30 text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700 text-xs font-bold transition-all cursor-pointer"
        >
          Next
        </button>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, computed, watch, onUnmounted } from 'vue';
import EmptyState from '@/src/components/EmptyState.vue';
import type { RosterLockHistoryRow } from '../types/types.duty_roster';

const props = defineProps<{
  history: RosterLockHistoryRow[];
}>();

const searchQuery = ref('');
const debouncedSearch = ref('');
const currentPage = ref(1);
const perPage = 5;

let searchTimer: ReturnType<typeof setTimeout> | null = null;

watch(searchQuery, (newVal) => {
  if (searchTimer) clearTimeout(searchTimer);
  if (!newVal) {
    debouncedSearch.value = '';
    currentPage.value = 1;
    return;
  }
  searchTimer = setTimeout(() => {
    debouncedSearch.value = newVal;
    currentPage.value = 1;
  }, 300);
});

onUnmounted(() => {
  if (searchTimer) clearTimeout(searchTimer);
});

const filteredHistory = computed(() => {
  if (!props.history) return [];
  const q = debouncedSearch.value.trim().toLowerCase();
  if (!q) return props.history;

  return props.history.filter(log => {
    const unit = (log.unit || 'all units').toLowerCase();
    const user = (log.user || '').toLowerCase();
    const action = (log.action || '').toLowerCase();
    const comments = (log.comments || '').toLowerCase();
    const start = (log.period_start || '').toLowerCase();
    const end = (log.period_end || '').toLowerCase();
    const timestamp = (log.timestamp || '').toLowerCase();

    return unit.includes(q) ||
      user.includes(q) ||
      action.includes(q) ||
      comments.includes(q) ||
      start.includes(q) ||
      end.includes(q) ||
      timestamp.includes(q);
  });
});

const totalPages = computed(() => Math.ceil((filteredHistory.value.length || 0) / perPage) || 1);

const paginatedLogs = computed(() => {
  const start = (currentPage.value - 1) * perPage;
  return filteredHistory.value.slice(start, start + perPage);
});

function getActionBadgeClass(action: string): string {
  const a = action.toLowerCase();
  if (a.includes('unlock')) {
    return 'bg-emerald-50 text-emerald-700 border-emerald-200/60 dark:bg-emerald-950/30 dark:text-emerald-400 dark:border-emerald-800/40';
  }
  return 'bg-blue-50 text-blue-700 border-blue-200/60 dark:bg-blue-950/30 dark:text-blue-400 dark:border-blue-800/40';
}

function formatPeriodDisplay(start?: string, end?: string): string {
  if (!start || !end || start === 'N/A' || end === 'N/A') return '—';

  const dStart = new Date(start + 'T00:00:00');
  const dEnd = new Date(end + 'T00:00:00');

  if (isNaN(dStart.getTime()) || isNaN(dEnd.getTime())) {
    return `${start} – ${end}`;
  }

  const mStart = dStart.toLocaleDateString('en-US', { month: 'short' });
  const mEnd = dEnd.toLocaleDateString('en-US', { month: 'short' });
  const dayStart = dStart.getDate();
  const dayEnd = dEnd.getDate();
  const year = dEnd.getFullYear();

  if (mStart === mEnd) {
    return `${mStart} ${dayStart} – ${dayEnd}, ${year}`;
  }
  return `${mStart} ${dayStart} – ${mEnd} ${dayEnd}, ${year}`;
}

function formatTimestampDisplay(ts?: string): { date: string; time: string } {
  if (!ts || ts === 'N/A') return { date: '—', time: '' };

  const d = new Date(ts.replace(' ', 'T'));
  if (isNaN(d.getTime())) {
    return { date: ts, time: '' };
  }

  const date = d.toLocaleDateString('en-US', {
    month: 'short',
    day: 'numeric',
    year: 'numeric'
  });

  const time = d.toLocaleTimeString('en-US', {
    hour: '2-digit',
    minute: '2-digit',
    hour12: true
  });

  return { date, time };
}
</script>
