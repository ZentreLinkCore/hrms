<template>
  <div ref="scroller"
    class="overflow-x-auto border border-slate-100 dark:border-slate-700/60 rounded-xl bg-white dark:bg-slate-800"
    :class="dragging ? 'cursor-grabbing' : 'cursor-grab'" @mousedown="onDragStart">
    <table class="min-w-[2200px] table-fixed divide-y divide-slate-100 dark:divide-slate-700">
      <thead>
        <tr class="bg-slate-50 dark:bg-slate-900 border-b border-slate-250 dark:border-slate-700">
          <th
            class="w-24 px-4 py-3 text-left text-[10px] font-black text-slate-500 dark:text-slate-450 uppercase tracking-wider">
            Emp No</th>
          <th
            class="w-56 px-4 py-3 text-left text-[10px] font-black text-slate-500 dark:text-slate-450 uppercase tracking-wider">
            Employee Name</th>
          <th
            class="w-40 px-4 py-3 text-left text-[10px] font-black text-slate-500 dark:text-slate-450 uppercase tracking-wider">
            Department</th>
          <th
            class="w-28 px-4 py-3 text-left text-[10px] font-black text-slate-500 dark:text-slate-450 uppercase tracking-wider">
            Tax Status</th>

          <th
            class="w-32 px-4 py-3 text-right text-[10px] font-black text-slate-500 dark:text-slate-450 uppercase tracking-wider border-l border-slate-200 dark:border-slate-700 bg-emerald-500/5 dark:bg-emerald-500/10">
            Basic Salary</th>
          <th
            class="w-28 px-4 py-3 text-right text-[10px] font-black text-slate-500 dark:text-slate-450 uppercase tracking-wider bg-emerald-500/5 dark:bg-emerald-500/10">
            Misc.</th>
          <th
            class="w-28 px-4 py-3 text-right text-[10px] font-black text-slate-500 dark:text-slate-450 uppercase tracking-wider bg-emerald-500/5 dark:bg-emerald-500/10">
            Overtime</th>
          <th
            class="w-36 px-4 py-3 text-right text-[10px] font-black text-slate-500 dark:text-slate-450 uppercase tracking-wider bg-emerald-500/5 dark:bg-emerald-500/10">
            Total Taxable</th>
          <th
            class="w-32 px-4 py-3 text-right text-[10px] font-black text-slate-500 dark:text-slate-450 uppercase tracking-wider bg-emerald-500/5 dark:bg-emerald-500/10">
            Non-Taxable</th>
          <th
            class="w-36 px-4 py-3 text-right text-[10px] font-black text-emerald-700 dark:text-emerald-300 uppercase tracking-wider bg-emerald-500/10 dark:bg-emerald-500/20">
            Gross Income</th>

          <th
            class="w-28 px-4 py-3 text-right text-[10px] font-black text-slate-500 dark:text-slate-450 uppercase tracking-wider border-l border-slate-200 dark:border-slate-700 bg-rose-500/5 dark:bg-rose-500/10">
            SSS</th>
          <th
            class="w-28 px-4 py-3 text-right text-[10px] font-black text-slate-500 dark:text-slate-450 uppercase tracking-wider bg-rose-500/5 dark:bg-rose-500/10">
            WISP</th>
          <th
            class="w-28 px-4 py-3 text-right text-[10px] font-black text-slate-500 dark:text-slate-450 uppercase tracking-wider bg-rose-500/5 dark:bg-rose-500/10">
            HDMF</th>
          <th
            class="w-28 px-4 py-3 text-right text-[10px] font-black text-slate-500 dark:text-slate-450 uppercase tracking-wider bg-rose-500/5 dark:bg-rose-500/10">
            PHIC</th>
          <th
            class="w-32 px-4 py-3 text-right text-[10px] font-black text-slate-500 dark:text-slate-450 uppercase tracking-wider bg-rose-500/5 dark:bg-rose-500/10">
            Withholding Tax</th>
          <th
            class="w-28 px-4 py-3 text-right text-[10px] font-black text-slate-500 dark:text-slate-450 uppercase tracking-wider bg-rose-500/5 dark:bg-rose-500/10">
            Loans</th>
          <th
            class="w-32 px-4 py-3 text-right text-[10px] font-black text-slate-500 dark:text-slate-450 uppercase tracking-wider bg-rose-500/5 dark:bg-rose-500/10">
            Other Ded.</th>
          <th
            class="w-36 px-4 py-3 text-right text-[10px] font-black text-rose-700 dark:text-rose-300 uppercase tracking-wider bg-rose-500/10 dark:bg-rose-500/20">
            Total Deduction</th>

          <th
            class="w-36 px-4 py-3 text-right text-[10px] font-black text-cyan-600 dark:text-cyan-400 uppercase tracking-wider border-l border-slate-200 dark:border-slate-700">
            Net Pay</th>
          <th
            class="w-24 px-4 py-3 text-center text-[10px] font-black text-slate-500 dark:text-slate-450 uppercase tracking-wider border-l border-slate-200 dark:border-slate-700">
            Actions</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-slate-100 dark:divide-slate-700 bg-white dark:bg-slate-800">
        <tr v-for="emp in employees" :key="emp.empid"
          class="hover:bg-slate-50/60 dark:hover:bg-slate-900/40 transition-colors">
          <!-- Identity -->
          <td class="px-4 py-3 text-xs font-bold font-mono text-slate-700 dark:text-slate-250">{{ emp.empid }}</td>
          <td class="px-4 py-3">
            <div class="flex flex-col min-w-0">
              <span class="text-xs font-black text-slate-800 dark:text-slate-200 truncate">{{ emp.fullname }}</span>
              <span class="text-[9px] font-bold text-slate-450 uppercase tracking-wider mt-0.5 truncate">{{ emp.position
                }}</span>
            </div>
          </td>
          <td class="px-4 py-3 text-xs font-semibold text-slate-650 dark:text-slate-350 truncate">{{ emp.unit || dash }}
          </td>
          <td class="px-4 py-3 text-xs font-semibold text-slate-650 dark:text-slate-350 truncate">{{ emp.tax_status ||
            dash }}</td>

          <!-- Earnings -->
          <td
            class="px-4 py-3 text-right text-xs font-medium font-mono text-slate-600 dark:text-slate-400 border-l border-slate-100 dark:border-slate-700/60 bg-emerald-500/1">
            {{ formatCurrency(emp.basic_pay) }}</td>
          <td
            class="px-4 py-3 text-right text-xs font-medium font-mono text-slate-600 dark:text-slate-400 bg-emerald-500/1">
            {{ formatCurrency(emp.misc) }}</td>
          <td
            class="px-4 py-3 text-right text-xs font-medium font-mono text-slate-600 dark:text-slate-400 bg-emerald-500/1">
            {{ formatCurrency(emp.ot_pay) }}</td>
          <td
            class="px-4 py-3 text-right text-xs font-medium font-mono text-slate-600 dark:text-slate-400 bg-emerald-500/1">
            {{ formatCurrency(emp.total_taxable) }}</td>
          <td
            class="px-4 py-3 text-right text-xs font-medium font-mono text-slate-600 dark:text-slate-400 bg-emerald-500/1">
            {{ formatCurrency(emp.non_taxable) }}</td>
          <td
            class="px-4 py-3 text-right text-xs font-bold font-mono text-emerald-650 dark:text-emerald-400 bg-emerald-500/4 dark:bg-emerald-500/8">
            {{ formatCurrency(emp.gross_pay) }}</td>

          <!-- Deductions -->
          <td
            class="px-4 py-3 text-right text-xs font-medium font-mono text-slate-600 dark:text-slate-400 border-l border-slate-100 dark:border-slate-700/60 bg-rose-500/1">
            {{ formatCurrency(emp.sss) }}</td>
          <td
            class="px-4 py-3 text-right text-xs font-medium font-mono text-slate-600 dark:text-slate-400 bg-rose-500/1">
            {{ formatCurrency(emp.sss_wisp) }}</td>
          <td
            class="px-4 py-3 text-right text-xs font-medium font-mono text-slate-600 dark:text-slate-400 bg-rose-500/1">
            {{ formatCurrency(emp.pagibig) }}</td>
          <td
            class="px-4 py-3 text-right text-xs font-medium font-mono text-slate-600 dark:text-slate-400 bg-rose-500/1">
            {{ formatCurrency(emp.philhealth) }}</td>
          <td
            class="px-4 py-3 text-right text-xs font-medium font-mono text-slate-600 dark:text-slate-400 bg-rose-500/1">
            {{ formatCurrency(emp.withholding_tax) }}</td>
          <td
            class="px-4 py-3 text-right text-xs font-medium font-mono text-slate-600 dark:text-slate-400 bg-rose-500/1">
            {{ formatCurrency(emp.loans) }}</td>
          <td
            class="px-4 py-3 text-right text-xs font-medium font-mono text-slate-600 dark:text-slate-400 bg-rose-500/1">
            {{ formatCurrency(emp.other_deductions) }}</td>
          <td
            class="px-4 py-3 text-right text-xs font-bold font-mono text-rose-650 dark:text-rose-400 bg-rose-500/4 dark:bg-rose-500/8">
            {{ formatCurrency(emp.total_deductions) }}</td>

          <!-- Result -->
          <td
            class="px-4 py-3 text-right text-xs font-black font-mono text-cyan-650 dark:text-cyan-400 border-l border-slate-100 dark:border-slate-700/60">
            {{ formatCurrency(emp.net_pay) }}</td>
          <td class="px-4 py-3 text-center border-l border-slate-100 dark:border-slate-700/60">
            <button type="button"
              class="w-7 h-7 flex items-center justify-center rounded-lg bg-slate-50 dark:bg-slate-900 border border-slate-200/50 dark:border-slate-700 hover:bg-cyan-500/10 hover:text-cyan-600 dark:hover:text-cyan-400 hover:border-cyan-500/20 text-slate-550 dark:text-slate-400 transition-colors mx-auto cursor-pointer"
              title="View Payslip Breakdown" @click="$emit('show-breakdown', emp)">
              <i class="mdi mdi-file-document-outline text-sm"></i>
            </button>
          </td>
        </tr>
      </tbody>

      <!-- Footer Totals (full filtered set) -->
      <tfoot>
        <tr class="bg-slate-50/70 dark:bg-slate-900/60 font-black border-t border-slate-250 dark:border-slate-700">
          <td colspan="4" class="px-4 py-3 text-xs uppercase tracking-wider text-slate-700 dark:text-slate-350">
            Filtered Total <span class="text-[10px] font-bold text-slate-450">({{ totals.headcount }} Headcount)</span>
          </td>

          <td
            class="px-4 py-3 text-right text-xs font-mono text-slate-800 dark:text-slate-300 border-l border-slate-200 dark:border-slate-700 bg-emerald-500/1">
            {{ formatCurrency(totals.basic_pay) }}</td>
          <td class="px-4 py-3 text-right text-xs font-mono text-slate-800 dark:text-slate-300 bg-emerald-500/1">{{
            formatCurrency(totals.misc) }}</td>
          <td class="px-4 py-3 text-right text-xs font-mono text-slate-800 dark:text-slate-300 bg-emerald-500/1">{{
            formatCurrency(totals.ot_pay) }}</td>
          <td class="px-4 py-3 text-right text-xs font-mono text-slate-800 dark:text-slate-300 bg-emerald-500/1">{{
            formatCurrency(totals.total_taxable) }}</td>
          <td class="px-4 py-3 text-right text-xs font-mono text-slate-800 dark:text-slate-300 bg-emerald-500/1">{{
            formatCurrency(totals.non_taxable) }}</td>
          <td
            class="px-4 py-3 text-right text-xs font-mono text-emerald-700 dark:text-emerald-455 bg-emerald-500/5 dark:bg-emerald-500/10">
            {{ formatCurrency(totals.total_gross) }}</td>

          <td
            class="px-4 py-3 text-right text-xs font-mono text-slate-850 dark:text-slate-300 border-l border-slate-200 dark:border-slate-700 bg-rose-500/1">
            {{ formatCurrency(totals.sss) }}</td>
          <td class="px-4 py-3 text-right text-xs font-mono text-slate-850 dark:text-slate-300 bg-rose-500/1">{{
            formatCurrency(totals.sss_wisp) }}</td>
          <td class="px-4 py-3 text-right text-xs font-mono text-slate-850 dark:text-slate-300 bg-rose-500/1">{{
            formatCurrency(totals.pagibig) }}</td>
          <td class="px-4 py-3 text-right text-xs font-mono text-slate-850 dark:text-slate-300 bg-rose-500/1">{{
            formatCurrency(totals.philhealth) }}</td>
          <td class="px-4 py-3 text-right text-xs font-mono text-slate-850 dark:text-slate-300 bg-rose-500/1">{{
            formatCurrency(totals.withholding_tax) }}</td>
          <td class="px-4 py-3 text-right text-xs font-mono text-slate-850 dark:text-slate-300 bg-rose-500/1">{{
            formatCurrency(totals.loans) }}</td>
          <td class="px-4 py-3 text-right text-xs font-mono text-slate-800 dark:text-slate-300 bg-rose-500/1">{{
            formatCurrency(totals.other_deductions) }}</td>
          <td
            class="px-4 py-3 text-right text-xs font-mono text-rose-700 dark:text-rose-455 bg-rose-500/5 dark:bg-rose-500/10">
            {{ formatCurrency(totals.total_deductions) }}</td>

          <td
            class="px-4 py-3 text-right text-xs font-mono text-cyan-700 dark:text-cyan-400 border-l border-slate-200 dark:border-slate-700">
            {{ formatCurrency(totals.total_net) }}</td>
          <td class="px-4 py-3 border-l border-slate-200 dark:border-slate-700"><!-- actions --></td>
        </tr>
      </tfoot>
    </table>
  </div>
</template>

<script setup>
import { ref, onBeforeUnmount } from "vue";
import { formatCurrency } from "@/src/utils/currency";

defineProps({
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

defineEmits(['show-breakdown']);

// --- Click-and-drag horizontal scrolling -----------------------------------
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
