<template>
  <div class="relative flex-1 flex flex-col p-4 md:p-6 lg:p-8 space-y-6 select-none">
    <!-- LoadingState while loading -->
    <LoadingState :isVisible="store.isLoading.value" message="Syncing Transaction Logs..." />

    <!-- Breadcrumb & Banner Header -->
    <TransactionLogHeader class="no-print" />

    <!-- Stats Summary Cards -->
    <TransactionLogStats :store="store" class="no-print" />

    <!-- Inline Filter Controls -->
    <TransactionLogFilters :store="store" class="no-print" />

    <!-- Main Content Logs Grid/Table with Transitions -->
    <div class="mt-0 no-print">
      <Transition 
        mode="out-in" 
        enter-active-class="transition duration-150 ease-out" 
        enter-from-class="opacity-0 translate-y-1" 
        enter-to-class="opacity-100 translate-y-0" 
        leave-active-class="transition duration-100 ease-in" 
        leave-from-class="opacity-100 translate-y-0" 
        leave-to-class="opacity-0 translate-y-1"
      >
        <KeepAlive>
          <component 
            :is="store.viewMode.value === 'table' ? TransactionLogTable : TransactionLogGrid" 
            :store="store"
          />
        </KeepAlive>
      </Transition>
    </div>

    <!-- Pagination Footer -->
    <div class="flex flex-col sm:flex-row items-center justify-between gap-4 mt-4 pt-4 border-t border-slate-100 dark:border-slate-700/60 no-print">
      <!-- Entries Summary Details -->
      <div class="text-xs font-bold text-slate-500 dark:text-slate-400">
        Showing {{ store.dataList.value.from }} to {{ store.dataList.value.to }} of {{ store.dataList.value.total }} audit records
      </div>

      <!-- Pagination component -->
      <Pagination
        :data="{ from: store.dataList.value.from, to: store.dataList.value.to, total: store.dataList.value.total }"
        :currentPage="store.dataList.value.current_page || 1"
        :totalPages="store.dataList.value.last_page || 1"
        :limit="3"
        :isLoading="store.isLoading.value"
        @page-changed="store.changePage"
      />
    </div>

    <!-- Printable Report Layer (Hidden on web, visible during print) -->
    <div id="printTable" class="print-only">
      <div class="print-header-report border-b-2 border-black pb-4 mb-4 text-center">
        <h1 class="text-xl font-bold tracking-tight text-black">Start Up Builder Software Solutions Inc.</h1>
        <p class="text-xs text-slate-600">Mandaue City Cebu</p>
        <h2 class="text-sm font-black uppercase mt-3 tracking-wide">Timekeeping Access - Transaction Logs Report</h2>
        <p v-if="store.filter.datefrom || store.filter.dateto" class="text-[10px] font-bold text-slate-600 mt-1">
          Log Period: {{ store.filter.datefrom || 'Initial' }} to {{ store.filter.dateto || 'Current' }}
        </p>
      </div>

      <table class="w-full text-[10px] border-collapse font-sans">
        <thead>
          <tr class="border-b border-black text-left font-bold uppercase">
            <th class="py-2 px-3 border border-black text-center">Date</th>
            <th class="py-2 px-3 border border-black text-center">Time</th>
            <th class="py-2 px-3 border border-black text-center">Module</th>
            <th class="py-2 px-3 border border-black">Action / Description</th>
            <th class="py-2 px-3 border border-black">Old Value</th>
            <th class="py-2 px-3 border border-black">New Value</th>
            <th class="py-2 px-3 border border-black text-right">Performed By</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-black text-[9px] font-medium text-black">
          <tr v-for="log in store.dataList.value.data" :key="log.id" class="border-b border-black">
            <td class="py-2 px-3 border border-black text-center font-mono">{{ log.date }}</td>
            <td class="py-2 px-3 border border-black text-center font-mono">{{ log.time }}</td>
            <td class="py-2 px-3 border border-black text-center font-bold">{{ log.module }}</td>
            <td class="py-2 px-3 border border-black max-w-xs">{{ log.action }}</td>
            <td class="py-2 px-3 border border-black font-mono">{{ log.oldvalue }}</td>
            <td class="py-2 px-3 border border-black font-mono">{{ log.newvalue }}</td>
            <td class="py-2 px-3 border border-black text-right font-bold">{{ log.createdby }}</td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</template>

<script setup>
import { useTransactionLogs } from "../composables/useTransactionLogs";
import LoadingState from "@/src/components/LoadingState.vue";
import TransactionLogHeader from "../components/TransactionLogHeader.vue";
import TransactionLogStats from "../components/TransactionLogStats.vue";
import TransactionLogFilters from "../components/TransactionLogFilters.vue";
import TransactionLogTable from "../components/TransactionLogTable.vue";
import TransactionLogGrid from "../components/TransactionLogGrid.vue";

const store = useTransactionLogs();
</script>

<style>
/* Print stylesheet configs */
.print-only {
  display: none !important;
}

@media print {
  body * {
    visibility: hidden;
  }
  #printTable, #printTable * {
    visibility: visible;
  }
  #printTable {
    display: block !important;
    position: absolute;
    left: 0;
    top: 0;
    width: 100%;
  }
  .no-print {
    display: none !important;
  }
}
</style>