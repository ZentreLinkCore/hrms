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
          <th class="p-3.5 text-left text-xs font-black uppercase text-slate-500 dark:text-slate-400 tracking-wider bg-slate-100 dark:bg-slate-900 min-w-[220px]">
            Employee
          </th>
          <th class="p-3.5 text-left text-xs font-black uppercase text-slate-500 dark:text-slate-400 tracking-wider bg-slate-100 dark:bg-slate-900 min-w-[145px]">
            TIN
          </th>
          <th class="p-3.5 text-right text-xs font-black uppercase text-slate-500 dark:text-slate-400 tracking-wider bg-slate-100 dark:bg-slate-900 min-w-[140px]">
            Taxable Income
          </th>
          <th class="p-3.5 text-right text-xs font-black uppercase text-slate-500 dark:text-slate-400 tracking-wider bg-slate-100 dark:bg-slate-900 min-w-[130px]">
            Tax Due
          </th>
          <th class="p-3.5 text-right text-xs font-black uppercase text-slate-500 dark:text-slate-400 tracking-wider bg-slate-100 dark:bg-slate-900 min-w-[140px]">
            Refund / Collectible
          </th>
          <th class="p-3.5 text-center text-xs font-black uppercase text-slate-500 dark:text-slate-400 tracking-wider bg-slate-100 dark:bg-slate-900 min-w-[110px]">
            Status
          </th>
          <th class="p-3.5 text-center text-xs font-black uppercase text-slate-500 dark:text-slate-400 tracking-wider bg-slate-100 dark:bg-slate-900 min-w-[100px]">
            Actions
          </th>
        </tr>
      </thead>

      <!-- Table Body -->
      <tbody class="divide-y divide-slate-100 dark:divide-slate-700 bg-white dark:bg-slate-800">
        <template v-for="emp in employees" :key="emp.empid">
          <tr
            class="hover:bg-slate-50/50 dark:hover:bg-slate-700/30 transition-colors"
            :class="{ 'opacity-60': !emp.is_finalized }"
          >
            <!-- Employee Profile -->
            <td class="p-3">
              <div class="flex items-center gap-2.5">
                <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-cyan-500 to-sky-600 dark:from-cyan-600 dark:to-sky-700 flex items-center justify-center text-xs font-black text-white overflow-hidden shadow-sm shrink-0">
                  <span class="tracking-tight select-none">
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
                    <span class="truncate max-w-[120px]">{{ emp.unit }}</span>
                  </div>
                </div>
              </div>
            </td>

            <!-- TIN -->
            <td class="p-3">
              <span class="text-xs font-mono font-bold text-slate-700 dark:text-slate-300">
                {{ emp.tin_no ?? '—' }}
              </span>
            </td>

            <!-- Taxable Income -->
            <td class="p-3 text-right">
              <span class="text-xs font-mono font-bold text-slate-750 dark:text-slate-300">
                {{ formatCurrency(emp.totaltaxcompincome ?? emp.taxbasicsalary) }}
              </span>
            </td>

            <!-- Tax Due -->
            <td class="p-3 text-right">
              <span class="text-xs font-mono font-black text-slate-800 dark:text-slate-200">
                {{ formatCurrency(emp.tax_due) }}
              </span>
            </td>

            <!-- Refund / Collectible / Exempt -->
            <td class="p-3 text-right">
              <div class="flex flex-col items-end gap-0.5">
                <span
                  class="text-xs font-mono font-black"
                  :class="
                    emp.tax_refund > 0
                      ? 'text-emerald-600 dark:text-emerald-400'
                      : emp.tax_payable > 0
                        ? 'text-rose-600 dark:text-rose-400'
                        : 'text-slate-450 dark:text-slate-500'
                  "
                >
                  {{ formatCurrency(emp.tax_refund > 0 ? emp.tax_refund : emp.tax_payable) }}
                </span>
                <span
                  class="text-[9px] font-black uppercase tracking-widest"
                  :class="
                    emp.tax_refund > 0
                      ? 'text-emerald-600 dark:text-emerald-400'
                      : emp.tax_payable > 0
                        ? 'text-rose-600 dark:text-rose-400'
                        : 'text-slate-400 dark:text-slate-500'
                  "
                >
                  {{ resolveAdjustmentType(emp) }}
                </span>
              </div>
            </td>

            <!-- Status: Finalized / Pending -->
            <td class="p-3 text-center">
              <status-badge
                :status="emp.is_finalized ? 'Finalized' : 'Pending'"
                :map="{
                  Finalized: 'success',
                  Pending: 'warning',
                }"
              />
            </td>

            <!-- Actions -->
            <td class="p-3 text-center">
              <button
                type="button"
                :disabled="!emp.is_finalized"
                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-[10px] font-black uppercase tracking-wide transition-all cursor-pointer
                  bg-cyan-500/10 text-cyan-700 dark:text-cyan-300 hover:bg-cyan-500/20
                  disabled:opacity-40 disabled:cursor-not-allowed"
                title="View Certificate"
                @click="$emit('viewCertificate', emp)"
              >
                <i class="mdi mdi-file-certificate-outline text-sm"></i>
                View
              </button>
            </td>
          </tr>
        </template>
      </tbody>
    </table>
  </div>
</template>

<script setup lang="ts">
import { ref } from 'vue';
import type { Bir2316Employee } from '../types/types.bir_form_2316';
import { resolveAdjustmentType } from '../types/types.bir_form_2316';
import { formatCurrency } from '@/src/utils/currency';

defineProps<{
  employees: Bir2316Employee[];
}>();

defineEmits<{
  (e: 'viewCertificate', emp: Bir2316Employee): void;
}>();

// Grab-to-scroll for wide table (same pattern as YearEndRosterTable)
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
  const container = tableContainer.value;
  if (container) container.style.userSelect = '';
}

function handleMouseUp() {
  isDown = false;
  const container = tableContainer.value;
  if (container) container.style.userSelect = '';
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
