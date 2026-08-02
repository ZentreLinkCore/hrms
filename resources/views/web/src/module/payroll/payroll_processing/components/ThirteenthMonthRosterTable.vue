<template>
  <div ref="tableContainer" class="overflow-x-auto w-full scrollbar-thin grow cursor-grab active:cursor-grabbing"
    @mousedown="handleMouseDown" @mouseleave="handleMouseLeave" @mouseup="handleMouseUp" @mousemove="handleMouseMove">
    <table class="w-full text-left border-collapse">
      <!-- Table Head -->
      <thead class="sticky top-0 z-10 border-b border-slate-200 dark:border-slate-700">
        <tr>
          <!-- Bulk Checkbox -->
          <th class="p-3.5 text-center bg-slate-100 dark:bg-slate-900 w-12">
            <input type="checkbox" v-model="isAllSelected"
              class="rounded border-slate-300 dark:border-slate-750 text-cyan-600 focus:ring-cyan-500/20 w-4 h-4 cursor-pointer"
              :disabled="eligibleEmployees.length === 0"
              title="Select All Pending / Processed (not yet Closed) Employees" />
          </th>
          <th
            class="p-3.5 text-left text-xs font-black uppercase text-slate-500 dark:text-slate-400 tracking-wider bg-slate-100 dark:bg-slate-900 min-w-[200px]">
            <div class="flex items-center gap-1.5">
              <i class="mdi mdi-account-outline text-slate-400 text-sm"></i>
              <span>Employee</span>
            </div>
          </th>
          <th
            class="p-3.5 text-left text-xs font-black uppercase text-slate-500 dark:text-slate-400 tracking-wider bg-slate-100 dark:bg-slate-900 min-w-[110px]">
            <div class="flex items-center gap-1.5">
              <i class="mdi mdi-calendar-import text-slate-400 text-sm"></i>
              <span>Hire Date</span>
            </div>
          </th>
          <th
            class="p-3.5 text-center text-xs font-black uppercase text-slate-500 dark:text-slate-400 tracking-wider bg-slate-100 dark:bg-slate-900 min-w-[120px]">
            <div class="flex items-center justify-center gap-1.5">
              <i class="mdi mdi-calendar-month-outline text-slate-400 text-sm"></i>
              <span>Months Worked</span>
            </div>
          </th>
          <th
            class="p-3.5 text-right text-xs font-black uppercase text-slate-500 dark:text-slate-400 tracking-wider bg-slate-100 dark:bg-slate-900 min-w-[130px]">
            <div class="flex items-center justify-end gap-1.5">
              <i class="mdi mdi-cash-plus text-slate-400 text-sm"></i>
              <span>13th Month (Gross)</span>
            </div>
          </th>
          <th
            class="p-3.5 text-right text-xs font-black uppercase text-slate-500 dark:text-slate-400 tracking-wider bg-slate-100 dark:bg-slate-900 min-w-[120px]">
            <div class="flex items-center justify-end gap-1.5">
              <i class="mdi mdi-cash-minus text-slate-400 text-sm"></i>
              <span>Deductions</span>
            </div>
          </th>
          <th
            class="p-3.5 text-right text-xs font-black uppercase text-slate-500 dark:text-slate-400 tracking-wider bg-slate-100 dark:bg-slate-900 min-w-[130px]">
            <div class="flex items-center justify-end gap-1.5">
              <i class="mdi mdi-wallet-outline text-slate-400 text-sm"></i>
              <span>Net Pay</span>
            </div>
          </th>
          <th
            class="p-3.5 text-center text-xs font-black uppercase text-slate-500 dark:text-slate-400 tracking-wider bg-slate-100 dark:bg-slate-900 min-w-[110px]">
            <div class="flex items-center justify-center gap-1.5">
              <i class="mdi mdi-list-status text-slate-400 text-sm"></i>
              <span>Status</span>
            </div>
          </th>
          <th
            class="p-3.5 text-center text-xs font-black uppercase text-slate-500 dark:text-slate-400 tracking-wider bg-slate-100 dark:bg-slate-900 min-w-[130px]">
            <div class="flex items-center justify-center gap-1.5">
              <i class="mdi mdi-cog-outline text-slate-400 text-sm"></i>
              <span>Actions</span>
            </div>
          </th>
        </tr>
      </thead>

      <!-- Table Body -->
      <tbody class="divide-y divide-slate-100 dark:divide-slate-700 bg-white dark:bg-slate-800">
        <template v-for="emp in employees" :key="emp.empid">
          <tr class="hover:bg-slate-50/50 dark:hover:bg-slate-700/30 transition-colors" :class="{
            'opacity-60 bg-slate-50/30 dark:bg-slate-900/10': emp.payroll_status === 'Closed',
            'bg-red-500/5 dark:bg-red-950/10': emp.payroll_status === 'No Rate',
            'bg-amber-500/5 dark:bg-amber-950/10': emp.payroll_status === 'No Timesheet',
          }">

            <!-- Checkbox -->
            <td class="p-3 text-center">
              <input type="checkbox" :value="emp.empid" v-model="localSelectedEmpIds"
                class="rounded border-slate-300 dark:border-slate-750 text-cyan-600 focus:ring-cyan-500/20 w-4 h-4 cursor-pointer"
                :disabled="emp.payroll_status !== 'Pending' && emp.payroll_status !== 'Processed'" />
            </td>

            <!-- Employee Profile -->
            <td class="p-3">
              <div class="flex items-center gap-2.5">
                <div
                  class="w-9 h-9 rounded-xl bg-linear-to-br from-cyan-500 to-teal-650 dark:from-cyan-600 dark:to-teal-750 flex items-center justify-center text-xs font-black text-white overflow-hidden shadow-sm shrink-0">
                  <img v-if="hasCustomProfile(emp.profile)" class="w-full h-full object-cover" :src="getProfileImage(emp.profile)" alt="" />
                  <span v-else class="tracking-tight">
                    {{ getInitials(emp.fullname) }}
                  </span>
                </div>
                <div class="min-w-0">
                  <h5 class="text-xs font-black text-slate-900 dark:text-white mb-0.5 truncate leading-tight">
                    {{ emp.fullname }}
                  </h5>
                  <div
                    class="flex items-center gap-1.5 text-[10px] text-slate-455 dark:text-slate-500 font-semibold uppercase tracking-wider">
                    <span class="text-cyan-600 dark:text-cyan-400 font-bold">{{ emp.empid }}</span>
                    <span>•</span>
                    <span class="truncate max-w-[120px]">{{ emp.position }}</span>
                  </div>
                </div>
              </div>
            </td>

            <!-- Hire Date -->
            <td class="p-3">
              <span class="text-xs font-bold text-slate-700 dark:text-slate-300">{{ emp.hire_date || '—' }}</span>
            </td>

            <!-- Months Worked -->
            <td class="p-3 text-center">
              <span class="text-xs font-bold text-slate-750 dark:text-slate-300 font-mono">{{ emp.months_worked ?? '—'
                }}</span>
            </td>

            <!-- 13th Month Gross -->
            <td class="p-3 text-right">
              <span v-if="emp.gross_amount !== null && emp.gross_amount !== undefined"
                class="text-xs font-mono font-black text-slate-800 dark:text-slate-200">
                {{ formatCurrency(emp.gross_amount) }}
              </span>
              <span v-else class="text-[10px] text-slate-350 dark:text-slate-600 font-semibold">—</span>
            </td>

            <!-- Deductions (attendance: absent + undertime + late, plus withholding tax) -->
            <td class="p-3 text-right">
              <span v-if="emp.tax_on_excess !== null" class="text-xs font-mono font-bold"
                :class="totalDeductions(emp) > 0 ? 'text-rose-600 dark:text-rose-450' : 'text-slate-450 dark:text-slate-500'">
                {{ formatCurrency(totalDeductions(emp)) }}
              </span>
              <span v-else class="text-[10px] text-slate-350 dark:text-slate-600 font-semibold">—</span>
            </td>

            <!-- Net Pay -->
            <td class="p-3 text-right">
              <span v-if="emp.net_pay !== null" class="text-xs font-mono font-black text-cyan-700 dark:text-cyan-300">
                {{ formatCurrency(emp.net_pay) }}
              </span>
              <span v-else class="text-[10px] text-slate-350 dark:text-slate-600 font-semibold">—</span>
            </td>

            <!-- Status -->
            <td class="p-3 text-center">
              <status-badge :status="emp.payroll_status" :map="{
                'Pending': 'warning',
                'Processed': 'success',
                'Closed': 'inactive',
                'No Rate': 'error',
                'No Timesheet': 'error',
              }" />
            </td>

            <!-- Actions -->
            <td class="p-3 text-center">
              <div class="flex items-center justify-center gap-1.5">
                <!-- Process / Reprocess (single) -->
                <button v-if="emp.payroll_status === 'Pending' || emp.payroll_status === 'Processed'" type="button"
                  @click="$emit('singleProcess', emp.empid)"
                  :title="emp.payroll_status === 'Processed' ? 'Reprocess 13th Month Pay' : 'Compute 13th Month Pay'"
                  class="w-7 h-7 flex items-center justify-center rounded-lg bg-cyan-500/10 text-cyan-600 dark:text-cyan-400 hover:bg-cyan-500/20 transition-colors cursor-pointer">
                  <i class="mdi text-base"
                    :class="emp.payroll_status === 'Processed' ? 'mdi-refresh' : 'mdi-calculator'"></i>
                </button>

                <!-- Warning states -->
                <span v-else-if="emp.payroll_status === 'No Rate'"
                  class="text-[10px] text-rose-600 dark:text-rose-400 font-bold flex items-center gap-1"
                  title="Fix daily rate details first">
                  <i class="mdi mdi-alert text-sm"></i>
                  No Rate
                </span>
                <span v-else-if="emp.payroll_status === 'No Timesheet'"
                  class="text-[10px] text-amber-600 dark:text-amber-400 font-bold flex items-center gap-1"
                  title="Employee has no basic salary history">
                  <i class="mdi mdi-clock-alert text-sm"></i>
                  No Data
                </span>

                <!-- View Breakdown Modal -->
                <button type="button" @click="$emit('viewBreakdown', emp)" title="View 13th Month Calculation Breakdown"
                  class="w-7 h-7 flex items-center justify-center rounded-lg bg-cyan-500/10 text-cyan-600 dark:text-cyan-400 hover:bg-cyan-500/20 transition-colors cursor-pointer">
                  <i class="mdi mdi-receipt-text-outline text-base"></i>
                </button>
              </div>
            </td>
          </tr>
        </template>

        <!-- Empty State Row (Table Header remains visible) -->
        <tr v-if="employees.length === 0">
          <td colspan="12" class="p-12 text-center">
            <div class="max-w-md mx-auto space-y-3.5">
              <div
                class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-linear-to-br from-cyan-500/20 via-sky-500/10 to-teal-500/20 text-cyan-600 dark:text-cyan-400 border border-cyan-500/20 shadow-inner">
                <i class="mdi text-2xl" :class="{
                  'mdi-lock-alert-outline text-rose-500 dark:text-rose-400': gates && !gates.tk_closed,
                  'mdi-filter-off-outline text-amber-500 dark:text-amber-400': gates && gates.tk_closed && hasActiveFilters,
                  'mdi-calendar-clock-outline text-cyan-600 dark:text-cyan-400': !gates || (gates.tk_closed && !hasActiveFilters)
                }"></i>
              </div>

              <div class="space-y-1.5">
                <h4
                  class="text-xs font-black uppercase tracking-[0.2em] text-slate-800 dark:text-slate-100 flex items-center justify-center gap-2">
                  <i class="mdi mdi-information-outline text-cyan-500 text-sm"></i>
                  <template v-if="gates && !gates.tk_closed">Timekeeping Period Open</template>
                  <template v-else-if="payGroupSelected === false">Select a Pay Group</template>
                  <template v-else-if="hasActiveFilters">No Matching 13th Month Items</template>
                  <template v-else>No 13th Month Pay Records Found</template>
                </h4>
                <p class="text-xs text-slate-500 dark:text-slate-400 leading-relaxed max-w-sm mx-auto">
                  <template v-if="gates && !gates.tk_closed">
                    Timekeeping for this year cutoff must be closed before 13th month pay can be calculated and
                    processed.
                  </template>
                  <template v-else-if="payGroupSelected === false">
                    Select a Pay Group from the dropdown above to load the 13th-month roster and enable calculation controls.
                  </template>
                  <template v-else-if="hasActiveFilters">
                    No employee 13th month records match your active search filters. Try resetting your search filters.
                  </template>
                  <template v-else>
                    No eligible employee 13th month pay accumulation records found for the selected processing year.
                  </template>
                </p>
              </div>

              <div class="pt-1 flex justify-center">
                <button v-if="hasActiveFilters && gates?.tk_closed" type="button" @click="$emit('resetFilters')"
                  class="px-4 py-1.5 bg-cyan-600 hover:bg-cyan-700 text-white rounded-xl text-xs font-bold transition-all shadow-sm flex items-center gap-1.5 cursor-pointer">
                  <i class="mdi mdi-restore text-sm"></i>
                  <span>Reset Active Filters</span>
                </button>
                <div v-else-if="gates && !gates.tk_closed"
                  class="inline-flex items-center gap-1.5 px-3 py-1 rounded-xl bg-rose-50 dark:bg-rose-950/30 text-rose-700 dark:text-rose-400 border border-rose-200/60 dark:border-rose-800/60 text-[11px] font-bold">
                  <i class="mdi mdi-shield-lock-outline"></i>
                  <span>Lock Timekeeping to Enable</span>
                </div>
              </div>
            </div>
          </td>
        </tr>
      </tbody>
    </table>
  </div>
</template>

<script setup lang="ts">
import { ref, computed } from 'vue';
import type { ThirteenthMonthPayItem, ThirteenthMonthGates } from '../types/types.13th_month_pay';
import { formatCurrency } from '@/src/utils/currency';
import { useInitialProfile } from '@/src/composables/useInitialProfile';

const { getInitials, getProfileImage, hasCustomProfile } = useInitialProfile();

const props = defineProps<{
  employees: ThirteenthMonthPayItem[];
  selectedEmpIds: (string | number)[];
  gates?: ThirteenthMonthGates;
  hasActiveFilters?: boolean;
  payGroupSelected?: boolean;
}>();

const emit = defineEmits<{
  (e: 'update:selectedEmpIds', value: (string | number)[]): void;
  (e: 'singleProcess', empid: string): void;
  (e: 'viewBreakdown', employee: ThirteenthMonthPayItem): void;
  (e: 'viewDetails', empid: string): void;
  (e: 'resetFilters'): void;
}>();

// Grab-to-scroll kinetic scrolling for wide table
const tableContainer = ref<HTMLDivElement | null>(null);
let isDown = false;
let startX = 0;
let scrollLeft = 0;

function handleMouseDown(e: MouseEvent) {
  const target = e.target as HTMLElement;
  // Ignore clicks on buttons, icons, or inputs so they remain interactive
  if (target.closest('button, input, select, a, label, i')) {
    return;
  }
  const container = tableContainer.value;
  if (!container) return;
  isDown = true;
  container.style.userSelect = 'none';
  startX = e.pageX - container.offsetLeft;
  scrollLeft = container.scrollLeft;
}

function handleMouseLeave() {
  isDown = false;
  const container = tableContainer.value;
  if (container) {
    container.style.userSelect = '';
  }
}

function handleMouseUp() {
  isDown = false;
  const container = tableContainer.value;
  if (container) {
    container.style.userSelect = '';
  }
}

function handleMouseMove(e: MouseEvent) {
  if (!isDown) return;
  const container = tableContainer.value;
  if (!container) return;
  e.preventDefault();
  const x = e.pageX - container.offsetLeft;
  const walk = (x - startX) * 1.5; // multiplier adjusts speed
  container.scrollLeft = scrollLeft - walk;
}

// Total deductions netted out of this employee's 13th month pay: attendance
// deductions (already subtracted before ÷12) plus withholding tax (subtracted after).
const totalDeductions = (emp: ThirteenthMonthPayItem): number => {
  return (
    (emp.absent_amount ?? 0) +
    (emp.undertime_amount ?? 0) +
    (emp.late_amount ?? 0) +
    (emp.tax_on_excess ?? 0)
  );
};

const eligibleEmployees = computed(() =>
  props.employees.filter((e) => e.payroll_status === 'Pending' || e.payroll_status === 'Processed')
);

const isAllSelected = computed({
  get() {
    return (
      eligibleEmployees.value.length > 0 &&
      eligibleEmployees.value.every((e) => props.selectedEmpIds.includes(e.empid))
    );
  },
  set(value: boolean) {
    emit(
      'update:selectedEmpIds',
      value ? eligibleEmployees.value.map((e) => e.empid) : []
    );
  },
});

const localSelectedEmpIds = computed({
  get() {
    return props.selectedEmpIds;
  },
  set(value) {
    emit('update:selectedEmpIds', value);
  },
});
</script>
