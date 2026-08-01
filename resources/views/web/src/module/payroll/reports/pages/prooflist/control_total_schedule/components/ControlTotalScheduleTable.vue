<template>
  <div class="grow flex flex-col relative">
    <!-- Table Container with Mouse Drag-to-Scroll -->
    <div
      ref="tableContainer"
      class="grow overflow-x-auto select-none cursor-grab active:cursor-grabbing max-h-[640px]"
      @mousedown="startDrag"
    >
      <table class="w-full text-left text-xs border-collapse min-w-[1400px]">
        <thead class="bg-slate-50 dark:bg-slate-900/90 text-slate-500 dark:text-slate-400 font-bold uppercase tracking-wider text-[10px] sticky top-0 z-20 border-b border-slate-200 dark:border-slate-700 backdrop-blur-md">
          <tr>
            <th class="py-3 px-4 sticky left-0 z-30 bg-slate-50 dark:bg-slate-900 shadow-xs border-r border-slate-200 dark:border-slate-700/60 min-w-[220px]">
              Department / Unit
            </th>
            <th class="py-3 px-3 text-center min-w-[80px]">Headcount</th>
            <th class="py-3 px-3 text-right min-w-[120px]">Basic Pay</th>
            <th class="py-3 px-3 text-right min-w-[100px]">OT Pay</th>
            <th class="py-3 px-3 text-right min-w-[110px]">Allowances</th>
            <th class="py-3 px-3 text-right min-w-[130px] bg-slate-100/60 dark:bg-slate-800/60">Gross Pay</th>
            <th class="py-3 px-3 text-right min-w-[100px] text-cyan-600 dark:text-cyan-400">SSS (EE/ER)</th>
            <th class="py-3 px-3 text-right min-w-[100px] text-cyan-600 dark:text-cyan-400">PhilHealth (EE/ER)</th>
            <th class="py-3 px-3 text-right min-w-[100px] text-cyan-600 dark:text-cyan-400">Pag-IBIG (EE/ER)</th>
            <th class="py-3 px-3 text-right min-w-[100px]">Withholding Tax</th>
            <th class="py-3 px-3 text-right min-w-[110px]">Other Deduct</th>
            <th class="py-3 px-3 text-right min-w-[130px] bg-rose-50/50 dark:bg-rose-950/20 text-rose-600 dark:text-rose-450">Total Deductions</th>
            <th class="py-3 px-3 text-right min-w-[140px] bg-emerald-50/60 dark:bg-emerald-950/30 text-emerald-600 dark:text-emerald-400">Net Pay</th>
            <th class="py-3 px-3 text-center min-w-[100px]">Status</th>
            <th class="py-3 px-4 text-center min-w-[110px]">Actions</th>
          </tr>
        </thead>

        <tbody class="divide-y divide-slate-200/60 dark:divide-slate-700/60 text-slate-700 dark:text-slate-250 font-sans">
          <!-- Empty State -->
          <tr v-if="items.length === 0">
            <td colspan="15" class="py-12 text-center">
              <EmptyState
                icon="mdi-calculator-off"
                title="No Department Control Totals Found"
                description="Try adjusting your search filter or select another payroll period."
              />
            </td>
          </tr>

          <!-- Department Schedule Rows -->
          <tr
            v-for="item in items"
            :key="item.id"
            class="hover:bg-slate-50/80 dark:hover:bg-slate-700/40 transition-colors group"
          >
            <!-- Department Info (Sticky Left Column) -->
            <td class="py-3 px-4 sticky left-0 z-10 bg-white dark:bg-slate-800 group-hover:bg-slate-50 dark:group-hover:bg-slate-750 border-r border-slate-200 dark:border-slate-700/60">
              <div class="flex items-center gap-3">
                <template v-if="hasCustomProfile(item.department_head.profile_img)">
                  <img
                    :src="getProfileImage(item.department_head.profile_img)"
                    :alt="item.department_head.name"
                    class="w-8 h-8 rounded-lg object-cover border border-slate-200 dark:border-slate-700 shrink-0"
                  />
                </template>
                <template v-else>
                  <div
                    class="w-8 h-8 rounded-lg bg-gradient-to-br from-cyan-600 to-teal-600 text-white font-black text-xs flex items-center justify-center shrink-0 shadow-2xs"
                  >
                    {{ getInitials(item.department_name) }}
                  </div>
                </template>

                <div class="min-w-0">
                  <div class="flex items-center gap-1.5">
                    <span class="font-mono text-[10px] font-black px-1.5 py-0.5 rounded bg-slate-100 dark:bg-slate-700 text-slate-600 dark:text-slate-300">
                      {{ item.department_code }}
                    </span>
                    <p class="font-bold text-slate-900 dark:text-white truncate">
                      {{ item.department_name }}
                    </p>
                  </div>
                  <p class="text-[10px] text-slate-400 truncate mt-0.5">
                    Head: {{ item.department_head.name }}
                  </p>
                </div>
              </div>
            </td>

            <!-- Headcount -->
            <td class="py-3 px-3 text-center font-mono font-bold text-slate-900 dark:text-white">
              <span class="px-2 py-0.5 rounded-full bg-slate-100 dark:bg-slate-700/80 text-xs">
                {{ item.headcount }}
              </span>
            </td>

            <!-- Basic Pay -->
            <td class="py-3 px-3 text-right font-mono font-medium text-slate-700 dark:text-slate-200">
              {{ formatCurrency(item.basic_pay) }}
            </td>

            <!-- OT Pay -->
            <td class="py-3 px-3 text-right font-mono text-cyan-600 dark:text-cyan-400 font-medium">
              {{ formatCurrency(item.ot_pay) }}
            </td>

            <!-- Allowances -->
            <td class="py-3 px-3 text-right font-mono text-slate-600 dark:text-slate-300">
              {{ formatCurrency(item.allowances) }}
            </td>

            <!-- Gross Pay -->
            <td class="py-3 px-3 text-right font-mono font-bold text-slate-900 dark:text-white bg-slate-50/50 dark:bg-slate-900/30">
              {{ formatCurrency(item.gross_pay) }}
            </td>

            <!-- SSS (EE / ER tooltip) -->
            <td class="py-3 px-3 text-right font-mono text-xs">
              <div class="font-semibold text-slate-800 dark:text-slate-200">
                {{ formatCurrency(item.sss_ee) }}
              </div>
              <div class="text-[10px] text-slate-400" title="Employer Share (ER)">
                ER: {{ formatCurrency(item.sss_er) }}
              </div>
            </td>

            <!-- PhilHealth (EE / ER tooltip) -->
            <td class="py-3 px-3 text-right font-mono text-xs">
              <div class="font-semibold text-slate-800 dark:text-slate-200">
                {{ formatCurrency(item.philhealth_ee) }}
              </div>
              <div class="text-[10px] text-slate-400" title="Employer Share (ER)">
                ER: {{ formatCurrency(item.philhealth_er) }}
              </div>
            </td>

            <!-- Pag-IBIG (EE / ER tooltip) -->
            <td class="py-3 px-3 text-right font-mono text-xs">
              <div class="font-semibold text-slate-800 dark:text-slate-200">
                {{ formatCurrency(item.pagibig_ee) }}
              </div>
              <div class="text-[10px] text-slate-400" title="Employer Share (ER)">
                ER: {{ formatCurrency(item.pagibig_er) }}
              </div>
            </td>

            <!-- Tax WH -->
            <td class="py-3 px-3 text-right font-mono text-slate-700 dark:text-slate-200">
              {{ formatCurrency(item.tax_wh) }}
            </td>

            <!-- Other Deductions -->
            <td class="py-3 px-3 text-right font-mono text-slate-600 dark:text-slate-300">
              {{ formatCurrency(item.other_deductions) }}
            </td>

            <!-- Total Deductions -->
            <td class="py-3 px-3 text-right font-mono font-bold text-rose-600 dark:text-rose-450 bg-rose-50/30 dark:bg-rose-950/10">
              -{{ formatCurrency(item.total_deductions) }}
            </td>

            <!-- Net Pay -->
            <td class="py-3 px-3 text-right font-mono font-black text-sm text-emerald-600 dark:text-emerald-400 bg-emerald-50/40 dark:bg-emerald-950/20">
              {{ formatCurrency(item.net_pay) }}
            </td>

            <!-- Status Badge -->
            <td class="py-3 px-3 text-center">
              <StatusBadge
                :status="item.status === 'Finalized' || item.status === 'Audited' ? 'Approved' : 'Pending'"
                :custom-label="item.status"
              />
            </td>

            <!-- Actions -->
            <td class="py-3 px-4 text-center">
              <button
                type="button"
                class="px-2.5 py-1.5 bg-cyan-50 dark:bg-cyan-950/60 hover:bg-cyan-100 dark:hover:bg-cyan-900 border border-cyan-200 dark:border-cyan-800 rounded-lg text-[11px] font-bold text-cyan-600 dark:text-cyan-300 transition-all flex items-center justify-center gap-1 mx-auto cursor-pointer"
                @click="$emit('view-detail', item)"
                title="Inspect department employee schedule"
              >
                <i class="mdi mdi-eye-outline text-xs"></i>
                <span>Breakdown</span>
              </button>
            </td>
          </tr>
        </tbody>

        <!-- Overall Sticky Summary Footer Row -->
        <tfoot v-if="items.length > 0" class="bg-slate-100 dark:bg-slate-900 text-slate-900 dark:text-white font-black text-xs uppercase tracking-wider sticky bottom-0 z-20 border-t-2 border-slate-300 dark:border-slate-600 shadow-md">
          <tr>
            <td class="py-3 px-4 sticky left-0 z-30 bg-slate-100 dark:bg-slate-900 border-r border-slate-300 dark:border-slate-600">
              OVERALL GRAND TOTAL
            </td>
            <td class="py-3 px-3 text-center font-mono font-black text-cyan-600 dark:text-cyan-400">
              {{ summary.total_headcount }}
            </td>
            <td class="py-3 px-3 text-right font-mono">
              {{ formatCurrency(summary.total_basic_pay) }}
            </td>
            <td class="py-3 px-3 text-right font-mono text-cyan-600 dark:text-cyan-400">
              {{ formatCurrency(summary.total_ot_pay) }}
            </td>
            <td class="py-3 px-3 text-right font-mono">
              {{ formatCurrency(summary.total_allowances) }}
            </td>
            <td class="py-3 px-3 text-right font-mono font-black text-slate-900 dark:text-white">
              {{ formatCurrency(summary.total_gross_pay) }}
            </td>
            <td class="py-3 px-3 text-right font-mono text-xs">
              <div>EE: {{ formatCurrency(summary.total_sss_ee) }}</div>
              <div class="text-[10px] text-slate-400">ER: {{ formatCurrency(summary.total_sss_er) }}</div>
            </td>
            <td class="py-3 px-3 text-right font-mono text-xs">
              <div>EE: {{ formatCurrency(summary.total_philhealth_ee) }}</div>
              <div class="text-[10px] text-slate-400">ER: {{ formatCurrency(summary.total_philhealth_er) }}</div>
            </td>
            <td class="py-3 px-3 text-right font-mono text-xs">
              <div>EE: {{ formatCurrency(summary.total_pagibig_ee) }}</div>
              <div class="text-[10px] text-slate-400">ER: {{ formatCurrency(summary.total_pagibig_er) }}</div>
            </td>
            <td class="py-3 px-3 text-right font-mono">
              {{ formatCurrency(summary.total_tax_wh) }}
            </td>
            <td class="py-3 px-3 text-right font-mono">
              {{ formatCurrency(summary.total_other_deductions) }}
            </td>
            <td class="py-3 px-3 text-right font-mono text-rose-600 dark:text-rose-450 font-black">
              -{{ formatCurrency(summary.total_deductions) }}
            </td>
            <td class="py-3 px-3 text-right font-mono text-sm text-emerald-600 dark:text-emerald-400 font-black">
              {{ formatCurrency(summary.total_net_pay) }}
            </td>
            <td colspan="2" class="py-3 px-3 text-center text-[10px] text-slate-400 font-normal">
              Reconciled Prooflist
            </td>
          </tr>
        </tfoot>
      </table>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, onUnmounted } from 'vue';
import { useInitialProfile } from '@/src/composables/useInitialProfile';
import { formatCurrency } from '@/src/utils/currency';
import type {
  ControlTotalScheduleItem,
  ControlTotalSummary,
} from '../types/control_total_schedule.types';

const { getInitials, getProfileImage, hasCustomProfile } = useInitialProfile();

defineProps<{
  items: ControlTotalScheduleItem[];
  summary: ControlTotalSummary;
}>();

defineEmits(['view-detail']);

// Self-contained Mouse Drag-to-Scroll handling
const tableContainer = ref<HTMLElement | null>(null);
let isDragging = false;
let startX = 0;
let scrollLeft = 0;

function startDrag(e: MouseEvent) {
  // Prevent dragging when clicking interactive controls (buttons, inputs)
  if ((e.target as HTMLElement).closest('button, input, select, a')) return;
  if (!tableContainer.value) return;

  isDragging = true;
  startX = e.pageX - tableContainer.value.offsetLeft;
  scrollLeft = tableContainer.value.scrollLeft;

  window.addEventListener('mousemove', onDragging);
  window.addEventListener('mouseup', stopDrag);
}

function onDragging(e: MouseEvent) {
  if (!isDragging || !tableContainer.value) return;
  e.preventDefault();
  const x = e.pageX - tableContainer.value.offsetLeft;
  const walk = (x - startX) * 1.5;
  tableContainer.value.scrollLeft = scrollLeft - walk;
}

function stopDrag() {
  isDragging = false;
  window.removeEventListener('mousemove', onDragging);
  window.removeEventListener('mouseup', stopDrag);
}

onUnmounted(() => {
  stopDrag();
});
</script>
