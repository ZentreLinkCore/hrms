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
            <input type="checkbox" v-model="isAllSelected"
              class="rounded border-slate-300 dark:border-slate-750 text-cyan-600 focus:ring-cyan-500/20 w-4 h-4 cursor-pointer"
              :disabled="eligibleEmployees.length === 0"
              title="Select All Pending Employees" />
          </th>
          <th class="p-3.5 text-left text-xs font-black uppercase text-slate-500 dark:text-slate-400 tracking-wider bg-slate-100 dark:bg-slate-900 min-w-[200px]">
            Employee
          </th>
          <th class="p-3.5 text-left text-xs font-black uppercase text-slate-500 dark:text-slate-400 tracking-wider bg-slate-100 dark:bg-slate-900 min-w-[140px]">
            Adjustment Type
          </th>
          <th class="p-3.5 text-center text-xs font-black uppercase text-slate-500 dark:text-slate-400 tracking-wider bg-slate-100 dark:bg-slate-900 min-w-[120px]">
            Effective Date
          </th>
          <th class="p-3.5 text-right text-xs font-black uppercase text-slate-500 dark:text-slate-400 tracking-wider bg-slate-100 dark:bg-slate-900 min-w-[120px]">
            Old Rate
          </th>
          <th class="p-3.5 text-right text-xs font-black uppercase text-slate-500 dark:text-slate-400 tracking-wider bg-slate-100 dark:bg-slate-900 min-w-[120px]">
            New Rate
          </th>
          <th class="p-3.5 text-center text-xs font-black uppercase text-slate-500 dark:text-slate-400 tracking-wider bg-slate-100 dark:bg-slate-900 min-w-[120px]">
            Periods Owed
          </th>
          <th class="p-3.5 text-right text-xs font-black uppercase text-slate-500 dark:text-slate-400 tracking-wider bg-slate-100 dark:bg-slate-900 min-w-[120px]">
            Retro Amount
          </th>
          <th class="p-3.5 text-right text-xs font-black uppercase text-slate-500 dark:text-slate-400 tracking-wider bg-slate-100 dark:bg-slate-900 min-w-[110px]">
            Tax (10%)
          </th>
          <th class="p-3.5 text-right text-xs font-black uppercase text-slate-500 dark:text-slate-400 tracking-wider bg-slate-100 dark:bg-slate-900 min-w-[120px]">
            Net Retro
          </th>
          <th class="p-3.5 text-center text-xs font-black uppercase text-slate-500 dark:text-slate-400 tracking-wider bg-slate-100 dark:bg-slate-900 min-w-[110px]">
            Status
          </th>
          <th class="p-3.5 text-center text-xs font-black uppercase text-slate-500 dark:text-slate-400 tracking-wider bg-slate-100 dark:bg-slate-900 min-w-[110px]">
            Actions
          </th>
        </tr>
      </thead>

      <!-- Table Body -->
      <tbody class="divide-y divide-slate-100 dark:divide-slate-700 bg-white dark:bg-slate-800">
        <tr v-for="emp in employees" :key="emp.empid"
          class="hover:bg-slate-50/50 dark:hover:bg-slate-700/30 transition-colors"
          :class="{ 'opacity-60 bg-slate-50/30 dark:bg-slate-900/10': emp.payroll_status === 'Closed' }"
        >
          <!-- Checkbox -->
          <td class="p-3 text-center">
            <input type="checkbox" :value="emp.empid" v-model="localSelectedEmpIds"
              class="rounded border-slate-300 dark:border-slate-700 text-cyan-600 focus:ring-cyan-500/20 w-4 h-4 cursor-pointer"
              :disabled="emp.payroll_status !== 'Pending'" />
          </td>

          <!-- Employee Profile -->
          <td class="p-3">
            <div class="flex items-center gap-2.5">
              <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-cyan-500 to-teal-600 dark:from-cyan-600 dark:to-teal-700 flex items-center justify-center text-xs font-black text-white overflow-hidden shadow-sm shrink-0">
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

          <!-- Adjustment Type -->
          <td class="p-3 text-left">
            <span class="text-xs font-bold text-slate-700 dark:text-slate-300">{{ emp.adjustment_type }}</span>
          </td>

          <!-- Effective Date -->
          <td class="p-3 text-center">
            <span class="text-xs font-semibold text-slate-600 dark:text-slate-400">{{ emp.effective_date }}</span>
          </td>

          <!-- Old Rate -->
          <td class="p-3 text-right">
            <span class="text-xs font-mono font-bold text-slate-500 dark:text-slate-400">{{ formatCurrency(emp.old_rate) }}</span>
          </td>

          <!-- New Rate -->
          <td class="p-3 text-right">
            <span class="text-xs font-mono font-bold text-slate-900 dark:text-slate-200">{{ formatCurrency(emp.new_rate) }}</span>
          </td>

          <!-- Periods Owed -->
          <td class="p-3 text-center">
            <span class="inline-flex items-center justify-center px-2 py-0.5 rounded-full text-[10px] font-black font-mono"
              :class="emp.affected_periods_count > 0 ? 'bg-cyan-50 dark:bg-cyan-500/10 text-cyan-700 dark:text-cyan-400' : 'bg-slate-100 dark:bg-slate-700 text-slate-500 dark:text-slate-400'">
              {{ emp.affected_periods_count }} period{{ emp.affected_periods_count !== 1 ? 's' : '' }}
            </span>
          </td>

          <!-- Retro Amount (Gross) -->
          <td class="p-3 text-right">
            <span class="text-xs font-mono font-black"
              :class="emp.retro_amount !== null ? 'text-slate-900 dark:text-white' : 'text-slate-400 dark:text-slate-600'">
              {{ emp.retro_amount !== null ? formatCurrency(emp.retro_amount) : '—' }}
            </span>
          </td>

          <!-- Withholding Tax -->
          <td class="p-3 text-right">
            <span class="text-xs font-mono font-semibold text-rose-600 dark:text-rose-450">
              {{ emp.withholding_tax !== null ? `-${formatCurrency(Math.abs(emp.withholding_tax))}` : '—' }}
            </span>
          </td>

          <!-- Net Retro -->
          <td class="p-3 text-right">
            <span class="text-xs font-mono font-black text-emerald-650 dark:text-emerald-400">
              {{ emp.net_pay !== null ? formatCurrency(emp.net_pay) : '—' }}
            </span>
          </td>

          <!-- Status -->
          <td class="p-3 text-center">
            <status-badge :status="emp.payroll_status"
              :map="{
                'Pending': 'warning',
                'Processed': 'success',
                'Closed': 'inactive',
                'No Rate': 'danger',
              }" />
          </td>

          <!-- Actions -->
          <td class="p-3 text-center">
            <div class="flex items-center justify-center gap-1.5">
              <!-- Process / Reprocess (single) -->
              <button v-if="emp.payroll_status === 'Pending' || emp.payroll_status === 'Processed'"
                type="button"
                @click="$emit('singleProcess', emp.empid)"
                :title="emp.payroll_status === 'Processed' ? 'Reprocess Retro Pay' : 'Compute Retro Pay'"
                class="w-7 h-7 flex items-center justify-center rounded-lg bg-cyan-500/10 text-cyan-600 dark:text-cyan-400 hover:bg-cyan-500/20 transition-colors cursor-pointer"
                :disabled="emp.affected_periods_count === 0"
                :class="{ 'opacity-40 cursor-not-allowed': emp.affected_periods_count === 0 }"
              >
                <i class="mdi text-base" :class="emp.payroll_status === 'Processed' ? 'mdi-refresh' : 'mdi-calculator-variant-outline'"></i>
              </button>

              <!-- View Breakdown (disabled until retro pay is processed) -->
              <button
                type="button"
                @click="$emit('viewBreakdown', emp)"
                :title="emp.payroll_status === 'Processed' ? 'View Retro Calculation Breakdown' : 'Process retro pay first to view breakdown'"
                class="w-7 h-7 flex items-center justify-center rounded-lg bg-slate-500/10 text-slate-600 dark:text-slate-400 hover:bg-slate-500/20 transition-colors cursor-pointer"
                :disabled="emp.payroll_status !== 'Processed' || emp.affected_periods_count === 0"
                :class="{ 'opacity-40 cursor-not-allowed': emp.payroll_status !== 'Processed' || emp.affected_periods_count === 0 }"
              >
                <i class="mdi mdi-receipt-text-outline text-base"></i>
              </button>
            </div>
          </td>
        </tr>
      </tbody>
    </table>
  </div>
</template>

<script setup lang="ts">
import { ref, computed } from 'vue';
import type { RetroActiveEmployee } from '../types/types.retro_active';
import { formatCurrency } from '@/src/utils/currency';

const props = defineProps<{
  employees: RetroActiveEmployee[];
  selectedEmpIds: (string | number)[];
}>();

const emit = defineEmits<{
  (e: 'update:selectedEmpIds', value: (string | number)[]): void;
  (e: 'singleProcess', empid: string): void;
  (e: 'viewBreakdown', employee: RetroActiveEmployee): void;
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
</script>
