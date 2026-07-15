<template>
  <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700/80 p-4 shadow-sm space-y-4">
    <!-- Search & Filters -->
    <div class="space-y-3">
      <div class="relative">
        <i class="mdi mdi-magnify absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-base"></i>
        <input 
          v-model="localSearchQuery" 
          type="text" 
          placeholder="Search Employee ID or Name..." 
          class="w-full pl-9 pr-4 py-2.5 border border-slate-200 dark:border-slate-700 rounded-xl text-xs bg-slate-50 dark:bg-slate-900 text-slate-800 dark:text-slate-100 focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500 transition-all"
        />
      </div>

      <div class="grid grid-cols-2 gap-3 text-xs">
        <div>
          <label class="block text-[8.5px] font-black uppercase text-slate-400 dark:text-slate-500 tracking-wider mb-1.5">Status</label>
          <CSelect 
            v-model="localStatus"
            :options="statusOptions"
            :searchable="false"
            placeholder="Select Status"
          />
        </div>
        <div>
          <label class="block text-[8.5px] font-black uppercase text-slate-400 dark:text-slate-500 tracking-wider mb-1.5">Reason</label>
          <CSelect 
            v-model="localSeparationType"
            :options="reasonOptions"
            :searchable="false"
            placeholder="Select Reason"
          />
        </div>
      </div>
    </div>

    <!-- Employees List -->
    <div class="space-y-2.5 max-h-[480px] overflow-y-auto pr-1 scrollbar">
      <!-- Loading indicator inside the list -->
      <div v-if="isLoading" class="flex flex-col items-center justify-center py-12">
        <Spinner :isVisible="isLoading" />
        <p class="text-[10px] text-slate-400 uppercase tracking-widest font-black mt-2">Loading Directory...</p>
      </div>

      <template v-else>
        <button 
          v-for="emp in employees" 
          :key="emp.empid"
          @click="$emit('select', emp.empid)"
          class="w-full p-3.5 rounded-xl border cursor-pointer transition-all duration-200 select-none flex justify-between items-start text-left focus:outline-none focus:ring-2 focus:ring-blue-500/40"
          :class="selectedEmpid === emp.empid 
            ? 'border-blue-500 bg-blue-500/5 dark:bg-blue-500/10' 
            : 'border-slate-100 hover:border-slate-300 dark:border-slate-800 dark:hover:border-slate-700 bg-slate-50/20 dark:bg-slate-900/10'"
        >
          <div class="space-y-1">
            <h4 class="font-extrabold text-slate-800 dark:text-slate-100 text-xs">{{ emp.fullname }}</h4>
            <p class="text-[10px] text-slate-400 dark:text-slate-500">{{ emp.empid }} • {{ emp.position }}</p>
            <p class="text-[9.5px] text-slate-500 italic mt-0.5">Last Working: {{ formatDate(emp.lastWorkingDate) }}</p>
          </div>

          <div class="flex flex-col items-end gap-1.5 shrink-0">
            <span class="px-1.5 py-0.5 rounded text-[8px] font-black uppercase tracking-wider bg-slate-100 dark:bg-slate-700 text-slate-500 dark:text-slate-400">
              {{ emp.separationType }}
            </span>
            <StatusBadge :status="getMappedStatus(emp.status)" :customLabel="emp.status" />
          </div>
        </button>

        <!-- Empty list state -->
        <EmptyState 
          v-if="employees.length === 0" 
          title="No Matching Employees"
          description="Adjust your search or status/reason filters to find separated employee files."
          icon="mdi mdi-account-search"
        />
      </template>
    </div>
  </div>
</template>

<script setup lang="ts">
import { computed } from "vue";
import type { FinalpayProcessingItem } from "../types/types.finalpay_processing";
import CSelect from "@/src/components/select/CSelect.vue";

const statusOptions = [
  { value: "All", label: "All Statuses" },
  { value: "Draft", label: "Draft" },
  { value: "Under Review", label: "Under Review" },
  { value: "Returned for Correction", label: "Returned" },
  { value: "Validated", label: "Validated" },
  { value: "Endorsed to Payroll", label: "Endorsed" },
  { value: "Completed", label: "Completed" }
];

const reasonOptions = [
  { value: "All", label: "All Reasons" },
  { value: "Resignation", label: "Resignation" },
  { value: "Termination", label: "Termination" },
  { value: "Retirement", label: "Retirement" }
];

const props = defineProps({
  employees: {
    type: Array as () => FinalpayProcessingItem[],
    required: true
  },
  selectedEmpid: {
    type: String,
    required: true
  },
  searchQuery: {
    type: String,
    required: true
  },
  filters: {
    type: Object as () => Record<string, any>,
    required: true
  },
  isLoading: {
    type: Boolean,
    default: false
  }
});

const emit = defineEmits(["update:searchQuery", "update:filters", "select"]);

// Two-way bindings for inputs
const localSearchQuery = computed({
  get: () => props.searchQuery,
  set: (val) => emit("update:searchQuery", val)
});

const localStatus = computed({
  get: () => props.filters.status,
  set: (val) => emit("update:filters", { ...props.filters, status: val })
});

const localSeparationType = computed({
  get: () => props.filters.separationType,
  set: (val) => emit("update:filters", { ...props.filters, separationType: val })
});

function formatDate(dateStr?: string) {
  if (!dateStr) return "-";
  return new Date(dateStr).toLocaleDateString(undefined, {
    month: "short",
    day: "numeric",
    year: "numeric"
  });
}

function getMappedStatus(status: string): string {
  switch (status) {
    case "Completed":
      return "success";
    case "Endorsed to Payroll":
      return "ongoing";
    case "Validated":
      return "info";
    case "Under Review":
      return "warning";
    case "Returned for Correction":
      return "rejected";
    default:
      return "draft";
  }
}
</script>

<style scoped>
.scrollbar::-webkit-scrollbar {
  width: 4px;
}
.scrollbar::-webkit-scrollbar-track {
  background: transparent;
}
.scrollbar::-webkit-scrollbar-thumb {
  background: #cbd5e1;
  border-radius: 4px;
}
[data-bs-theme="dark"] .scrollbar::-webkit-scrollbar-thumb {
  background: #334155;
}
</style>
