<template>
  <div
    ref="tableContainer"
    class="overflow-x-auto w-full scrollbar-thin grow cursor-grab active:cursor-grabbing select-none"
    @mousedown="handleMouseDown"
    @mouseleave="handleMouseLeave"
    @mouseup="handleMouseUp"
    @mousemove="handleMouseMove"
  >
    <table class="w-full text-left border-collapse select-none">
      <!-- Table Head -->
      <thead class="sticky top-0 z-10 border-b border-slate-200 dark:border-slate-700">
        <tr>
          <!-- Bulk Checkbox -->
          <th class="p-3.5 text-center bg-slate-100 dark:bg-slate-900 w-12">
            <input
              type="checkbox"
              v-model="isAllSelected"
              class="rounded border-slate-300 dark:border-slate-750 text-cyan-600 focus:ring-cyan-500/20 w-4 h-4 cursor-pointer"
              :disabled="eligibleEmployees.length === 0"
              title="Select All Pending Employees"
            />
          </th>
          <th class="p-3.5 text-left text-xs font-black uppercase text-slate-500 dark:text-slate-400 tracking-wider bg-slate-100 dark:bg-slate-900 min-w-[220px]">
            <div class="flex items-center gap-1.5">
              <i class="mdi mdi-account-outline text-slate-400 text-sm"></i>
              <span>Employee</span>
            </div>
          </th>
          <th class="p-3.5 text-left text-xs font-black uppercase text-slate-500 dark:text-slate-400 tracking-wider bg-slate-100 dark:bg-slate-900 min-w-[140px]">
            <div class="flex items-center gap-1.5">
              <i class="mdi mdi-tag-outline text-slate-400 text-sm"></i>
              <span>Entry Source</span>
            </div>
          </th>
          <th class="p-3.5 text-center text-xs font-black uppercase text-slate-500 dark:text-slate-400 tracking-wider bg-slate-100 dark:bg-slate-900 min-w-[120px]">
            <div class="flex items-center justify-center gap-1.5">
              <i class="mdi mdi-format-list-bulleted text-slate-400 text-sm"></i>
              <span>Items Count</span>
            </div>
          </th>
          <th class="p-3.5 text-right text-xs font-black uppercase text-slate-500 dark:text-slate-400 tracking-wider bg-slate-100 dark:bg-slate-900 min-w-[130px]">
            <div class="flex items-center justify-end gap-1.5">
              <i class="mdi mdi-cash-plus text-slate-400 text-sm"></i>
              <span>Gross Special Pay</span>
            </div>
          </th>
          <th class="p-3.5 text-right text-xs font-black uppercase text-slate-500 dark:text-slate-400 tracking-wider bg-slate-100 dark:bg-slate-900 min-w-[120px]">
            <div class="flex items-center justify-end gap-1.5">
              <i class="mdi mdi-cash-minus text-slate-400 text-sm"></i>
              <span>Deductions</span>
            </div>
          </th>
          <th class="p-3.5 text-right text-xs font-black uppercase text-slate-500 dark:text-slate-400 tracking-wider bg-slate-100 dark:bg-slate-900 min-w-[130px]">
            <div class="flex items-center justify-end gap-1.5">
              <i class="mdi mdi-wallet-outline text-slate-400 text-sm"></i>
              <span>Net Special Pay</span>
            </div>
          </th>
          <th class="p-3.5 text-center text-xs font-black uppercase text-slate-500 dark:text-slate-400 tracking-wider bg-slate-100 dark:bg-slate-900 min-w-[110px]">
            <div class="flex items-center justify-center gap-1.5">
              <i class="mdi mdi-list-status text-slate-400 text-sm"></i>
              <span>Status</span>
            </div>
          </th>
          <th class="p-3.5 text-center text-xs font-black uppercase text-slate-500 dark:text-slate-400 tracking-wider bg-slate-100 dark:bg-slate-900 min-w-[110px]">
            <div class="flex items-center justify-center gap-1.5">
              <i class="mdi mdi-cog-outline text-slate-400 text-sm"></i>
              <span>Actions</span>
            </div>
          </th>
        </tr>
      </thead>

      <!-- Table Body -->
      <tbody class="divide-y divide-slate-100 dark:divide-slate-700 bg-white dark:bg-slate-800">
        <tr
          v-for="emp in employees"
          :key="emp.empid"
          class="hover:bg-slate-50/50 dark:hover:bg-slate-700/30 transition-colors"
          :class="{ 'opacity-60 bg-slate-50/30 dark:bg-slate-900/10': emp.payroll_status === 'Closed' }"
        >
          <!-- Checkbox -->
          <td class="p-3 text-center">
            <input
              type="checkbox"
              :value="emp.empid"
              v-model="localSelectedEmpIds"
              class="rounded border-slate-300 dark:border-slate-700 text-cyan-600 focus:ring-cyan-500/20 w-4 h-4 cursor-pointer"
              :disabled="emp.payroll_status !== 'Pending'"
            />
          </td>

          <!-- Employee Profile -->
          <td class="p-3">
            <div class="flex items-center gap-2.5">
              <div class="w-9 h-9 rounded-xl bg-linear-to-br from-cyan-500 to-sky-600 dark:from-cyan-600 dark:to-sky-700 flex items-center justify-center text-xs font-black text-white overflow-hidden shadow-sm shrink-0">
                <img v-if="emp.profile" class="w-full h-full object-cover" :src="emp.profile" alt="" />
                <span v-else class="tracking-tight select-none">
                  {{ emp.fullname.charAt(0) }}{{ emp.fullname.split(' ')[1]?.charAt(0) || '' }}
                </span>
              </div>
              <div class="min-w-0">
                <h5 class="text-xs font-black text-slate-900 dark:text-white mb-0.5 truncate leading-tight">
                  {{ emp.fullname }}
                </h5>
                <div class="flex items-center gap-1.5 text-[10px] text-slate-500 dark:text-slate-400 font-semibold uppercase tracking-wider">
                  <span class="text-cyan-600 dark:text-cyan-400 font-bold">{{ emp.empid }}</span>
                  <span>•</span>
                  <span class="truncate max-w-[120px]">{{ emp.position }}</span>
                </div>
              </div>
            </div>
          </td>

          <!-- Entry Source -->
          <td class="p-3 text-left">
            <span
              class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-lg text-[10px] font-black uppercase tracking-wider"
              :class="getSourceBadgeClass(emp.entry_source)"
            >
              <i class="mdi text-xs" :class="getSourceIcon(emp.entry_source)"></i>
              {{ emp.entry_source }}
            </span>
          </td>

          <!-- Items Count -->
          <td class="p-3 text-center">
            <span
              class="inline-flex items-center justify-center px-2 py-0.5 rounded-full text-[10px] font-black font-mono"
              :class="emp.special_items_count > 0 ? 'bg-cyan-50 dark:bg-cyan-500/10 text-cyan-700 dark:text-cyan-400' : 'bg-slate-100 dark:bg-slate-700 text-slate-500 dark:text-slate-400'"
            >
              {{ emp.special_items_count }} item{{ emp.special_items_count !== 1 ? 's' : '' }}
            </span>
          </td>

          <!-- Gross Special Pay -->
          <td class="p-3 text-right">
            <span
              class="text-xs font-mono font-black"
              :class="emp.gross_pay !== null ? 'text-slate-900 dark:text-white' : 'text-slate-400 dark:text-slate-600'"
            >
              {{ emp.gross_pay !== null ? formatCurrency(emp.gross_pay) : '—' }}
            </span>
          </td>

          <!-- Total Deductions -->
          <td class="p-3 text-right">
            <span class="text-xs font-mono font-semibold text-rose-600 dark:text-rose-450">
              {{ emp.total_deductions ? `-${formatCurrency(Math.abs(emp.total_deductions))}` : '₱0.00' }}
            </span>
          </td>

          <!-- Net Special Pay -->
          <td class="p-3 text-right">
            <span class="text-xs font-mono font-black text-emerald-600 dark:text-emerald-400">
              {{ emp.net_pay !== null ? formatCurrency(emp.net_pay) : '—' }}
            </span>
          </td>

          <!-- Status -->
          <td class="p-3 text-center">
            <status-badge
              :status="emp.payroll_status"
              :map="{
                'Pending': 'warning',
                'Processed': 'success',
                'Closed': 'inactive',
                'No Items': 'danger',
              }"
            />
          </td>

          <!-- Actions -->
          <td class="p-3 text-center">
            <div class="flex items-center justify-center gap-1.5">
              <!-- Single Process / Reprocess -->
              <button
                v-if="emp.payroll_status === 'Pending' || emp.payroll_status === 'Processed'"
                type="button"
                @click="$emit('singleProcess', emp.empid)"
                :title="emp.payroll_status === 'Processed' ? 'Reprocess Special Pay' : 'Compute Special Pay'"
                class="w-7 h-7 flex items-center justify-center rounded-lg bg-cyan-500/10 text-cyan-600 dark:text-cyan-400 hover:bg-cyan-500/20 transition-colors cursor-pointer"
                :disabled="emp.special_items_count === 0"
                :class="{ 'opacity-40 cursor-not-allowed': emp.special_items_count === 0 }"
              >
                <i
                  class="mdi text-base"
                  :class="emp.payroll_status === 'Processed' ? 'mdi-refresh' : 'mdi-calculator-variant-outline'"
                ></i>
              </button>

              <!-- View Breakdown Modal -->
              <button
                type="button"
                @click="$emit('viewBreakdown', emp)"
                title="View Special Earnings Breakdown"
                class="w-7 h-7 flex items-center justify-center rounded-lg bg-slate-500/10 text-slate-600 dark:text-slate-400 hover:bg-slate-500/20 transition-colors cursor-pointer"
              >
                <i class="mdi mdi-receipt-text-outline text-base"></i>
              </button>
            </div>
          </td>
        </tr>

        <!-- Empty State Row (Table Header remains visible) -->
        <tr v-if="employees.length === 0">
          <td colspan="9" class="p-12 text-center">
            <div class="max-w-md mx-auto space-y-3.5">
              <!-- Glowing Icon Badge -->
              <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-linear-to-br from-cyan-500/20 via-sky-500/10 to-teal-500/20 text-cyan-600 dark:text-cyan-400 border border-cyan-500/20 shadow-inner">
                <i
                  class="mdi text-2xl"
                  :class="{
                    'mdi-lock-alert-outline text-rose-500 dark:text-rose-400': gates && !gates.tk_closed,
                    'mdi-filter-off-outline text-amber-500 dark:text-amber-400': gates && gates.tk_closed && hasActiveFilters,
                    'mdi-gift-off-outline text-cyan-600 dark:text-cyan-400': !gates || (gates.tk_closed && !hasActiveFilters)
                  }"
                ></i>
              </div>

              <!-- Contextual Title & Description -->
              <div class="space-y-1.5">
                <h4 class="text-xs font-black uppercase tracking-[0.2em] text-slate-800 dark:text-slate-100 flex items-center justify-center gap-2">
                  <i class="mdi mdi-information-outline text-cyan-500 text-sm"></i>
                  <template v-if="gates && !gates.tk_closed">Timekeeping Period Open</template>
                  <template v-else-if="hasActiveFilters">No Matching Special Entries</template>
                  <template v-else>No Special Pay Entries Found</template>
                </h4>
                <p class="text-xs text-slate-500 dark:text-slate-400 leading-relaxed max-w-sm mx-auto">
                  <template v-if="gates && !gates.tk_closed">
                    Timekeeping for this cutoff period must be locked first before special pay entries can be calculated and processed.
                  </template>
                  <template v-else-if="hasActiveFilters">
                    No employees with special pay entries match your active filter criteria. Try resetting your search filters.
                  </template>
                  <template v-else>
                    No performance bonuses, incentives, or special pay adjustments have been assigned for this cutoff period.
                  </template>
                </p>
              </div>

              <!-- Actionable Hint or Button -->
              <div class="pt-1 flex justify-center">
                <button
                  v-if="hasActiveFilters && gates?.tk_closed"
                  type="button"
                  @click="$emit('resetFilters')"
                  class="px-4 py-1.5 bg-cyan-600 hover:bg-cyan-700 text-white rounded-xl text-xs font-bold transition-all shadow-sm flex items-center gap-1.5 cursor-pointer"
                >
                  <i class="mdi mdi-restore text-sm"></i>
                  <span>Reset Active Filters</span>
                </button>
                <div
                  v-else-if="gates && !gates.tk_closed"
                  class="inline-flex items-center gap-1.5 px-3 py-1 rounded-xl bg-rose-50 dark:bg-rose-950/30 text-rose-700 dark:text-rose-400 border border-rose-200/60 dark:border-rose-800/60 text-[11px] font-bold"
                >
                  <i class="mdi mdi-shield-lock-outline"></i>
                  <span>Lock Timekeeping to Enable</span>
                </div>
                <div
                  v-else
                  class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-cyan-50 dark:bg-cyan-950/30 text-cyan-800 dark:text-cyan-300 border border-cyan-200/60 dark:border-cyan-800/60 text-[11px] font-semibold"
                >
                  <i class="mdi mdi-lightbulb-on-outline text-amber-500 text-base shrink-0"></i>
                  <span>Add bonuses via <i class="mdi mdi-plus-circle-outline text-cyan-600 dark:text-cyan-400"></i> <strong>Payroll ➔ Bonus / Special</strong> or Batch Entries.</span>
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
import type { SpecialPayEmployee, SpecialPayGates } from '../types/types.special_pay';
import { formatCurrency } from '@/src/utils/currency';

const props = defineProps<{
  employees: SpecialPayEmployee[];
  selectedEmpIds: (string | number)[];
  gates?: SpecialPayGates;
  hasActiveFilters?: boolean;
}>();

const emit = defineEmits<{
  (e: 'update:selectedEmpIds', value: (string | number)[]): void;
  (e: 'singleProcess', empid: string): void;
  (e: 'viewBreakdown', employee: SpecialPayEmployee): void;
  (e: 'resetFilters'): void;
}>();

// Grab-to-scroll kinetic scrolling for wide table
const tableContainer = ref<HTMLDivElement | null>(null);
let isDown = false;
let startX = 0;
let scrollLeft = 0;

function handleMouseDown(e: MouseEvent) {
  const target = e.target as HTMLElement;
  if (target.closest('button, input, select, a, label, i')) return;
  const container = tableContainer.value;
  if (!container) return;
  isDown = true;
  container.style.userSelect = 'none';
  startX = e.pageX - container.offsetLeft;
  scrollLeft = container.scrollLeft;
}

function handleMouseLeave() {
  isDown = false;
  if (tableContainer.value) tableContainer.value.style.userSelect = '';
}

function handleMouseUp() {
  isDown = false;
  if (tableContainer.value) tableContainer.value.style.userSelect = '';
}

function handleMouseMove(e: MouseEvent) {
  if (!isDown) return;
  const container = tableContainer.value;
  if (!container) return;
  e.preventDefault();
  const x = e.pageX - container.offsetLeft;
  const walk = (x - startX) * 1.5;
  container.scrollLeft = scrollLeft - walk;
}

const eligibleEmployees = computed(() =>
  props.employees.filter((e) => e.payroll_status === 'Pending')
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

function getSourceBadgeClass(source: string) {
  switch (source) {
    case 'Bonus':
      return 'bg-purple-50 dark:bg-purple-500/10 text-purple-700 dark:text-purple-300';
    case 'Incentive':
      return 'bg-cyan-50 dark:bg-cyan-500/10 text-cyan-700 dark:text-cyan-300';
    case 'Allowance':
      return 'bg-amber-50 dark:bg-amber-500/10 text-amber-700 dark:text-amber-300';
    case 'Correction':
      return 'bg-rose-50 dark:bg-rose-500/10 text-rose-700 dark:text-rose-300';
    default:
      return 'bg-slate-100 dark:bg-slate-700 text-slate-700 dark:text-slate-300';
  }
}

function getSourceIcon(source: string) {
  switch (source) {
    case 'Bonus':
      return 'mdi-gift-outline';
    case 'Incentive':
      return 'mdi-trophy-outline';
    case 'Allowance':
      return 'mdi-wallet-outline';
    case 'Correction':
      return 'mdi-wrench-outline';
    default:
      return 'mdi-note-text-outline';
  }
}
</script>
