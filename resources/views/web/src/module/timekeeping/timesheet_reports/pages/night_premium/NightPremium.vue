<template>
  <div class="relative flex-1 flex flex-col p-4 md:p-6 lg:p-8 space-y-6 select-none">
    <!-- 1. Header & Breadcrumbs Banner -->
    <night-premium-header />

    <!-- 2. Filters & Bulk Export Toolbar -->
    <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm p-4 space-y-4">
      <div class="flex flex-col xl:flex-row xl:items-center justify-between gap-4">
        <!-- Filters list -->
        <div class="flex flex-wrap items-center gap-3 grow">
          <!-- Search input -->
          <div class="relative w-full sm:w-72">
            <i class="mdi mdi-magnify absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-base"></i>
            <input 
              v-model="nightPremiumStore.searchQuery.value" 
              type="text" 
              placeholder="Search employee name, ID..." 
              class="w-full pl-9 pr-3 py-2 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl text-xs text-slate-700 dark:text-slate-250 placeholder:text-slate-400 focus:outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 transition-all shadow-sm"
            />
          </div>

          <!-- Department select filter -->
          <div class="w-full sm:w-48">
            <c-select 
              v-model="nightPremiumStore.selectedDepartment.value"
              :options="nightPremiumStore.uniqueDepartments.value"
              placeholder="All Departments"
              clearable
            />
          </div>

          <!-- Employee Type select filter -->
          <div class="w-full sm:w-44">
            <c-select 
              v-model="nightPremiumStore.selectedEmployeeType.value"
              :options="nightPremiumStore.uniqueEmployeeTypes.value"
              placeholder="All Employment Types"
              clearable
            />
          </div>

          <!-- Filter for Night Premium only -->
          <label class="flex items-center gap-2 text-xs font-semibold text-slate-600 dark:text-slate-300 cursor-pointer select-none">
            <input 
              v-model="nightPremiumStore.onlyNightPremium.value"
              type="checkbox"
              class="rounded border-slate-300 text-blue-600 focus:ring-blue-500 cursor-pointer"
            />
            <span>NP Earners Only</span>
          </label>

          <!-- Reset Filter Button -->
          <button 
            v-if="hasActiveFilters"
            type="button"
            class="px-3.5 py-2 border border-slate-200 dark:border-slate-700 rounded-xl text-xs font-bold text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-800 flex items-center gap-1.5 transition-colors cursor-pointer"
            @click="nightPremiumStore.resetFilters"
          >
            <i class="mdi mdi-restore text-sm"></i>
            <span>Reset</span>
          </button>
        </div>

        <!-- Export button -->
        <div class="flex items-center gap-2 shrink-0">
          <button 
            type="button"
            class="px-4 py-2 bg-gradient-to-r from-blue-650 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white rounded-xl text-xs font-bold transition-all flex items-center gap-1.5 shadow-sm disabled:opacity-40 disabled:cursor-not-allowed cursor-pointer"
            @click="exportToExcel"
            title="Export filtered records to Excel"
            :disabled="nightPremiumStore.filteredEmployees.value.length === 0"
          >
            <i class="mdi mdi-export-variant text-base"></i>
            <span>Export Premiums ({{ nightPremiumStore.filteredEmployees.value.length }} rows)</span>
          </button>
        </div>
      </div>
    </div>

    <!-- 3. Metrics Summary cards -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
      <!-- Active Headcount -->
      <div class="flex items-center gap-3.5 p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm transition-all duration-200 hover:shadow-md">
        <div class="w-10 h-10 rounded-xl bg-blue-500/10 dark:bg-blue-500/20 text-blue-650 dark:text-blue-400 flex items-center justify-center shrink-0">
          <i class="mdi mdi-account-group text-xl"></i>
        </div>
        <div class="min-w-0">
          <p class="text-lg font-black text-slate-900 dark:text-white leading-tight">
            {{ nightPremiumStore.stats.value.totalHeadcount }}
          </p>
          <p class="text-[10px] font-bold text-slate-450 uppercase tracking-wider truncate mt-0.5">Processed Headcount</p>
        </div>
      </div>

      <!-- NP Earners Count -->
      <div class="flex items-center gap-3.5 p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm transition-all duration-200 hover:shadow-md">
        <div class="w-10 h-10 rounded-xl bg-sky-500/10 dark:bg-sky-500/20 text-sky-600 dark:text-sky-455 flex items-center justify-center shrink-0">
          <i class="mdi mdi-account-clock text-xl"></i>
        </div>
        <div class="min-w-0">
          <p class="text-lg font-black text-slate-900 dark:text-white leading-tight">
            {{ nightPremiumStore.stats.value.npEarners }}
          </p>
          <p class="text-[10px] font-bold text-slate-450 uppercase tracking-wider truncate mt-0.5">NP Earners</p>
        </div>
      </div>

      <!-- Total Night Premium Hours -->
      <div class="flex items-center gap-3.5 p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm transition-all duration-200 hover:shadow-md">
        <div class="w-10 h-10 rounded-xl bg-sky-500/10 dark:bg-sky-500/20 text-sky-600 dark:text-sky-455 flex items-center justify-center shrink-0">
          <i class="mdi mdi-weather-night text-xl"></i>
        </div>
        <div class="min-w-0">
          <p class="text-lg font-black text-slate-900 dark:text-white leading-tight">
            {{ nightPremiumStore.stats.value.totalNpHrs }} <span class="text-xs text-slate-400 font-normal">hrs</span>
          </p>
          <p class="text-[10px] font-bold text-slate-450 uppercase tracking-wider truncate mt-0.5">Total NP Hours</p>
        </div>
      </div>

      <!-- Total Night Premium OT Hours -->
      <div class="flex items-center gap-3.5 p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm transition-all duration-200 hover:shadow-md">
        <div class="w-10 h-10 rounded-xl bg-teal-500/10 dark:bg-teal-500/20 text-teal-600 dark:text-teal-405 flex items-center justify-center shrink-0">
          <i class="mdi mdi-clock-fast text-xl"></i>
        </div>
        <div class="min-w-0">
          <p class="text-lg font-black text-slate-900 dark:text-white leading-tight">
            {{ nightPremiumStore.stats.value.totalNpotHrs }} <span class="text-xs text-slate-400 font-normal">hrs</span>
          </p>
          <p class="text-[10px] font-bold text-slate-450 uppercase tracking-wider truncate mt-0.5">Total NP OT Hours</p>
        </div>
      </div>
    </div>

    <!-- 4. Roster Table card -->
    <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm overflow-hidden relative flex flex-col min-h-[500px]">
      <!-- Loading Glass Overlay -->
      <div 
        v-if="nightPremiumStore.isLoading.value" 
        class="absolute inset-0 z-50 flex flex-col items-center justify-center bg-white/60 dark:bg-slate-900/60 backdrop-blur-[2px] rounded-2xl transition-all duration-300"
      >
        <div class="flex flex-col items-center gap-3">
          <div class="w-10 h-10 rounded-full border-4 border-blue-500/20 border-t-blue-500 border-r-blue-500 animate-spin"></div>
          <span class="text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-widest animate-pulse">Loading Night Premiums...</span>
        </div>
      </div>

      <!-- Cutoff Period selector row -->
      <div class="p-5 border-b border-slate-100 dark:border-slate-700/80 bg-slate-50/50 dark:bg-slate-900/10 flex flex-col sm:flex-row items-center justify-between gap-4">
        <div class="flex items-center gap-2">
          <h5 class="text-xs font-black text-slate-800 dark:text-white uppercase tracking-wider">
            Night Premium Details Logs
          </h5>
          <span class="bg-slate-200/65 dark:bg-slate-900 text-slate-655 dark:text-slate-455 px-2 py-0.5 rounded-lg text-[10px] font-black font-mono">
            {{ nightPremiumStore.filteredEmployees.value.length }} rows
          </span>
        </div>

        <!-- Period selector component -->
        <div class="flex justify-center w-full sm:w-auto">
          <period-component
            :change_period_flag="nightPremiumStore.period.value.check_period_flag" 
            :data="{
              period: nightPremiumStore.period.value,
              selectedCutoffPeriod: nightPremiumStore.selectedCutoffPeriod.value
            }" 
            @periodChanged="onPeriodChanged" 
          />
        </div>

        <div class="hidden sm:block w-32"></div>
      </div>

      <!-- Main report table -->
      <div class="grow flex flex-col">
        <simplebar style="max-height: 580px; overflow-y: auto;" class="grow">
          <night-premium-table 
            :employees="nightPremiumStore.paginatedEmployees.value"
          />
        </simplebar>
      </div>

      <!-- Pagination Footer -->
      <div v-if="nightPremiumStore.filteredEmployees.value.length > 0" class="p-4 border-t border-slate-100 dark:border-slate-700/80 bg-slate-50/50 dark:bg-slate-900/10 flex flex-col sm:flex-row items-center justify-between gap-4">
        <!-- Left Side: Rows selector -->
        <div class="flex items-center gap-2 shrink-0 sm:order-1 order-2">
          <span class="text-xs font-semibold text-slate-500 dark:text-slate-400">Rows per page:</span>
          <select 
            v-model="nightPremiumStore.perPage.value" 
            class="px-2.5 py-1 text-xs border border-slate-205 dark:border-slate-700 rounded-lg bg-white dark:bg-slate-900 text-slate-700 dark:text-slate-200 focus:outline-none focus:border-blue-500 transition-colors shadow-sm cursor-pointer"
          >
            <option :value="10">10</option>
            <option :value="20">20</option>
            <option :value="50">50</option>
            <option :value="100">100</option>
          </select>
        </div>

        <!-- Right Side: CenterPagination component -->
        <div class="flex-1 w-full sm:order-2 order-1">
          <center-pagination 
            :data="nightPremiumStore.paginationData.value"
            :current-page="nightPremiumStore.currentPage.value"
            :total-pages="nightPremiumStore.totalPages.value"
            :limit="3"
            :is-loading="nightPremiumStore.isLoading.value"
            @page-changed="(page) => nightPremiumStore.currentPage.value = page"
          />
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { computed } from "vue";
import { useToast } from "primevue/usetoast";
import { useNightPremium } from "./composables/useNightPremium";
import * as XLSX from "xlsx";

import PeriodComponent from "@/src/components/custom/PeriodComponent.vue";
import CenterPagination from "@/src/components/custom/CenterPaginationComponent.vue";
import NightPremiumHeader from "./components/NightPremiumHeader.vue";
import NightPremiumTable from "./components/NightPremiumTable.vue";
import simplebar from "simplebar-vue";

// Init Composable and Toast
const nightPremiumStore = useNightPremium();
const toast = useToast();

const hasActiveFilters = computed(() => {
  return nightPremiumStore.searchQuery.value !== "" ||
         nightPremiumStore.selectedDepartment.value !== "" ||
         nightPremiumStore.selectedEmployeeType.value !== "" ||
         nightPremiumStore.onlyNightPremium.value !== false;
});

// Period changed trigger
const onPeriodChanged = async (params) => {
  await nightPremiumStore.fetchSummaries(params);
};

// Excel Sheet Exporting
const exportToExcel = () => {
  try {
    const list = nightPremiumStore.filteredEmployees.value;

    const formattedData = list.map(emp => ({
      "Employee ID": emp.empid,
      "Employee Name": emp.fullname,
      "Position": emp.position,
      "Department": emp.unit,
      "Employment Type": emp.employee_type,
      "Total NP Hours": nightPremiumStore.getEmployeeNPHrs(emp),
      "Total NP OT Hours": nightPremiumStore.getEmployeeNPOTHrs(emp),
      "Regular NP (np_npreg)": emp.np_npreg,
      "Rest Day NP (np_rd)": emp.np_rd,
      "Special Holiday NP (np_sh)": emp.np_sh,
      "Special Holiday Rest Day NP (np_shrd)": emp.np_shrd,
      "Regular Holiday NP (np_lh)": emp.np_lh,
      "Regular Holiday Rest Day NP (np_lhrd)": emp.np_lhrd,
      "Double Holiday NP (np_lsh)": emp.np_lsh,
      "Double Holiday Rest Day NP (np_lshrd)": emp.np_lshrd,
      "Regular NPOT (npot_npot)": emp.npot_npot,
      "Rest Day NPOT (npot_rd)": emp.npot_rd,
      "Special Holiday NPOT (npot_sh)": emp.npot_sh,
      "Special Holiday Rest Day NPOT (npot_shrd)": emp.npot_shrd,
      "Regular Holiday NPOT (npot_lh)": emp.npot_lh,
      "Regular Holiday Rest Day NPOT (npot_lhrd)": emp.npot_lhrd,
      "Double Holiday NPOT (npot_lsh)": emp.npot_lsh,
      "Double Holiday Rest Day NPOT (npot_lshrd)": emp.npot_lshrd,
      "Status": emp.processing_status
    }));

    const worksheet = XLSX.utils.json_to_sheet(formattedData);
    const workbook = XLSX.utils.book_new();
    XLSX.utils.book_append_sheet(workbook, worksheet, "Night Premium Report");
    
    // Adjust column widths
    const max_width = formattedData.reduce((w, r) => Math.max(w, r["Employee Name"].length), 15);
    worksheet["!cols"] = [
      { wch: 12 }, // ID
      { wch: max_width }, // Name
      { wch: 22 }, // Position
      { wch: 15 }, // Dept
      { wch: 15 }, // Employment Type
      { wch: 15 }, // Total NP
      { wch: 15 }, // Total NPOT
      ...Array(16).fill({ wch: 12 }), // NP & NPOT breakdowns
      { wch: 15 }  // Status
    ];

    const periodStr = `${nightPremiumStore.period.value.period_start}_to_${nightPremiumStore.period.value.period_end}`;
    XLSX.writeFile(workbook, `Night_Premium_Report_${periodStr}.xlsx`);
    
    toast.add({ 
      severity: 'success', 
      summary: 'Export Successful', 
      detail: 'Night Premium report downloaded.', 
      life: 3000 
    });
  } catch (err) {
    console.error("Export night premium report error", err);
    toast.add({ 
      severity: 'error', 
      summary: 'Export Failed', 
      detail: 'An error occurred during Excel generating.', 
      life: 3000 
    });
  }
};
</script>

<style scoped>
</style>