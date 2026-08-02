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
              :disabled="eligibleEmployees.length === 0" title="Select All Cleared Pending Employees" />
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
              <i class="mdi mdi-calendar-remove text-slate-400 text-sm"></i>
              <span>Last Day</span>
            </div>
          </th>
          <th
            class="p-3.5 text-left text-xs font-black uppercase text-slate-500 dark:text-slate-400 tracking-wider bg-slate-100 dark:bg-slate-900 min-w-[120px]">
            <div class="flex items-center gap-1.5">
              <i class="mdi mdi-text-box-outline text-slate-400 text-sm"></i>
              <span>Reason</span>
            </div>
          </th>
          <th
            class="p-3.5 text-center text-xs font-black uppercase text-slate-500 dark:text-slate-400 tracking-wider bg-slate-100 dark:bg-slate-900 min-w-[130px]">
            <div class="flex items-center justify-center gap-1.5">
              <i class="mdi mdi-clipboard-check-outline text-slate-400 text-sm"></i>
              <span>Clearance</span>
            </div>
          </th>
          <th
            class="p-3.5 text-right text-xs font-black uppercase text-slate-500 dark:text-slate-400 tracking-wider bg-slate-100 dark:bg-slate-900 min-w-[120px]">
            <div class="flex items-center justify-end gap-1.5">
              <i class="mdi mdi-cash-plus text-slate-400 text-sm"></i>
              <span>Final Earnings</span>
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
            class="p-3.5 text-right text-xs font-black uppercase text-slate-500 dark:text-slate-400 tracking-wider bg-slate-100 dark:bg-slate-900 min-w-[120px]">
            <div class="flex items-center justify-end gap-1.5">
              <i class="mdi mdi-wallet-outline text-slate-400 text-sm"></i>
              <span>Final Net</span>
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
            'bg-amber-500/5 dark:bg-amber-950/10': emp.clearance_status === 'With Accountability' && emp.payroll_status !== 'Processed' && emp.payroll_status !== 'Closed',
          }">

            <!-- Checkbox -->
            <td class="p-3 text-center">
              <input type="checkbox" :value="emp.empid" v-model="localSelectedEmpIds"
                class="rounded border-slate-300 dark:border-slate-750 text-cyan-600 focus:ring-cyan-500/20 w-4 h-4 cursor-pointer"
                :disabled="emp.payroll_status !== 'Pending' || emp.clearance_status !== 'Cleared'" />
            </td>

            <!-- Employee Profile -->
            <td class="p-3">
              <div class="flex items-center gap-2.5">
                <div
                  class="w-9 h-9 rounded-xl bg-linear-to-br from-cyan-500 to-teal-600 dark:from-cyan-600 dark:to-teal-700 flex items-center justify-center text-xs font-black text-white overflow-hidden shadow-sm shrink-0">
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
                  <div v-if="emp.daily_rate" class="text-[10px] font-bold text-slate-500 dark:text-slate-400 mt-0.5">
                    {{ formatCurrency(emp.daily_rate) }}/day
                  </div>
                </div>
              </div>
            </td>

            <!-- Last Day -->
            <td class="p-3">
              <span class="text-xs font-bold text-slate-700 dark:text-slate-300">{{ emp.last_day || '—' }}</span>
            </td>

            <!-- Separation Reason -->
            <td class="p-3">
              <span
                class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-[10px] font-black uppercase tracking-wide"
                :class="{
                  'bg-amber-500/10 text-amber-700 dark:text-amber-400': emp.separation_reason === 'Resigned',
                  'bg-rose-500/10 text-rose-700 dark:text-rose-400': emp.separation_reason === 'Terminated',
                  'bg-blue-500/10 text-blue-700 dark:text-blue-400': emp.separation_reason === 'End of Contract',
                  'bg-slate-500/10 text-slate-700 dark:text-slate-400': !['Resigned', 'Terminated', 'End of Contract'].includes(emp.separation_reason),
                }">
                {{ emp.separation_reason || '—' }}
              </span>
            </td>

            <!-- Clearance Status -->
            <td class="p-3 text-center">
              <span
                class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-black uppercase tracking-wide"
                :class="{
                  'bg-emerald-500/10 text-emerald-700 dark:text-emerald-400': emp.clearance_status === 'Cleared',
                  'bg-rose-500/10 text-rose-700 dark:text-rose-400': emp.clearance_status === 'With Accountability',
                  'bg-amber-500/10 text-amber-700 dark:text-amber-400': emp.clearance_status === 'Pending',
                }">
                <i class="mdi text-sm" :class="{
                  'mdi-check-circle': emp.clearance_status === 'Cleared',
                  'mdi-alert': emp.clearance_status === 'With Accountability',
                  'mdi-clock-outline': emp.clearance_status === 'Pending',
                }"></i>
                {{ emp.clearance_status }}
              </span>
            </td>

            <!-- Final Earnings (Gross) -->
            <td class="p-3 text-right">
              <span v-if="emp.gross_pay !== null"
                class="text-xs font-mono font-black text-emerald-700 dark:text-emerald-400">
                {{ formatCurrency(emp.gross_pay) }}
              </span>
              <span v-else class="text-[10px] text-slate-350 dark:text-slate-600 font-semibold">—</span>
            </td>

            <!-- Deductions -->
            <td class="p-3 text-right">
              <span v-if="emp.total_deductions !== null"
                class="text-xs font-mono font-bold text-rose-600 dark:text-rose-450">
                {{ formatCurrency(emp.total_deductions) }}
              </span>
              <span v-else class="text-[10px] text-slate-350 dark:text-slate-600 font-semibold">—</span>
            </td>

            <!-- Final Net -->
            <td class="p-3 text-right">
              <span v-if="emp.net_pay !== null" class="text-xs font-mono font-black"
                :class="emp.net_pay < 0 ? 'text-rose-600 dark:text-rose-400' : 'text-cyan-700 dark:text-cyan-300'">
                {{ formatCurrency(emp.net_pay) }}
                <i v-if="emp.net_pay < 0" class="mdi mdi-alert text-sm ml-0.5 text-rose-500"
                  title="Negative net — HR review required"></i>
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
                'No Clearance': 'error',
              }" />
            </td>

            <!-- Actions -->
            <td class="p-3 text-center">
              <div class="flex items-center justify-center gap-1.5">
                <!-- Process (single) -->
                <button v-if="emp.payroll_status === 'Pending' && emp.clearance_status === 'Cleared'" type="button"
                  @click="$emit('singleProcess', emp.empid)" title="Compute Final Pay"
                  class="w-7 h-7 flex items-center justify-center rounded-lg bg-cyan-500/10 text-cyan-600 dark:text-cyan-400 hover:bg-cyan-500/20 transition-colors cursor-pointer">
                  <i class="mdi mdi-calculator text-base"></i>
                </button>

                <!-- Clearance warning (not cleared) -->
                <span v-else-if="emp.clearance_status !== 'Cleared' && emp.payroll_status === 'Pending'"
                  class="text-[10px] text-amber-600 dark:text-amber-400 font-bold flex items-center gap-1"
                  title="Clearance must be completed before processing">
                  <i class="mdi mdi-lock text-sm"></i>
                  Clearance
                </span>

                <!-- View Breakdown -->
                <button v-if="emp.payroll_status === 'Processed' || emp.payroll_status === 'Closed'" type="button"
                  @click="$emit('viewBreakdown', emp)" title="View Final Pay Breakdown"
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
                  'mdi-account-remove-outline text-cyan-600 dark:text-cyan-400': !gates || (gates.tk_closed && !hasActiveFilters)
                }"></i>
              </div>

              <div class="space-y-1.5">
                <h4
                  class="text-xs font-black uppercase tracking-[0.2em] text-slate-800 dark:text-slate-100 flex items-center justify-center gap-2">
                  <i class="mdi mdi-information-outline text-cyan-500 text-sm"></i>
                  <template v-if="gates && !gates.tk_closed">Timekeeping Period Open</template>
                  <template v-else-if="hasActiveFilters">No Matching Final Pay Records</template>
                  <template v-else>No Separated Employees Found</template>
                </h4>
                <p class="text-xs text-slate-500 dark:text-slate-400 leading-relaxed max-w-sm mx-auto">
                  <template v-if="gates && !gates.tk_closed">
                    Timekeeping for this period must be locked first before final pay computations can be performed.
                  </template>
                  <template v-else-if="hasActiveFilters">
                    No separated employee records match your active search filters. Try resetting your search filters.
                  </template>
                  <template v-else>
                    No resigned or separated employees require final pay settlement for the selected pay period.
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
import type { FinalPayItem, FinalPayGates } from '../types/types.final_pay';
import StatusBadge from '@/src/components/StatusBadge.vue';
import { formatCurrency } from '@/src/utils/currency';
import { useInitialProfile } from '@/src/composables/useInitialProfile';

const { getInitials, getProfileImage, hasCustomProfile } = useInitialProfile();

const props = defineProps<{
  employees: FinalPayItem[];
  selectedEmpIds: (string | number)[];
  gates?: FinalPayGates;
  hasActiveFilters?: boolean;
}>();

const emit = defineEmits<{
  (e: 'update:selectedEmpIds', value: (string | number)[]): void;
  (e: 'singleProcess', empid: string): void;
  (e: 'viewBreakdown', employee: FinalPayItem): void;
  (e: 'resetFilters'): void;
}>();

const eligibleEmployees = computed(() =>
  props.employees.filter((e) => e.payroll_status === 'Pending' && e.clearance_status === 'Cleared')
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

// Grab-to-scroll kinetic scrolling for wide table
const tableContainer = ref<HTMLDivElement | null>(null);
let isDown = false;
let startX = 0;
let scrollLeft = 0;

function handleMouseDown(e: MouseEvent) {
  const target = e.target as HTMLElement;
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
  const walk = (x - startX) * 1.5;
  container.scrollLeft = scrollLeft - walk;
}
</script>
