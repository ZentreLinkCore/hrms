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
            class="p-3.5 text-right text-xs font-black uppercase text-slate-500 dark:text-slate-400 tracking-wider bg-slate-100 dark:bg-slate-900 min-w-[130px]">
            <div class="flex items-center justify-end gap-1.5">
              <i class="mdi mdi-cash-multiple text-slate-400 text-sm"></i>
              <span>YTD Taxable</span>
            </div>
          </th>
          <th
            class="p-3.5 text-right text-xs font-black uppercase text-slate-500 dark:text-slate-400 tracking-wider bg-slate-100 dark:bg-slate-900 min-w-[130px]">
            <div class="flex items-center justify-end gap-1.5">
              <i class="mdi mdi-cash-minus text-slate-400 text-sm"></i>
              <span>YTD Tax Withheld</span>
            </div>
          </th>
          <th
            class="p-3.5 text-right text-xs font-black uppercase text-slate-500 dark:text-slate-400 tracking-wider bg-slate-100 dark:bg-slate-900 min-w-[130px]">
            <div class="flex items-center justify-end gap-1.5">
              <i class="mdi mdi-calculator text-slate-400 text-sm"></i>
              <span>Annual Tax Due</span>
            </div>
          </th>
          <th
            class="p-3.5 text-right text-xs font-black uppercase text-slate-500 dark:text-slate-400 tracking-wider bg-slate-100 dark:bg-slate-900 min-w-[130px]">
            <div class="flex items-center justify-end gap-1.5">
              <i class="mdi mdi-swap-horizontal text-slate-400 text-sm"></i>
              <span>Adjustment</span>
            </div>
          </th>
          <th
            class="p-3.5 text-right text-xs font-black uppercase text-slate-500 dark:text-slate-400 tracking-wider bg-slate-100 dark:bg-slate-900 min-w-[130px]">
            <div class="flex items-center justify-end gap-1.5">
              <i class="mdi mdi-wallet-outline text-slate-400 text-sm"></i>
              <span>Resulting Net</span>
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
            class="p-3.5 text-center text-xs font-black uppercase text-slate-500 dark:text-slate-400 tracking-wider bg-slate-100 dark:bg-slate-900 min-w-[110px]">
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
          <tr class="hover:bg-slate-50/50 dark:hover:bg-slate-700/30 transition-colors"
            :class="{ 'opacity-60 bg-slate-50/30 dark:bg-slate-900/10': emp.payroll_status === 'Closed' }">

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

            <!-- YTD Taxable -->
            <td class="p-3 text-right">
              <span class="text-xs font-mono font-bold text-slate-750 dark:text-slate-300">{{
                formatCurrency(emp.ytd_taxable) }}</span>
            </td>

            <!-- YTD Tax Withheld -->
            <td class="p-3 text-right">
              <span class="text-xs font-mono font-bold text-slate-750 dark:text-slate-300">{{
                formatCurrency(emp.ytd_tax_withheld) }}</span>
            </td>

            <!-- Annual Tax Due -->
            <td class="p-3 text-right">
              <span class="text-xs font-mono font-black text-slate-800 dark:text-slate-200">{{
                formatCurrency(emp.annual_tax_due) }}</span>
            </td>

            <!-- Adjustment (Refund green / Collectible red) -->
            <td class="p-3 text-right">
              <div class="flex flex-col items-end gap-0.5">
                <span class="text-xs font-mono font-black"
                  :class="emp.adjustment < 0 ? 'text-emerald-600 dark:text-emerald-400' : emp.adjustment > 0 ? 'text-rose-600 dark:text-rose-400' : 'text-slate-450 dark:text-slate-500'">
                  {{ formatCurrency(Math.abs(emp.adjustment)) }}
                </span>
                <span class="text-[9px] font-black uppercase tracking-widest"
                  :class="emp.adjustment < 0 ? 'text-emerald-600 dark:text-emerald-400' : emp.adjustment > 0 ? 'text-rose-600 dark:text-rose-400' : 'text-slate-400 dark:text-slate-550'">
                  {{ emp.adjustment < 0 ? 'Refund' : emp.adjustment > 0 ? 'Collectible' : 'Exempt' }}
                </span>
              </div>
            </td>

            <!-- Resulting Net -->
            <td class="p-3 text-right">
              <span class="text-xs font-mono font-black"
                :class="emp.resulting_net > 0 ? 'text-emerald-650 dark:text-emerald-400' : emp.resulting_net < 0 ? 'text-rose-650 dark:text-rose-400' : 'text-slate-450 dark:text-slate-500'">
                {{ emp.resulting_net > 0 ? '+' : emp.resulting_net < 0 ? '-' : '' }}{{
                  formatCurrency(Math.abs(emp.resulting_net)) }} </span>
            </td>

            <!-- Status -->
            <td class="p-3 text-center">
              <status-badge :status="emp.payroll_status" :map="{
                'Pending': 'warning',
                'Processed': 'success',
                'Closed': 'inactive',
              }" />
            </td>

            <!-- Actions -->
            <td class="p-3 text-center">
              <div class="flex items-center justify-center gap-1.5">
                <!-- Process / Reprocess (single) -->
                <button v-if="emp.payroll_status === 'Pending' || emp.payroll_status === 'Processed'" type="button"
                  @click="$emit('singleProcess', emp.empid)"
                  :title="emp.payroll_status === 'Processed' ? 'Reprocess Year End Annualization' : 'Compute Year End Annualization'"
                  class="w-7 h-7 flex items-center justify-center rounded-lg bg-cyan-500/10 text-cyan-600 dark:text-cyan-400 hover:bg-cyan-500/20 transition-colors cursor-pointer">
                  <i class="mdi text-base"
                    :class="emp.payroll_status === 'Processed' ? 'mdi-refresh' : 'mdi-calculator-variant-outline'"></i>
                </button>

                <!-- View Breakdown -->
                <button type="button" @click="$emit('viewBreakdown', emp)" title="View Tax Annualization Breakdown"
                  class="w-7 h-7 flex items-center justify-center rounded-lg bg-slate-500/10 text-slate-600 dark:text-slate-400 hover:bg-slate-500/20 transition-colors cursor-pointer">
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
                  'mdi-calculator-off text-cyan-600 dark:text-cyan-400': !gates || (gates.tk_closed && !hasActiveFilters)
                }"></i>
              </div>

              <div class="space-y-1.5">
                <h4
                  class="text-xs font-black uppercase tracking-[0.2em] text-slate-800 dark:text-slate-100 flex items-center justify-center gap-2">
                  <i class="mdi mdi-information-outline text-cyan-500 text-sm"></i>
                  <template v-if="gates && !gates.tk_closed">Timekeeping Period Open</template>
                  <template v-else-if="hasActiveFilters">No Matching Year-End Tax Items</template>
                  <template v-else>No Year-End Tax Adjustments Found</template>
                </h4>
                <p class="text-xs text-slate-500 dark:text-slate-400 leading-relaxed max-w-sm mx-auto">
                  <template v-if="gates && !gates.tk_closed">
                    Timekeeping for this year cutoff must be closed before year-end annualized tax calculations can be
                    performed.
                  </template>
                  <template v-else-if="hasActiveFilters">
                    No employee tax refund or tax due records match your active search filters. Try resetting your
                    search filters.
                  </template>
                  <template v-else>
                    No annualized tax adjustments or tax refund/payable records found for the selected processing year.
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
import type { YearEndEmployee, YearEndGates } from '../types/types.year_end';
import { formatCurrency } from '@/src/utils/currency';
import { useInitialProfile } from '@/src/composables/useInitialProfile';

const { getInitials, getProfileImage, hasCustomProfile } = useInitialProfile();

const props = defineProps<{
  employees: YearEndEmployee[];
  selectedEmpIds: (string | number)[];
  gates?: YearEndGates;
  hasActiveFilters?: boolean;
}>();

const emit = defineEmits<{
  (e: 'update:selectedEmpIds', value: (string | number)[]): void;
  (e: 'singleProcess', empid: string): void;
  (e: 'viewBreakdown', employee: YearEndEmployee): void;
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
