<template>
  <div class="relative flex-1 flex flex-col p-4 md:p-6 lg:p-8 space-y-6">
    <!-- 1. Header & Breadcrumbs Banner -->
    <thirteenth-month-header />

    <!-- 2. Filters & Export Toolbar -->
    <div
      class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm p-4 space-y-4">
      <div class="flex flex-col xl:flex-row xl:items-center justify-between gap-4">
        <!-- Filters list -->
        <div class="flex flex-wrap items-center gap-3 grow">
          <!-- Year selector (primary axis — re-fetches) -->
          <div class="w-full sm:w-40">
            <c-select v-model="store.year.value" :options="yearOptions" placeholder="Select Year" :searchable="false" />
          </div>

          <!-- Search input -->
          <div class="relative w-full sm:w-72">
            <i class="mdi mdi-magnify absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-base"></i>
            <input v-model="store.searchQuery.value" type="text" placeholder="Search employee name or ID..."
              class="w-full pl-9 pr-3 py-2 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl text-xs text-slate-700 dark:text-slate-200 placeholder:text-slate-400 focus:outline-none focus:border-cyan-500 focus:ring-4 focus:ring-cyan-500/10 transition-all shadow-sm" />
          </div>

          <!-- Department filter -->
          <div class="w-full sm:w-48">
            <c-select v-model="store.selectedDepartment.value" :options="store.departments.value"
              placeholder="All Departments" clearable />
          </div>

          <!-- Reset Filter Button -->
          <button v-if="hasActiveFilters" type="button"
            class="px-3.5 py-2 border border-slate-200 dark:border-slate-700 rounded-xl text-xs font-bold text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-800 flex items-center gap-1.5 transition-colors cursor-pointer"
            @click="store.resetFilters">
            <i class="mdi mdi-restore text-sm"></i>
            <span>Reset</span>
          </button>
        </div>

        <!-- Export button -->
        <div class="flex items-center gap-2 shrink-0">
          <button type="button"
            class="px-4 py-2 bg-cyan-600 hover:bg-cyan-700 text-white rounded-xl text-xs font-bold transition-all flex items-center gap-1.5 shadow-sm disabled:opacity-40 disabled:cursor-not-allowed cursor-pointer"
            @click="exportToExcel" title="Export filtered records to Excel"
            :disabled="store.total.value === 0 || exporting">
            <i class="mdi text-base" :class="exporting ? 'mdi-loading mdi-spin' : 'mdi-export-variant'"></i>
            <span>Export ({{ store.total.value }} rows)</span>
          </button>
        </div>
      </div>
    </div>

    <!-- 3. Metrics Summary cards -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
      <!-- Headcount -->
      <div
        class="flex items-center gap-3.5 p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm transition-all duration-200 hover:shadow-md">
        <div
          class="w-10 h-10 rounded-xl bg-blue-500/10 dark:bg-blue-500/20 text-blue-600 dark:text-blue-400 flex items-center justify-center shrink-0">
          <i class="mdi mdi-account-group text-xl"></i>
        </div>
        <div class="min-w-0">
          <p class="text-lg font-black text-slate-900 dark:text-white leading-tight">
            {{ store.totals.value.headcount }}
          </p>
          <p class="text-[10px] font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider truncate mt-0.5">
            Headcount</p>
        </div>
      </div>

      <!-- Total Basic YTD -->
      <div
        class="flex items-center gap-3.5 p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm transition-all duration-200 hover:shadow-md">
        <div
          class="w-10 h-10 rounded-xl bg-emerald-500/10 dark:bg-emerald-500/20 text-emerald-600 dark:text-emerald-400 flex items-center justify-center shrink-0">
          <i class="mdi mdi-cash-multiple text-xl"></i>
        </div>
        <div class="min-w-0">
          <p class="text-lg font-black text-slate-900 dark:text-white leading-tight">
            {{ formatCurrency(store.totals.value.total_basic) }}
          </p>
          <p class="text-[10px] font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider truncate mt-0.5">
            Total Basic (YTD)</p>
        </div>
      </div>

      <!-- Total 13th Month Liability -->
      <div
        class="flex items-center gap-3.5 p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm transition-all duration-200 hover:shadow-md">
        <div
          class="w-10 h-10 rounded-xl bg-cyan-500/10 dark:bg-cyan-500/20 text-cyan-600 dark:text-cyan-400 flex items-center justify-center shrink-0">
          <i class="mdi mdi-wallet-outline text-xl"></i>
        </div>
        <div class="min-w-0">
          <p class="text-lg font-black text-slate-900 dark:text-white leading-tight">
            {{ formatCurrency(store.totals.value.total_net) }}
          </p>
          <p class="text-[10px] font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider truncate mt-0.5">
            Total 13th-Month Liability</p>
        </div>
      </div>
    </div>

    <!-- 4. Report table card -->
    <div
      class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm overflow-hidden relative flex flex-col min-h-[500px]">
      <!-- Loading Glass Overlay -->
      <div v-if="store.isLoading.value"
        class="absolute inset-0 z-50 flex flex-col items-center justify-center bg-white/60 dark:bg-slate-900/60 backdrop-blur-[2px] rounded-2xl transition-all duration-300">
        <div class="flex flex-col items-center gap-3">
          <div
            class="w-10 h-10 rounded-full border-4 border-cyan-500/20 border-t-cyan-500 border-r-cyan-500 animate-spin">
          </div>
          <span
            class="text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-widest animate-pulse">Loading
            Report...</span>
        </div>
      </div>

      <!-- Report header row -->
      <div
        class="p-5 border-b border-slate-100 dark:border-slate-700/80 bg-slate-50/50 dark:bg-slate-900/10 flex items-center justify-between gap-4">
        <div class="flex items-center gap-3">
          <h5 class="text-xs font-black text-slate-800 dark:text-white uppercase tracking-wider">
            13th Month Pro-rate &mdash; {{ store.year.value }}
          </h5>
          <span
            class="bg-slate-200 dark:bg-slate-700 text-slate-700 dark:text-slate-200 px-2 py-0.5 rounded-lg text-[10px] font-black font-mono">
            {{ store.total.value }} rows
          </span>
        </div>
        <span
          class="text-[10px] font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider hidden sm:inline">
          Basic &divide; 12 &nbsp;&middot;&nbsp; projection only
        </span>
      </div>

      <!-- Main report table -->
      <div class="grow flex flex-col">
        <simplebar v-if="store.employees.value.length > 0" style="max-height: 580px; overflow-y: auto;" class="grow">
          <thirteenth-month-table :employees="store.employees.value" :totals="store.totals.value" />
        </simplebar>

        <!-- Empty state -->
        <div v-else-if="!store.isLoading.value"
          class="flex-1 flex flex-col items-center justify-center py-20 px-6 text-center">
          <div class="w-16 h-16 rounded-2xl bg-slate-100 dark:bg-slate-900 flex items-center justify-center mb-4">
            <i class="mdi mdi-file-search-outline text-3xl text-slate-400 dark:text-slate-500"></i>
          </div>
          <p class="text-sm font-black text-slate-700 dark:text-slate-300">No records found</p>
          <p class="text-xs font-semibold text-slate-500 dark:text-slate-400 mt-1 max-w-sm">
            No processed payroll basic pay for {{ store.year.value }} matching your filters.
          </p>
        </div>
      </div>

      <!-- Pagination Footer -->
      <div v-if="store.total.value > 0"
        class="p-4 border-t border-slate-100 dark:border-slate-700/80 bg-slate-50/50 dark:bg-slate-900/10 flex flex-col sm:flex-row items-center justify-between gap-4">
        <!-- Left Side: Rows selector -->
        <div class="flex items-center gap-2 shrink-0 sm:order-1 order-2">
          <span class="text-xs font-semibold text-slate-500 dark:text-slate-400">Rows per page:</span>
          <select v-model="store.perPage.value"
            class="px-2.5 py-1 text-xs border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-slate-900 text-slate-700 dark:text-slate-200 focus:outline-none focus:border-cyan-500 transition-colors shadow-sm cursor-pointer">
            <option :value="10">10</option>
            <option :value="20">20</option>
            <option :value="50">50</option>
            <option :value="100">100</option>
          </select>
        </div>

        <!-- Right Side: CenterPagination component -->
        <div class="flex-1 w-full sm:order-2 order-1">
          <center-pagination :data="store.paginationData.value" :current-page="store.currentPage.value"
            :total-pages="store.totalPages.value" :limit="3" :is-loading="store.isLoading.value"
            @page-changed="(page) => store.goToPage(page)" />
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed } from "vue";
import { useToast } from "primevue/usetoast";
import { useThirteenthMonth } from "./composables/useThirteenthMonth";
import { formatCurrency } from "@/src/utils/currency";
import * as XLSX from "xlsx";

import CenterPagination from "@/src/components/custom/CenterPaginationComponent.vue";
import ThirteenthMonthHeader from "./components/ThirteenthMonthHeader.vue";
import ThirteenthMonthTable from "./components/ThirteenthMonthTable.vue";
import simplebar from "simplebar-vue";

const store = useThirteenthMonth();
const toast = useToast();

const yearOptions = computed(() =>
  store.years.value.map((y) => ({ value: y, label: String(y) }))
);

const hasActiveFilters = computed(() =>
  store.searchQuery.value !== "" || store.selectedDepartment.value !== ""
);

// Excel export — full filtered set (all pages)
const exporting = ref(false);
const exportToExcel = async () => {
  exporting.value = true;
  try {
    const MONTH_NAMES = [
      "January", "February", "March", "April", "May", "June",
      "July", "August", "September", "October", "November", "December"
    ];
    const formattedData = store.filteredEmployees.value.map((emp) => {
      const row = {
        "Employee ID": emp.empid,
        "Employee Name": emp.fullname,
        "Department": emp.unit,
        "Hired Date": emp.hire_date || "",
        "Status": emp.status || "Active",
      };

      MONTH_NAMES.forEach((name, idx) => {
        const m = idx + 1;
        const mdata = emp.months[m] || { basic_salary: 0, add: 0, less: 0, pro_rate: 0 };
        row[`${name} Basic Salary`] = mdata.basic_salary;
        row[`${name} Add`] = mdata.add;
        row[`${name} Less`] = mdata.less;
        row[`${name} Pro-rate ÷ 12`] = mdata.pro_rate;
      });

      row["Total Net (13th Month)"] = emp.total_net;
      return row;
    });

    const worksheet = XLSX.utils.json_to_sheet(formattedData);
    const workbook = XLSX.utils.book_new();
    XLSX.utils.book_append_sheet(workbook, worksheet, "13th Month Pro-rate");

    // Auto-adjust column widths
    const headerKeys = formattedData.length ? Object.keys(formattedData[0]) : [];
    worksheet["!cols"] = headerKeys.map((key) => {
      if (key === "Employee Name") return { wch: 25 };
      if (key.includes("Basic Salary") || key.includes("Net")) return { wch: 18 };
      if (key.includes("Add") || key.includes("Less") || key.includes("Pro-rate")) return { wch: 14 };
      return { wch: 13 };
    });

    XLSX.writeFile(workbook, `13th_Month_Pro_Rate_${store.year.value}.xlsx`);

    toast.add({
      severity: "success",
      summary: "Export Successful",
      detail: "13th month pro-rate report downloaded.",
      life: 3000,
    });
  } catch (err) {
    console.error("Export 13th month report error", err);
    toast.add({
      severity: "error",
      summary: "Export Failed",
      detail: "An error occurred during Excel generation.",
      life: 3000,
    });
  } finally {
    exporting.value = false;
  }
};
</script>

<style scoped></style>
