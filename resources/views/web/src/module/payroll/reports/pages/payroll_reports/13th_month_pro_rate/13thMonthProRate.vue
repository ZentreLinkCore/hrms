<template>
  <div class="relative flex-1 flex flex-col p-4 md:p-6 lg:p-8 space-y-6">
    <!-- Teleported Export Loading Overlay -->
    <Teleport to="body">
      <LoadingState :is-visible="exporting" message="Generating and downloading 13th Month Pro-Rate Excel report..." />
    </Teleport>

    <!-- 1. Header Banner -->
    <ThirteenthMonthHeader />

    <!-- 2. Filters & Export Toolbar -->
    <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-xs p-4 space-y-4">
      <div class="flex flex-col xl:flex-row xl:items-center justify-between gap-4">
        <!-- Filters list -->
        <div class="flex flex-wrap items-center gap-3 grow">
          <!-- Search input -->
          <div class="relative flex-1 min-w-[220px] max-w-md">
            <i class="mdi mdi-magnify absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-base"></i>
            <input
              v-model="store.searchQuery.value"
              type="text"
              placeholder="Search employee name, ID..."
              class="w-full pl-9 pr-3 py-2 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl text-xs text-slate-700 dark:text-slate-100 placeholder:text-slate-400 focus:outline-none focus:border-cyan-500 focus:ring-4 focus:ring-cyan-500/10 transition-all shadow-xs"
            />
          </div>

          <!-- Year Selector -->
          <div class="w-32 shrink-0">
            <c-select
              v-model="store.year.value"
              :options="yearOptions"
              placeholder="Select Year"
              :searchable="false"
            />
          </div>

          <!-- Department Filter -->
          <div class="w-full sm:w-48 shrink-0">
            <c-select
              v-model="store.selectedDepartment.value"
              :options="store.departments.value"
              placeholder="All Departments"
              clearable
            />
          </div>

          <!-- Pay Group Filter -->
          <div class="w-full sm:w-44 shrink-0">
            <c-select
              v-model="store.selectedPaygroup.value"
              :options="store.paygroups.value"
              placeholder="All Pay Groups"
              clearable
            />
          </div>

          <!-- Reset Filter Button -->
          <button
            v-if="hasActiveFilters"
            type="button"
            class="px-3.5 py-2 border border-slate-200 dark:border-slate-700 rounded-xl text-xs font-bold text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-800 flex items-center gap-1.5 transition-colors cursor-pointer shrink-0"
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
            class="px-4 py-2 bg-gradient-to-r from-cyan-600 to-teal-600 hover:from-cyan-700 hover:to-teal-700 text-white rounded-xl text-xs font-bold transition-all flex items-center gap-1.5 shadow-sm hover:shadow-md disabled:opacity-40 disabled:cursor-not-allowed cursor-pointer whitespace-nowrap"
            :disabled="store.total.value === 0 || exporting"
            title="Export filtered records to Excel"
            @click="exportToExcel"
          >
            <i class="mdi text-base" :class="exporting ? 'mdi-loading mdi-spin' : 'mdi-file-excel-outline'"></i>
            <span>Export Pro-Rate ({{ store.total.value }} rows)</span>
          </button>
        </div>
      </div>
    </div>

    <!-- 3. Metrics Summary cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
      <!-- Headcount -->
      <div class="flex items-center gap-3.5 p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-xs transition-all duration-200 hover:shadow-md">
        <div class="w-11 h-11 rounded-xl bg-blue-500/10 dark:bg-blue-500/20 text-blue-600 dark:text-blue-400 flex items-center justify-center shrink-0">
          <i class="mdi mdi-account-group-outline text-2xl"></i>
        </div>
        <div class="min-w-0">
          <p class="text-xl font-black text-slate-900 dark:text-white leading-tight font-mono">
            {{ store.totals.value.headcount }}
          </p>
          <p class="text-[10px] font-bold text-slate-400 dark:text-slate-450 uppercase tracking-wider truncate mt-0.5">Active Headcount</p>
        </div>
      </div>

      <!-- Total Basic Earned -->
      <div class="flex items-center gap-3.5 p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-xs transition-all duration-200 hover:shadow-md">
        <div class="w-11 h-11 rounded-xl bg-emerald-500/10 dark:bg-emerald-500/20 text-emerald-600 dark:text-emerald-400 flex items-center justify-center shrink-0">
          <i class="mdi mdi-cash-multiple text-2xl"></i>
        </div>
        <div class="min-w-0">
          <p class="text-xl font-black text-slate-900 dark:text-white leading-tight font-mono truncate">
            {{ formatCurrency(store.totals.value.total_basic) }}
          </p>
          <p class="text-[10px] font-bold text-slate-400 dark:text-slate-450 uppercase tracking-wider truncate mt-0.5">Total Basic Salary</p>
        </div>
      </div>

      <!-- Additions / Deductions Net Split -->
      <div class="flex items-center gap-3.5 p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-xs transition-all duration-200 hover:shadow-md">
        <div class="w-11 h-11 rounded-xl bg-amber-500/10 dark:bg-amber-500/20 text-amber-600 dark:text-amber-400 flex items-center justify-center shrink-0">
          <i class="mdi mdi-swap-vertical text-2xl"></i>
        </div>
        <div class="min-w-0">
          <p class="text-xl font-black text-slate-900 dark:text-white leading-tight font-mono truncate">
            +{{ formatCurrency(store.totals.value.total_add) }} / -{{ formatCurrency(store.totals.value.total_less) }}
          </p>
          <p class="text-[10px] font-bold text-slate-400 dark:text-slate-450 uppercase tracking-wider truncate mt-0.5">Additions / Less</p>
        </div>
      </div>

      <!-- Total 13th Month Net Pay -->
      <div class="flex items-center gap-3.5 p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-xs transition-all duration-200 hover:shadow-md">
        <div class="w-11 h-11 rounded-xl bg-cyan-500/10 dark:bg-cyan-500/20 text-cyan-600 dark:text-cyan-400 flex items-center justify-center shrink-0">
          <i class="mdi mdi-wallet-outline text-2xl"></i>
        </div>
        <div class="min-w-0">
          <p class="text-xl font-black text-cyan-600 dark:text-cyan-400 leading-tight font-mono truncate">
            {{ formatCurrency(store.totals.value.total_net) }}
          </p>
          <p class="text-[10px] font-bold text-slate-400 dark:text-slate-450 uppercase tracking-wider truncate mt-0.5">Total 13th Month Net</p>
        </div>
      </div>
    </div>

    <!-- 4. Table Card Container -->
    <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-xs overflow-hidden relative flex flex-col min-h-[520px]">
      <!-- Loading Glass Overlay -->
      <div
        v-if="store.isLoading.value"
        class="absolute inset-0 z-50 flex flex-col items-center justify-center bg-white/60 dark:bg-slate-900/60 backdrop-blur-[2px] rounded-2xl transition-all duration-300"
      >
        <div class="flex flex-col items-center gap-3">
          <div class="w-10 h-10 rounded-full border-4 border-cyan-500/20 border-t-cyan-500 border-r-cyan-500 animate-spin"></div>
          <span class="text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-widest animate-pulse">
            Loading 13th Month Pro-Rate Report...
          </span>
        </div>
      </div>

      <!-- Card Sub-header -->
      <div class="p-4 border-b border-slate-100 dark:border-slate-700/80 bg-slate-50/50 dark:bg-slate-900/10 flex items-center justify-between gap-4">
        <div class="flex items-center gap-3">
          <h5 class="text-xs font-black text-slate-800 dark:text-white uppercase tracking-wider">
            13th Month Pro-Rate Schedule ({{ store.year.value }})
          </h5>
          <span class="bg-slate-200/70 dark:bg-slate-900 text-slate-700 dark:text-slate-300 px-2 py-0.5 rounded-lg text-[10px] font-black font-mono">
            {{ store.total.value }} rows
          </span>
        </div>
        <p class="text-[11px] text-slate-400 hidden sm:block">
          <i class="mdi mdi-drag-horizontal"></i> Shift + Scroll or Drag horizontally to inspect complete monthly calculations
        </p>
      </div>

      <!-- Main Content -->
      <div class="grow flex flex-col p-4 overflow-hidden">
        <ThirteenthMonthTable
          v-if="store.employees.value.length > 0"
          :employees="store.employees.value"
          :totals="store.totals.value"
        />

        <!-- Global Empty State Component -->
        <EmptyState
          v-else-if="!store.isLoading.value"
          title="No 13th Month Records Found"
          description="There are no processed 13th month pro-rate records matching your current filter criteria."
          icon="mdi mdi-calendar-blank-outline"
          sub-icon="mdi mdi-calculator"
        />
      </div>

      <!-- Global Pagination Footer -->
      <div
        v-if="store.total.value > 0"
        class="p-4 border-t border-slate-100 dark:border-slate-700/80 bg-slate-50/50 dark:bg-slate-900/10 flex flex-col sm:flex-row items-center justify-between gap-4"
      >
        <!-- Rows per page selector -->
        <div class="flex items-center gap-2 shrink-0 order-2 sm:order-1">
          <span class="text-xs font-semibold text-slate-500 dark:text-slate-400">Rows per page:</span>
          <select
            v-model="store.perPage.value"
            class="px-2.5 py-1 text-xs border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-slate-900 text-slate-700 dark:text-slate-200 focus:outline-none focus:border-cyan-500 transition-colors shadow-xs cursor-pointer"
          >
            <option :value="10">10</option>
            <option :value="20">20</option>
            <option :value="50">50</option>
            <option :value="100">100</option>
          </select>
        </div>

        <!-- Global Pagination Component -->
        <div class="w-full sm:w-auto order-1 sm:order-2">
          <Pagination
            :data="store.paginationData.value"
            :current-page="store.currentPage.value"
            :total-pages="store.totalPages.value"
            :is-loading="store.isLoading.value"
            @page-changed="(page: number) => store.goToPage(page)"
          />
        </div>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, computed } from "vue";
import { useToast } from "primevue/usetoast";
import { useThirteenthMonth } from "./composables/useThirteenthMonth";
import { formatCurrency } from "@/src/utils/currency";
import * as XLSX from "xlsx";

import ThirteenthMonthHeader from "./components/ThirteenthMonthHeader.vue";
import ThirteenthMonthTable from "./components/ThirteenthMonthTable.vue";
import LoadingState from "@/src/components/LoadingState.vue";

const store = useThirteenthMonth();
const toast = useToast();

const MONTH_NAMES = [
  "Jan", "Feb", "Mar", "Apr", "May", "Jun",
  "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"
];

const hasActiveFilters = computed(() => {
  return store.searchQuery.value !== "" ||
    store.selectedDepartment.value !== "" ||
    store.selectedPaygroup.value !== "";
});

const yearOptions = computed(() =>
  (store.years.value.length ? store.years.value : [new Date().getFullYear()]).map(y => ({
    value: y,
    label: `${y}`
  }))
);

// Excel export
const exporting = ref(false);
const exportToExcel = async () => {
  exporting.value = true;
  try {
    const list = store.filteredEmployees.value;
    const formattedData = list.map((emp) => {
      const row: Record<string, any> = {
        "Emp ID": emp.empid,
        "Employee Name": emp.fullname,
        "Pay Group": emp.paygroup || "General",
        "Department": emp.unit,
        "Hired Date": emp.hire_date || "—",
        "Status": emp.status || "Active",
      };

      for (let m = 1; m <= 12; m++) {
        const monthName = MONTH_NAMES[m - 1];
        const mdata = emp.months[m] || { basic_salary: 0, add: 0, less: 0, pro_rate: 0 };
        row[`${monthName} Basic`] = mdata.basic_salary;
        row[`${monthName} Add`] = mdata.add;
        row[`${monthName} Less`] = mdata.less;
        row[`${monthName} Pro-rate`] = mdata.pro_rate;
      }

      row["Total 13th Month Net"] = emp.total_net;
      return row;
    });

    const worksheet = XLSX.utils.json_to_sheet(formattedData);
    const workbook = XLSX.utils.book_new();
    XLSX.utils.book_append_sheet(workbook, worksheet, "13th Month Pro-Rate");
    XLSX.writeFile(workbook, `13th_Month_Pro_Rate_${store.year.value}.xlsx`);

    toast.add({
      severity: 'success',
      summary: 'Export Successful',
      detail: '13th Month Pro-Rate report downloaded successfully.',
      life: 3000
    });
  } catch (err) {
    console.error("Export 13th month error", err);
    toast.add({
      severity: 'error',
      summary: 'Export Failed',
      detail: 'An error occurred during Excel generation.',
      life: 3000
    });
  } finally {
    exporting.value = false;
  }
};
</script>
