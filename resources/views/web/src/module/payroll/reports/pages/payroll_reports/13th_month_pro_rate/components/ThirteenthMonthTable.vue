<template>
  <div ref="scroller"
    class="overflow-x-auto border border-slate-100 dark:border-slate-700/60 rounded-xl bg-white dark:bg-slate-800"
    :class="dragging ? 'cursor-grabbing' : 'cursor-grab'" @mousedown="onDragStart">
    <table class="min-w-[3200px] w-full divide-y divide-slate-100 dark:divide-slate-700 text-xs">
      <thead>
        <!-- Row 1: Months & Spans -->
        <tr
          class="bg-slate-50 dark:bg-slate-900 border-b border-slate-200 dark:border-slate-700 text-center font-black text-slate-700 dark:text-slate-300">
          <th rowspan="2"
            class="px-4 py-3 text-left w-28 uppercase tracking-wider sticky left-0 z-20 bg-slate-50 dark:bg-slate-900 shadow-[2px_0_5px_rgba(0,0,0,0.05)] border-r border-slate-200 dark:border-slate-700">
            Employee ID</th>
          <th rowspan="2"
            class="px-4 py-3 text-left w-56 uppercase tracking-wider sticky left-28 z-20 bg-slate-50 dark:bg-slate-900 shadow-[2px_0_5px_rgba(0,0,0,0.05)] border-r border-slate-200 dark:border-slate-700">
            Employee Name</th>
          <th rowspan="2" class="px-4 py-3 text-left w-44 uppercase tracking-wider">Department</th>
          <th rowspan="2" class="px-4 py-3 text-left w-32 uppercase tracking-wider">Hired Date</th>
          <th rowspan="2" class="px-4 py-3 text-center w-28 uppercase tracking-wider">Status</th>

          <!-- 12 Months with Color-coded Headers -->
          <th colspan="4" v-for="(month, idx) in MONTH_NAMES" :key="month"
            :class="['px-2 py-3 uppercase tracking-wider text-center font-black border-l', getMonthTheme(idx + 1).header]">
            {{ month }}
          </th>

          <th rowspan="2"
            class="px-4 py-3 text-right w-40 uppercase tracking-wider border-l border-slate-200 dark:border-slate-700 bg-cyan-500/10 dark:bg-cyan-500/20 text-cyan-700 dark:text-cyan-300">
            Total Net<br>(13th Month)
          </th>
        </tr>

        <!-- Row 2: Sub-columns with Matching Sub-header Backgrounds -->
        <tr
          class="bg-slate-50/80 dark:bg-slate-900/80 border-b border-slate-200 dark:border-slate-700 text-right font-black text-[10px] text-slate-500 dark:text-slate-400">
          <template v-for="(month, idx) in MONTH_NAMES" :key="'sub-' + month">
            <th
              :class="['px-2 py-2 border-l border-slate-200/60 dark:border-slate-700/60', getMonthTheme(idx + 1).subHeader]">
              Basic Salary</th>
            <th :class="['px-2 py-2 text-emerald-600 dark:text-emerald-400', getMonthTheme(idx + 1).subHeader]">Add</th>
            <th :class="['px-2 py-2 text-rose-600 dark:text-rose-400', getMonthTheme(idx + 1).subHeader]">Less</th>
            <th
              :class="['px-2 py-2 font-bold border-r border-slate-200/40 dark:border-slate-700/40', getMonthTheme(idx + 1).subHeader, getMonthTheme(idx + 1).textColor]">
              Pro-rate<br>÷ 12</th>
          </template>
        </tr>
      </thead>

      <tbody class="divide-y divide-slate-100 dark:divide-slate-700 bg-white dark:bg-slate-800">
        <tr v-for="emp in employees" :key="emp.empid"
          class="hover:bg-slate-50/60 dark:hover:bg-slate-900/40 transition-colors">
          <!-- Sticky columns -->
          <td
            class="px-4 py-3 font-bold font-mono text-slate-700 dark:text-slate-200 sticky left-0 z-10 bg-white dark:bg-slate-800 shadow-[2px_0_5px_rgba(0,0,0,0.05)] border-r border-slate-100 dark:border-slate-700/60">
            {{ emp.empid }}</td>
          <td
            class="px-4 py-3 font-black text-slate-800 dark:text-slate-200 truncate sticky left-28 z-10 bg-white dark:bg-slate-800 shadow-[2px_0_5px_rgba(0,0,0,0.05)] border-r border-slate-100 dark:border-slate-700/60">
            {{ emp.fullname }}</td>

          <td class="px-4 py-3 text-slate-600 dark:text-slate-300 truncate">{{ emp.unit || dash }}</td>
          <td class="px-4 py-3 text-slate-600 dark:text-slate-300 font-medium">{{ formatHireDate(emp.hire_date) }}</td>
          <td class="px-4 py-3 text-center">
            <span class="px-2 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider"
              :class="emp.status === 'Active' ? 'bg-emerald-100 dark:bg-emerald-900/30 text-emerald-700 dark:text-emerald-400' : 'bg-slate-100 dark:bg-slate-700 text-slate-600 dark:text-slate-400'">
              {{ emp.status || 'Active' }}
            </span>
          </td>

          <!-- Monthly details with matching color codes -->
          <template v-for="m in 12" :key="m">
            <td
              :class="['px-2 py-3 text-right font-mono text-slate-600 dark:text-slate-400 border-l border-slate-100 dark:border-slate-700/60', getMonthTheme(m).cell]">
              {{ formatCurrencyValue(emp.months[m]?.basic_salary) }}
            </td>
            <td
              :class="['px-2 py-3 text-right font-mono text-emerald-600 dark:text-emerald-400', getMonthTheme(m).cell]">
              {{ formatCurrencyValue(emp.months[m]?.add) }}
            </td>
            <td :class="['px-2 py-3 text-right font-mono text-rose-600 dark:text-rose-400', getMonthTheme(m).cell]">
              {{ formatCurrencyValue(emp.months[m]?.less) }}
            </td>
            <td
              :class="['px-2 py-3 text-right font-mono font-bold border-r border-slate-100 dark:border-slate-700/60', getMonthTheme(m).cell, getMonthTheme(m).textColor]">
              {{ formatCurrencyValue(emp.months[m]?.pro_rate) }}
            </td>
          </template>

          <!-- Total Net -->
          <td
            class="px-4 py-3 text-right text-sm font-black font-mono text-cyan-700 dark:text-cyan-300 border-l border-slate-200 dark:border-slate-700 bg-cyan-500/5 dark:bg-cyan-500/10">
            {{ formatCurrency(emp.total_net) }}
          </td>
        </tr>
      </tbody>

      <!-- Footer Totals -->
      <tfoot>
        <tr class="bg-slate-50/70 dark:bg-slate-900/60 font-black border-t border-slate-200 dark:border-slate-700">
          <td colspan="5"
            class="px-4 py-3 text-xs uppercase tracking-wider text-slate-700 dark:text-slate-300 sticky left-0 z-10 bg-slate-50 dark:bg-slate-900 border-r border-slate-200 dark:border-slate-700 shadow-[2px_0_5px_rgba(0,0,0,0.05)]">
            Total Headcount: <span class="text-cyan-600 dark:text-cyan-400 font-black font-mono text-sm ml-1">{{
              totals.headcount }}</span>
          </td>

          <!-- Monthly Totals with Matching Color codes -->
          <template v-for="m in 12" :key="'foot-' + m">
            <td
              :class="['px-2 py-3 text-right font-mono text-slate-700 dark:text-slate-300 border-l', getMonthTheme(m).cell]">
              {{ formatCurrency(monthlyTotals[m].basic_salary) }}
            </td>
            <td
              :class="['px-2 py-3 text-right font-mono text-emerald-700 dark:text-emerald-400', getMonthTheme(m).cell]">
              {{ formatCurrency(monthlyTotals[m].add) }}
            </td>
            <td :class="['px-2 py-3 text-right font-mono text-rose-700 dark:text-rose-400', getMonthTheme(m).cell]">
              {{ formatCurrency(monthlyTotals[m].less) }}
            </td>
            <td :class="['px-2 py-3 text-right font-mono border-r', getMonthTheme(m).cell, getMonthTheme(m).textColor]">
              {{ formatCurrency(monthlyTotals[m].pro_rate) }}
            </td>
          </template>

          <!-- Grand Total -->
          <td
            class="px-4 py-3 text-right text-sm font-black font-mono text-cyan-700 dark:text-cyan-300 border-l border-slate-200 dark:border-slate-700 bg-cyan-500/10 dark:bg-cyan-500/20">
            {{ formatCurrency(totals.total_net) }}
          </td>
        </tr>
      </tfoot>
    </table>
  </div>
</template>

<script setup>
import { computed, ref, onBeforeUnmount } from "vue";
import { formatCurrency } from "@/src/utils/currency";

const dash = "—";

const MONTH_NAMES = [
  "January", "February", "March", "April", "May", "June",
  "July", "August", "September", "October", "November", "December"
];

const props = defineProps({
  employees: {
    type: Array,
    required: true,
    default: () => []
  },
  totals: {
    type: Object,
    required: true,
    default: () => ({})
  }
});

// Quarter thematic classification
const getMonthTheme = (monthIndex) => {
  if (monthIndex <= 3) {
    // Q1 - Sky Blue Theme
    return {
      header: "bg-sky-100/60 dark:bg-sky-950/40 text-sky-850 dark:text-sky-300 border-sky-200/80 dark:border-sky-800/80",
      subHeader: "bg-sky-50/70 dark:bg-sky-950/20 text-sky-700 dark:text-sky-400 border-sky-100/50 dark:border-sky-900/30",
      cell: "bg-sky-50/10 dark:bg-sky-950/5 border-sky-100/30 dark:border-sky-950/20",
      textColor: "text-sky-700 dark:text-sky-400 bg-sky-50/30 dark:bg-sky-950/10 font-black"
    };
  } else if (monthIndex <= 6) {
    // Q2 - Emerald Green Theme
    return {
      header: "bg-emerald-100/60 dark:bg-emerald-950/40 text-emerald-850 dark:text-emerald-300 border-emerald-200/80 dark:border-emerald-800/80",
      subHeader: "bg-emerald-50/70 dark:bg-emerald-950/20 text-emerald-700 dark:text-emerald-400 border-emerald-100/50 dark:border-emerald-900/30",
      cell: "bg-emerald-50/10 dark:bg-emerald-950/5 border-emerald-100/30 dark:border-emerald-950/20",
      textColor: "text-emerald-700 dark:text-emerald-400 bg-emerald-50/30 dark:bg-emerald-950/10 font-black"
    };
  } else if (monthIndex <= 9) {
    // Q3 - Amber Gold Theme
    return {
      header: "bg-amber-100/60 dark:bg-amber-950/40 text-amber-850 dark:text-amber-300 border-amber-200/80 dark:border-amber-800/80",
      subHeader: "bg-amber-50/70 dark:bg-amber-950/20 text-amber-700 dark:text-amber-400 border-amber-100/50 dark:border-amber-900/30",
      cell: "bg-amber-50/10 dark:bg-amber-950/5 border-amber-100/30 dark:border-amber-950/20",
      textColor: "text-amber-700 dark:text-amber-400 bg-amber-50/30 dark:bg-amber-950/10 font-black"
    };
  } else {
    // Q4 - Indigo Theme
    return {
      header: "bg-indigo-100/60 dark:bg-indigo-950/40 text-indigo-850 dark:text-indigo-300 border-indigo-200/80 dark:border-indigo-800/80",
      subHeader: "bg-indigo-50/70 dark:bg-indigo-950/20 text-indigo-700 dark:text-indigo-400 border-indigo-100/50 dark:border-indigo-900/30",
      cell: "bg-indigo-50/10 dark:bg-indigo-950/5 border-indigo-100/30 dark:border-indigo-950/20",
      textColor: "text-indigo-700 dark:text-indigo-400 bg-indigo-50/30 dark:bg-indigo-950/10 font-black"
    };
  }
};

// Calculate month-by-month totals for the footer row
const monthlyTotals = computed(() => {
  const mTotals = {};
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

const formatHireDate = (val) => {
  if (!val) return dash;
  const d = new Date(val);
  if (Number.isNaN(d.getTime())) return val;
  return d.toLocaleDateString("en-US", { year: "numeric", month: "short", day: "numeric" });
};

const formatCurrencyValue = (val) => {
  if (val === undefined || val === null || val === 0) return formatCurrency(0);
  return formatCurrency(val);
};

// --- Click-and-drag horizontal scrolling (many columns) --------------------
const scroller = ref(null);
const dragging = ref(false);
let startX = 0;
let startLeft = 0;

const onDragStart = (e) => {
  if (e.button !== 0 || e.target.closest("button, a, input, select, textarea")) return;
  dragging.value = true;
  startX = e.pageX;
  startLeft = scroller.value ? scroller.value.scrollLeft : 0;
  window.addEventListener("mousemove", onDragMove);
  window.addEventListener("mouseup", onDragEnd);
};

const onDragMove = (e) => {
  if (!dragging.value || !scroller.value) return;
  e.preventDefault();
  scroller.value.scrollLeft = startLeft - (e.pageX - startX);
};

const onDragEnd = () => {
  dragging.value = false;
  window.removeEventListener("mousemove", onDragMove);
  window.removeEventListener("mouseup", onDragEnd);
};

onBeforeUnmount(onDragEnd);
</script>
