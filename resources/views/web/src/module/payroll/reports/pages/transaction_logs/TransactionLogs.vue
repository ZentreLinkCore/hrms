<template>
  <div class="relative flex-1 flex flex-col p-4 md:p-6 lg:p-8 space-y-6 select-none bg-slate-50/70 dark:bg-slate-950/40">

    <!-- ── 1. Header Banner ──────────────────────────────────────────────── -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
      <div>
        <nav class="flex items-center gap-1.5 text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-widest mb-2">
          <span>Payroll Access</span>
          <i class="mdi mdi-chevron-right text-base leading-none"></i>
          <span>Reports</span>
          <i class="mdi mdi-chevron-right text-base leading-none"></i>
          <span class="text-cyan-600 dark:text-cyan-400">Transaction Logs</span>
        </nav>
        <h1 class="text-xl font-black text-slate-900 dark:text-white tracking-tight leading-snug">
          Transaction Logs
        </h1>
        <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
          Full payroll audit trail — every insert, update, and delete logged with before/after values and the user who made the change.
        </p>
      </div>
    </div>

    <!-- ── 2. Stats Cards ────────────────────────────────────────────────── -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
      <div class="flex items-center gap-3.5 p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm hover:shadow-md transition-shadow duration-200">
        <div class="w-10 h-10 rounded-xl bg-cyan-500/10 dark:bg-cyan-500/20 text-cyan-600 dark:text-cyan-400 flex items-center justify-center shrink-0">
          <i class="mdi mdi-calendar-today text-xl"></i>
        </div>
        <div class="min-w-0">
          <p class="text-lg font-black text-slate-900 dark:text-white leading-tight">{{ store.stats.value.total_today }}</p>
          <p class="text-[10px] font-bold text-slate-450 dark:text-slate-500 uppercase tracking-wider truncate mt-0.5">Today's Actions</p>
        </div>
      </div>

      <div class="flex items-center gap-3.5 p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm hover:shadow-md transition-shadow duration-200">
        <div class="w-10 h-10 rounded-xl bg-emerald-500/10 dark:bg-emerald-500/20 text-emerald-600 dark:text-emerald-400 flex items-center justify-center shrink-0">
          <i class="mdi mdi-plus-circle-outline text-xl"></i>
        </div>
        <div class="min-w-0">
          <p class="text-lg font-black text-slate-900 dark:text-white leading-tight">{{ store.stats.value.total_inserts }}</p>
          <p class="text-[10px] font-bold text-slate-450 dark:text-slate-500 uppercase tracking-wider truncate mt-0.5">Total Inserts</p>
        </div>
      </div>

      <div class="flex items-center gap-3.5 p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm hover:shadow-md transition-shadow duration-200">
        <div class="w-10 h-10 rounded-xl bg-amber-500/10 dark:bg-amber-500/20 text-amber-600 dark:text-amber-400 flex items-center justify-center shrink-0">
          <i class="mdi mdi-pencil-circle-outline text-xl"></i>
        </div>
        <div class="min-w-0">
          <p class="text-lg font-black text-slate-900 dark:text-white leading-tight">{{ store.stats.value.total_updates }}</p>
          <p class="text-[10px] font-bold text-slate-450 dark:text-slate-500 uppercase tracking-wider truncate mt-0.5">Total Updates</p>
        </div>
      </div>

      <div class="flex items-center gap-3.5 p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm hover:shadow-md transition-shadow duration-200">
        <div class="w-10 h-10 rounded-xl bg-rose-500/10 dark:bg-rose-500/20 text-rose-600 dark:text-rose-400 flex items-center justify-center shrink-0">
          <i class="mdi mdi-delete-circle-outline text-xl"></i>
        </div>
        <div class="min-w-0">
          <p class="text-lg font-black text-slate-900 dark:text-white leading-tight">{{ store.stats.value.total_deletes }}</p>
          <p class="text-[10px] font-bold text-slate-450 dark:text-slate-500 uppercase tracking-wider truncate mt-0.5">Total Deletes</p>
        </div>
      </div>
    </div>

    <!-- ── 3. Filter & Action Bar ────────────────────────────────────────── -->
    <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm p-4">
      <div class="flex flex-col xl:flex-row xl:items-center justify-between gap-4">
        <!-- Filters -->
        <div class="flex flex-wrap items-center gap-3 grow">
          <!-- Search -->
          <div class="relative w-full sm:w-72">
            <i class="mdi mdi-magnify absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-base"></i>
            <input
              v-model="store.searchQuery.value"
              type="text"
              placeholder="Search action, module, or user..."
              class="w-full pl-9 pr-3 py-2 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl text-xs text-slate-700 dark:text-slate-250 placeholder:text-slate-400 focus:outline-none focus:border-cyan-500 focus:ring-4 focus:ring-cyan-500/10 transition-all shadow-sm"
            />
          </div>

          <!-- Module filter -->
          <div class="w-full sm:w-52">
            <c-select
              v-model="store.selectedModule.value"
              :options="store.moduleOptions.value"
              placeholder="All Modules"
              clearable
            />
          </div>

          <!-- Action Type filter -->
          <div class="w-full sm:w-40">
            <c-select
              v-model="store.selectedActionType.value"
              :options="actionTypeOptions"
              placeholder="All Types"
              clearable
            />
          </div>

          <!-- Date From -->
          <div class="w-full sm:w-36">
            <VDatePicker v-model="store.dateFrom.value" placeholder="Date From" />
          </div>

          <!-- Date To -->
          <div class="w-full sm:w-36">
            <VDatePicker v-model="store.dateTo.value" placeholder="Date To" />
          </div>

          <!-- Reset -->
          <button
            v-if="store.hasActiveFilters.value"
            type="button"
            class="px-3.5 py-2 border border-slate-200 dark:border-slate-700 rounded-xl text-xs font-bold text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-800 flex items-center gap-1.5 transition-colors cursor-pointer"
            @click="store.resetFilters"
          >
            <i class="mdi mdi-restore text-sm"></i>
            <span>Reset</span>
          </button>
        </div>

        <!-- Export button -->
        <div class="flex items-center gap-2 shrink-0">
          <button
            type="button"
            class="px-4 py-2 bg-gradient-to-r from-cyan-600 to-teal-600 hover:from-cyan-700 hover:to-teal-700 text-white rounded-xl text-xs font-bold transition-all flex items-center gap-1.5 shadow-sm disabled:opacity-40 disabled:cursor-not-allowed cursor-pointer"
            :disabled="store.logs.value.length === 0"
            @click="store.exportToExcel"
            title="Export to Excel"
          >
            <i class="mdi mdi-export-variant text-base"></i>
            <span>Export ({{ store.logs.value.length }} rows)</span>
          </button>
        </div>
      </div>
    </div>

    <!-- ── 4. Table Card ─────────────────────────────────────────────────── -->
    <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm overflow-hidden relative flex flex-col min-h-[480px]">

      <!-- Loading overlay -->
      <div
        v-if="store.isLoading.value"
        class="absolute inset-0 z-50 flex flex-col items-center justify-center bg-white/60 dark:bg-slate-900/60 backdrop-blur-[2px] rounded-2xl transition-all duration-300"
      >
        <div class="flex flex-col items-center gap-3">
          <div class="w-10 h-10 rounded-full border-4 border-cyan-500/20 border-t-cyan-500 border-r-cyan-500 animate-spin"></div>
          <span class="text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-widest animate-pulse">Loading Logs...</span>
        </div>
      </div>

      <!-- Table sub-header -->
      <div class="p-5 border-b border-slate-100 dark:border-slate-700/80 bg-slate-50/50 dark:bg-slate-900/10 flex items-center justify-between gap-4">
        <div class="flex items-center gap-3">
          <h5 class="text-xs font-black text-slate-800 dark:text-white uppercase tracking-wider">
            Audit Log Register
          </h5>
          <span class="bg-slate-200/65 dark:bg-slate-900 text-slate-650 dark:text-slate-450 px-2 py-0.5 rounded-lg text-[10px] font-black font-mono">
            {{ store.pagination.value.total ?? 0 }} records
          </span>
        </div>
        <!-- Rows per page -->
        <div class="flex items-center gap-2 shrink-0">
          <span class="text-xs font-semibold text-slate-500 dark:text-slate-400">Rows:</span>
          <select
            v-model="store.perPage.value"
            @change="store.fetchLogs()"
            class="px-2.5 py-1 text-xs border border-slate-250 dark:border-slate-700 rounded-lg bg-white dark:bg-slate-900 text-slate-700 dark:text-slate-200 focus:outline-none focus:border-cyan-500 transition-colors shadow-sm cursor-pointer"
          >
            <option :value="10">10</option>
            <option :value="20">20</option>
            <option :value="50">50</option>
            <option :value="100">100</option>
            <option :value="500">500</option>
          </select>
        </div>
      </div>

      <!-- Table -->
      <div class="overflow-x-auto grow">
        <table class="min-w-full text-xs">
          <thead>
            <tr class="border-b border-slate-100 dark:border-slate-700/60 bg-slate-50/80 dark:bg-slate-900/30">
              <th class="px-4 py-3 text-left font-black text-slate-500 dark:text-slate-400 uppercase tracking-wider whitespace-nowrap">Date</th>
              <th class="px-4 py-3 text-left font-black text-slate-500 dark:text-slate-400 uppercase tracking-wider whitespace-nowrap">Time</th>
              <th class="px-4 py-3 text-left font-black text-slate-500 dark:text-slate-400 uppercase tracking-wider whitespace-nowrap">Type</th>
              <th class="px-4 py-3 text-left font-black text-slate-500 dark:text-slate-400 uppercase tracking-wider whitespace-nowrap">Module</th>
              <th class="px-4 py-3 text-left font-black text-slate-500 dark:text-slate-400 uppercase tracking-wider">Description / Action</th>
              <th class="px-4 py-3 text-left font-black text-slate-500 dark:text-slate-400 uppercase tracking-wider">From</th>
              <th class="px-4 py-3 text-left font-black text-slate-500 dark:text-slate-400 uppercase tracking-wider">To</th>
              <th class="px-4 py-3 text-left font-black text-slate-500 dark:text-slate-400 uppercase tracking-wider whitespace-nowrap">Created By</th>
            </tr>
          </thead>
          <tbody>
            <!-- Empty state -->
            <tr v-if="!store.isLoading.value && store.logs.value.length === 0">
              <td colspan="8" class="py-20 text-center">
                <div class="flex flex-col items-center gap-3">
                  <div class="w-12 h-12 rounded-2xl bg-slate-100 dark:bg-slate-700 flex items-center justify-center">
                    <i class="mdi mdi-clipboard-text-search-outline text-2xl text-slate-400 dark:text-slate-500"></i>
                  </div>
                  <p class="text-sm font-bold text-slate-500 dark:text-slate-400">No audit logs found</p>
                  <p class="text-xs text-slate-400 dark:text-slate-500">Adjust your filters or date range to view records.</p>
                </div>
              </td>
            </tr>

            <!-- Data rows -->
            <tr
              v-for="log in store.logs.value"
              :key="log.id"
              class="border-b border-slate-50 dark:border-slate-700/40 hover:bg-slate-50/70 dark:hover:bg-slate-700/30 transition-colors duration-100"
            >
              <td class="px-4 py-3 text-slate-700 dark:text-slate-300 font-mono whitespace-nowrap">{{ log.date }}</td>
              <td class="px-4 py-3 text-slate-600 dark:text-slate-400 font-mono whitespace-nowrap">{{ log.time }}</td>
              <td class="px-4 py-3 whitespace-nowrap">
                <span
                  class="inline-flex items-center gap-1 px-2 py-0.5 rounded-lg text-[10px] font-black uppercase tracking-wider"
                  :class="actionTypeBadge(log.action_type)"
                >
                  <i :class="actionTypeIcon(log.action_type)" class="text-xs"></i>
                  {{ log.action_type_str || actionTypeLabel(log.action_type) }}
                </span>
              </td>
              <td class="px-4 py-3 whitespace-nowrap">
                <span class="px-2 py-0.5 bg-slate-100 dark:bg-slate-700 text-slate-600 dark:text-slate-300 rounded-lg text-[10px] font-bold">
                  {{ log.module }}
                </span>
              </td>
              <td class="px-4 py-3 text-slate-700 dark:text-slate-300 max-w-xs truncate" :title="log.action">
                {{ log.action }}
              </td>
              <td class="px-4 py-3 text-slate-500 dark:text-slate-400 max-w-[160px] truncate font-mono text-[11px]" :title="formatValue(log.oldvalue)">
                {{ formatValue(log.oldvalue) || '—' }}
              </td>
              <td class="px-4 py-3 text-slate-700 dark:text-slate-300 max-w-[160px] truncate font-mono text-[11px]" :title="formatValue(log.newvalue)">
                {{ formatValue(log.newvalue) || '—' }}
              </td>
              <td class="px-4 py-3 text-slate-700 dark:text-slate-300 whitespace-nowrap font-medium">{{ log.createdby }}</td>
            </tr>
          </tbody>
        </table>
      </div>

      <!-- Pagination footer -->
      <div
        v-if="store.logs.value.length > 0"
        class="p-4 border-t border-slate-100 dark:border-slate-700/80 bg-slate-50/50 dark:bg-slate-900/10"
      >
        <Pagination
          :data="{ from: store.pagination.value.from, to: store.pagination.value.to, total: store.pagination.value.total }"
          :current-page="store.pagination.value.current_page || 1"
          :total-pages="store.pagination.value.last_page || 1"
          :limit="3"
          :is-loading="store.isLoading.value"
          @page-changed="store.changePage"
        />
      </div>
    </div>

  </div>
</template>

<script setup lang="ts">
import { useTransactionLogs } from '../../composables/useTransactionLogs';

const store = useTransactionLogs();

const actionTypeOptions = [
  { value: '0', label: 'Insert' },
  { value: '1', label: 'Update' },
  { value: '2', label: 'Delete' },
];

function actionTypeBadge(type: number | string): string {
  const t = Number(type);
  if (t === 0) return 'bg-emerald-500/10 dark:bg-emerald-500/20 text-emerald-700 dark:text-emerald-400';
  if (t === 1) return 'bg-amber-500/10 dark:bg-amber-500/20 text-amber-700 dark:text-amber-400';
  if (t === 2) return 'bg-rose-500/10 dark:bg-rose-500/20 text-rose-700 dark:text-rose-400';
  return 'bg-slate-100 dark:bg-slate-700 text-slate-600 dark:text-slate-400';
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

function formatValue(val: any): string {
  if (!val) return '';
  if (typeof val === 'string') return val;
  if (Array.isArray(val)) return val.join(', ');
  if (typeof val === 'object') {
    return Object.entries(val).map(([k, v]) => `${k}: ${v}`).join(', ');
  }
  return String(val);
}
</script>