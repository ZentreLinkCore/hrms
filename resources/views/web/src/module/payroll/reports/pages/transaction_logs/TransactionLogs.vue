<template>
  <div class="relative flex-1 flex flex-col p-4 md:p-6 lg:p-8 space-y-6 select-none">

    <!-- ── 1. Page Header ────────────────────────────────────────────────── -->
    <HeaderBanner
      portal="payroll"
      title="System Audit & Transaction Logs"
      description="Track, inspect, and audit all payroll system activities, record mutations, and administrative actions."
      iconClass="mdi-shield-check-outline"
      :breadcrumbs="[
        { label: 'Payroll Access' },
        { label: 'Reports' },
        { label: 'Transaction Logs' }
      ]"
    />

    <!-- ── 2. Top Metric Cards ───────────────────────────────────────────── -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
      <!-- Total Audits Card -->
      <div class="bg-white dark:bg-slate-800 rounded-xl p-4 border border-slate-200/60 dark:border-slate-700/60 shadow-sm flex items-center gap-4">
        <div class="w-12 h-12 rounded-xl bg-cyan-500/10 dark:bg-cyan-500/20 text-cyan-600 dark:text-cyan-400 flex items-center justify-center text-xl shrink-0">
          <i class="mdi mdi-history"></i>
        </div>
        <div class="min-w-0">
          <p class="text-[10px] font-black text-slate-400 dark:text-slate-500 uppercase tracking-widest truncate">Total Audits</p>
          <p class="text-xl font-black text-slate-800 dark:text-white mt-0.5 font-mono">
            {{ stats.total_audits ?? pagination.total ?? 0 }}
          </p>
        </div>
      </div>

      <!-- Total Inserts Card -->
      <div class="bg-white dark:bg-slate-800 rounded-xl p-4 border border-slate-200/60 dark:border-slate-700/60 shadow-sm flex items-center gap-4">
        <div class="w-12 h-12 rounded-xl bg-emerald-500/10 dark:bg-emerald-500/20 text-emerald-600 dark:text-emerald-400 flex items-center justify-center text-xl shrink-0">
          <i class="mdi mdi-plus-box-outline"></i>
        </div>
        <div class="min-w-0">
          <p class="text-[10px] font-black text-slate-400 dark:text-slate-500 uppercase tracking-widest truncate">Inserts</p>
          <p class="text-xl font-black text-slate-800 dark:text-white mt-0.5 font-mono">
            {{ stats.total_inserts ?? 0 }}
          </p>
        </div>
      </div>

      <!-- Total Updates Card -->
      <div class="bg-white dark:bg-slate-800 rounded-xl p-4 border border-slate-200/60 dark:border-slate-700/60 shadow-sm flex items-center gap-4">
        <div class="w-12 h-12 rounded-xl bg-amber-500/10 dark:bg-amber-500/20 text-amber-600 dark:text-amber-400 flex items-center justify-center text-xl shrink-0">
          <i class="mdi mdi-square-edit-outline"></i>
        </div>
        <div class="min-w-0">
          <p class="text-[10px] font-black text-slate-400 dark:text-slate-500 uppercase tracking-widest truncate">Updates</p>
          <p class="text-xl font-black text-slate-800 dark:text-white mt-0.5 font-mono">
            {{ stats.total_updates ?? 0 }}
          </p>
        </div>
      </div>

      <!-- Total Deletes Card -->
      <div class="bg-white dark:bg-slate-800 rounded-xl p-4 border border-slate-200/60 dark:border-slate-700/60 shadow-sm flex items-center gap-4">
        <div class="w-12 h-12 rounded-xl bg-rose-500/10 dark:bg-rose-500/20 text-rose-600 dark:text-rose-400 flex items-center justify-center text-xl shrink-0">
          <i class="mdi mdi-trash-can-outline"></i>
        </div>
        <div class="min-w-0">
          <p class="text-[10px] font-black text-slate-400 dark:text-slate-500 uppercase tracking-widest truncate">Deletes</p>
          <p class="text-xl font-black text-slate-800 dark:text-white mt-0.5 font-mono">
            {{ stats.total_deletes ?? 0 }}
          </p>
        </div>
      </div>
    </div>

    <!-- ── 3. Filters Toolbar ───────────────────────────────────────────── -->
    <div class="bg-white dark:bg-slate-800 rounded-xl p-4 border border-slate-200/60 dark:border-slate-700/60 shadow-sm space-y-3">
      <div class="flex flex-col lg:flex-row lg:items-center gap-3">

        <!-- Main Search Input -->
        <div class="relative flex-1">
          <i class="mdi mdi-magnify absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-lg"></i>
          <input
            type="text"
            :value="searchQuery"
            @input="e => store.setSearch((e.target as HTMLInputElement).value)"
            placeholder="Search action or keyword..."
            class="w-full h-10 pl-10 pr-9 rounded-lg bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 text-slate-900 dark:text-white placeholder-slate-400 text-xs focus:outline-none focus:ring-2 focus:ring-cyan-500/50 focus:border-cyan-500 transition-all"
          />
          <button
            v-if="searchQuery"
            @click="store.setSearch('')"
            class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 dark:hover:text-slate-200"
          >
            <i class="mdi mdi-close-circle text-sm"></i>
          </button>
        </div>

        <!-- Filter Controls Row -->
        <div class="flex flex-wrap items-center gap-2">

          <!-- Module CSelect Filter -->
          <div class="w-44" v-if="modules.length > 0">
            <CSelect
              v-model="moduleFilter"
              :options="formattedModuleOptions"
              placeholder="All Modules"
              option-label="label"
              option-value="value"
            />
          </div>

          <!-- Action Type CSelect Filter -->
          <div class="w-36">
            <CSelect
              v-model="actionTypeFilter"
              :options="actionTypeOptions"
              placeholder="All Action Types"
              option-label="label"
              option-value="value"
            />
          </div>

          <!-- Date From VDatePicker -->
          <div class="w-36">
            <VDatePicker
              v-model:value="dateFrom"
              valueType="format"
              format="YYYY-MM-DD"
              placeholder="Date From"
              class="w-full"
              input-class="w-full h-10 px-3.5 text-xs font-semibold rounded-lg bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 text-slate-900 dark:text-white placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-cyan-500/50 focus:border-cyan-500 transition-all cursor-pointer"
            />
          </div>

          <!-- Date To VDatePicker -->
          <div class="w-36">
            <VDatePicker
              v-model:value="dateTo"
              valueType="format"
              format="YYYY-MM-DD"
              placeholder="Date To"
              class="w-full"
              input-class="w-full h-10 px-3.5 text-xs font-semibold rounded-lg bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 text-slate-900 dark:text-white placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-cyan-500/50 focus:border-cyan-500 transition-all cursor-pointer"
            />
          </div>

          <!-- Entries Filter (Exact match to HR) -->
          <select
            :value="entriesPerPage"
            @change="e => store.setEntries((e.target as HTMLSelectElement).value)"
            class="h-10 px-3.5 text-xs font-semibold rounded-lg bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 text-slate-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-cyan-500/50 focus:border-cyan-500 transition-all cursor-pointer"
          >
            <option value="10">10 rows</option>
            <option value="20">20 rows</option>
            <option value="30">30 rows</option>
            <option value="50">50 rows</option>
            <option value="100">100 rows</option>
            <option value="500">500 rows</option>
          </select>

          <!-- Reset Filters Button -->
          <button
            @click="store.resetFilters()"
            class="h-10 px-3 rounded-lg border border-slate-200 dark:border-slate-700/80 hover:bg-slate-50 dark:hover:bg-slate-700/50 text-slate-600 dark:text-slate-300 text-xs font-semibold flex items-center gap-1.5 transition-colors cursor-pointer"
            title="Reset Filters"
          >
            <i class="mdi mdi-refresh text-sm"></i>
            <span>Reset</span>
          </button>
        </div>
      </div>

      <!-- View Toggle & Export Row -->
      <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pt-3 border-t border-slate-100 dark:border-slate-700/60">
        <!-- View Toggle Button (Table / Card view) -->
        <button
          type="button"
          class="inline-flex items-center gap-2 px-3.5 py-2 text-xs font-semibold rounded-lg border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700 transition-all cursor-pointer"
          @click="toggleView"
        >
          <i :class="isListView ? 'mdi mdi-view-grid-outline' : 'mdi mdi-format-list-bulleted'"></i>
          <span>{{ isListView ? "Card view" : "Table view" }}</span>
        </button>

        <!-- Export CSV Button -->
        <button
          @click="store.exportCsv()"
          class="h-10 px-4 rounded-lg bg-cyan-600 hover:bg-cyan-700 text-white text-xs font-bold shadow-xs transition-all flex items-center gap-2 cursor-pointer shrink-0"
        >
          <i class="mdi mdi-export-variant text-base"></i>
          <span>Export ({{ logs.length }} rows)</span>
        </button>
      </div>
    </div>

    <!-- ── 4. Main Content: Table View OR Card Grid View ────────────────── -->
    <div class="relative flex flex-col min-h-120">

      <!-- Loading overlay -->
      <div
        v-if="isLoading"
        class="absolute inset-0 z-50 flex flex-col items-center justify-center bg-white/60 dark:bg-slate-900/60 backdrop-blur-[2px] rounded-xl transition-all duration-300 min-h-64"
      >
        <div class="flex flex-col items-center gap-3">
          <div class="w-10 h-10 rounded-full border-4 border-cyan-500/20 border-t-cyan-500 border-r-cyan-500 animate-spin"></div>
          <span class="text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-widest animate-pulse">Loading Logs...</span>
        </div>
      </div>

      <!-- ── TABLE VIEW ──────────────────────────────────────────────────── -->
      <div v-if="isListView" class="bg-white dark:bg-slate-800 rounded-xl border border-slate-200/60 dark:border-slate-700/60 shadow-sm overflow-hidden flex flex-col">
        <!-- Table sub-header -->
        <div class="p-5 border-b border-slate-100 dark:border-slate-700/80 bg-slate-50/50 dark:bg-slate-900/10 flex items-center justify-between gap-4">
          <div class="flex items-center gap-3">
            <h5 class="text-xs font-black text-slate-800 dark:text-white uppercase tracking-wider">
              Audit Log Register
            </h5>
            <span class="bg-slate-200/65 dark:bg-slate-900 text-slate-650 dark:text-slate-450 px-2 py-0.5 rounded-lg text-[10px] font-black font-mono">
              {{ pagination.total ?? 0 }} records
            </span>
          </div>
        </div>

        <div class="overflow-x-auto grow scrollbar-thin">
          <table class="min-w-full text-xs">
            <thead>
              <tr class="border-b border-slate-100 dark:border-slate-700/60 bg-slate-50/80 dark:bg-slate-900/50 text-slate-400 dark:text-slate-500 uppercase font-black">
                <th class="px-6 py-3.5 text-left w-52">Performed By</th>
                <th class="px-4 py-3.5 text-left w-36">Action Type</th>
                <th class="px-4 py-3.5 text-left w-40">Audit Module</th>
                <th class="px-4 py-3.5 text-left">Action & Description</th>
                <th class="px-6 py-3.5 text-right w-44">Timestamp</th>
              </tr>
            </thead>
            <tbody>
              <tr v-if="!isLoading && logs.length === 0">
                <td colspan="5" class="py-20 text-center">
                  <div class="flex flex-col items-center gap-3">
                    <div class="w-12 h-12 rounded-2xl bg-slate-100 dark:bg-slate-700 flex items-center justify-center">
                      <i class="mdi mdi-clipboard-text-search-outline text-2xl text-slate-400 dark:text-slate-500"></i>
                    </div>
                    <p class="text-sm font-bold text-slate-500 dark:text-slate-400">No audit logs found</p>
                    <p class="text-xs text-slate-400 dark:text-slate-500">Adjust your filters or date range to view records.</p>
                  </div>
                </td>
              </tr>

              <tr
                v-for="log in logs"
                :key="log.id"
                @click="openDetailModal(log)"
                class="border-b border-slate-50 dark:border-slate-700/40 hover:bg-slate-50/80 dark:hover:bg-slate-700/40 transition-colors duration-100 cursor-pointer group"
                title="Click to view action details"
              >
                <!-- Performed By (First) -->
                <td class="px-6 py-4 text-left whitespace-nowrap">
                  <div class="flex items-center gap-2.5">
                    <div class="w-7 h-7 rounded-full bg-cyan-100 dark:bg-cyan-900/50 text-cyan-700 dark:text-cyan-300 flex items-center justify-center font-bold text-[10px] uppercase shrink-0 border border-cyan-200 dark:border-cyan-800">
                      {{ getInitials(log.createdby) }}
                    </div>
                    <div class="text-left min-w-0">
                      <p class="font-bold text-slate-800 dark:text-slate-200 leading-tight truncate">{{ log.createdby || 'Payroll Specialist' }}</p>
                      <p class="text-[9px] font-black uppercase text-slate-400 tracking-wider mt-0.5">Payroll Officer</p>
                    </div>
                  </div>
                </td>

                <!-- Action Type -->
                <td class="px-4 py-4 whitespace-nowrap">
                  <span
                    class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider border"
                    :class="actionTypeBadge(log.action_type)"
                  >
                    <i :class="actionTypeIcon(log.action_type)" class="text-xs"></i>
                    {{ log.action_type_str || actionTypeLabel(log.action_type) }}
                  </span>
                </td>

                <!-- Audit Module -->
                <td class="px-4 py-4 whitespace-nowrap">
                  <span class="inline-flex px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase bg-slate-100 dark:bg-slate-900 text-slate-700 dark:text-slate-300 border border-slate-200 dark:border-slate-800">
                    {{ log.module || 'System' }}
                  </span>
                </td>

                <!-- Action & Description -->
                <td class="px-4 py-4 max-w-100">
                  <p class="text-slate-900 dark:text-white font-medium leading-relaxed" v-html="log.action"></p>
                </td>

                <!-- Timestamp (Last) -->
                <td class="px-6 py-4 text-right whitespace-nowrap text-slate-500 dark:text-slate-400 font-mono text-xs">
                  {{ formatAuditDateTime(log.created_at || (log.date + ' ' + log.time)) }}
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

      <!-- ── CARD GRID VIEW ──────────────────────────────────────────────── -->
      <div v-else class="space-y-4">
        <div v-if="!isLoading && logs.length === 0" class="text-center py-16 text-slate-400 bg-white dark:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-700">
          <i class="mdi mdi-clipboard-text-search-outline text-3xl mb-2 block text-slate-300 dark:text-slate-600"></i>
          <span>No transaction logs match current filters.</span>
        </div>

        <div v-else class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
          <div
            v-for="log in logs"
            :key="log.id"
            @click="openDetailModal(log)"
            class="p-5 bg-white dark:bg-slate-800 rounded-xl border border-slate-200/60 dark:border-slate-700 shadow-xs hover:shadow-md transition-all duration-200 hover:-translate-y-0.5 cursor-pointer flex flex-col justify-between"
            title="Click to view action details"
          >
            <!-- Top header row -->
            <div class="flex items-start justify-between gap-3">
              <div class="flex items-center gap-2">
                <span
                  class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[9px] font-black uppercase border select-none shrink-0"
                  :class="actionTypeBadge(log.action_type)"
                >
                  <i :class="actionTypeIcon(log.action_type)" class="text-xs"></i>
                  {{ log.action_type_str || actionTypeLabel(log.action_type) }}
                </span>
                <span class="text-[10px] font-mono font-bold text-slate-400 dark:text-slate-500">
                  {{ formatAuditDateTime(log.created_at || (log.date + ' ' + log.time)) }}
                </span>
              </div>
              <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[9px] font-bold uppercase bg-slate-100 dark:bg-slate-900 text-slate-700 dark:text-slate-300 border border-slate-200 dark:border-slate-800 shrink-0">
                {{ log.module || 'System' }}
              </span>
            </div>

            <!-- Description -->
            <div class="my-4">
              <p class="text-xs font-medium text-slate-800 dark:text-white leading-relaxed" v-html="log.action"></p>
            </div>

            <!-- Footer: Performed By -->
            <div class="flex items-center justify-between gap-3 pt-3 border-t border-slate-100 dark:border-slate-700/60">
              <span class="text-[9px] font-black uppercase text-slate-400 tracking-wider">Executed By:</span>
              <div class="flex items-center gap-2">
                <div class="w-6 h-6 rounded-full bg-cyan-100 dark:bg-cyan-900/50 text-cyan-700 dark:text-cyan-300 font-bold flex items-center justify-center text-[10px] uppercase shrink-0 border border-cyan-200 dark:border-cyan-800">
                  {{ getInitials(log.createdby) }}
                </div>
                <p class="text-xs font-bold text-slate-800 dark:text-slate-200 leading-none">{{ log.createdby || 'Payroll Specialist' }}</p>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Pagination -->
      <div
        v-if="pagination.total > 0"
        class="p-4 mt-4 bg-white dark:bg-slate-800 border border-slate-200/60 dark:border-slate-700/60 rounded-xl shadow-xs flex flex-col sm:flex-row items-center justify-between gap-4"
      >
        <p class="text-xs text-slate-500 dark:text-slate-400 font-medium">
          Showing
          <span class="font-bold text-slate-700 dark:text-slate-200">{{ pagination.from ?? 0 }}</span>
          to
          <span class="font-bold text-slate-700 dark:text-slate-200">{{ pagination.to ?? 0 }}</span>
          of
          <span class="font-bold text-slate-700 dark:text-slate-200">{{ pagination.total ?? 0 }}</span>
          entries
        </p>

        <div class="flex items-center gap-1.5">
          <button
            @click="store.changePage((pagination.current_page ?? 1) - 1)"
            :disabled="(pagination.current_page ?? 1) <= 1"
            class="px-3 py-1.5 rounded-lg border border-slate-200 dark:border-slate-700/80 text-xs font-semibold text-slate-600 dark:text-slate-300 hover:bg-white dark:hover:bg-slate-800 disabled:opacity-40 disabled:cursor-not-allowed transition-all cursor-pointer"
          >
            Previous
          </button>
          <span class="px-3 py-1.5 rounded-lg bg-cyan-600 text-white text-xs font-bold">
            {{ pagination.current_page ?? 1 }} / {{ pagination.last_page ?? 1 }}
          </span>
          <button
            @click="store.changePage((pagination.current_page ?? 1) + 1)"
            :disabled="(pagination.current_page ?? 1) >= (pagination.last_page ?? 1)"
            class="px-3 py-1.5 rounded-lg border border-slate-200 dark:border-slate-700/80 text-xs font-semibold text-slate-600 dark:text-slate-300 hover:bg-white dark:hover:bg-slate-800 disabled:opacity-40 disabled:cursor-not-allowed transition-all cursor-pointer"
          >
            Next
          </button>
        </div>
      </div>

    </div>

    <!-- ── 5. Detail Modal ───────────────────────────────────────────────── -->
    <TransactionLogDetailModal
      :show="isDetailOpen"
      :log="selectedLog"
      @close="isDetailOpen = false"
    />

  </div>
</template>

<script setup lang="ts">
import { ref, computed } from 'vue';
import HeaderBanner from '@/src/components/HeaderBanner.vue';
import CSelect from '@/src/components/select/CSelect.vue';
import TransactionLogDetailModal from '@/src/components/TransactionLogDetailModal.vue';
import { useTransactionLogs } from '../../composables/useTransactionLogs';
import { formatAuditDateTime } from '@/src/module/hr/transaction_logs/utils/transaction_logs.utils';

const store = useTransactionLogs();
const {
  isLoading,
  logs,
  stats,
  modules,
  pagination,
  searchQuery,
  moduleFilter,
  actionTypeFilter,
  dateFrom,
  dateTo,
  entriesPerPage,
} = store;

const isListView = ref(localStorage.getItem('payroll_trans_logs_view_mode') !== 'grid');

function toggleView() {
  isListView.value = !isListView.value;
  localStorage.setItem('payroll_trans_logs_view_mode', isListView.value ? 'table' : 'grid');
}

const isDetailOpen = ref(false);
const selectedLog = ref<any>(null);

function openDetailModal(log: any) {
  selectedLog.value = log;
  isDetailOpen.value = true;
}

const actionTypeOptions = [
  { value: '', label: 'All Action Types' },
  { value: '0', label: 'Insert' },
  { value: '1', label: 'Update' },
  { value: '2', label: 'Delete' },
];

const formattedModuleOptions = computed(() => {
  const base = [{ value: '', label: 'All Modules' }];
  const list = (modules.value || []).map((m: string) => ({ value: m, label: m }));
  return [...base, ...list];
});

function actionTypeBadge(type: number | string): string {
  const t = Number(type);
  if (t === 0) return 'bg-emerald-500/10 border-emerald-200 dark:bg-emerald-500/20 text-emerald-700 dark:text-emerald-400';
  if (t === 1) return 'bg-amber-500/10 border-amber-200 dark:bg-amber-500/20 text-amber-700 dark:text-amber-400';
  if (t === 2) return 'bg-rose-500/10 border-rose-200 dark:bg-rose-500/20 text-rose-700 dark:text-rose-400';
  return 'bg-slate-100 border-slate-200 dark:bg-slate-700 text-slate-600 dark:text-slate-400';
}

function actionTypeIcon(type: number | string): string {
  const t = Number(type);
  if (t === 0) return 'mdi mdi-plus-circle-outline';
  if (t === 1) return 'mdi mdi-pencil-outline';
  if (t === 2) return 'mdi mdi-delete-outline';
  return 'mdi mdi-help-circle-outline';
}

function actionTypeLabel(type: number | string): string {
  const t = Number(type);
  if (t === 0) return 'Insert';
  if (t === 1) return 'Update';
  if (t === 2) return 'Delete';
  return '—';
}

function getInitials(name: string): string {
  if (!name) return 'PR';
  const parts = name.split(' ');
  return parts.map(p => p[0]).slice(0, 2).join('').toUpperCase();
}
</script>