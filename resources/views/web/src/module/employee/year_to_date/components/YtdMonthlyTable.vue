<template>
  <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/80 dark:border-slate-700/80 shadow-xs overflow-hidden flex flex-col">

    <!-- Table Header Toolbar -->
    <div class="px-5 py-4 border-b border-slate-100 dark:border-slate-700/60 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
      <div class="flex items-center gap-2">
        <div class="w-8 h-8 rounded-lg bg-[#CB793A]/10 text-[#9C5A22] dark:text-[#E2A35A] flex items-center justify-center shrink-0">
          <i class="mdi mdi-calendar-text-outline text-lg"></i>
        </div>
        <div>
          <h3 class="text-sm font-extrabold text-slate-800 dark:text-white">Pay Period Breakdown</h3>
          <p class="text-[11px] text-slate-400 dark:text-slate-500">Monthly compensation, statutory deductions, and tax statement</p>
        </div>
        <span class="ml-2 text-[10px] font-black uppercase bg-slate-100 dark:bg-slate-700/60 px-2 py-0.5 rounded-full text-slate-600 dark:text-slate-300">
          {{ records.length }} {{ records.length === 1 ? 'record' : 'records' }}
        </span>
      </div>

      <!-- Search filter -->
      <div class="relative w-full sm:max-w-xs">
        <i class="mdi mdi-magnify absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-base pointer-events-none"></i>
        <input 
          type="text" 
          :value="searchQuery" 
          @input="$emit('update:searchQuery', ($event.target as HTMLInputElement).value)"
          placeholder="Search by month, amount, tax..."
          class="w-full pl-9 pr-8 py-2 text-xs font-semibold bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl outline-none focus:ring-2 focus:ring-[#CB793A]/20 focus:border-[#CB793A] transition-all text-slate-800 dark:text-slate-100 placeholder:text-slate-400" 
        />
        <button 
          v-if="searchQuery" 
          @click="$emit('update:searchQuery', '')"
          class="absolute right-2.5 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 text-xs"
        >
          <i class="mdi mdi-close-circle text-sm"></i>
        </button>
      </div>
    </div>

    <!-- Drag-to-Scroll Table Container -->
    <div 
      ref="tableContainer" 
      @mousedown="startDrag"
      class="overflow-x-auto cursor-grab active:cursor-grabbing select-none"
    >
      <table id="ytdMonthlyTable" class="w-full border-collapse text-left min-w-[900px]">
        <thead>
          <tr class="border-b border-slate-200 dark:border-slate-700 bg-slate-50/70 dark:bg-slate-900/40 text-[10px] uppercase font-bold text-slate-500 dark:text-slate-400 tracking-wider">

            <!-- Month Column -->
            <th @click="$emit('toggle-sort', 'monthIndex')"
              class="px-5 py-3.5 cursor-pointer hover:text-slate-800 dark:hover:text-slate-200 transition-colors">
              <div class="flex items-center gap-1">
                <span>Month / Period</span>
                <i class="mdi text-xs" :class="getSortIcon('monthIndex')"></i>
              </div>
            </th>

            <!-- Gross Pay -->
            <th @click="$emit('toggle-sort', 'gross')"
              class="px-5 py-3.5 cursor-pointer hover:text-slate-800 dark:hover:text-slate-200 transition-colors text-right">
              <div class="flex items-center justify-end gap-1">
                <span>Gross Pay</span>
                <i class="mdi text-xs" :class="getSortIcon('gross')"></i>
              </div>
            </th>

            <th class="px-5 py-3.5 text-right">Basic</th>
            <th class="px-5 py-3.5 text-right">Allowances</th>
            <th class="px-5 py-3.5 text-right">Bonus / OT</th>

            <!-- Tax Withheld -->
            <th @click="$emit('toggle-sort', 'tax')"
              class="px-5 py-3.5 cursor-pointer hover:text-slate-800 dark:hover:text-slate-200 transition-colors text-right">
              <div class="flex items-center justify-end gap-1">
                <span>Tax (BIR)</span>
                <i class="mdi text-xs" :class="getSortIcon('tax')"></i>
              </div>
            </th>

            <th class="px-5 py-3.5 text-right">SSS / PHIC / HDMF</th>
            <th class="px-5 py-3.5 text-right">Loans</th>

            <!-- Net Pay -->
            <th @click="$emit('toggle-sort', 'net')"
              class="px-5 py-3.5 cursor-pointer hover:text-slate-800 dark:hover:text-slate-200 transition-colors text-right">
              <div class="flex items-center justify-end gap-1">
                <span>Net Released</span>
                <i class="mdi text-xs" :class="getSortIcon('net')"></i>
              </div>
            </th>

            <th class="px-5 py-3.5 text-center">Status</th>
            <th class="px-4 py-3.5 text-center w-12">Details</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100 dark:divide-slate-700/60 text-xs font-semibold text-slate-700 dark:text-slate-300">
          <template v-for="row in records" :key="row.month">
            <tr class="hover:bg-slate-50/60 dark:hover:bg-slate-800/40 transition-colors">

              <!-- Month -->
              <td class="px-5 py-4 whitespace-nowrap">
                <div class="flex items-center gap-2">
                  <div class="w-2 h-2 rounded-full bg-[#CB793A]"></div>
                  <div>
                    <span class="font-extrabold text-slate-800 dark:text-slate-100 block">{{ row.month }}</span>
                    <span class="text-[10px] text-slate-400 dark:text-slate-500 font-medium block">
                      {{ row.periodLabel || row.dateRange || 'Full Period' }}
                    </span>
                  </div>
                </div>
              </td>

              <!-- Gross Pay -->
              <td class="px-5 py-4 text-right font-bold text-slate-900 dark:text-white whitespace-nowrap tabular-nums">
                ₱{{ fmt(row.gross) }}
              </td>

              <!-- Basic Pay -->
              <td class="px-5 py-4 text-right text-slate-600 dark:text-slate-300 whitespace-nowrap tabular-nums">
                ₱{{ fmt(row.basic) }}
              </td>

              <!-- Allowances -->
              <td class="px-5 py-4 text-right text-slate-500 dark:text-slate-400 whitespace-nowrap tabular-nums">
                ₱{{ fmt(row.allowances) }}
              </td>

              <!-- Bonuses & OT -->
              <td class="px-5 py-4 text-right text-emerald-600 dark:text-emerald-400 whitespace-nowrap tabular-nums">
                ₱{{ fmt(row.bonuses + (row.otPay || 0)) }}
              </td>

              <!-- Taxes -->
              <td class="px-5 py-4 text-right text-rose-600 dark:text-rose-400 whitespace-nowrap tabular-nums">
                ₱{{ fmt(row.tax) }}
              </td>

              <!-- Gov contributions (SSS + PhilHealth + Pag-IBIG) -->
              <td class="px-5 py-4 text-right text-slate-600 dark:text-slate-300 whitespace-nowrap tabular-nums">
                ₱{{ fmt(row.sss + row.philhealth + row.pagibig) }}
              </td>

              <!-- Loans -->
              <td class="px-5 py-4 text-right text-slate-500 dark:text-slate-400 whitespace-nowrap tabular-nums">
                ₱{{ fmt(row.loans) }}
              </td>

              <!-- Net Pay (highlighted) -->
              <td class="px-5 py-4 text-right font-black text-emerald-600 dark:text-emerald-400 whitespace-nowrap tabular-nums">
                ₱{{ fmt(row.net) }}
              </td>

              <!-- Status -->
              <td class="px-5 py-4 text-center whitespace-nowrap">
                <span class="inline-flex px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider bg-emerald-50 dark:bg-emerald-950/30 text-emerald-600 dark:text-emerald-400 border border-emerald-500/20">
                  {{ row.status }}
                </span>
              </td>

              <!-- Expansion trigger button -->
              <td class="px-4 py-4 text-center whitespace-nowrap">
                <button 
                  @click="toggleRow(row.month)"
                  type="button"
                  class="p-1.5 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-700 text-slate-400 hover:text-[#CB793A] dark:hover:text-[#E2A35A] transition-colors cursor-pointer border-none bg-transparent"
                  :title="expandedMonth === row.month ? 'Hide Breakdown' : 'View Breakdown'"
                >
                  <i class="mdi text-base" :class="expandedMonth === row.month ? 'mdi-chevron-up' : 'mdi-chevron-down'"></i>
                </button>
              </td>
            </tr>

            <!-- Expanded Breakdown Details Row -->
            <tr v-if="expandedMonth === row.month" class="bg-slate-50/50 dark:bg-slate-900/30">
              <td colspan="11" class="px-6 py-5 border-t border-b border-slate-200/60 dark:border-slate-700/60">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 text-xs bg-white dark:bg-slate-800 p-4 rounded-xl border border-slate-200/60 dark:border-slate-700/60 shadow-xs">

                  <!-- Earnings Breakdown List -->
                  <div class="space-y-2">
                    <div class="flex items-center gap-1.5 font-extrabold text-[10px] text-emerald-600 dark:text-emerald-400 uppercase tracking-wider">
                      <i class="mdi mdi-cash-plus text-sm"></i>
                      <span>Gross Compensation Breakdown</span>
                    </div>
                    <div class="space-y-1 text-slate-600 dark:text-slate-300">
                      <div class="flex justify-between py-1 border-b border-slate-100 dark:border-slate-700/50">
                        <span>Basic Salary:</span>
                        <span class="font-bold text-slate-900 dark:text-white tabular-nums">₱{{ fmt(row.basic) }}</span>
                      </div>
                      <div class="flex justify-between py-1 border-b border-slate-100 dark:border-slate-700/50">
                        <span>Allowances & De Minimis:</span>
                        <span class="font-bold text-slate-900 dark:text-white tabular-nums">₱{{ fmt(row.allowances) }}</span>
                      </div>
                      <div class="flex justify-between py-1 border-b border-slate-100 dark:border-slate-700/50">
                        <span>Bonus & 13th Month:</span>
                        <span class="font-bold text-slate-900 dark:text-white tabular-nums">₱{{ fmt(row.bonuses) }}</span>
                      </div>
                      <div class="flex justify-between py-1 border-b border-slate-100 dark:border-slate-700/50">
                        <span>Overtime & Holiday Pay:</span>
                        <span class="font-bold text-slate-900 dark:text-white tabular-nums">₱{{ fmt((row.otPay || 0) + (row.holidayPay || 0)) }}</span>
                      </div>
                      <div class="flex justify-between py-1 pt-1.5 font-bold text-slate-800 dark:text-slate-100">
                        <span>Total Gross Pay:</span>
                        <span class="font-black text-[#9C5A22] dark:text-[#E2A35A] tabular-nums">₱{{ fmt(row.gross) }}</span>
                      </div>
                    </div>
                  </div>

                  <!-- Government Contributions Breakdown -->
                  <div class="space-y-2">
                    <div class="flex items-center gap-1.5 font-extrabold text-[10px] text-blue-600 dark:text-blue-400 uppercase tracking-wider">
                      <i class="mdi mdi-shield-account-outline text-sm"></i>
                      <span>Statutory Contributions</span>
                    </div>
                    <div class="space-y-1 text-slate-600 dark:text-slate-300">
                      <div class="flex justify-between py-1 border-b border-slate-100 dark:border-slate-700/50">
                        <span>SSS Contribution:</span>
                        <span class="font-bold text-slate-900 dark:text-white tabular-nums">₱{{ fmt(row.sss) }}</span>
                      </div>
                      <div class="flex justify-between py-1 border-b border-slate-100 dark:border-slate-700/50">
                        <span>PhilHealth (PHIC):</span>
                        <span class="font-bold text-slate-900 dark:text-white tabular-nums">₱{{ fmt(row.philhealth) }}</span>
                      </div>
                      <div class="flex justify-between py-1 border-b border-slate-100 dark:border-slate-700/50">
                        <span>Pag-IBIG (HDMF):</span>
                        <span class="font-bold text-slate-900 dark:text-white tabular-nums">₱{{ fmt(row.pagibig) }}</span>
                      </div>
                      <div class="flex justify-between py-1 pt-1.5 font-bold text-slate-800 dark:text-slate-100">
                        <span>Total Statutory:</span>
                        <span class="font-black text-blue-600 dark:text-blue-400 tabular-nums">₱{{ fmt(row.sss + row.philhealth + row.pagibig) }}</span>
                      </div>
                    </div>
                  </div>

                  <!-- Taxes & Net Formula Summary -->
                  <div class="space-y-2">
                    <div class="flex items-center gap-1.5 font-extrabold text-[10px] text-rose-600 dark:text-rose-400 uppercase tracking-wider">
                      <i class="mdi mdi-calculator-variant text-sm"></i>
                      <span>Deductions & Net Formula</span>
                    </div>
                    <div class="space-y-1 text-slate-600 dark:text-slate-300">
                      <div class="flex justify-between py-1 border-b border-slate-100 dark:border-slate-700/50">
                        <span>BIR Withholding Tax:</span>
                        <span class="font-bold text-rose-600 dark:text-rose-400 tabular-nums">₱{{ fmt(row.tax) }}</span>
                      </div>
                      <div class="flex justify-between py-1 border-b border-slate-100 dark:border-slate-700/50">
                        <span>Loans & Deductions:</span>
                        <span class="font-bold text-rose-600 dark:text-rose-400 tabular-nums">₱{{ fmt(row.loans + (row.otherDeductions || 0)) }}</span>
                      </div>
                      <div class="flex justify-between py-1 border-b border-slate-100 dark:border-slate-700/50">
                        <span>Total All Deductions:</span>
                        <span class="font-bold text-rose-600 dark:text-rose-400 tabular-nums">- ₱{{ fmt(row.deductions) }}</span>
                      </div>
                      <div class="flex justify-between py-1 pt-1.5 font-bold text-slate-800 dark:text-slate-100">
                        <span>Net Take-Home Pay:</span>
                        <span class="font-black text-emerald-600 dark:text-emerald-400 tabular-nums">₱{{ fmt(row.net) }}</span>
                      </div>
                    </div>
                  </div>

                </div>
              </td>
            </tr>
          </template>

          <!-- Empty State -->
          <tr v-if="records.length === 0">
            <td colspan="11" class="py-12 text-center">
              <div class="flex flex-col items-center justify-center gap-2 text-slate-400">
                <i class="mdi mdi-file-search-outline text-4xl opacity-50"></i>
                <p class="font-bold text-sm text-slate-600 dark:text-slate-300">No monthly records found</p>
                <p class="text-xs text-slate-400">Try adjusting your search query or switching to another calendar year.</p>
              </div>
            </td>
          </tr>
        </tbody>
      </table>
    </div>

    <!-- Drag hint footer -->
    <div class="px-5 py-2.5 bg-slate-50/50 dark:bg-slate-900/20 border-t border-slate-100 dark:border-slate-700/60 flex items-center justify-between text-[11px] text-slate-400">
      <div class="flex items-center gap-1.5">
        <i class="mdi mdi-cursor-move text-xs"></i>
        <span>Click and drag table horizontally to view all columns</span>
      </div>
      <span>All amounts in PHP (₱)</span>
    </div>

  </div>
</template>

<script setup lang="ts">
import { ref, onBeforeUnmount } from 'vue';
import type { YtdMonthlyRecord, YtdSortField } from '../types/types.year_to_date';
import { fmt } from '../utils/year_to_date.utils';

const props = defineProps<{
  records: YtdMonthlyRecord[];
  searchQuery: string;
  sortBy: YtdSortField;
  sortDesc: boolean;
}>();

defineEmits<{
  (e: 'update:searchQuery', value: string): void;
  (e: 'toggle-sort', field: YtdSortField): void;
}>();

const expandedMonth = ref<string | null>(null);

function toggleRow(monthName: string) {
  if (expandedMonth.value === monthName) {
    expandedMonth.value = null;
  } else {
    expandedMonth.value = monthName;
  }
}

function getSortIcon(field: YtdSortField): string {
  if (props.sortBy !== field) return "mdi-arrow-down-up opacity-20";
  return props.sortDesc ? "mdi-arrow-down text-[#CB793A] font-bold" : "mdi-arrow-up text-[#CB793A] font-bold";
}

// Drag-to-scroll table functionality
const tableContainer = ref<HTMLElement | null>(null);
let isDragging = false;
let startX = 0;
let scrollLeft = 0;

const startDrag = (e: MouseEvent) => {
  if (e.button !== 0 || !tableContainer.value) return;
  isDragging = true;
  startX = e.pageX - tableContainer.value.offsetLeft;
  scrollLeft = tableContainer.value.scrollLeft;
  window.addEventListener('mousemove', onDrag);
  window.addEventListener('mouseup', stopDrag);
};

const onDrag = (e: MouseEvent) => {
  if (!isDragging || !tableContainer.value) return;
  e.preventDefault();
  const x = e.pageX - tableContainer.value.offsetLeft;
  const walk = (x - startX) * 1.5;
  tableContainer.value.scrollLeft = scrollLeft - walk;
};

const stopDrag = () => {
  isDragging = false;
  window.removeEventListener('mousemove', onDrag);
  window.removeEventListener('mouseup', stopDrag);
};

onBeforeUnmount(() => {
  window.removeEventListener('mousemove', onDrag);
  window.removeEventListener('mouseup', stopDrag);
});
</script>
