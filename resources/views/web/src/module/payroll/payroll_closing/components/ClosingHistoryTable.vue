<template>
  <div
    class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm overflow-hidden flex flex-col min-h-[300px]">
    <!-- Card Header -->
    <div
      class="p-4 border-b border-slate-100 dark:border-slate-700/80 bg-slate-50/50 dark:bg-slate-900/10 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
      <div class="flex items-center gap-2">
        <i class="mdi mdi-history text-lg text-cyan-600 dark:text-cyan-400"></i>
        <h5 class="text-xs font-black text-slate-800 dark:text-white uppercase tracking-wider">
          Lock History & Status
        </h5>
      </div>
      <!-- Right Side Controls -->
      <div class="flex items-center gap-2.5">
        <!-- Year Select dropdown (only show when Periods tab is active for regular cycle) -->
        <div v-if="activeTab === 'periods' && cycle === 'regular' && years.length > 0"
          class="flex items-center gap-1.5">
          <span class="text-[10px] font-black uppercase text-slate-450 dark:text-slate-500">Year:</span>
          <select v-model="selectedYear"
            class="px-2.5 py-1 text-[10px] font-bold border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-slate-900 text-slate-700 dark:text-slate-200 focus:outline-none focus:border-cyan-500 transition-colors shadow-sm cursor-pointer font-mono">
            <option v-for="yr in years" :key="yr" :value="yr">{{ yr }}</option>
          </select>
        </div>

        <!-- Tab Controls -->
        <div
          class="flex bg-slate-200/60 dark:bg-slate-900 p-0.5 rounded-xl text-[10px] font-black uppercase tracking-wider">
          <button type="button"
            class="px-3 py-1.5 rounded-lg transition-all cursor-pointer text-slate-550 dark:text-slate-400"
            :class="activeTab === 'logs' ? 'bg-white dark:bg-slate-800 text-slate-850 dark:text-white shadow-sm font-black' : 'hover:text-slate-850 dark:hover:text-white'"
            @click="activeTab = 'logs'">
            Audit Logs
          </button>
          <button type="button"
            class="px-3 py-1.5 rounded-lg transition-all cursor-pointer text-slate-550 dark:text-slate-400"
            :class="activeTab === 'periods' ? 'bg-white dark:bg-slate-800 text-slate-850 dark:text-white shadow-sm font-black' : 'hover:text-slate-850 dark:hover:text-white'"
            @click="activeTab = 'periods'">
            Periods History
          </button>
        </div>
      </div>
    </div>

    <!-- Content Area -->
    <div class="grow overflow-x-auto scrollbar-thin">
      <!-- 1. Audit Logs Tab -->
      <table v-if="activeTab === 'logs' && history.length > 0" class="w-full text-left border-collapse">
        <thead>
          <tr class="border-b border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900/40">
            <th
              class="p-3 text-left text-[11px] font-black uppercase text-slate-450 dark:text-slate-450 tracking-wider w-44">
              Target Period</th>
            <th
              class="p-3 text-center text-[11px] font-black uppercase text-slate-450 dark:text-slate-450 tracking-wider w-28">
              Action</th>
            <th
              class="p-3 text-left text-[11px] font-black uppercase text-slate-450 dark:text-slate-450 tracking-wider w-40">
              User</th>
            <th
              class="p-3 text-left text-[11px] font-black uppercase text-slate-450 dark:text-slate-450 tracking-wider min-w-[200px]">
              Comments</th>
            <th
              class="p-3 text-center text-[11px] font-black uppercase text-slate-450 dark:text-slate-450 tracking-wider w-36">
              Timestamp</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100 dark:divide-slate-700 bg-white dark:bg-slate-800">
          <tr v-for="(log, idx) in paginatedData" :key="log.id || idx"
            class="hover:bg-slate-50/50 dark:hover:bg-slate-700/30 transition-colors">
            <td class="p-3 font-mono text-xs font-bold text-slate-750 dark:text-slate-200">
              {{ log.period }}
            </td>
            <td class="p-3 text-center">
              <span :class="getActionBadgeClass(log.action)">
                <i class="mdi text-[11px] mr-1"
                  :class="log.action && log.action.includes('Locked') ? 'mdi-lock' : 'mdi-lock-open-variant'"></i>
                <span>{{ log.action }}</span>
              </span>
            </td>
            <td class="p-3 text-xs font-semibold text-slate-800 dark:text-slate-250">
              {{ log.created_by_name }}
            </td>
            <td class="p-3 text-xs font-semibold text-slate-600 dark:text-slate-350 leading-relaxed max-w-sm truncate"
              :title="log.comments">
              {{ log.comments || '-' }}
            </td>
            <td class="p-3 text-center text-xs font-semibold text-slate-450 dark:text-slate-500 font-mono">
              {{ log.created_at }}
            </td>
          </tr>
        </tbody>
      </table>

      <!-- 2. Periods History Tab -->
      <table v-else-if="activeTab === 'periods' && periods.length > 0" class="w-full text-left border-collapse">
        <thead>
          <tr class="border-b border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900/40">
            <th
              class="p-3 text-left text-[11px] font-black uppercase text-slate-450 dark:text-slate-450 tracking-wider w-16">
              No.</th>
            <th
              class="p-3 text-left text-[11px] font-black uppercase text-slate-450 dark:text-slate-450 tracking-wider w-48">
              Period Range</th>
            <th
              class="p-3 text-center text-[11px] font-black uppercase text-slate-450 dark:text-slate-450 tracking-wider w-36">
              Timekeeping</th>
            <th
              class="p-3 text-center text-[11px] font-black uppercase text-slate-450 dark:text-slate-450 tracking-wider w-36">
              Payroll</th>
            <th
              class="p-3 text-center text-[11px] font-black uppercase text-slate-450 dark:text-slate-450 tracking-wider w-24">
              Action</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100 dark:divide-slate-700 bg-white dark:bg-slate-800">
          <tr v-for="p in paginatedData" :key="p.id"
            class="hover:bg-slate-50/50 dark:hover:bg-slate-700/30 transition-colors">
            <!-- Period No -->
            <td class="p-3 font-mono text-xs font-bold text-slate-500 dark:text-slate-400">
              {{ isNaN(Number(p.period)) ? p.period : '#' + p.period }}
            </td>
            <!-- Dates -->
            <td class="p-3 font-mono text-xs font-bold text-slate-750 dark:text-slate-200">
              {{ p.period_start }} ~ {{ p.period_end }}
            </td>
            <!-- Timekeeping Lock Status -->
            <td class="p-3 text-center">
              <span :class="getTkStatusBadgeClass(p.tk_process_status)">
                <i class="mdi text-[11px] mr-1"
                  :class="p.tk_process_status == 1 ? 'mdi-lock' : 'mdi-lock-open-variant'"></i>
                <span>{{ p.tk_process_status == 1 ? 'Locked' : 'Open' }}</span>
              </span>
            </td>
            <!-- Payroll Process Status -->
            <td class="p-3 text-center">
              <span :class="getPayStatusBadgeClass(p.pay_process_status)">
                <i class="mdi text-[11px] mr-1"
                  :class="p.pay_process_status == 1 ? 'mdi-check-circle-outline' : 'mdi-circle-slice-1'"></i>
                <span>{{ p.pay_process_status == 1 ? 'Closed' : 'Open' }}</span>
              </span>
            </td>
            <!-- Actions -->
            <td class="p-3 text-center">
              <button type="button"
                class="px-2.5 py-1 text-[10px] font-black uppercase bg-cyan-50 hover:bg-cyan-100 text-cyan-600 border border-cyan-200 dark:bg-cyan-500/10 dark:hover:bg-cyan-500/20 dark:text-cyan-400 dark:border-cyan-500/20 rounded-lg transition-colors cursor-pointer font-mono"
                @click="emit('select-period', { from: p.period_start, to: p.period_end, idperiod: p.id })"
                title="Load period into workspace">
                Load
              </button>
            </td>
          </tr>
        </tbody>
      </table>

      <!-- Empty state -->
      <div v-else class="grow flex flex-col items-center justify-center py-10 p-6 text-center"
        style="min-height: 250px;">
        <i class="mdi mdi-text-box-search-outline text-2xl block mb-2 text-slate-350 dark:text-slate-650"></i>
        <h6 class="text-xs font-black text-slate-850 dark:text-slate-300 uppercase tracking-wider mb-1">
          {{ activeTab === 'logs' ? 'No Audit History Available' : 'No Periods Found' }}
        </h6>
        <p class="text-[11px] text-slate-500 dark:text-slate-450 font-semibold max-w-xs">
          {{ activeTab === 'logs'
            ? 'No closing or unlocking logs have been registered for payroll cutoff periods yet.'
            : 'No payroll periods are configured in the system.' }}
        </p>
      </div>
    </div>

    <!-- Pagination Footer -->
    <div v-if="activeData.length > 0"
      class="p-4 border-t border-slate-100 dark:border-slate-700/80 bg-slate-50/50 dark:bg-slate-900/10 flex flex-col sm:flex-row items-center justify-between gap-4">
      <!-- Left Side: Rows selector -->
      <div class="flex items-center gap-2 shrink-0 sm:order-1 order-2">
        <span class="text-xs font-semibold text-slate-500 dark:text-slate-400">Rows per page:</span>
        <select v-model="perPage"
          class="px-2.5 py-1 text-xs border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-slate-900 text-slate-700 dark:text-slate-200 focus:outline-none focus:border-cyan-500 transition-colors shadow-sm cursor-pointer">
          <option :value="5">5</option>
          <option :value="10">10</option>
          <option :value="20">20</option>
          <option :value="50">50</option>
        </select>
      </div>

      <!-- Right Side: CenterPagination component -->
      <div class="flex-1 w-full sm:order-2 order-1">
        <center-pagination :data="paginationData" :current-page="currentPage" :total-pages="totalPages" :limit="3"
          @page-changed="(page) => currentPage = page" />
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, watch } from 'vue';
import CenterPagination from "@/src/components/custom/CenterPaginationComponent.vue";

const props = defineProps({
  history: {
    type: Array,
    required: true,
    default: () => []
  },
  periods: {
    type: Array,
    required: true,
    default: () => []
  },
  years: {
    type: Array,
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

const activeTab = ref('logs'); // 'logs' or 'periods'
const currentPage = ref(1);
const perPage = ref(10);
const selectedYear = ref(props.activeYear);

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

function getActionBadgeClass(action) {
  const base = "inline-flex items-center text-[10px] font-black uppercase px-2 py-0.5 rounded-md border ";
  if (action && action.includes('Locked')) {
    return base + "bg-rose-50 text-rose-700 border-rose-200 dark:bg-rose-500/10 dark:text-rose-400 dark:border-rose-500/25";
  } else {
    return base + "bg-emerald-50 text-emerald-700 border-emerald-200 dark:bg-emerald-500/10 dark:text-emerald-400 dark:border-emerald-500/25";
  }
}

function getTkStatusBadgeClass(status) {
  const base = "inline-flex items-center text-[10px] font-black uppercase px-2 py-0.5 rounded-md border ";
  if (status == 1) {
    return base + "bg-rose-50 text-rose-700 border-rose-200 dark:bg-rose-500/10 dark:text-rose-450 dark:border-rose-500/25";
  } else {
    return base + "bg-emerald-50 text-emerald-700 border-emerald-200 dark:bg-emerald-500/10 dark:text-emerald-400 dark:border-emerald-500/25";
  }
}

function getPayStatusBadgeClass(status) {
  const base = "inline-flex items-center text-[10px] font-black uppercase px-2 py-0.5 rounded-md border ";
  if (status == 1) {
    return base + "bg-rose-50 text-rose-700 border-rose-200 dark:bg-rose-500/10 dark:text-rose-450 dark:border-rose-500/25";
  } else {
    return base + "bg-emerald-50 text-emerald-700 border-emerald-200 dark:bg-emerald-500/10 dark:text-emerald-400 dark:border-emerald-500/25";
  }
}
</script>
