<template>
  <div class="relative flex-1 flex flex-col p-4 md:p-6 lg:p-8 space-y-6">
    <Toast />

    <!-- ── 1. Header Banner & Breadcrumbs ── -->
    <HeaderBanner
      portal="payroll"
      :breadcrumbs="[
        { label: 'Payroll' },
        { label: 'Reports', link: '/payroll/payroll-reports' },
        { label: 'Payslip Directory' }
      ]"
      title="Employee Payslip Directory"
      description="Manage, preview, generate, print, and bulk release employee payslips for active processed periods."
      icon-class="mdi-file-document-outline"
    >
      <template #actions>
        <router-link
          to="/payroll/payroll-reports"
          class="inline-flex items-center gap-1.5 rounded-xl bg-white/15 hover:bg-white/25 text-white text-xs font-bold px-3.5 py-2 backdrop-blur-sm transition-all shadow-sm cursor-pointer no-print"
        >
          <i class="mdi mdi-arrow-left text-sm"></i>
          <span>Back to Reports</span>
        </router-link>
      </template>
    </HeaderBanner>

    <!-- ── Release Success Notification Toast Banner ── -->
    <Transition
      enter-active-class="transition ease-out duration-300 transform"
      enter-from-class="opacity-0 -translate-y-4 scale-95"
      enter-to-class="opacity-100 translate-y-0 scale-100"
      leave-active-class="transition ease-in duration-200 transform"
      leave-from-class="opacity-100 translate-y-0 scale-100"
      leave-to-class="opacity-0 -translate-y-4 scale-95"
    >
      <div
        v-if="showReleaseSuccess"
        class="bg-emerald-50 dark:bg-emerald-950/80 border border-emerald-200 dark:border-emerald-700/60 rounded-2xl p-4 shadow-lg flex items-center justify-between gap-4 text-emerald-900 dark:text-emerald-100"
      >
        <div class="flex items-center gap-3">
          <div class="w-10 h-10 rounded-xl bg-emerald-500/20 text-emerald-600 dark:text-emerald-400 flex items-center justify-center text-xl shrink-0">
            <i class="mdi mdi-check-decagram"></i>
          </div>
          <div>
            <h5 class="text-xs font-black uppercase tracking-wider text-emerald-800 dark:text-emerald-200">
              Payslips Released Successfully
            </h5>
            <p class="text-xs font-medium text-emerald-700 dark:text-emerald-300 mt-0.5">
              {{ releaseSuccessMessage }}
            </p>
          </div>
        </div>
        <button
          type="button"
          @click="showReleaseSuccess = false"
          class="text-emerald-600 dark:text-emerald-400 hover:text-emerald-800 dark:hover:text-emerald-200 p-1 rounded-lg hover:bg-emerald-100 dark:hover:bg-emerald-900/40 transition-colors cursor-pointer"
        >
          <i class="mdi mdi-close text-lg"></i>
        </button>
      </div>
    </Transition>

    <!-- ── 2. KPI Metrics Summary Grid ── -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
      <!-- Total Headcount -->
      <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm p-4 flex items-center justify-between">
        <div>
          <span class="block text-[10px] font-black uppercase text-slate-400 dark:text-slate-500 tracking-wider">
            Total Processed Roster
          </span>
          <span class="text-lg font-black text-slate-900 dark:text-white font-mono mt-0.5 block">
            {{ stats.total }} Employees
          </span>
          <span class="text-[10px] font-semibold text-emerald-600 dark:text-emerald-400 mt-0.5 block">
            {{ stats.released }} Released
          </span>
        </div>
        <div class="w-11 h-11 rounded-2xl bg-cyan-500/10 dark:bg-cyan-500/20 text-cyan-600 dark:text-cyan-400 flex items-center justify-center text-xl shrink-0">
          <i class="mdi mdi-account-group-outline"></i>
        </div>
      </div>

      <!-- Total Net Disbursement -->
      <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm p-4 flex items-center justify-between">
        <div>
          <span class="block text-[10px] font-black uppercase text-slate-400 dark:text-slate-500 tracking-wider">
            Total Net Disbursement
          </span>
          <span class="text-lg font-black text-slate-900 dark:text-white font-mono mt-0.5 block">
            {{ formatCurrency(stats.totalNet) }}
          </span>
          <span class="text-[10px] font-semibold text-slate-400 mt-0.5 block">
            Payroll Period Net Total
          </span>
        </div>
        <div class="w-11 h-11 rounded-2xl bg-emerald-500/10 dark:bg-emerald-500/20 text-emerald-600 dark:text-emerald-400 flex items-center justify-center text-xl shrink-0">
          <i class="mdi mdi-cash-multiple"></i>
        </div>
      </div>

      <!-- Released Payslips -->
      <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm p-4 flex items-center justify-between">
        <div>
          <span class="block text-[10px] font-black uppercase text-slate-400 dark:text-slate-500 tracking-wider">
            Released Payslips
          </span>
          <span class="text-lg font-black text-emerald-600 dark:text-emerald-400 font-mono mt-0.5 block">
            {{ stats.released }} Payslips
          </span>
          <span class="text-[10px] font-semibold text-emerald-600 dark:text-emerald-400 mt-0.5 block">
            {{ stats.releasedPct }}% of Roster Released
          </span>
        </div>
        <div class="w-11 h-11 rounded-2xl bg-emerald-500/10 dark:bg-emerald-500/20 text-emerald-600 dark:text-emerald-400 flex items-center justify-center text-xl shrink-0">
          <i class="mdi mdi-send-check-outline"></i>
        </div>
      </div>

      <!-- Pending Release -->
      <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm p-4 flex items-center justify-between">
        <div>
          <span class="block text-[10px] font-black uppercase text-slate-400 dark:text-slate-500 tracking-wider">
            Pending Release
          </span>
          <span class="text-lg font-black text-amber-600 dark:text-amber-400 font-mono mt-0.5 block">
            {{ stats.pending }} Payslips
          </span>
          <span class="text-[10px] font-semibold text-slate-400 mt-0.5 block">
            Awaiting Batch Distribution
          </span>
        </div>
        <div class="w-11 h-11 rounded-2xl bg-amber-500/10 dark:bg-amber-500/20 text-amber-600 dark:text-amber-400 flex items-center justify-center text-xl shrink-0">
          <i class="mdi mdi-clock-alert-outline"></i>
        </div>
      </div>
    </div>

    <!-- ── 3. Filters & Action Bar Card ── -->
    <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm overflow-hidden">

      <!-- ── Row 1: Processing Scope & Batch Actions ── -->
      <div class="px-4 py-3 border-b border-slate-100 dark:border-slate-700/80 bg-slate-50/60 dark:bg-slate-900/20 flex flex-col lg:flex-row lg:items-center justify-between gap-3">
        
        <!-- Left: Scope selectors -->
        <div class="flex flex-wrap items-center gap-3 shrink-0">
          <div class="flex items-center gap-1.5 shrink-0">
            <i class="mdi mdi-calendar-search text-cyan-600 dark:text-cyan-400 text-sm"></i>
            <span class="text-[10px] font-black text-slate-500 dark:text-slate-400 uppercase tracking-widest whitespace-nowrap">Pay Period</span>
          </div>

          <!-- Cycle Selector -->
          <div class="w-full sm:w-36 shrink-0">
            <c-select v-model="cycle" :options="cycleOptions" placeholder="Cycle" :searchable="false" @change="onCycleChange" />
          </div>

          <!-- Year Selector -->
          <div class="w-full sm:w-32 shrink-0">
            <c-select v-model="selectedYear" :options="yearsOptions" placeholder="Select Year" :searchable="false" @change="onYearChange" />
          </div>

          <!-- Period Selector -->
          <div class="w-full sm:w-60 shrink-0">
            <c-select v-model="selectedPeriodId" :options="periodsOptions" placeholder="-- Select Period --" :disabled="periodsOptions.length === 0" :searchable="false" @change="onPeriodSelect" />
          </div>

          <!-- Period Lock Status -->
          <span
            class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-[10px] font-black uppercase tracking-wider border shrink-0"
            :class="period.pay_process_status === 1
              ? 'bg-emerald-50 text-emerald-700 border-emerald-200 dark:bg-emerald-500/15 dark:text-emerald-300 dark:border-emerald-500/30'
              : 'bg-amber-50 text-amber-700 border-amber-200 dark:bg-amber-500/15 dark:text-amber-300 dark:border-amber-500/30'"
          >
            <i class="mdi text-xs" :class="period.pay_process_status === 1 ? 'mdi-lock-check-outline' : 'mdi-lock-open-outline'"></i>
            {{ period.pay_process_status === 1 ? 'Finalized' : 'Draft' }}
          </span>
        </div>

        <!-- Right: Batch Action Buttons -->
        <div class="flex flex-wrap items-center gap-2 lg:ml-auto shrink-0">
          <button
            type="button"
            @click="batchPrint(toast)"
            :disabled="roster.length === 0 || isLoading"
            class="h-9 px-3.5 border border-slate-200 dark:border-slate-700 rounded-xl text-xs font-bold text-slate-700 dark:text-slate-200 hover:bg-slate-50 dark:hover:bg-slate-800 transition-all flex items-center gap-1.5 disabled:opacity-40 disabled:cursor-not-allowed cursor-pointer shadow-sm"
          >
            <i class="mdi mdi-printer text-sm"></i>
            <span>Print All</span>
          </button>

          <button
            type="button"
            @click="batchDownload(toast)"
            :disabled="roster.length === 0 || isLoading"
            class="h-9 px-3.5 border border-slate-200 dark:border-slate-700 rounded-xl text-xs font-bold text-slate-700 dark:text-slate-200 hover:bg-slate-50 dark:hover:bg-slate-800 transition-all flex items-center gap-1.5 disabled:opacity-40 disabled:cursor-not-allowed cursor-pointer shadow-sm"
          >
            <i class="mdi mdi-download text-sm"></i>
            <span>Download All</span>
          </button>

          <button
            type="button"
            @click="promptReleasePayslips(toast)"
            :disabled="roster.length === 0 || period.pay_process_status !== 1 || isActionLoading || stats.pending === 0"
            class="h-9 px-4 bg-cyan-600 hover:bg-cyan-700 text-white rounded-xl text-xs font-bold transition-all flex items-center gap-1.5 shadow-sm hover:shadow-md disabled:opacity-40 disabled:hover:bg-cyan-600 disabled:cursor-not-allowed cursor-pointer"
            title="Batch release payslips to employees for online viewing"
          >
            <i v-if="!isActionLoading" class="mdi mdi-send-circle-outline text-sm"></i>
            <i v-else class="mdi mdi-loading mdi-spin text-sm"></i>
            <span>{{ isActionLoading ? 'Releasing...' : `Release All (${stats.pending})` }}</span>
          </button>
        </div>
      </div>

      <!-- ── Row 2: Filters & Search ── -->
      <div class="p-3.5 flex flex-col md:flex-row md:items-center justify-between gap-3">
        <!-- Text search -->
        <div class="relative w-full md:w-72 shrink-0">
          <i class="mdi mdi-magnify absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-base"></i>
          <input
            v-model="searchQuery"
            type="text"
            placeholder="Search employee name, ID..."
            class="w-full pl-9 pr-3 py-2 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl text-xs text-slate-700 dark:text-slate-200 placeholder:text-slate-400 focus:outline-none focus:border-cyan-500 focus:ring-2 focus:ring-cyan-500/10 transition-all"
          />
        </div>

        <!-- Filters Group -->
        <div class="flex flex-wrap items-center gap-2.5 grow">
          <!-- Pay Group filter -->
          <div class="w-full sm:w-48">
            <c-select v-model="selectedPayGroup" :options="payGroupOptions" placeholder="All Pay Groups" clearable />
          </div>

          <!-- Department filter -->
          <div class="w-full sm:w-48">
            <c-select v-model="selectedDepartment" :options="departmentOptions" placeholder="All Departments" clearable />
          </div>

          <!-- Release Status filter -->
          <div class="w-full sm:w-40">
            <c-select v-model="selectedReleaseStatus" :options="releaseStatusOptions" placeholder="All Statuses" clearable />
          </div>

          <!-- Reset Button -->
          <button
            v-if="hasActiveFilters"
            type="button"
            class="h-9 px-3 border border-slate-200 dark:border-slate-700 rounded-xl text-xs font-bold text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-800 flex items-center gap-1.5 transition-colors cursor-pointer"
            @click="resetFilters"
          >
            <i class="mdi mdi-restore text-sm"></i>
            <span>Reset</span>
          </button>
        </div>
      </div>
    </div>

    <!-- ── 4. Main Roster Table Panel ── -->
    <div class="grow min-h-0">
      <PayslipRosterPanel
        :employees="paginatedRoster"
        :total-count="filteredRoster.length"
        :is-loading="isLoading"
        v-model:per-page="perPage"
        :current-page="currentPage"
        :total-pages="totalPages"
        :pagination-data="paginationData"
        :period-status="period.pay_process_status"
        @page-changed="currentPage = $event"
        @select="viewEmployeePayslip"
      />
    </div>

    <!-- ── 5. Confirm Release Modal ── -->
    <ProcessConfirmModal
      :show="showReleaseConfirm"
      title="Release All Payslips"
      :message="`Are you sure you want to release payslips for all unreleased employees in pay period ${period.period_start} to ${period.period_end}? Once released, employees will immediately be able to view their payslip statements.`"
      :count="unreleasedCount"
      confirm-label="Release All Payslips"
      @confirm="confirmRelease(toast)"
      @cancel="showReleaseConfirm = false"
    />

    <!-- ── 6. Payslip Document Overlay Modal ── -->
    <PayslipDocumentModal
      v-model:show="showPreview"
      :period="payslipData?.period"
      :employee="payslipData?.employee"
      :company="payslipData?.company"
      :signatories="payslipData?.signatories"
      :ytd="payslipData?.ytd"
      :loading="isModalLoading"
      accent="cyan"
    />
  </div>
</template>

<script setup lang="ts">
import Toast from 'primevue/toast';
import { useToast } from 'primevue/usetoast';
import HeaderBanner from '@/src/components/HeaderBanner.vue';
import { formatCurrency } from '@/src/utils/currency';
import { usePayrollPayslip } from './composables/usePayrollPayslip';
import PayslipRosterPanel from './components/PayslipRosterPanel.vue';
import PayslipDocumentModal from '@/src/components/payslip/PayslipDocumentModal.vue';
import ProcessConfirmModal from '@/src/module/payroll/payroll_processing/components/ProcessConfirmModal.vue';

const toast = useToast();
const {
  cycle,
  cycleOptions,
  onCycleChange,
  isLoading,
  isModalLoading,
  isActionLoading,
  period,
  roster,
  filteredRoster,
  stats,
  searchQuery,
  selectedPayGroup,
  payGroupOptions,
  selectedDepartment,
  selectedReleaseStatus,
  releaseStatusOptions,
  departmentOptions,
  hasActiveFilters,
  resetFilters,
  currentPage,
  perPage,
  payslipData,
  showPreview,
  totalPages,
  paginatedRoster,
  paginationData,
  viewEmployeePayslip,
  showReleaseConfirm,
  showReleaseSuccess,
  releaseSuccessMessage,
  unreleasedCount,
  promptReleasePayslips,
  confirmRelease,
  batchPrint,
  batchDownload,
  selectedPeriodId,
  periodsOptions,
  onPeriodSelect,
  selectedYear,
  yearsOptions,
  onYearChange
} = usePayrollPayslip();
</script>