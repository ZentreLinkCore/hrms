<template>
  <div class="relative flex-1 flex flex-col p-4 md:p-6 lg:p-8 space-y-6 select-none bg-slate-50/70 dark:bg-slate-950/40">
    <!-- Header Banner -->
    <HeaderBanner
      portal="payroll"
      :breadcrumbs="[
        { label: 'Payroll' },
        { label: 'Payroll Entries', link: '/payroll/payroll-entries' },
        { label: 'Service Charges' }
      ]"
      title="Service Charges"
      description="Distribute and allocate collected service charges across eligible employees."
      icon-class="mdi-room-service-outline"
    />

    <!-- Quick Stat Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
      <!-- Total Pools -->
      <div class="flex items-center gap-3.5 p-4 bg-white/95 dark:bg-slate-800/95 rounded-2xl border border-slate-200/70 dark:border-slate-700 shadow-sm hover:shadow-md transition-shadow">
        <div class="w-10 h-10 rounded-xl bg-cyan-500/10 dark:bg-cyan-500/20 text-cyan-600 dark:text-cyan-400 flex items-center justify-center shrink-0">
          <i class="mdi mdi-format-list-bulleted-square text-xl"></i>
        </div>
        <div class="min-w-0">
          <p class="text-lg font-black text-slate-900 dark:text-white leading-tight">{{ totalPools }}</p>
          <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider truncate mt-0.5">Total Pools</p>
        </div>
      </div>

      <!-- Draft Pools -->
      <div class="flex items-center gap-3.5 p-4 bg-white/95 dark:bg-slate-800/95 rounded-2xl border border-slate-200/70 dark:border-slate-700 shadow-sm hover:shadow-md transition-shadow">
        <div class="w-10 h-10 rounded-xl bg-amber-500/10 dark:bg-amber-500/20 text-amber-600 dark:text-amber-400 flex items-center justify-center shrink-0">
          <i class="mdi mdi-timer-sand text-xl"></i>
        </div>
        <div class="min-w-0">
          <p class="text-lg font-black text-slate-900 dark:text-white leading-tight">{{ draftCount }}</p>
          <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider truncate mt-0.5">Draft Pool(s)</p>
        </div>
      </div>

      <!-- Distributed Amount -->
      <div class="flex items-center gap-3.5 p-4 bg-white/95 dark:bg-slate-800/95 rounded-2xl border border-slate-200/70 dark:border-slate-700 shadow-sm hover:shadow-md transition-shadow">
        <div class="w-10 h-10 rounded-xl bg-emerald-500/10 dark:bg-emerald-500/20 text-emerald-600 dark:text-emerald-400 flex items-center justify-center shrink-0">
          <i class="mdi mdi-checkbox-marked-circle-outline text-xl"></i>
        </div>
        <div class="min-w-0">
          <p class="text-lg font-black text-slate-900 dark:text-white leading-tight font-mono">{{ formatCurrency(totalDistributedAmount) }}</p>
          <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider truncate mt-0.5">{{ distributedCount }} Distributed</p>
        </div>
      </div>

      <!-- Active Period -->
      <div class="flex items-center gap-3.5 p-4 bg-white/95 dark:bg-slate-800/95 rounded-2xl border border-slate-200/70 dark:border-slate-700 shadow-sm hover:shadow-md transition-shadow">
        <div class="w-10 h-10 rounded-xl bg-teal-500/10 dark:bg-teal-500/20 text-teal-600 dark:text-teal-400 flex items-center justify-center shrink-0">
          <i class="mdi mdi-calendar-check-outline text-xl"></i>
        </div>
        <div class="min-w-0">
          <p class="text-sm font-bold text-slate-900 dark:text-white truncate">{{ selectedPeriod?.period_name || '—' }}</p>
          <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider truncate mt-0.5">Target Pay Period</p>
        </div>
      </div>
    </div>

    <!-- Pool Form -->
    <ServiceChargePoolForm
      :form="form"
      :payPeriods="payPeriodOptions"
      :transactionTypes="transactionTypeOptions"
      :headcount="headcount"
      :totalWorkhours="totalWorkhours"
      :scHourlyRate="scHourlyRate"
      :perHeadAmount="perHeadAmount"
      :isPeriodClosed="isPeriodClosed"
      :isPeriodAlreadyDistributed="isPeriodAlreadyDistributed"
      :canDistribute="canDistribute"
      :isDistributing="isDistributing"
      @update:idpayperiod="form.idpayperiod = $event"
      @update:idtranstype="form.idtranstype = $event"
      @update:pool_amount="form.pool_amount = $event"
      @update:method="form.method = $event"
      @distribute="distribute"
    />

    <!-- Eligible + Share Preview -->
    <EligibleSharePreviewTable
      :rows="previewRows"
      :method="form.method"
      :totalWeight="totalWeight"
      :distributedTotal="distributedTotal"
      :poolAmount="form.pool_amount"
      :scHourlyRate="scHourlyRate"
      :perHeadAmount="perHeadAmount"
      :isLoading="isPreviewing"
      :pagination="previewPagination"
      :searchQuery="previewSearch"
      :totalEligible="headcount"
      @page-changed="handlePreviewPageChange"
      @search-changed="(q) => (previewSearch = q)"
    />

    <!-- Past Pools List -->
    <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm overflow-hidden relative flex flex-col min-h-[300px]">
      <div class="p-5 border-b border-slate-100 dark:border-slate-700/80 bg-slate-50/60 dark:bg-slate-900/10 flex flex-col md:flex-row items-center justify-between gap-3">
        <div class="flex items-center gap-2">
          <h5 class="text-xs font-black text-slate-800 dark:text-white uppercase tracking-wider">Service Charge Pools</h5>
          <span class="bg-cyan-50 dark:bg-cyan-500/10 text-cyan-700 dark:text-cyan-300 px-2.5 py-0.5 rounded-lg text-[10px] font-black font-mono">
            {{ totalPools }} pools
          </span>
        </div>

        <!-- Filters -->
        <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2 w-full md:w-auto">
          <div class="relative flex-1 sm:w-56">
            <i class="mdi mdi-magnify absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-base"></i>
            <input
              v-model="filters.search"
              type="search"
              placeholder="Search period or type..."
              class="w-full pl-9 pr-3 py-2 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl text-xs text-slate-700 dark:text-slate-100 placeholder:text-slate-400 focus:outline-none focus:border-cyan-500 focus:ring-4 focus:ring-cyan-500/10 transition-all"
            />
          </div>
          <div class="sm:w-44">
            <CSelect
              v-model="filters.status"
              :options="[{ value: 0, label: 'Draft' }, { value: 1, label: 'Distributed' }]"
              placeholder="All Statuses"
              clearable
            />
          </div>
          <button
            @click="resetFilters"
            class="px-3.5 py-2 border border-slate-200 dark:border-slate-700 rounded-xl text-xs font-bold text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-800 flex items-center justify-center gap-1.5 transition-colors cursor-pointer"
          >
            <i class="mdi mdi-restore text-sm"></i>
            <span>Reset</span>
          </button>
        </div>
      </div>

      <ServiceChargeListTable
        :pools="pools"
        :isLoading="isLoading"
        class="flex-1"
        @view="openDetailModal"
        @delete="deletePool"
      />

      <div v-if="totalPools > 0" class="mt-auto px-5 py-2 border-t border-slate-100 dark:border-slate-700/80 bg-slate-50/50 dark:bg-slate-900/10">
        <Pagination
          :data="{ from: poolPagination.from, to: poolPagination.to, total: poolPagination.total }"
          :currentPage="poolPagination.currentPage"
          :totalPages="poolPagination.lastPage"
          :isLoading="isLoading"
          @page-changed="handlePoolPageChange"
        />
      </div>
    </div>

    <!-- Transaction Detail Modal -->
    <ServiceChargeDetailModal
      v-model:show="isDetailModalOpen"
      :detail="selectedPoolDetail"
      :isLoading="isLoadingDetail"
    />
  </div>
</template>

<script setup lang="ts">
import HeaderBanner from '@/src/components/HeaderBanner.vue';
import { useServiceCharges } from './composables/useServiceCharges';
import ServiceChargePoolForm from './components/ServiceChargePoolForm.vue';
import EligibleSharePreviewTable from './components/EligibleSharePreviewTable.vue';
import ServiceChargeListTable from './components/ServiceChargeListTable.vue';
import ServiceChargeDetailModal from './components/ServiceChargeDetailModal.vue';
import { formatCurrency } from '@/src/utils/currency';

const {
  isLoading,
  isPreviewing,
  isDistributing,
  isLoadingDetail,
  isDetailModalOpen,
  selectedPoolDetail,
  pools,
  totalPools,
  payPeriodOptions,
  transactionTypeOptions,
  form,
  filters,

  previewSearch,
  previewRows,
  previewPagination,
  totalWeight,
  totalWorkhours,
  scHourlyRate,
  perHeadAmount,
  headcount,
  distributedTotal,
  selectedPeriod,
  isPeriodClosed,
  isPeriodAlreadyDistributed,
  canDistribute,

  poolPagination,
  totalDistributedAmount,
  draftCount,
  distributedCount,

  distribute,
  deletePool,
  openDetailModal,
  handlePreviewPageChange,
  handlePoolPageChange,
  resetFilters,
} = useServiceCharges();
</script>

