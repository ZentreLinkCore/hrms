<template>
  <div
    ref="scroller"
    class="overflow-x-auto overflow-y-auto max-h-[640px] border border-slate-200/80 dark:border-slate-700/80 rounded-xl bg-white dark:bg-slate-800 select-none transition-colors"
    :class="dragging ? 'cursor-grabbing' : 'cursor-grab'"
    @mousedown="onDragStart"
  >
    <table class="min-w-[3200px] w-full divide-y divide-slate-200 dark:divide-slate-700 text-xs">
      <!-- 2-TIER STICKY HEADER -->
      <thead class="sticky top-0 z-30 shadow-xs">
        <!-- Row 1: Months & Spans -->
        <tr class="bg-slate-100 dark:bg-slate-900 border-b border-slate-200 dark:border-slate-700 text-center font-black text-slate-700 dark:text-slate-300 text-[10px] uppercase tracking-wider">
          <th
            rowspan="2"
            class="sticky top-0 left-0 z-40 bg-slate-100 dark:bg-slate-900 px-3 py-2 text-left font-black border-r border-b border-slate-200 dark:border-slate-700"
            style="width: 90px; min-width: 90px;"
          >
            Emp No
          </th>
          <th
            rowspan="2"
            class="sticky top-0 left-[90px] z-40 bg-slate-100 dark:bg-slate-900 px-3 py-2 text-left font-black border-r border-b border-slate-200 dark:border-slate-700"
            style="width: 220px; min-width: 220px;"
          >
            Employee Name
          </th>
          <th
            rowspan="2"
            class="sticky top-0 left-[310px] z-40 bg-slate-100 dark:bg-slate-900 px-3 py-2 text-left font-black border-r-2 border-b border-slate-300 dark:border-slate-600 shadow-[2px_0_4px_-1px_rgba(0,0,0,0.08)]"
            style="width: 130px; min-width: 130px;"
          >
            Department
          </th>
          <th rowspan="2" class="px-3 py-2 text-left font-black border-r border-slate-200 dark:border-slate-700" style="width: 110px; min-width: 110px;">Hired Date</th>
          <th rowspan="2" class="px-3 py-2 text-center font-black border-r border-slate-200 dark:border-slate-700" style="width: 90px; min-width: 90px;">Status</th>

          <!-- 12 Months with Color-coded Headers -->
          <th
            v-for="(month, idx) in MONTH_NAMES"
            :key="month"
            colspan="4"
            :class="['px-2 py-2 uppercase tracking-wider text-center font-black border-r border-b border-slate-200 dark:border-slate-700', getMonthTheme(idx + 1).header]"
          >
            {{ month }}
          </th>

          <th
            rowspan="2"
            class="px-3 py-2 text-right font-black uppercase tracking-wider border-l border-slate-200 dark:border-slate-700 bg-cyan-500/15 dark:bg-cyan-500/25 text-cyan-800 dark:text-cyan-300"
            style="width: 140px; min-width: 140px;"
          >
            Total Net<br>(13th Month)
          </th>
        </tr>

        <!-- Row 2: Sub-columns -->
        <tr class="bg-slate-50/80 dark:bg-slate-900/80 border-b border-slate-200 dark:border-slate-700 text-right font-black text-[10px]">
          <template v-for="(month, idx) in MONTH_NAMES" :key="'sub-' + month">
            <th :class="['px-2 py-2 border-l border-slate-200/60 dark:border-slate-700/60 text-slate-600 dark:text-slate-300', getMonthTheme(idx + 1).subHeader]">Basic</th>
            <th :class="['px-2 py-2 text-emerald-600 dark:text-emerald-400', getMonthTheme(idx + 1).subHeader]">Add</th>
            <th :class="['px-2 py-2 text-rose-600 dark:text-rose-400', getMonthTheme(idx + 1).subHeader]">Less</th>
            <th :class="['px-2 py-2 font-bold border-r border-slate-200/40 dark:border-slate-700/40', getMonthTheme(idx + 1).subHeader, getMonthTheme(idx + 1).textColor]">
              Pro-rate
            </th>
          </template>
        </tr>
      </thead>

      <!-- BODY ROWS -->
      <tbody class="divide-y divide-slate-100 dark:divide-slate-700/80 bg-white dark:bg-slate-800">
        <tr
          v-for="emp in employees"
          :key="emp.empid"
          class="group hover:bg-slate-50/80 dark:hover:bg-slate-700/40 transition-colors"
        >
          <!-- Emp No (Sticky Left 0) -->
          <td
            class="sticky left-0 z-20 bg-white dark:bg-slate-800 group-hover:bg-slate-50 dark:group-hover:bg-slate-700/80 px-3 py-2.5 font-mono text-xs font-bold text-slate-700 dark:text-slate-200 border-r border-slate-200/60 dark:border-slate-700"
            style="width: 90px; min-width: 90px;"
          >
            {{ emp.empid }}
          </td>

          <!-- Employee Name + Avatar Initials (Sticky Left 90px) -->
          <td
            class="sticky left-[90px] z-20 bg-white dark:bg-slate-800 group-hover:bg-slate-50 dark:group-hover:bg-slate-700/80 px-3 py-2.5 border-r border-slate-200/60 dark:border-slate-700"
            style="width: 220px; min-width: 220px;"
          >
            <div class="flex items-center gap-2.5 min-w-0">
              <!-- Avatar Circle with Initial Profile Composable -->
              <div class="w-7 h-7 rounded-full bg-gradient-to-br from-cyan-500/20 to-teal-500/20 text-cyan-700 dark:text-cyan-300 flex items-center justify-center font-black text-[10px] shrink-0 border border-cyan-500/30">
                {{ getInitials(emp.fullname) }}
              </div>
              <div class="flex flex-col min-w-0">
                <span class="text-xs font-bold text-slate-900 dark:text-white truncate">{{ emp.fullname }}</span>
                <span class="text-[10px] font-semibold text-slate-400 dark:text-slate-450 uppercase truncate mt-0.5">
                  {{ emp.position || '—' }} &bull; <span class="text-cyan-600 dark:text-cyan-400 font-bold">{{ emp.paygroup || 'General' }}</span>
                </span>
              </div>
            </div>
          </td>

          <!-- Department (Sticky Left 310px) -->
          <td
            class="sticky left-[310px] z-20 bg-white dark:bg-slate-800 group-hover:bg-slate-50 dark:group-hover:bg-slate-700/80 px-3 py-2.5 text-xs font-medium text-slate-600 dark:text-slate-300 border-r-2 border-slate-250 dark:border-slate-600 shadow-[2px_0_4px_-1px_rgba(0,0,0,0.06)] truncate"
            style="width: 130px; min-width: 130px;"
          >
            {{ emp.unit || dash }}
          </td>

          <td class="px-3 py-2.5 text-xs font-medium text-slate-600 dark:text-slate-300 border-r border-slate-200/60 dark:border-slate-700" style="width: 110px; min-width: 110px;">
            {{ formatHireDate(emp.hire_date) }}
          </td>
          <td class="px-3 py-2.5 text-center border-r border-slate-200/60 dark:border-slate-700" style="width: 90px; min-width: 90px;">
            <span
              class="px-2 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider"
              :class="emp.status === 'Active' ? 'bg-emerald-100 dark:bg-emerald-900/30 text-emerald-700 dark:text-emerald-400' : 'bg-slate-100 dark:bg-slate-700 text-slate-600 dark:text-slate-400'"
            >
              {{ emp.status || 'Active' }}
            </span>
          </td>

          <!-- 12 Months details -->
          <template v-for="m in 12" :key="m">
            <td :class="['px-2 py-2.5 text-right font-mono text-xs text-slate-600 dark:text-slate-400 border-l border-slate-100 dark:border-slate-700/60 tabular-nums', getMonthTheme(m).cell]">
              {{ formatCurrencyValue(emp.months[m]?.basic_salary) }}
            </td>
            <td :class="['px-2 py-2.5 text-right font-mono text-xs text-emerald-600 dark:text-emerald-400 tabular-nums', getMonthTheme(m).cell]">
              {{ formatCurrencyValue(emp.months[m]?.add) }}
            </td>
            <td :class="['px-2 py-2.5 text-right font-mono text-xs text-rose-600 dark:text-rose-400 tabular-nums', getMonthTheme(m).cell]">
              {{ formatCurrencyValue(emp.months[m]?.less) }}
            </td>
            <td :class="['px-2 py-2.5 text-right font-mono text-xs font-bold border-r border-slate-100 dark:border-slate-700/60 tabular-nums', getMonthTheme(m).cell, getMonthTheme(m).textColor]">
              {{ formatCurrencyValue(emp.months[m]?.pro_rate) }}
            </td>
          </template>

          <!-- Total Net -->
          <td class="px-3 py-2.5 text-right text-xs font-black font-mono text-cyan-700 dark:text-cyan-400 border-l border-slate-200 dark:border-slate-700 bg-cyan-500/10 dark:bg-cyan-500/20 tabular-nums">
            {{ formatCurrency(emp.total_net) }}
          </td>
        </tr>
      </tbody>

      <!-- FOOTER TOTALS -->
      <tfoot class="sticky bottom-0 z-30 bg-slate-100 dark:bg-slate-900 border-t-2 border-slate-300 dark:border-slate-600 shadow-md">
        <tr class="font-black text-slate-800 dark:text-slate-100 text-xs">
          <td
            colspan="5"
            class="sticky left-0 z-40 bg-slate-100 dark:bg-slate-900 px-3 py-3 uppercase tracking-wider border-r-2 border-slate-300 dark:border-slate-600 shadow-[2px_0_4px_-1px_rgba(0,0,0,0.08)]"
            style="width: 640px; min-width: 640px;"
          >
            <div class="flex items-center justify-between gap-2">
              <span class="text-xs font-black text-slate-800 dark:text-white">FILTERED TOTALS</span>
              <span class="text-[10px] font-mono font-bold text-slate-500 dark:text-slate-400 bg-slate-200 dark:bg-slate-800 px-2 py-0.5 rounded-md">
                {{ totals.headcount }} Headcount
              </span>
            </div>
          </td>

          <!-- Monthly Totals -->
          <template v-for="m in 12" :key="'foot-' + m">
            <td :class="['px-2 py-3 text-right font-mono text-xs text-slate-700 dark:text-slate-300 border-l tabular-nums', getMonthTheme(m).cell]">
              {{ formatCurrency(monthlyTotals[m].basic_salary) }}
            </td>
            <td :class="['px-2 py-3 text-right font-mono text-xs text-emerald-700 dark:text-emerald-400 tabular-nums', getMonthTheme(m).cell]">
              {{ formatCurrency(monthlyTotals[m].add) }}
            </td>
            <td :class="['px-2 py-3 text-right font-mono text-xs text-rose-700 dark:text-rose-400 tabular-nums', getMonthTheme(m).cell]">
              {{ formatCurrency(monthlyTotals[m].less) }}
            </td>
            <td :class="['px-2 py-3 text-right font-mono text-xs border-r tabular-nums', getMonthTheme(m).cell, getMonthTheme(m).textColor]">
              {{ formatCurrency(monthlyTotals[m].pro_rate) }}
            </td>
          </template>

          <!-- Grand Total -->
          <td class="px-3 py-3 text-right text-xs font-black font-mono text-cyan-700 dark:text-cyan-400 border-l border-slate-300 dark:border-slate-600 bg-cyan-500/15 dark:bg-cyan-500/25 tabular-nums">
            {{ formatCurrency(totals.total_net) }}
          </td>
        </tr>
      </tfoot>
    </table>
  </div>
</template>

<script setup lang="ts">
import { computed, ref, onBeforeUnmount } from 'vue';
import { formatCurrency } from '@/src/utils/currency';
import { useInitialProfile } from '@/src/composables/useInitialProfile';
import type { ThirteenthMonthRow, ThirteenthMonthTotals } from '../types/types.thirteenth_month';

const props = defineProps<{
  employees: ThirteenthMonthRow[];
  totals: ThirteenthMonthTotals;
}>();

const { getInitials } = useInitialProfile();
const dash = '—';

const MONTH_NAMES = [
  'January', 'February', 'March', 'April', 'May', 'June',
  'July', 'August', 'September', 'October', 'November', 'December'
];

const getMonthTheme = (monthIndex: number) => {
  if (monthIndex <= 3) {
    return {
      header: 'bg-sky-100/60 dark:bg-sky-950/40 text-sky-850 dark:text-sky-300 border-sky-200/80 dark:border-sky-800/80',
      subHeader: 'bg-sky-50/70 dark:bg-sky-950/20 text-sky-700 dark:text-sky-400 border-sky-100/50 dark:border-sky-900/30',
      cell: 'bg-sky-50/10 dark:bg-sky-950/5 border-sky-100/30 dark:border-sky-950/20',
      textColor: 'text-sky-700 dark:text-sky-400 bg-sky-50/30 dark:bg-sky-950/10 font-black'
    };
  } else if (monthIndex <= 6) {
    return {
      header: 'bg-emerald-100/60 dark:bg-emerald-950/40 text-emerald-850 dark:text-emerald-300 border-emerald-200/80 dark:border-emerald-800/80',
      subHeader: 'bg-emerald-50/70 dark:bg-emerald-950/20 text-emerald-700 dark:text-emerald-400 border-emerald-100/50 dark:border-emerald-900/30',
      cell: 'bg-emerald-50/10 dark:bg-emerald-950/5 border-emerald-100/30 dark:border-emerald-950/20',
      textColor: 'text-emerald-700 dark:text-emerald-400 bg-emerald-50/30 dark:bg-emerald-950/10 font-black'
    };
  } else if (monthIndex <= 9) {
    return {
      header: 'bg-amber-100/60 dark:bg-amber-950/40 text-amber-850 dark:text-amber-300 border-amber-200/80 dark:border-amber-800/80',
      subHeader: 'bg-amber-50/70 dark:bg-amber-950/20 text-amber-700 dark:text-amber-400 border-amber-100/50 dark:border-amber-900/30',
      cell: 'bg-amber-50/10 dark:bg-amber-950/5 border-amber-100/30 dark:border-amber-950/20',
      textColor: 'text-amber-700 dark:text-amber-400 bg-amber-50/30 dark:bg-amber-950/10 font-black'
    };
  } else {
    return {
      header: 'bg-indigo-100/60 dark:bg-indigo-950/40 text-indigo-850 dark:text-indigo-300 border-indigo-200/80 dark:border-indigo-800/80',
      subHeader: 'bg-indigo-50/70 dark:bg-indigo-950/20 text-indigo-700 dark:text-indigo-400 border-indigo-100/50 dark:border-indigo-900/30',
      cell: 'bg-indigo-50/10 dark:bg-indigo-950/5 border-indigo-100/30 dark:border-indigo-950/20',
      textColor: 'text-indigo-700 dark:text-indigo-400 bg-indigo-50/30 dark:bg-indigo-950/10 font-black'
    };
  }
};

const monthlyTotals = computed(() => {
  const mTotals: Record<number, { basic_salary: number; add: number; less: number; pro_rate: number }> = {};
  for (let m = 1; m <= 12; m++) {
    mTotals[m] = { basic_salary: 0, add: 0, less: 0, pro_rate: 0 };
  }
  props.employees.forEach((emp) => {
    for (let m = 1; m <= 12; m++) {
      const mdata = emp.months[m] || { basic_salary: 0, add: 0, less: 0, pro_rate: 0 };
      mTotals[m].basic_salary += mdata.basic_salary;
      mTotals[m].add += mdata.add;
      mTotals[m].less += mdata.less;
      mTotals[m].pro_rate += mdata.pro_rate;
    }
  });
  return mTotals;
});

const formatHireDate = (val: string | null) => {
  if (!val) return dash;
  const d = new Date(val);
  if (Number.isNaN(d.getTime())) return val;
  return d.toLocaleDateString('en-US', { year: 'numeric', month: 'short', day: 'numeric' });
};

const formatCurrencyValue = (val: number | undefined | null) => {
  if (val === undefined || val === null || val === 0) return formatCurrency(0);
  return formatCurrency(val);
};

// --- Click-and-drag horizontal scrolling -----------------------------------
const scroller = ref<HTMLElement | null>(null);
const dragging = ref(false);
let startX = 0;
let startLeft = 0;

const onDragStart = (e: MouseEvent) => {
  if (e.button !== 0 || (e.target as HTMLElement).closest('button, a, input, select, textarea')) return;
  dragging.value = true;
  startX = e.pageX;
  startLeft = scroller.value ? scroller.value.scrollLeft : 0;
  window.addEventListener('mousemove', onDragMove);
  window.addEventListener('mouseup', onDragEnd);
};

const onDragMove = (e: MouseEvent) => {
  if (!dragging.value || !scroller.value) return;
  e.preventDefault();
  scroller.value.scrollLeft = startLeft - (e.pageX - startX);
};

const onDragEnd = () => {
  dragging.value = false;
  window.removeEventListener('mousemove', onDragMove);
  window.removeEventListener('mouseup', onDragEnd);
};

onBeforeUnmount(onDragEnd);
</script>
