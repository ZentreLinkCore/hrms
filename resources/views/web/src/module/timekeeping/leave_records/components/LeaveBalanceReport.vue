<template>
  <div class="space-y-6">
    <!-- Filters Toolbar -->
    <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700/80 shadow-xs p-4 space-y-4">
      <div class="flex flex-col xl:flex-row xl:items-center justify-between gap-4">
        <div class="flex flex-wrap items-center gap-3 grow">
          <!-- Search input -->
          <div class="relative w-full sm:w-72">
            <i class="mdi mdi-magnify absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-base"></i>
            <input 
              v-model="searchQuery" 
              type="text" 
              placeholder="Search employee name, ID..." 
              class="w-full pl-9 pr-3 py-2 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl text-xs text-slate-700 dark:text-slate-200 placeholder:text-slate-400 focus:outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 transition-all shadow-xs"
            />
          </div>

          <!-- Department select filter -->
          <div class="w-full sm:w-48">
            <c-select 
              v-model="selectedDepartment"
              :options="store.uniqueDepartments.value"
              placeholder="All Departments"
              clearable
            />
          </div>

          <!-- Employee Type select filter -->
          <div class="w-full sm:w-44">
            <c-select 
              v-model="selectedEmployeeType"
              :options="store.uniqueEmployeeTypes.value"
              placeholder="All Employment Types"
              clearable
            />
          </div>

          <!-- Reset Filter Button -->
          <button 
            v-if="hasActiveFilters"
            type="button"
            class="px-3.5 py-2 border border-slate-200 dark:border-slate-700 rounded-xl text-xs font-bold text-slate-650 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-800/50 flex items-center gap-1.5 transition-colors cursor-pointer"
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
            class="px-4 py-2 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white rounded-xl text-xs font-bold transition-all flex items-center gap-1.5 shadow-xs disabled:opacity-40 disabled:cursor-not-allowed cursor-pointer"
            @click="exportToExcel"
            title="Export filtered records to Excel"
            :disabled="store.balancesList.value.length === 0"
          >
            <i class="mdi mdi-export text-base"></i>
            <span>Export Report ({{ store.balancesList.value.length }} rows)</span>
          </button>
        </div>
      </div>
    </div>

    <!-- Data Table Container -->
    <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700/80 shadow-xs overflow-hidden relative flex flex-col min-h-[400px]">
      <!-- Table Header Status Bar -->
      <div class="p-4 sm:p-5 border-b border-slate-100 dark:border-slate-700/80 bg-slate-50/50 dark:bg-slate-900/10 flex items-center justify-between gap-4">
        <div class="flex items-center gap-2">
          <h5 class="text-xs font-black text-slate-800 dark:text-white uppercase tracking-wider">
            Employee Leave Balances
          </h5>
          <span class="bg-slate-200/60 dark:bg-slate-900 text-slate-600 dark:text-slate-400 px-2 py-0.5 rounded-lg text-[10px] font-black font-mono">
            {{ store.balancesList.value.length }} rows
          </span>
        </div>
      </div>

      <!-- Main report table with Mouse Drag-to-Scroll -->
      <div 
        ref="tableContainer"
        class="grow overflow-x-auto select-none cursor-grab active:cursor-grabbing"
        @mousedown="startDrag"
        @mouseleave="stopDrag"
        @mouseup="stopDrag"
        @mousemove="onDrag"
      >
        <table class="w-full text-left border-collapse min-w-[900px]">
          <thead>
            <tr class="border-b border-slate-100 dark:border-slate-700/80 bg-slate-50/50 dark:bg-slate-900/20 text-slate-450 dark:text-slate-400 text-[10px] font-black uppercase tracking-wider">
              <th class="py-3 px-4 text-left">Employee</th>
              <th class="py-3 px-4 text-left">Department</th>
              <th class="py-3 px-4 text-right">VL Credit</th>
              <th class="py-3 px-4 text-right">SL Credit</th>
              <th class="py-3 px-4 text-right">EL Credit</th>
              <th class="py-3 px-4 text-right">Other Credits</th>
              <th class="py-3 px-4 text-right">Total Available</th>
              <th class="py-3 px-4 text-center">Status</th>
              <th class="py-3 px-4 text-center">Actions</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-100 dark:divide-slate-700/60">
            <!-- Skeleton Loader -->
            <tr v-if="store.isLoading.value && store.balancesList.value.length === 0">
              <td colspan="9" class="p-0">
                <TableSkeleton :rows="5" :columns="9" />
              </td>
            </tr>

            <!-- Empty State -->
            <tr v-else-if="store.balancesList.value.length === 0">
              <td colspan="9" class="py-12">
                <EmptyState 
                  title="No Leave Balances Found" 
                  description="We couldn't find any leave balance records matching your search queries or filter categories." 
                />
              </td>
            </tr>

            <!-- Render Rows -->
            <tr 
              v-else
              v-for="emp in store.paginatedData.value" 
              :key="emp.empid"
              class="text-xs text-slate-700 dark:text-slate-350 hover:bg-slate-50/60 dark:hover:bg-slate-900/30 transition-colors"
            >
              <!-- Employee Info with useInitialProfile avatar -->
              <td class="py-3 px-4 text-left">
                <div class="flex items-center gap-3">
                  <div v-if="hasCustomProfile(emp.profile)" class="w-8 h-8 rounded-full shadow-xs overflow-hidden shrink-0 border border-slate-200/60 dark:border-slate-700">
                    <img class="w-full h-full object-cover" :src="getProfileImage(emp.profile)" :alt="`${emp.fullname} profile`" />
                  </div>
                  <div v-else class="w-8 h-8 rounded-full bg-blue-500/10 dark:bg-blue-500/20 text-blue-600 dark:text-blue-400 flex items-center justify-center font-bold text-xs shrink-0 uppercase">
                    {{ getInitials(emp.fullname) }}
                  </div>
                  <div class="min-w-0">
                    <span class="font-extrabold text-slate-900 dark:text-white block truncate">{{ emp.fullname }}</span>
                    <span class="text-[10px] text-slate-400 font-mono block">{{ emp.empid }}</span>
                  </div>
                </div>
              </td>
              
              <!-- Department -->
              <td class="py-3 px-4 text-left font-semibold text-slate-600 dark:text-slate-300">{{ emp.unit }}</td>

              <!-- VL Credit (Right Aligned) -->
              <td class="py-3 px-4 text-right font-mono font-bold text-blue-600 dark:text-blue-400">{{ emp.vl.toFixed(1) }} d</td>

              <!-- SL Credit (Right Aligned) -->
              <td class="py-3 px-4 text-right font-mono font-bold text-emerald-600 dark:text-emerald-400">{{ emp.sl.toFixed(1) }} d</td>

              <!-- EL Credit (Right Aligned) -->
              <td class="py-3 px-4 text-right font-mono font-bold text-amber-600 dark:text-amber-450">{{ emp.el.toFixed(1) }} d</td>

              <!-- Other Credits (Right Aligned) -->
              <td class="py-3 px-4 text-right font-mono text-slate-500 dark:text-slate-400">{{ emp.other.toFixed(1) }} d</td>

              <!-- Total Available (Right Aligned) -->
              <td class="py-3 px-4 text-right font-mono font-black text-slate-900 dark:text-white">
                {{ (emp.vl + emp.sl + emp.el + emp.other).toFixed(1) }} d
              </td>

              <!-- Status Badge (Center Aligned) -->
              <td class="py-3 px-4 text-center">
                <StatusBadge 
                  :status="emp.status" 
                  :labels="{ 1: 'Active', 0: 'Inactive' }"
                  :variants="{ 1: 'success', 0: 'danger' }"
                />
              </td>

              <!-- Actions (Center Aligned) -->
              <td class="py-3 px-4 text-center">
                <div class="flex items-center justify-center gap-2">
                  <button 
                    type="button"
                    class="px-2.5 py-1.5 bg-blue-50 hover:bg-blue-600 dark:bg-slate-900 dark:hover:bg-blue-600 text-blue-600 hover:text-white dark:text-blue-400 dark:hover:text-white rounded-lg border border-blue-100/60 dark:border-slate-800 hover:border-blue-600 dark:hover:border-blue-600 text-[10px] font-bold transition-all flex items-center gap-1 cursor-pointer"
                    @click="store.openAdjustModal(emp)"
                    title="Adjust Leave Balances"
                  >
                    <i class="mdi mdi-plus-minus-box text-sm"></i>
                    <span>Adjust</span>
                  </button>

                  <button 
                    type="button"
                    class="px-2.5 py-1.5 bg-slate-50 hover:bg-slate-700 dark:bg-slate-900 dark:hover:bg-slate-750 text-slate-600 hover:text-white dark:text-slate-400 dark:hover:text-white rounded-lg border border-slate-200/60 dark:border-slate-800 hover:border-slate-700 dark:hover:border-slate-750 text-[10px] font-bold transition-all flex items-center gap-1 cursor-pointer"
                    @click="store.openHistoryLedger(emp)"
                    title="View Ledger Audit History"
                  >
                    <i class="mdi mdi-history text-sm"></i>
                    <span>Ledger</span>
                  </button>
                </div>
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <!-- Pagination Footer -->
      <div v-if="store.balancesList.value.length > 0" class="p-4 border-t border-slate-100 dark:border-slate-700/80 bg-slate-50/50 dark:bg-slate-900/10">
        <Pagination 
          :data="store.paginationData.value"
          :current-page="store.currentPage.value"
          :total-pages="store.totalPages.value"
          :limit="3"
          :is-loading="store.isLoading.value"
          @page-changed="(page: number) => store.currentPage.value = page"
        />
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, computed } from "vue";
import * as XLSX from "xlsx";
import { useInitialProfile } from "@/src/composables/useInitialProfile";

const props = defineProps({
  store: {
    type: Object,
    required: true
  }
});

const { getInitials, getProfileImage, hasCustomProfile } = useInitialProfile();

// Table Drag-to-Scroll implementation
const tableContainer = ref<HTMLElement | null>(null);
const isDragging = ref(false);
const startX = ref(0);
const scrollLeft = ref(0);

function startDrag(e: MouseEvent) {
  if (!tableContainer.value) return;
  isDragging.value = true;
  startX.value = e.pageX - tableContainer.value.offsetLeft;
  scrollLeft.value = tableContainer.value.scrollLeft;
}

function stopDrag() {
  isDragging.value = false;
}

function onDrag(e: MouseEvent) {
  if (!isDragging.value || !tableContainer.value) return;
  e.preventDefault();
  const x = e.pageX - tableContainer.value.offsetLeft;
  const walk = (x - startX.value) * 1.5;
  tableContainer.value.scrollLeft = scrollLeft.value - walk;
}

// Alias values for local v-models
const searchQuery = computed({
  get: () => props.store.searchQuery.value,
  set: (val) => props.store.searchQuery.value = val
});

const selectedDepartment = computed({
  get: () => props.store.selectedDepartment.value,
  set: (val) => props.store.selectedDepartment.value = val
});

const selectedEmployeeType = computed({
  get: () => props.store.selectedEmployeeType.value,
  set: (val) => props.store.selectedEmployeeType.value = val
});

const hasActiveFilters = computed(() => {
  return searchQuery.value !== "" ||
         (selectedDepartment.value !== "" && selectedDepartment.value !== "All") ||
         (selectedEmployeeType.value !== "" && selectedEmployeeType.value !== "All");
});

// Excel Exporting
function exportToExcel() {
  const data = props.store.balancesList.value;
  const formatted = data.map((item: any) => ({
    "Employee ID": item.empid,
    "Employee Name": item.fullname,
    "Department": item.unit,
    "Employment Type": item.type,
    "Vacation Leave (VL)": item.vl,
    "Sick Leave (SL)": item.sl,
    "Emergency Leave (EL)": item.el,
    "Other Leaves": item.other,
    "Total Available Credits": item.vl + item.sl + item.el + item.other,
    "Status": item.status === 1 ? "Active" : "Inactive"
  }));

  const worksheet = XLSX.utils.json_to_sheet(formatted);
  const workbook = XLSX.utils.book_new();
  XLSX.utils.book_append_sheet(workbook, worksheet, "Leave Balances");
  
  // Set Column width
  worksheet["!cols"] = [
    { wch: 15 }, // ID
    { wch: 25 }, // Name
    { wch: 18 }, // Department
    { wch: 18 }, // Type
    { wch: 18 }, // VL
    { wch: 18 }, // SL
    { wch: 18 }, // EL
    { wch: 15 }, // Other
    { wch: 22 }, // Total
    { wch: 12 }  // Status
  ];

  XLSX.writeFile(workbook, `Leave_Balances_Report_${new Date().toISOString().split('T')[0]}.xlsx`);
}
</script>
