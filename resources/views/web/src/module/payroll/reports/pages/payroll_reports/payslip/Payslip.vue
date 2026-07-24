<template>
  <div class="relative flex-1 flex flex-col p-4 md:p-6 lg:p-8 space-y-6 select-none">
    
    <!-- ── 1. Header Banner & Breadcrumbs ── -->
    <HeaderBanner
      portal="payroll"
      :breadcrumbs="[
        { label: 'Payroll' },
        { label: 'Reports', link: '/payroll/payroll-reports' },
        { label: 'Payslip' }
      ]"
      title="Employee Payslip Directory"
      description="Manage, preview, generate, print, and bulk release employee payslips for active processed periods."
      icon-class="mdi-file-document-outline"
    >
      <template #actions>
        <router-link
          to="/payroll/payroll-reports"
          class="px-4 py-2 rounded-xl bg-white/15 hover:bg-white/25 text-white text-xs font-bold flex items-center gap-1.5 backdrop-blur-sm transition-all cursor-pointer no-print"
        >
          <i class="mdi mdi-arrow-left"></i>
          <span>Payroll Reports</span>
        </router-link>
      </template>
    </HeaderBanner>

    <!-- ── 2. Active Pay Period Dropdown Selector ── -->
    <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm p-4 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
      <div class="flex items-center gap-3">
        <div class="w-10 h-10 rounded-xl bg-cyan-500/10 dark:bg-cyan-500/20 text-cyan-600 dark:text-cyan-400 flex items-center justify-center shrink-0">
          <i class="mdi mdi-calendar-range text-xl"></i>
        </div>
        <div>
          <p class="text-xs font-black text-slate-900 dark:text-white uppercase tracking-wider">Active Pay Period</p>
          <p class="text-[11px] text-slate-500 dark:text-slate-400 font-medium">Select a pay period from the dropdown to list payslips.</p>
        </div>
      </div>
      <div class="flex flex-col sm:flex-row items-center gap-3 w-full lg:w-auto">
        <div class="flex items-center gap-2 shrink-0 w-full sm:w-48">
          <label class="text-xs font-bold text-slate-500 dark:text-slate-400 whitespace-nowrap">Cycle:</label>
          <div class="w-full">
            <c-select
              v-model="cycle"
              :options="cycleOptions"
              placeholder="Cycle"
              :searchable="false"
              @change="onCycleChange"
            />
          </div>
        </div>
        <div class="flex items-center gap-2 shrink-0 w-full sm:w-44">
          <label class="text-xs font-bold text-slate-500 dark:text-slate-400 whitespace-nowrap">Year:</label>
          <div class="w-full">
            <c-select
              v-model="selectedYear"
              :options="yearsOptions"
              placeholder="Select Year"
              :searchable="false"
              @change="onYearChange"
            />
          </div>
        </div>
        <div class="w-full sm:w-64">
          <c-select 
            v-model="selectedPeriodId" 
            :options="periodsOptions" 
            placeholder="-- Select Period --"
            :disabled="periodsOptions.length === 0"
            :searchable="false"
            @change="onPeriodSelect"
          />
        </div>
      </div>
    </div>

    <!-- ── 3. Roster Panel ── -->
    <div class="grow min-h-0">
      <PayslipRosterPanel
        :employees="paginatedRoster"
        :total-count="roster.length"
        v-model:search-query="searchQuery"
        v-model:selected-department="selectedDepartment"
        :department-options="departmentOptions"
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

    <!-- ── 4. Batch Operations Action Bar ── -->
    <PayslipBatchBar
      :period-status="period.pay_process_status"
      :disabled="roster.length === 0 || isLoading"
      :is-action-loading="isActionLoading"
      @print="batchPrint(toast)"
      @download="batchDownload(toast)"
      @release="promptReleasePayslips(toast)"
    />

    <!-- ── Release Confirmation Modal ── -->
    <ProcessConfirmModal
      :show="showReleaseConfirm"
      title="Release All Payslips"
      :message="`Are you sure you want to release payslips for all unreleased employees in pay period ${period.period_start} to ${period.period_end}? Once released, employees will immediately be able to view their payslip statement.`"
      :count="unreleasedCount"
      confirm-label="Release All Payslips"
      @confirm="confirmRelease(toast)"
      @cancel="showReleaseConfirm = false"
    />

    <!-- ── 5. Payslip Preview Overlay Modal (Themed Cyan) ── -->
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
import { useToast } from 'primevue/usetoast';
import HeaderBanner from '@/src/components/HeaderBanner.vue';
import { usePayrollPayslip } from './composables/usePayrollPayslip';
import PayslipRosterPanel from './components/PayslipRosterPanel.vue';
import PayslipBatchBar from './components/PayslipBatchBar.vue';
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
  periodStart,
  periodEnd,
  period,
  roster,
  searchQuery,
  selectedDepartment,
  currentPage,
  perPage,
  selectedEmployee,
  payslipData,
  showPreview,
  departmentOptions,
  totalPages,
  paginatedRoster,
  paginationData,
  viewEmployeePayslip,
  releasePeriodPayslips,
  showReleaseConfirm,
  unreleasedCount,
  promptReleasePayslips,
  confirmRelease,
  batchPrint,
  batchDownload,
  periodsList,
  selectedPeriodId,
  periodsOptions,
  onPeriodSelect,
  selectedYear,
  availableYears,
  yearsOptions,
  onYearChange
} = usePayrollPayslip();
</script>