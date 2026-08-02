<template>
  <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm overflow-hidden flex flex-col min-h-[350px]">
    
    <!-- ── Card Header ── -->
    <div class="p-4 border-b border-slate-100 dark:border-slate-700/80 bg-slate-50/50 dark:bg-slate-900/10 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
      <div class="flex items-center gap-2.5">
        <div class="w-8 h-8 rounded-xl bg-cyan-500/10 text-cyan-600 dark:text-cyan-400 flex items-center justify-center text-base shrink-0">
          <i class="mdi mdi-history"></i>
        </div>
        <h5 class="text-xs font-black text-slate-800 dark:text-white uppercase tracking-wider">
          Lock History & Status
        </h5>
      </div>

      <!-- Right Controls -->
      <div class="flex flex-wrap items-center gap-2.5">
        <!-- Year Select Dropdown (Matches Tab Pill Container) -->
        <div v-if="activeTab === 'periods' && cycle === 'regular' && years.length > 0" class="flex items-center gap-1.5 bg-slate-100 dark:bg-slate-700/60 p-1 rounded-xl">
          <span class="text-[10px] font-black uppercase text-slate-500 dark:text-slate-400 pl-2">Year:</span>
          <select
            v-model="selectedYear"
            class="px-2.5 py-1 text-xs font-bold rounded-lg bg-white dark:bg-slate-800 text-slate-800 dark:text-white border-0 outline-none focus:ring-2 focus:ring-cyan-500/20 shadow-xs cursor-pointer"
          >
            <option v-for="yr in years" :key="yr" :value="yr">{{ yr }}</option>
          </select>
        </div>

        <!-- Tab Controls (Matching UI Pill Tabs) -->
        <div class="flex items-center gap-1 bg-slate-100 dark:bg-slate-700/60 p-1 rounded-xl">
          <button
            type="button"
            class="px-3 py-1.5 rounded-lg text-xs font-bold transition-all cursor-pointer"
            :class="activeTab === 'logs'
              ? 'bg-cyan-600 text-white shadow-sm'
              : 'text-slate-600 dark:text-slate-300 hover:text-slate-900 dark:hover:text-white'"
            @click="activeTab = 'logs'"
          >
            Audit Logs
          </button>
          <button
            type="button"
            class="px-3 py-1.5 rounded-lg text-xs font-bold transition-all cursor-pointer"
            :class="activeTab === 'periods'
              ? 'bg-cyan-600 text-white shadow-sm'
              : 'text-slate-600 dark:text-slate-300 hover:text-slate-900 dark:hover:text-white'"
            @click="activeTab = 'periods'"
          >
            Periods History
          </button>
        </div>
      </div>
    </div>

    <!-- ── Content Body ── -->
    <div class="grow overflow-x-auto relative flex flex-col min-h-0">
      
      <!-- 1. Audit Logs Tab -->
      <table v-if="activeTab === 'logs' && history.length > 0" class="w-full text-xs text-left border-collapse">
        <thead>
          <tr class="bg-slate-100 dark:bg-slate-900/60 text-slate-500 dark:text-slate-400 font-black uppercase text-[10px] tracking-wider border-b border-slate-200 dark:border-slate-700">
            <th class="p-3 font-black whitespace-nowrap min-w-[200px]">Target Period</th>
            <th class="p-3 text-center font-black whitespace-nowrap w-28">Action</th>
            <th class="p-3 font-black whitespace-nowrap w-40">User</th>
            <th class="p-3 font-black whitespace-nowrap min-w-[180px]">Comments</th>
            <th class="p-3 text-center font-black whitespace-nowrap w-36">Timestamp</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-200/70 dark:divide-slate-700/40 bg-white dark:bg-slate-800">
          <tr
            v-for="(log, idx) in paginatedData"
            :key="log.id || idx"
            class="hover:bg-slate-50/50 dark:hover:bg-slate-700/30 transition-colors align-middle"
          >
            <td class="p-3 font-mono font-bold text-slate-800 dark:text-slate-200 whitespace-nowrap">
              {{ formatPeriodRange(log.period) }}
            </td>
            <td class="p-3 text-center whitespace-nowrap">
              <span :class="getActionBadgeClass(log.action)">
                <i class="mdi text-[11px] mr-1" :class="log.action && log.action.includes('Locked') ? 'mdi-lock' : 'mdi-lock-open-variant'"></i>
                <span>{{ log.action }}</span>
              </span>
            </td>
            <td class="p-3 font-bold text-slate-800 dark:text-slate-200 whitespace-nowrap">
              {{ log.created_by_name || 'System' }}
            </td>
            <td class="p-3 font-medium text-slate-600 dark:text-slate-300 leading-relaxed max-w-xs truncate" :title="log.comments">
              {{ log.comments || '—' }}
            </td>
            <td class="p-3 text-center font-mono text-slate-400 dark:text-slate-500 font-medium whitespace-nowrap">
              {{ log.created_at }}
            </td>
          </tr>
        </tbody>
      </table>

      <!-- 2. Periods History Tab -->
      <table v-else-if="activeTab === 'periods' && periods.length > 0" class="w-full text-xs text-left border-collapse">
        <thead>
          <tr class="bg-slate-100 dark:bg-slate-900/60 text-slate-500 dark:text-slate-400 font-black uppercase text-[10px] tracking-wider border-b border-slate-200 dark:border-slate-700">
            <th class="p-3 w-16 whitespace-nowrap">No.</th>
            <th class="p-3 min-w-[200px] whitespace-nowrap">Period Range</th>
            <th class="p-3 text-center w-36 whitespace-nowrap">Timekeeping</th>
            <th class="p-3 text-center w-36 whitespace-nowrap">Payroll</th>
            <th class="p-3 text-center w-24 whitespace-nowrap">Action</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-200/70 dark:divide-slate-700/40 bg-white dark:bg-slate-800">
          <tr
            v-for="p in paginatedData"
            :key="p.id"
            class="hover:bg-slate-50/50 dark:hover:bg-slate-700/30 transition-colors align-middle"
          >
            <td class="p-3 font-mono font-bold text-slate-500 dark:text-slate-400 whitespace-nowrap">
              {{ isNaN(Number(p.period)) ? p.period : '#' + p.period }}
            </td>
            <td class="p-3 font-mono font-bold text-slate-800 dark:text-slate-200 whitespace-nowrap">
              {{ formatDate(p.period_start) }} &ndash; {{ formatDate(p.period_end) }}
            </td>
            <td class="p-3 text-center whitespace-nowrap">
              <span :class="getTkStatusBadgeClass(p.tk_process_status)">
                <i class="mdi text-[11px] mr-1" :class="p.tk_process_status == 1 ? 'mdi-lock' : 'mdi-lock-open-variant'"></i>
                <span>{{ p.tk_process_status == 1 ? 'Locked' : 'Open' }}</span>
              </span>
            </td>
            <td class="p-3 text-center whitespace-nowrap">
              <span :class="getPayStatusBadgeClass(p.pay_process_status)">
                <i class="mdi text-[11px] mr-1" :class="p.pay_process_status == 1 ? 'mdi-check-circle-outline' : 'mdi-circle-slice-1'"></i>
                <span>{{ p.pay_process_status == 1 ? 'Closed' : 'Open' }}</span>
              </span>
            </td>
            <td class="p-3 text-center whitespace-nowrap">
              <button
                type="button"
                class="px-2.5 py-1 text-[10px] font-black uppercase bg-cyan-500/10 text-cyan-600 dark:text-cyan-400 hover:bg-cyan-500/20 rounded-lg transition-colors cursor-pointer font-mono"
                @click="emit('select-period', { from: p.period_start, to: p.period_end, idperiod: p.id })"
                title="Load period into workspace"
              >
                Load
              </button>
            </td>
          </tr>
        </tbody>
      </table>

      <!-- Empty State -->
      <div v-else class="grow flex items-center justify-center py-12">
        <EmptyState
          :title="activeTab === 'logs' ? 'No Audit History Available' : 'No Periods Found'"
          :description="activeTab === 'logs'
            ? 'No closing or unlocking logs have been registered for payroll cutoff periods yet.'
            : 'No payroll periods are configured in the system for this filter.'"
          icon="mdi mdi-history"
        />
      </div>
    </div>

    <!-- ── Pagination Footer ── -->
    <div
      v-if="activeData.length > 0"
      class="p-4 border-t border-slate-200/70 dark:border-slate-700/80 bg-slate-50 dark:bg-slate-900/20 flex flex-col sm:flex-row items-center justify-between gap-3 shrink-0"
    >
      <div class="flex items-center gap-2 text-xs shrink-0 sm:order-1 order-2">
        <span class="font-semibold text-slate-500 dark:text-slate-400">Rows per page:</span>
        <select
          v-model="perPage"
          class="px-2.5 py-1 border border-slate-200 dark:border-slate-700 rounded-xl bg-white dark:bg-slate-900 text-slate-700 dark:text-slate-200 focus:outline-none focus:border-cyan-500 transition-colors shadow-sm cursor-pointer font-bold"
        >
          <option :value="5">5</option>
          <option :value="10">10</option>
          <option :value="20">20</option>
        </select>
        <span class="text-xs text-slate-400 font-bold uppercase tracking-wider ml-2">
          Showing {{ paginationData.from }} to {{ paginationData.to }} of {{ paginationData.total }} entries
        </span>
      </div>

      <div class="sm:order-2 order-1">
        <Pagination
          :data="paginationData"
          :current-page="currentPage"
          :total-pages="totalPages"
          :limit="3"
          @page-changed="(page) => currentPage = page"
        />
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, computed, watch } from 'vue';
import EmptyState from '@/src/components/EmptyState.vue';
import Pagination from '@/src/components/Pagination.vue';
import { formatDate } from '@/src/utils/dateFormatter';

const props = defineProps({
  history: {
    type: Array as () => any[],
    required: true,
    default: () => []
  },
  periods: {
    type: Array as () => any[],
    required: true,
    default: () => []
  },
  years: {
    type: Array as () => string[],
    required: true,
    default: () => []
  },
  activeYear: {
    type: String,
    required: true,
    default: ''
  },
  cycle: {
    type: String,
    default: 'regular'
  }
});

const emit = defineEmits(['select-period', 'change-year']);

const activeTab = ref<'logs' | 'periods'>('logs');
const currentPage = ref(1);
const perPage = ref(10);
const selectedYear = ref(props.activeYear);

const yearOptions = computed(() => props.years.map(y => ({ value: y, label: y })));

watch(() => props.activeYear, (newVal) => {
  selectedYear.value = newVal;
});

watch(selectedYear, (newVal) => {
  if (newVal !== props.activeYear) {
    emit('change-year', newVal);
  }
});

watch(activeTab, () => {
  currentPage.value = 1;
});

const activeData = computed(() => {
  return activeTab.value === 'logs' ? props.history : props.periods;
});

const totalPages = computed(() => {
  return Math.ceil(activeData.value.length / perPage.value) || 1;
});

const paginatedData = computed(() => {
  const start = (currentPage.value - 1) * perPage.value;
  return activeData.value.slice(start, start + perPage.value);
});

const paginationData = computed(() => {
  const total = activeData.value.length;
  const from = total ? (currentPage.value - 1) * perPage.value + 1 : 0;
  const to = Math.min(currentPage.value * perPage.value, total);
  return { from, to, total };
});

function formatPeriodRange(periodStr: string): string {
  if (!periodStr) return '—';
  const parts = periodStr.split(/\s+(?:to|~)\s+|_/i);
  if (parts.length === 2 && parts[0] && parts[1]) {
    const formattedStart = formatDate(parts[0]);
    const formattedEnd = formatDate(parts[1]);
    if (formattedStart && formattedEnd) {
      return `${formattedStart} – ${formattedEnd}`;
    }
  }
  return periodStr;
}

function getActionBadgeClass(action: string) {
  const base = "inline-flex items-center text-[10px] font-black uppercase px-2 py-0.5 rounded-md border ";
  if (action && action.includes('Locked')) {
    return base + "bg-rose-50 text-rose-700 border-rose-200 dark:bg-rose-500/15 dark:text-rose-300 dark:border-rose-500/30";
  } else {
    return base + "bg-emerald-50 text-emerald-700 border-emerald-200 dark:bg-emerald-500/15 dark:text-emerald-300 dark:border-emerald-500/30";
  }
}

function getTkStatusBadgeClass(status: number) {
  const base = "inline-flex items-center text-[10px] font-black uppercase px-2 py-0.5 rounded-md border ";
  if (status == 1) {
    return base + "bg-rose-50 text-rose-700 border-rose-200 dark:bg-rose-500/15 dark:text-rose-300 dark:border-rose-500/30";
  } else {
    return base + "bg-emerald-50 text-emerald-700 border-emerald-200 dark:bg-emerald-500/15 dark:text-emerald-300 dark:border-emerald-500/30";
  }
}

function getPayStatusBadgeClass(status: number) {
  const base = "inline-flex items-center text-[10px] font-black uppercase px-2 py-0.5 rounded-md border ";
  if (status == 1) {
    return base + "bg-rose-50 text-rose-700 border-rose-200 dark:bg-rose-500/15 dark:text-rose-300 dark:border-rose-500/30";
  } else {
    return base + "bg-emerald-50 text-emerald-700 border-emerald-200 dark:bg-emerald-500/15 dark:text-emerald-300 dark:border-emerald-500/30";
  }
}
</script>
