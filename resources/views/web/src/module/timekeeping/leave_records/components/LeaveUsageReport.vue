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
              placeholder="Search employee, Document #..." 
              class="w-full pl-9 pr-3 py-2 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl text-xs text-slate-700 dark:text-slate-200 placeholder:text-slate-400 focus:outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 transition-all shadow-xs"
            />
          </div>

          <!-- Leave Type Filter -->
          <div class="w-full sm:w-44">
            <c-select 
              v-model="selectedLeaveType"
              :options="['All', 'VL', 'SL', 'EL', 'SPL', 'ML', 'PL']"
              placeholder="All Leave Types"
              clearable
            />
          </div>

          <!-- Status Filter -->
          <div class="w-full sm:w-44">
            <c-select 
              v-model="selectedStatus"
              :options="['All', 'Approved', 'Pending', 'Rejected']"
              placeholder="All Statuses"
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
            title="Export usage history logs to Excel"
            :disabled="store.usageList.value.length === 0"
          >
            <i class="mdi mdi-export text-base"></i>
            <span>Export Logs ({{ store.usageList.value.length }} rows)</span>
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
            Leave Usage Ledger Logs
          </h5>
          <span class="bg-slate-200/60 dark:bg-slate-900 text-slate-600 dark:text-slate-400 px-2 py-0.5 rounded-lg text-[10px] font-black font-mono">
            {{ store.usageList.value.length }} logs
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
        <table class="w-full text-left border-collapse min-w-[950px]">
          <thead>
            <tr class="border-b border-slate-100 dark:border-slate-700/80 bg-slate-50/50 dark:bg-slate-900/20 text-slate-500 dark:text-slate-400 text-[10px] font-black uppercase tracking-wider">
              <th class="py-3 px-4 text-left">Document #</th>
              <th class="py-3 px-4 text-left">Employee</th>
              <th class="py-3 px-4 text-center">Type</th>
              <th class="py-3 px-4 text-right">Duration</th>
              <th class="py-3 px-4 text-left">Date Range</th>
              <th class="py-3 px-4 text-left">Remarks / Purpose</th>
              <th class="py-3 px-4 text-center">Date Filed</th>
              <th class="py-3 px-4 text-center">Status</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-100 dark:divide-slate-700/60">
            <!-- Skeleton Loader -->
            <tr v-if="store.isLoading.value && store.usageList.value.length === 0">
              <td colspan="8" class="p-0">
                <TableSkeleton :rows="5" :columns="8" />
              </td>
            </tr>

            <!-- Empty State -->
            <tr v-else-if="store.usageList.value.length === 0">
              <td colspan="8" class="py-12">
                <EmptyState 
                  title="No Usage Records Found" 
                  description="No historical leave availed entries match the selected filters or search parameters." 
                />
              </td>
            </tr>

            <!-- Render Rows -->
            <tr 
              v-else
              v-for="log in store.paginatedData.value" 
              :key="log.id"
              class="text-xs text-slate-700 dark:text-slate-350 hover:bg-slate-50/60 dark:hover:bg-slate-900/30 transition-colors"
            >
              <!-- Document Number -->
              <td class="py-3 px-4 font-mono font-bold text-slate-950 dark:text-white text-left">
                {{ log.docnumber }}
              </td>

              <!-- Employee Info with useInitialProfile avatar -->
              <td class="py-3 px-4 text-left">
                <div class="flex items-center gap-3">
                  <div v-if="hasCustomProfile(log.profile)" class="w-8 h-8 rounded-full shadow-xs overflow-hidden shrink-0 border border-slate-200/60 dark:border-slate-700">
                    <img class="w-full h-full object-cover" :src="getProfileImage(log.profile)" :alt="`${log.fullname} profile`" />
                  </div>
                  <div v-else class="w-8 h-8 rounded-full bg-slate-100 dark:bg-slate-900 text-slate-600 dark:text-slate-400 flex items-center justify-center font-bold text-xs shrink-0 uppercase">
                    {{ getInitials(log.fullname) }}
                  </div>
                  <div class="min-w-0">
                    <span class="font-extrabold text-slate-900 dark:text-white block truncate">{{ log.fullname }}</span>
                    <span class="text-[10px] text-slate-500 dark:text-slate-400 font-mono block">{{ log.empid }} • {{ log.unit }}</span>
                  </div>
                </div>
              </td>

              <!-- Leave Type (Center Aligned) -->
              <td class="py-3 px-4 text-center">
                <span 
                  class="px-2 py-0.5 rounded text-[10px] font-extrabold tracking-wider border inline-block"
                  :class="getTypeBadgeClass(log.type)"
                >
                  {{ log.type }}
                </span>
              </td>

              <!-- Duration (Right Aligned) -->
              <td class="py-3 px-4 text-right font-mono font-bold text-slate-900 dark:text-white">
                {{ log.days.toFixed(1) }} days
              </td>

              <!-- Date Range (Left Aligned) -->
              <td class="py-3 px-4 text-left font-semibold">
                {{ log.start_date }} <i class="mdi mdi-arrow-right text-[10px] mx-1 text-slate-400"></i> {{ log.end_date }}
              </td>

              <!-- Remarks (Left Aligned) -->
              <td class="py-3 px-4 text-left max-w-xs truncate" :title="log.remarks">
                <span class="text-slate-600 dark:text-slate-300 leading-relaxed">{{ log.remarks }}</span>
              </td>

              <!-- Date Filed (Center Aligned) -->
              <td class="py-3 px-4 text-center text-slate-500 dark:text-slate-400 font-mono">{{ log.date_filed }}</td>

              <!-- Status (Center Aligned) -->
              <td class="py-3 px-4 text-center">
                <StatusBadge 
                  :status="log.status" 
                  :labels="{ 'Approved': 'Approved', 'Pending': 'Pending', 'Rejected': 'Rejected' }"
                  :variants="{ 'Approved': 'success', 'Pending': 'warning', 'Rejected': 'danger' }"
                />
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <!-- Pagination Footer -->
      <div v-if="store.usageList.value.length > 0" class="p-4 border-t border-slate-100 dark:border-slate-700/80 bg-slate-50/50 dark:bg-slate-900/10">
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

const selectedLeaveType = computed({
  get: () => props.store.selectedLeaveType.value,
  set: (val) => props.store.selectedLeaveType.value = val
});

const selectedStatus = computed({
  get: () => props.store.selectedStatus.value,
  set: (val) => props.store.selectedStatus.value = val
});

const hasActiveFilters = computed(() => {
  return searchQuery.value !== "" ||
         (selectedLeaveType.value !== "" && selectedLeaveType.value !== "All") ||
         (selectedStatus.value !== "" && selectedStatus.value !== "All");
});

function getTypeBadgeClass(type: string) {
  switch (type) {
    case "VL":
      return "bg-blue-50 text-blue-600 border-blue-200/50 dark:bg-blue-950/20 dark:text-blue-400 dark:border-blue-900/30";
    case "SL":
      return "bg-emerald-50 text-emerald-600 border-emerald-200/50 dark:bg-emerald-950/20 dark:text-emerald-400 dark:border-emerald-900/30";
    case "EL":
      return "bg-amber-50 text-amber-600 border-amber-200/50 dark:bg-amber-950/20 dark:text-amber-450 dark:border-amber-900/30";
    default:
      return "bg-slate-50 text-slate-600 border-slate-200/50 dark:bg-slate-900/20 dark:text-slate-400 dark:border-slate-800/30";
  }
}

// Excel Exporting
function exportToExcel() {
  const data = props.store.usageList.value;
  const formatted = data.map((item: any) => ({
    "Document #": item.docnumber,
    "Employee ID": item.empid,
    "Employee Name": item.fullname,
    "Department": item.unit,
    "Leave Type": item.type,
    "Duration (Days)": item.days,
    "Start Date": item.start_date,
    "End Date": item.end_date,
    "Date Filed": item.date_filed,
    "Remarks / Purpose": item.remarks,
    "Status": item.status
  }));

  const worksheet = XLSX.utils.json_to_sheet(formatted);
  const workbook = XLSX.utils.book_new();
  XLSX.utils.book_append_sheet(workbook, worksheet, "Leave Usage Log");
  
  // Set Column widths
  worksheet["!cols"] = [
    { wch: 15 }, // Doc
    { wch: 15 }, // ID
    { wch: 25 }, // Name
    { wch: 18 }, // Dept
    { wch: 12 }, // Type
    { wch: 15 }, // Duration
    { wch: 12 }, // Start
    { wch: 12 }, // End
    { wch: 12 }, // Filed
    { wch: 30 }, // Remarks
    { wch: 12 }  // Status
  ];

  XLSX.writeFile(workbook, `Leave_Usage_Logs_${new Date().toISOString().split('T')[0]}.xlsx`);
}
</script>
