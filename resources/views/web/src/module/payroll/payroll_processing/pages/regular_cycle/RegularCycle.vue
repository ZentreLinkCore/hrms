<template>
  <div class="relative flex-1 flex flex-col p-4 md:p-6 lg:p-8 space-y-4 bg-slate-50/70 dark:bg-slate-950/40">
    <!-- Shared header — dynamically updates title and badges based on active tab -->
    <payroll-processing-header :active-tab="activeTab" />

    <!-- In-page processing status banner — shown when a run is still going but the
         modal was minimized/closed early, so progress stays visible on the page
         itself (avoids the fixed chatbot bubble covering a floating indicator) -->
    <Transition enter-active-class="transition ease-out duration-200" enter-from-class="opacity-0 -translate-y-2"
      enter-to-class="opacity-100 translate-y-0" leave-active-class="transition ease-in duration-150"
      leave-from-class="opacity-100 translate-y-0" leave-to-class="opacity-0 -translate-y-2">
      <processing-status-banner v-if="isProcessingActive && !isProgressModalOpen" label="Payroll Processing Roster"
        :progress="processingProgress" @view="isProgressModalOpen = true" />
    </Transition>

    <!-- Interrupted Task Resume Checkpoint Banner — shown when an unfinished process is detected -->
    <Transition enter-active-class="transition ease-out duration-200" enter-from-class="opacity-0 -translate-y-2"
      enter-to-class="opacity-100 translate-y-0" leave-active-class="transition ease-in duration-150"
      leave-from-class="opacity-100 translate-y-0" leave-to-class="opacity-0 -translate-y-2">
      <resume-processing-banner v-if="hasActiveCheckpoint && !isProcessingActive" :checkpoint="activeCheckpoint"
        @resume="handleResumeCheckpoint" @discard="handleDiscardCheckpoint" />
    </Transition>

    <!-- Cycle & Period Selector Header Bar (only renders if tabs or period options are present) -->
    <div v-if="isSeparateMode || periodsOptions.length"
      class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
      <!-- Cycle Selector Tabs: Regular Cycle | Retro Active (if separate) -->
      <div v-if="isSeparateMode"
        class="grid grid-cols-2 gap-1.5 w-full max-w-md p-1.5 bg-white dark:bg-slate-800 border border-slate-200/60 dark:border-slate-700 rounded-2xl shadow-sm">
        <button type="button" @click="activeTab = 'regular'"
          class="h-10 px-4 rounded-xl text-xs font-black tracking-wider uppercase flex items-center justify-center gap-2 transition-all duration-200 cursor-pointer"
          :class="activeTab === 'regular'
            ? 'bg-linear-to-r from-cyan-600 to-teal-600 text-white shadow-md shadow-cyan-500/20'
            : 'text-slate-600 hover:text-slate-900 dark:text-slate-400 dark:hover:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-700/60'">
          <i class="mdi mdi-sync text-base shrink-0"></i>
          <span class="truncate">Regular Cycle</span>
        </button>

        <button type="button" @click="activeTab = 'retro'"
          class="h-10 px-4 rounded-xl text-xs font-black tracking-wider uppercase flex items-center justify-center gap-2 transition-all duration-200 cursor-pointer"
          :class="activeTab === 'retro'
            ? 'bg-linear-to-r from-cyan-600 to-teal-600 text-white shadow-md shadow-cyan-500/20'
            : 'text-slate-600 hover:text-slate-900 dark:text-slate-400 dark:hover:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-700/60'">
          <i class="mdi mdi-history text-base shrink-0"></i>
          <span class="truncate">Retro Active</span>
          <span v-if="pendingRetro.employees.length"
            class="inline-flex items-center justify-center shrink-0 min-w-[18px] h-4 px-1.5 rounded-full bg-amber-500 text-white text-[9px] font-black shadow-xs">
            {{ pendingRetro.employees.length }}
          </span>
        </button>
      </div>

      <!-- Cutoff Period Selector Dropdown -->
      <div v-if="periodsOptions.length"
        class="flex items-center gap-2.5 bg-white dark:bg-slate-800 border border-slate-200/60 dark:border-slate-700 rounded-2xl p-2 px-3 shadow-sm min-w-[280px]">
        <i class="mdi mdi-calendar-range text-cyan-600 dark:text-cyan-400 text-lg shrink-0"></i>
        <div class="grow min-w-0">
          <label class="block text-[9px] font-black text-slate-400 uppercase tracking-wider mb-0.5">Cutoff Period</label>
          <c-select v-model="selectedPeriodId" :options="periodsOptions" placeholder="Select Cutoff Period"
            @update:model-value="onPeriodSelect" />
        </div>
      </div>
    </div>

    <!-- Regular Cycle tab -->
    <div v-show="activeTab === 'regular'" class="flex flex-col space-y-4">

      <!-- Statistics Panel Grid -->
      <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
        <!-- Headcount -->
        <div
          class="flex items-center gap-3.5 p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm hover:shadow-md transition-all duration-200">
          <div
            class="w-10 h-10 rounded-xl bg-cyan-500/10 dark:bg-cyan-500/20 text-cyan-600 dark:text-cyan-400 flex items-center justify-center shrink-0">
            <i class="mdi mdi-account-group text-xl"></i>
          </div>
          <div class="min-w-0">
            <p class="flex items-baseline gap-1.5 min-w-0">
              <span class="text-lg font-black text-slate-900 dark:text-white leading-tight font-mono">{{ stats.total
              }}</span>
              <span class="text-xs font-normal text-slate-400 truncate">({{ stats.withTimesheet }} Active)</span>
            </p>
            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider truncate mt-0.5">
              Headcount Summary
            </p>
          </div>
        </div>

        <!-- Pending queue -->
        <div
          class="flex items-center gap-3.5 p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm hover:shadow-md transition-all duration-200">
          <div
            class="w-10 h-10 rounded-xl bg-amber-500/10 dark:bg-amber-500/20 text-amber-600 dark:text-amber-400 flex items-center justify-center shrink-0">
            <i class="mdi mdi-timer-sand text-xl"></i>
          </div>
          <div class="min-w-0">
            <p class="flex items-baseline gap-1.5 min-w-0">
              <span class="text-lg font-black text-slate-900 dark:text-white leading-tight font-mono">{{ stats.pending
              }}</span>
              <span class="text-xs font-normal text-slate-400 truncate">Pending</span>
            </p>
            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider truncate mt-0.5">
              Calculations Queue
            </p>
          </div>
        </div>

        <!-- Total gross -->
        <div
          class="flex items-center gap-3.5 p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm hover:shadow-md transition-all duration-200">
          <div
            class="w-10 h-10 rounded-xl bg-emerald-500/10 dark:bg-emerald-500/20 text-emerald-600 dark:text-emerald-400 flex items-center justify-center shrink-0">
            <i class="mdi mdi-trending-up text-xl"></i>
          </div>
          <div class="min-w-0">
            <p class="text-lg font-black text-slate-900 dark:text-white leading-tight font-mono truncate">
              {{ formatCurrency(stats.totalGross) }}
            </p>
            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider truncate mt-0.5">
              Total Gross Pay
            </p>
          </div>
        </div>

        <!-- Total net -->
        <div
          class="flex items-center gap-3.5 p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm hover:shadow-md transition-all duration-200">
          <div
            class="w-10 h-10 rounded-xl bg-teal-500/10 dark:bg-teal-500/20 text-teal-600 dark:text-teal-400 flex items-center justify-center shrink-0">
            <i class="mdi mdi-cash-multiple text-xl"></i>
          </div>
          <div class="min-w-0">
            <p class="text-lg font-black text-slate-900 dark:text-white leading-tight font-mono truncate">
              {{ formatCurrency(stats.totalNet) }}
            </p>
            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider truncate mt-0.5">
              Total Net Pay
            </p>
          </div>
        </div>
      </div>

      <!-- Filters & Action Bar Card -->
      <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm overflow-hidden">

        <!-- ── Row 1: Processing Scope (Pay Group) ─────────────────────────── -->
        <div class="px-4 py-3 border-b border-slate-100 dark:border-slate-700/80 bg-slate-50/60 dark:bg-slate-900/20 flex flex-col sm:flex-row sm:items-center gap-3">
          <!-- Label -->
          <div class="flex items-center gap-1.5 shrink-0">
            <i class="mdi mdi-layers-outline text-cyan-600 dark:text-cyan-400 text-sm"></i>
            <span class="text-[10px] font-black text-slate-500 dark:text-slate-400 uppercase tracking-widest whitespace-nowrap">Processing Scope</span>
          </div>

          <!-- Pay Group selector + spinner -->
          <div class="flex items-center gap-2 w-full sm:w-64 shrink-0">
            <div class="min-w-0 grow rounded-lg transition-all"
              :class="!isPayGroupSelected ? 'ring-2 ring-cyan-500/30' : ''">
              <c-select v-model="selectedPayGroup" :options="uniquePayGroups" placeholder="-- Select Pay Group --"
                :disabled="isLoading" clearable />
            </div>
            <div v-if="isLoading" class="shrink-0" title="Loading pay group roster...">
              <div class="w-4 h-4 rounded-full border-2 border-cyan-500/25 border-t-cyan-600 dark:border-t-cyan-400 animate-spin"></div>
            </div>
          </div>

          <!-- Hint text when no group selected -->
          <p v-if="!isPayGroupSelected" class="text-[10px] text-slate-400 dark:text-slate-500 italic">
            Select a pay group to load the roster and enable processing controls.
          </p>

          <!-- Selected pay group badge -->
          <span v-else class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-cyan-50 dark:bg-cyan-500/10 text-cyan-700 dark:text-cyan-300 text-[10px] font-black uppercase tracking-wider">
            <i class="mdi mdi-account-multiple-check text-xs"></i>
            {{ selectedPayGroupLabel }}
          </span>

          <!-- Spacer + action buttons pushed to right -->
          <div class="flex flex-wrap items-center gap-2 sm:ml-auto shrink-0">
            <button type="button"
              class="h-9 px-4 bg-cyan-600 hover:bg-cyan-700 text-white rounded-lg text-xs font-bold transition-all duration-200 flex items-center gap-1.5 shadow-sm hover:shadow-md disabled:opacity-45 disabled:hover:bg-cyan-600 disabled:hover:shadow-sm disabled:cursor-not-allowed cursor-pointer"
              :disabled="!canProcess || payGroupEligibleIds.length === 0" @click="handleProcessAll"
              :title="!isPayGroupSelected
                ? 'Select a pay group first — runs are dispatched one group at a time'
                : `Calculate payroll for all eligible employees in ${selectedPayGroupLabel} (chunks of 10)`">
              <i class="mdi text-base" :class="isPayGroupSelected ? 'mdi-calculator' : 'mdi-lock-outline'"></i>
              <span class="whitespace-nowrap">Process Group ({{ payGroupEligibleIds.length }})</span>
            </button>

            <button type="button"
              class="h-9 px-4 bg-cyan-600 hover:bg-cyan-700 text-white rounded-lg text-xs font-bold transition-all duration-200 flex items-center gap-1.5 shadow-sm hover:shadow-md disabled:opacity-40 disabled:hover:bg-cyan-600 disabled:hover:shadow-sm disabled:cursor-not-allowed cursor-pointer"
              :disabled="!canProcess || selectedEmpIds.length === 0" @click="handleBulkProcess"
              :title="!isPayGroupSelected
                ? 'Select a pay group first — runs are dispatched one group at a time'
                : 'Calculate payroll for selected employees'">
              <i class="mdi mdi-calculator-variant text-base"
                :class="{ 'animate-pulse': selectedEmpIds.length > 0 }"></i>
              <span class="whitespace-nowrap">Process Selected ({{ selectedEmpIds.length }})</span>
            </button>
          </div>
        </div>

        <!-- ── Row 2: Display Filters ──────────────────────────────────────── -->
        <div class="px-4 py-3 flex flex-wrap items-center gap-3">
          <!-- Filter label -->
          <div class="flex items-center gap-1.5 shrink-0">
            <i class="mdi mdi-filter-outline text-slate-400 text-sm"></i>
            <span class="text-[10px] font-black text-slate-400 dark:text-slate-500 uppercase tracking-widest whitespace-nowrap">Filters</span>
          </div>

          <!-- Search -->
          <div class="relative w-full sm:w-64 shrink-0">
            <i class="mdi mdi-magnify absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-base"></i>
            <input v-model="searchQuery" type="text" placeholder="Search employee name, ID..."
              :disabled="!isPayGroupSelected"
              class="w-full h-9 pl-9 pr-3 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-lg text-xs text-slate-700 dark:text-slate-200 placeholder:text-slate-400 focus:outline-none focus:border-cyan-500 focus:ring-4 focus:ring-cyan-500/10 transition-all disabled:opacity-40 disabled:cursor-not-allowed" />
          </div>

          <!-- Department -->
          <div class="w-full sm:w-48 shrink-0">
            <c-select v-model="selectedDepartment" :options="uniqueDepartments" placeholder="All Departments"
              :disabled="!isPayGroupSelected" clearable />
          </div>

          <!-- Employee Type -->
          <div class="w-full sm:w-40 shrink-0">
            <c-select v-model="selectedEmployeeType" :options="uniqueEmployeeTypes" placeholder="All Types"
              :disabled="!isPayGroupSelected" clearable />
          </div>

          <!-- Status -->
          <div class="w-full sm:w-44 shrink-0">
            <c-select v-model="selectedStatus"
              :options="['Pending', 'Processed', 'Closed', 'No Rate', 'No Timesheet', 'Pending Retro']"
              placeholder="All Statuses" :disabled="!isPayGroupSelected" clearable />
          </div>

          <!-- Reset -->
          <button v-if="hasActiveFilters" type="button"
            class="h-9 px-3.5 shrink-0 border border-slate-200 dark:border-slate-700 rounded-lg text-xs font-bold text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-900 flex items-center gap-1.5 transition-colors cursor-pointer"
            @click="resetFilters">
            <i class="mdi mdi-restore text-sm"></i>
            <span>Reset Filters</span>
          </button>

          <!-- Filter-only hint -->
          <p v-if="isPayGroupSelected && hasActiveFilters" class="text-[10px] text-amber-500 dark:text-amber-400 italic ml-auto shrink-0">
            <i class="mdi mdi-information-outline"></i>
            Display filter only — processing scope is unaffected.
          </p>
        </div>
      </div>

      <!-- Main Data Table Container Card -->
      <div
        class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm overflow-hidden relative flex flex-col min-h-[640px]">

        <!-- Loading Spinner Overlay -->
        <div v-if="isLoading"
          class="absolute inset-0 z-50 flex flex-col items-center justify-center bg-white/60 dark:bg-slate-900/60 backdrop-blur-[2px] rounded-2xl transition-all duration-300">
          <div class="flex flex-col items-center gap-3">
            <div
              class="w-10 h-10 rounded-full border-4 border-cyan-500/20 border-t-cyan-500 border-r-cyan-500 animate-spin">
            </div>
            <span
              class="text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-widest animate-pulse">Loading
              Roster...</span>
          </div>
        </div>

        <!-- Table Sub-Header Banner -->
        <div
          class="p-4 border-b border-slate-100 dark:border-slate-700/80 bg-slate-50/50 dark:bg-slate-900/10 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
          <div class="flex items-center gap-2 min-w-0">
            <h5 class="text-xs font-black text-slate-800 dark:text-white uppercase tracking-wider truncate">
              Payroll Processing Roster
            </h5>
            <span
              class="shrink-0 bg-cyan-50 dark:bg-cyan-500/10 text-cyan-700 dark:text-cyan-300 px-2.5 py-0.5 rounded-lg text-[10px] font-black font-mono">
              {{ filteredEmployees.length }} active rows
            </span>
            <!-- Active processing scope -->
            <span v-if="isPayGroupSelected"
              class="inline-flex items-center gap-1 shrink-0 bg-emerald-50 dark:bg-emerald-500/10 text-emerald-700 dark:text-emerald-400 px-2.5 py-0.5 rounded-lg text-[10px] font-black uppercase tracking-wider">
              <i class="mdi mdi-account-multiple-check text-xs"></i>
              <span class="truncate max-w-[160px]">{{ selectedPayGroupLabel }}</span>
            </span>
          </div>

          <!-- Automatic Active Period Display Indicator -->
          <div v-if="period.period_start"
            class="flex flex-wrap items-center gap-2 shrink-0 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 px-3 py-1.5 rounded-xl shadow-xs">
            <i class="mdi mdi-calendar-clock text-cyan-600 dark:text-cyan-400 text-sm shrink-0"></i>
            <div class="flex items-center gap-1.5 text-xs min-w-0">
              <span class="font-semibold text-slate-500 dark:text-slate-400 shrink-0">Active Cutoff:</span>
              <span class="font-bold text-slate-800 dark:text-slate-100 font-mono truncate">
                {{ period.period_start }} to {{ period.period_end }}
              </span>
            </div>
            <span
              class="inline-flex items-center gap-1 shrink-0 px-2 py-0.5 rounded-md bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 text-[10px] font-black uppercase tracking-wider">
              <i class="mdi mdi-lock-check text-xs"></i>
              <span>Timekeeping Closed</span>
            </span>
          </div>
          <div v-else
            class="flex items-center gap-2 shrink-0 bg-amber-50 dark:bg-amber-950/20 border border-amber-200 dark:border-amber-800 px-3 py-1.5 rounded-xl text-xs font-semibold text-amber-700 dark:text-amber-400">
            <i class="mdi mdi-clock-alert-outline text-sm shrink-0"></i>
            <span>No closed timekeeping period available</span>
          </div>
        </div>

        <!-- Spec warning gate banner: Timekeeping not locked -->
        <div v-if="!gates.tk_closed"
          class="px-4 py-3 bg-rose-500/5 dark:bg-rose-950/10 border-b border-rose-100 dark:border-rose-800/40 text-rose-700 dark:text-rose-400 text-xs font-semibold flex items-start gap-2 leading-relaxed">
          <i class="mdi mdi-alert-circle text-base shrink-0"></i>
          <span>Timekeeping for this period is not yet closed. Payroll processing is disabled.</span>
        </div>

        <!-- Spec warning gate banner: Payroll already closed/finalized -->
        <div v-else-if="gates.pay_processed || stats.closed > 0"
          class="px-4 py-3 bg-rose-500/5 dark:bg-rose-950/10 border-b border-rose-100 dark:border-rose-800/40 text-rose-700 dark:text-rose-400 text-xs font-semibold flex items-start gap-2 leading-relaxed">
          <i class="mdi mdi-lock text-base shrink-0"></i>
          <span>Payroll has been closed and locked for this period. Calculations are read-only.</span>
        </div>

        <!-- Scope gate banner: a pay group must be picked before any run can be dispatched -->
        <div v-else-if="!isPayGroupSelected"
          class="px-4 py-3 bg-cyan-500/5 dark:bg-cyan-950/10 border-b border-cyan-100 dark:border-cyan-800/40 text-cyan-700 dark:text-cyan-400 text-xs font-semibold flex items-start gap-2 leading-relaxed">
          <i class="mdi mdi-account-multiple-check-outline text-base shrink-0"></i>
          <span>
            Select a <strong>Pay Group</strong> to enable payroll processing. Runs are dispatched one group at a time,
            and only employees under the selected group will be computed.
          </span>
        </div>

        <!-- Spec info banner: Ready to Lock -->
        <div v-else-if="stats.pending === 0 && filteredEmployees.length > 0"
          class="px-4 py-3 bg-emerald-500/5 dark:bg-emerald-950/10 border-b border-emerald-100 dark:border-emerald-800/40 text-emerald-700 dark:text-emerald-400 text-xs font-semibold flex items-start gap-2 leading-relaxed">
          <i class="mdi mdi-checkbox-marked-circle-outline text-base shrink-0 animate-pulse"></i>
          <span>All employee calculations completed! Roster is ready to be locked and finalized.</span>
        </div>

        <!-- simplebar Scroll wrapper around table -->
        <div class="grow flex flex-col">
          <simplebar style="max-height: 740px; overflow-y: auto;" class="grow">
            <payroll-processing-table :employees="paginatedEmployees" v-model:selectedEmpIds="selectedEmpIds"
              :gates="gates" :has-active-filters="hasActiveFilters" :can-process="canProcess"
              :pay-group-selected="isPayGroupSelected" @singleProcess="handleSingleProcess"
              @viewBreakdown="handleViewBreakdown" @resetFilters="resetFilters" />
          </simplebar>
        </div>

        <!-- Pagination Footer -->
        <div v-if="filteredEmployees.length > 0"
          class="p-4 border-t border-slate-100 dark:border-slate-700/80 bg-slate-50/50 dark:bg-slate-900/10 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
          <!-- Left Side: Page Sizes -->
          <div class="flex items-center gap-2 shrink-0 order-2 sm:order-1">
            <span class="text-xs font-semibold text-slate-500 dark:text-slate-400 whitespace-nowrap">
              Rows per page:
            </span>
            <div class="w-24">
              <c-select v-model="perPage" :options="perPageOptions" :searchable="false" />
            </div>
          </div>

          <!-- Right Side: Pagination selectors -->
          <div class="grow w-full order-1 sm:order-2">
            <Pagination :data="paginationData" :current-page="currentPage" :total-pages="totalPages" :limit="3"
              :is-loading="isLoading" @page-changed="(page) => currentPage = page" />
          </div>
        </div>
      </div>
    </div>
    <!-- /Regular Cycle tab -->

    <!-- Retro Active tab (embedded content only — shared header stays fixed above) -->
    <retro-active v-if="activeTab === 'retro'" :embedded="true" />

    <!-- 1. Calculation Drilldown breakdown modal -->
    <payslip-breakdown-modal :show="drilldownModal.show" :employee="drilldownModal.employee"
      @close="drilldownModal.show = false" />

    <!-- 2. Calculation Confirmation Prompt -->
    <process-confirm-modal :show="confirmModal.show" :title="confirmModal.title" :message="confirmModal.message"
      :count="confirmModal.count" :confirm-label="confirmModal.confirmLabel" @confirm="onProcessConfirmed"
      @cancel="confirmModal.show = false" />

    <!-- 3. Terminal Run Progress Modal — visibility is independent of the run itself,
         so dismissing it (backdrop/Escape) never interrupts the batch in progress -->
    <processing-progress-modal :is-active="isProgressModalOpen" :progress="processingProgress" :logs="processingLogs"
      :success="processingSuccess" @close="closeProgressModal" />

    <!-- 4. Pending Retro Prompt (separate mode, shown after the progress modal closes) -->
    <pending-retro-modal :show="pendingRetro.show" :employees="pendingRetro.employees" @process="goToRetroActive"
      @dismiss="dismissPendingRetro" />
  </div>
</template>

<script setup>
import { computed, ref, watch } from "vue";
import { useRoute } from "vue-router";
import { useToast } from "primevue/usetoast";
import { usePayrollProcessing } from "../../composables/usePayrollProcessing";
import RetroActive from "../retro_active/RetroActive.vue";
import { formatCurrency } from "@/src/utils/currency";

// Components imports (CSelect / Pagination are globally registered — no import needed)
import PayrollProcessingHeader from "../../components/PayrollProcessingHeader.vue";
import ProcessingStatusBanner from "../../components/ProcessingStatusBanner.vue";
import ResumeProcessingBanner from "../../components/ResumeProcessingBanner.vue";
import PayrollProcessingTable from "../../components/PayrollProcessingTable.vue";
import PayslipBreakdownModal from "../../components/PayslipBreakdownModal.vue";
import ProcessConfirmModal from "../../components/ProcessConfirmModal.vue";
import ProcessingProgressModal from "../../components/ProcessingProgressModal.vue";
import PendingRetroModal from "../../components/PendingRetroModal.vue";
import simplebar from "simplebar-vue";

// Init Composable and Toast
const store = usePayrollProcessing();
const toast = useToast();

// In-page tabs: Regular Cycle | Retro Active | Special Pay
const route = useRoute();
const activeTab = ref(
  route.query.tab === 'retro' || route.query.tab === 'retro_active'
    ? 'retro'
    : (route.query.tab === 'special' ? 'special' : 'regular')
);

watch(
  () => route.query.tab,
  (tab) => {
    if (tab === 'retro' || tab === 'retro_active') {
      activeTab.value = 'retro';
    } else if (tab === 'special') {
      activeTab.value = 'special';
    } else if (tab === 'regular') {
      activeTab.value = 'regular';
    }
  },
  { immediate: true }
);

const {
  employees,
  isLoading,
  selectedCutoffPeriod,
  period,
  gates,
  selectedEmpIds,
  searchQuery,
  selectedDepartment,
  selectedStatus,
  selectedEmployeeType,
  selectedPayGroup,
  uniquePayGroups,
  payGroupEligibleIds,
  selectedPayGroupLabel,
  isPayGroupSelected,
  isProcessingActive,
  isProgressModalOpen,
  processingProgress,
  processingLogs,
  processingSuccess,
  uniqueDepartments,
  uniqueEmployeeTypes,
  filteredEmployees,
  stats,
  periodsList,
  fetchRoster,
  resetFilters,
  processSelectedPayroll,
  pendingRetro,
  dismissPendingRetro,
  isSeparateMode,
  isSpecialSeparateMode,
  currentPage,
  perPage,
  paginatedEmployees,
  totalPages,
  paginationData,
  activeCheckpoint,
  hasActiveCheckpoint,
  handleResumeCheckpoint,
  handleDiscardCheckpoint
} = store;

// Reset active tab if selected tab mode is disabled (merged) by policy
watch([isSeparateMode, isSpecialSeparateMode], () => {
  if (activeTab.value === 'retro' && !isSeparateMode.value) {
    activeTab.value = 'regular';
  } else if (activeTab.value === 'special' && !isSpecialSeparateMode.value) {
    activeTab.value = 'regular';
  }
});

// Rows-per-page options for the footer c-select
const perPageOptions = [10, 20, 50, 100];

// Pay group is excluded — it is the run scope, not a display filter
const hasActiveFilters = computed(() => {
  return searchQuery.value !== "" ||
    selectedDepartment.value !== "" ||
    selectedStatus.value !== "" ||
    selectedEmployeeType.value !== "";
});

// A run is dispatched per pay group — every processing control stays locked until one is picked.
const canProcess = computed(() =>
  isPayGroupSelected.value && gates.value.tk_closed && !gates.value.pay_processed
);

// Period dropdown state
const selectedPeriodId = ref(null);
const periodsOptions = computed(() =>
  periodsList.value.map(p => ({
    value: p.id,
    label: `${p.period_start} to ${p.period_end}`
  }))
);

watch(() => period.value.id, (newId) => {
  if (newId && selectedPeriodId.value !== newId) {
    selectedPeriodId.value = newId;
  }
}, { immediate: true });

// Load roster when a period is picked from the dropdown
const onPeriodSelect = async (val) => {
  const periodId = val && typeof val === 'object' ? val.value : val;
  const selected = periodsList.value.find(p => String(p.id) === String(periodId));
  if (!selected) return;
  period.value.id = selected.id;
  period.value.period_start = selected.period_start;
  period.value.period_end = selected.period_end;
  await fetchRoster({
    idperiod: selected.id,
    from: selected.period_start,
    to: selected.period_end
  });
};

// Confirmation modal states
const confirmModal = ref({
  show: false,
  title: "",
  message: "",
  count: 0,
  confirmLabel: "Yes, Compute"
});
let pendingAction = null;

const requestProcessConfirm = ({ title, message, count, confirmLabel, action }) => {
  confirmModal.value = {
    show: true,
    title,
    message,
    count,
    confirmLabel: confirmLabel || "Yes, Process"
  };
  pendingAction = action;
};

const onProcessConfirmed = async () => {
  confirmModal.value.show = false;
  const action = pendingAction;
  pendingAction = null;
  if (action) {
    await action();
  }
};

// Drilldown details states
const drilldownModal = ref({
  show: false,
  employee: null
});

const handleViewBreakdown = (emp) => {
  drilldownModal.value = {
    show: true,
    employee: emp
  };
};

// Actions triggers
const handleSingleProcess = (empid) => {
  if (!isPayGroupSelected.value) {
    toast.add({
      severity: 'warn',
      summary: 'Pay Group Required',
      detail: 'Select a pay group first — payroll runs are dispatched one group at a time.',
      life: 3000
    });
    return;
  }

  const emp = employees.value.find(e => e.empid === empid);
  const name = emp ? emp.fullname : empid;

  requestProcessConfirm({
    title: "Process Payroll Calculation",
    message: `This will compute basic rates, night differentials, OT adjustments, and tax deductions for ${name} (${empid}).`,
    count: 1,
    action: async () => {
      await processSelectedPayroll([empid]);
      toast.add({
        severity: 'success',
        summary: 'Payroll Computed',
        detail: `Successfully processed pay entries for ${name}.`,
        life: 3000
      });
    }
  });
};

const handleProcessAll = () => {
  if (!isPayGroupSelected.value) {
    toast.add({
      severity: 'warn',
      summary: 'Pay Group Required',
      detail: 'Select a pay group first — payroll runs are dispatched one group at a time.',
      life: 3000
    });
    return;
  }

  // Scope is the selected pay group only, never the whole roster
  const eligibleIds = [...payGroupEligibleIds.value];

  if (eligibleIds.length === 0) {
    toast.add({
      severity: 'warn',
      summary: 'Nothing to Process',
      detail: `No eligible employees found under pay group "${selectedPayGroupLabel.value}" for this cutoff period.`,
      life: 3000
    });
    return;
  }

  requestProcessConfirm({
    title: `Process Pay Group — ${selectedPayGroupLabel.value}`,
    message: `This will run batch payroll computations for every eligible record under the "${selectedPayGroupLabel.value}" pay group for this cutoff period. Search and column filters narrow the table display only — they do not reduce this run.`,
    count: eligibleIds.length,
    confirmLabel: "Compute All",
    action: async () => {
      await processSelectedPayroll(eligibleIds);
      toast.add({
        severity: 'success',
        summary: 'Batch Run Complete',
        detail: `Payroll processed for ${eligibleIds.length} employees in "${selectedPayGroupLabel.value}".`,
        life: 3000
      });
    }
  });
};

const handleBulkProcess = () => {
  const ids = [...selectedEmpIds.value];
  if (ids.length === 0 || !isPayGroupSelected.value) return;

  requestProcessConfirm({
    title: "Process Selected Roster Lines",
    message: `This will calculate gross and net totals for the selected employees under the "${selectedPayGroupLabel.value}" pay group.`,
    count: ids.length,
    action: async () => {
      await processSelectedPayroll(ids);
      toast.add({
        severity: 'success',
        summary: 'Selected Processing Complete',
        detail: `Successfully processed ${ids.length} employee records.`,
        life: 3000
      });
    }
  });
};

/**
 * Called when the user closes/minimizes the processing progress modal (backdrop,
 * Escape, or the Close button). This ONLY toggles modal visibility — the batch run,
 * the roster refetch, and the pending-retro check all live in processSelectedPayroll
 * and keep running independently, surfacing via the background progress pill instead.
 */
const closeProgressModal = () => {
  isProgressModalOpen.value = false;
};

// Watch activeTab: when switching back to the regular cycle tab, automatically refetch roster
// so the table reflects any retro calculations that were just processed in Retro Active tab.
watch(activeTab, async (newTab) => {
  if (newTab === "regular") {
    await fetchRoster();
  }
});

// Notify-modal action: switch to the embedded Retro Active tab to review + process.
const goToRetroActive = () => {
  dismissPendingRetro();
  activeTab.value = "retro";
};
</script>