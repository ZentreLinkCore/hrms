<template>
  <div
    ref="tableContainer"
    class="overflow-x-auto cursor-grab active:cursor-grabbing select-none relative"
    @mousedown="startDrag"
  >
    <table class="w-full text-left border-collapse">
      <thead>
        <!-- Primary Table Headers -->
        <tr class="bg-slate-50/80 dark:bg-slate-900/60 border-b border-slate-200/80 dark:border-slate-700 text-[10px] font-black uppercase tracking-wider text-slate-500 dark:text-slate-400">
          <th class="py-3 px-4 sticky left-0 z-20 bg-slate-50 dark:bg-slate-900 border-r border-slate-200/60 dark:border-slate-700/60 min-w-44">
            Employee & ID
          </th>
          <th class="py-3 px-4 min-w-36">Department</th>
          <th class="py-3 px-4 text-right min-w-28 font-mono">Basic Pay</th>
          <th class="py-3 px-4 text-right min-w-28 font-mono">Gross Pay</th>

          <!-- Category Specific Header Columns -->
          <template v-if="activeCategory === 'ALL'">
            <th class="py-3 px-4 text-right min-w-28 text-cyan-600 dark:text-cyan-400">Statutory</th>
            <th class="py-3 px-4 text-right min-w-28 text-amber-600 dark:text-amber-400">Timekeeping</th>
            <th class="py-3 px-4 text-right min-w-28 text-indigo-600 dark:text-indigo-400">Loans</th>
            <th class="py-3 px-4 text-right min-w-28 text-purple-600 dark:text-purple-400">Other</th>
          </template>

          <template v-else-if="activeCategory === 'STATUTORY'">
            <th class="py-3 px-4 min-w-36 font-mono text-cyan-600 dark:text-cyan-400">SSS No.</th>
            <th class="py-3 px-4 text-right min-w-24 font-mono">SSS EE</th>
            <th class="py-3 px-4 text-right min-w-24 font-mono text-slate-400">SSS ER</th>
            <th class="py-3 px-4 min-w-36 font-mono text-emerald-600 dark:text-emerald-400">PhilHealth No.</th>
            <th class="py-3 px-4 text-right min-w-24 font-mono">PH EE</th>
            <th class="py-3 px-4 min-w-36 font-mono text-amber-600 dark:text-amber-400">Pag-IBIG No.</th>
            <th class="py-3 px-4 text-right min-w-24 font-mono">HDMF EE</th>
            <th class="py-3 px-4 text-right min-w-24 font-mono">MP2</th>
            <th class="py-3 px-4 min-w-36 font-mono text-rose-600 dark:text-rose-400">TIN No.</th>
            <th class="py-3 px-4 text-right min-w-28 font-mono text-rose-600 dark:text-rose-400">BIR Tax</th>
            <th class="py-3 px-4 text-right min-w-28 text-cyan-600 dark:text-cyan-400">Total Statutory</th>
          </template>

          <template v-else-if="activeCategory === 'TIMEKEEPING'">
            <th class="py-3 px-4 text-right min-w-24">Late (Mins)</th>
            <th class="py-3 px-4 text-right min-w-28">Late Ded.</th>
            <th class="py-3 px-4 text-right min-w-24">UT (Mins)</th>
            <th class="py-3 px-4 text-right min-w-28">UT Ded.</th>
            <th class="py-3 px-4 text-right min-w-24">Absent (Days)</th>
            <th class="py-3 px-4 text-right min-w-28">Absent Ded.</th>
            <th class="py-3 px-4 text-right min-w-28 text-amber-600 dark:text-amber-400">Total TK Ded.</th>
          </template>

          <template v-else-if="activeCategory === 'LOANS'">
            <th class="py-3 px-4 text-right min-w-28">SSS Loan</th>
            <th class="py-3 px-4 text-right min-w-28">Pag-IBIG Loan</th>
            <th class="py-3 px-4 text-right min-w-28">Company Loan</th>
            <th class="py-3 px-4 text-right min-w-28 text-indigo-600 dark:text-indigo-400">Total Loans</th>
          </template>

          <template v-else-if="activeCategory === 'OTHER'">
            <th class="py-3 px-4 text-right min-w-28">Uniform</th>
            <th class="py-3 px-4 text-right min-w-28">Assoc. Dues</th>
            <th class="py-3 px-4 text-right min-w-28">HMO Share</th>
            <th class="py-3 px-4 text-right min-w-28 text-purple-600 dark:text-purple-400">Total Other</th>
          </template>

          <!-- Overall Totals -->
          <th class="py-3 px-4 text-right min-w-32 bg-cyan-50/50 dark:bg-cyan-950/30 text-cyan-700 dark:text-cyan-300">
            Total Deductions
          </th>
          <th class="py-3 px-4 text-right min-w-32 bg-emerald-50/50 dark:bg-emerald-950/30 text-emerald-700 dark:text-emerald-300">
            Net Pay
          </th>
          <th class="py-3 px-4 text-center min-w-20">Audit</th>
        </tr>
      </thead>

      <tbody class="divide-y divide-slate-100 dark:divide-slate-700/60 text-xs">
        <tr
          v-for="emp in employees"
          :key="emp.id"
          class="hover:bg-slate-50/80 dark:hover:bg-slate-700/40 transition-colors group"
        >
          <!-- Sticky Employee ID & Name Column -->
          <td class="py-3 px-4 sticky left-0 z-10 bg-white dark:bg-slate-800 group-hover:bg-slate-50 dark:group-hover:bg-slate-700/80 border-r border-slate-200/60 dark:border-slate-700/60">
            <div class="font-bold text-slate-900 dark:text-white truncate max-w-40" :title="emp.fullname">
              {{ emp.fullname }}
            </div>
            <div class="flex items-center gap-1.5 mt-0.5">
              <span class="font-mono text-[11px] font-bold text-slate-500 dark:text-slate-400">
                {{ emp.empid }}
              </span>
              <span class="text-[10px] px-1.5 py-0.2 rounded bg-slate-100 dark:bg-slate-700 text-slate-600 dark:text-slate-300 font-semibold">
                {{ emp.employment_type }}
              </span>
            </div>
          </td>

          <!-- Department -->
          <td class="py-3 px-4 text-slate-600 dark:text-slate-300 font-medium truncate max-w-36">
            {{ emp.department }}
          </td>

          <!-- Basic Pay -->
          <td class="py-3 px-4 text-right font-mono text-slate-700 dark:text-slate-200">
            {{ formatCurrency(emp.basic_pay) }}
          </td>

          <!-- Gross Pay -->
          <td class="py-3 px-4 text-right font-mono font-semibold text-slate-900 dark:text-white">
            {{ formatCurrency(emp.gross_pay) }}
          </td>

          <!-- Category Specific Data Cells -->
          <template v-if="activeCategory === 'ALL'">
            <td class="py-3 px-4 text-right font-mono text-cyan-600 dark:text-cyan-400 font-semibold">
              {{ formatCurrency(emp.total_statutory) }}
            </td>
            <td class="py-3 px-4 text-right font-mono text-amber-600 dark:text-amber-400 font-semibold">
              {{ formatCurrency(emp.total_timekeeping) }}
            </td>
            <td class="py-3 px-4 text-right font-mono text-indigo-600 dark:text-indigo-400 font-semibold">
              {{ formatCurrency(emp.loans_total) }}
            </td>
            <td class="py-3 px-4 text-right font-mono text-purple-600 dark:text-purple-400 font-semibold">
              {{ formatCurrency(emp.other_deductions_total) }}
            </td>
          </template>

          <template v-else-if="activeCategory === 'STATUTORY'">
            <!-- SSS Formatting -->
            <td class="py-3 px-4">
              <div class="font-mono text-xs font-bold whitespace-nowrap flex items-center gap-1.5 text-slate-700 dark:text-slate-200">
                <i class="mdi mdi-card-account-details-outline text-cyan-500 shrink-0"></i>
                <span>{{ emp.statutory.sss_no || 'N/A' }}</span>
              </div>
            </td>
            <td class="py-3 px-4 text-right font-mono font-semibold text-slate-900 dark:text-white">
              {{ formatCurrency(emp.statutory.sss_ee + emp.statutory.sss_wisp) }}
            </td>
            <td class="py-3 px-4 text-right font-mono text-slate-400">
              {{ formatCurrency(emp.statutory.sss_er) }}
            </td>

            <!-- PhilHealth Formatting -->
            <td class="py-3 px-4">
              <div class="font-mono text-xs font-bold whitespace-nowrap flex items-center gap-1.5 text-slate-700 dark:text-slate-200">
                <i class="mdi mdi-heart-pulse text-emerald-500 shrink-0"></i>
                <span>{{ emp.statutory.philhealth_no || 'N/A' }}</span>
              </div>
            </td>
            <td class="py-3 px-4 text-right font-mono font-semibold text-slate-900 dark:text-white">
              {{ formatCurrency(emp.statutory.philhealth_ee) }}
            </td>

            <!-- Pag-IBIG Formatting -->
            <td class="py-3 px-4">
              <div class="font-mono text-xs font-bold whitespace-nowrap flex items-center gap-1.5 text-slate-700 dark:text-slate-200">
                <i class="mdi mdi-home-heart text-amber-500 shrink-0"></i>
                <span>{{ emp.statutory.pagibig_no || 'N/A' }}</span>
              </div>
            </td>
            <td class="py-3 px-4 text-right font-mono font-semibold text-slate-900 dark:text-white">
              {{ formatCurrency(emp.statutory.pagibig_ee) }}
            </td>
            <td class="py-3 px-4 text-right font-mono text-amber-600 dark:text-amber-400">
              {{ formatCurrency(emp.statutory.pagibig_mp2) }}
            </td>

            <!-- BIR Tax Formatting -->
            <td class="py-3 px-4">
              <div class="font-mono text-xs font-bold whitespace-nowrap flex items-center gap-1.5 text-slate-700 dark:text-slate-200">
                <i class="mdi mdi-file-document-outline text-rose-500 shrink-0"></i>
                <span>{{ emp.statutory.tin_no || 'N/A' }}</span>
              </div>
            </td>
            <td class="py-3 px-4 text-right font-mono font-semibold text-rose-600 dark:text-rose-400">
              {{ formatCurrency(emp.statutory.withholding_tax) }}
            </td>
            <td class="py-3 px-4 text-right font-mono font-black text-cyan-600 dark:text-cyan-400">
              {{ formatCurrency(emp.total_statutory) }}
            </td>
          </template>

          <template v-else-if="activeCategory === 'TIMEKEEPING'">
            <td class="py-3 px-4 text-right font-mono text-slate-600 dark:text-slate-300">
              {{ emp.timekeeping.late_mins }}
            </td>
            <td class="py-3 px-4 text-right font-mono text-slate-900 dark:text-white font-semibold">
              {{ formatCurrency(emp.timekeeping.late_deduction) }}
            </td>
            <td class="py-3 px-4 text-right font-mono text-slate-600 dark:text-slate-300">
              {{ emp.timekeeping.undertime_mins }}
            </td>
            <td class="py-3 px-4 text-right font-mono text-slate-900 dark:text-white font-semibold">
              {{ formatCurrency(emp.timekeeping.undertime_deduction) }}
            </td>
            <td class="py-3 px-4 text-right font-mono text-slate-600 dark:text-slate-300">
              {{ emp.timekeeping.absent_days }}
            </td>
            <td class="py-3 px-4 text-right font-mono text-slate-900 dark:text-white font-semibold">
              {{ formatCurrency(emp.timekeeping.absent_deduction) }}
            </td>
            <td class="py-3 px-4 text-right font-mono font-black text-amber-600 dark:text-amber-400">
              {{ formatCurrency(emp.total_timekeeping) }}
            </td>
          </template>

          <template v-else-if="activeCategory === 'LOANS'">
            <td class="py-3 px-4 text-right font-mono text-slate-700 dark:text-slate-300">
              {{ formatCurrency(getLoanAmount(emp, 'SSS')) }}
            </td>
            <td class="py-3 px-4 text-right font-mono text-slate-700 dark:text-slate-300">
              {{ formatCurrency(getLoanAmount(emp, 'Pag-IBIG')) }}
            </td>
            <td class="py-3 px-4 text-right font-mono text-slate-700 dark:text-slate-300">
              {{ formatCurrency(getLoanAmount(emp, 'Company')) }}
            </td>
            <td class="py-3 px-4 text-right font-mono font-black text-indigo-600 dark:text-indigo-400">
              {{ formatCurrency(emp.loans_total) }}
            </td>
          </template>

          <template v-else-if="activeCategory === 'OTHER'">
            <td class="py-3 px-4 text-right font-mono text-slate-700 dark:text-slate-300">
              {{ formatCurrency(getOtherAmount(emp, 'Uniform')) }}
            </td>
            <td class="py-3 px-4 text-right font-mono text-slate-700 dark:text-slate-300">
              {{ formatCurrency(getOtherAmount(emp, 'Association Fee')) }}
            </td>
            <td class="py-3 px-4 text-right font-mono text-slate-700 dark:text-slate-300">
              {{ formatCurrency(getOtherAmount(emp, 'Medical/HMO')) }}
            </td>
            <td class="py-3 px-4 text-right font-mono font-black text-purple-600 dark:text-purple-400">
              {{ formatCurrency(emp.other_deductions_total) }}
            </td>
          </template>

          <!-- Overall Total Deductions Column -->
          <td class="py-3 px-4 text-right font-mono font-black text-cyan-600 dark:text-cyan-400 bg-cyan-50/20 dark:bg-cyan-950/20">
            {{ formatCurrency(emp.total_deductions) }}
          </td>

          <!-- Net Pay Column -->
          <td class="py-3 px-4 text-right font-mono font-black text-emerald-600 dark:text-emerald-400 bg-emerald-50/20 dark:bg-emerald-950/20">
            {{ formatCurrency(emp.net_pay) }}
          </td>

          <!-- Actions Cell -->
          <td class="py-3 px-4 text-center">
            <button
              type="button"
              class="p-1.5 text-slate-500 hover:text-cyan-600 dark:text-slate-400 dark:hover:text-cyan-400 hover:bg-slate-100 dark:hover:bg-slate-800 rounded-lg transition-colors cursor-pointer inline-flex items-center justify-center"
              title="Audit & Inspect Itemized Deductions"
              @click.stop="emit('view-detail', emp)"
            >
              <i class="mdi mdi-eye text-lg"></i>
            </button>
          </td>
        </tr>
      </tbody>

      <!-- Summary Footer Row -->
      <tfoot>
        <tr class="bg-slate-100/90 dark:bg-slate-900/90 font-black text-xs border-t-2 border-slate-300 dark:border-slate-600">
          <td class="py-3.5 px-4 sticky left-0 z-20 bg-slate-100 dark:bg-slate-900 border-r border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white uppercase tracking-wider">
            Total Audit ({{ employees.length }})
          </td>
          <td class="py-3.5 px-4 text-slate-500 dark:text-slate-400">Summary</td>
          <td class="py-3.5 px-4 text-right font-mono text-slate-900 dark:text-white">
            {{ formatCurrency(summary.total_gross_pay || sumBy('basic_pay')) }}
          </td>
          <td class="py-3.5 px-4 text-right font-mono text-slate-900 dark:text-white">
            {{ formatCurrency(summary.total_gross_pay || sumBy('gross_pay')) }}
          </td>

          <template v-if="activeCategory === 'ALL'">
            <td class="py-3.5 px-4 text-right font-mono text-cyan-600 dark:text-cyan-400">
              {{ formatCurrency(summary.total_statutory || sumBy('total_statutory')) }}
            </td>
            <td class="py-3.5 px-4 text-right font-mono text-amber-600 dark:text-amber-400">
              {{ formatCurrency(summary.total_timekeeping || sumBy('total_timekeeping')) }}
            </td>
            <td class="py-3.5 px-4 text-right font-mono text-indigo-600 dark:text-indigo-400">
              {{ formatCurrency(summary.total_loans || sumBy('loans_total')) }}
            </td>
            <td class="py-3.5 px-4 text-right font-mono text-purple-600 dark:text-purple-400">
              {{ formatCurrency(summary.total_other_deductions || sumBy('other_deductions_total')) }}
            </td>
          </template>

          <template v-else-if="activeCategory === 'STATUTORY'">
            <td class="py-3.5 px-4 font-mono text-slate-400">—</td>
            <td class="py-3.5 px-4 text-right font-mono text-slate-900 dark:text-white">
              {{ formatCurrency(sumStatutory('sss_ee')) }}
            </td>
            <td class="py-3.5 px-4 text-right font-mono text-slate-400">
              {{ formatCurrency(sumStatutory('sss_er')) }}
            </td>
            <td class="py-3.5 px-4 font-mono text-slate-400">—</td>
            <td class="py-3.5 px-4 text-right font-mono text-slate-900 dark:text-white">
              {{ formatCurrency(sumStatutory('philhealth_ee')) }}
            </td>
            <td class="py-3.5 px-4 font-mono text-slate-400">—</td>
            <td class="py-3.5 px-4 text-right font-mono text-slate-900 dark:text-white">
              {{ formatCurrency(sumStatutory('pagibig_ee')) }}
            </td>
            <td class="py-3.5 px-4 text-right font-mono text-amber-600">
              {{ formatCurrency(sumStatutory('pagibig_mp2')) }}
            </td>
            <td class="py-3.5 px-4 font-mono text-slate-400">—</td>
            <td class="py-3.5 px-4 text-right font-mono text-rose-600">
              {{ formatCurrency(sumStatutory('withholding_tax')) }}
            </td>
            <td class="py-3.5 px-4 text-right font-mono text-cyan-600 dark:text-cyan-400">
              {{ formatCurrency(summary.total_statutory) }}
            </td>
          </template>

          <template v-else-if="activeCategory === 'TIMEKEEPING'">
            <td class="py-3.5 px-4 text-right font-mono">{{ sumTK('late_mins') }}</td>
            <td class="py-3.5 px-4 text-right font-mono text-slate-900 dark:text-white">{{ formatCurrency(sumTK('late_deduction')) }}</td>
            <td class="py-3.5 px-4 text-right font-mono">{{ sumTK('undertime_mins') }}</td>
            <td class="py-3.5 px-4 text-right font-mono text-slate-900 dark:text-white">{{ formatCurrency(sumTK('undertime_deduction')) }}</td>
            <td class="py-3.5 px-4 text-right font-mono">{{ sumTK('absent_days') }}</td>
            <td class="py-3.5 px-4 text-right font-mono text-slate-900 dark:text-white">{{ formatCurrency(sumTK('absent_deduction')) }}</td>
            <td class="py-3.5 px-4 text-right font-mono text-amber-600 dark:text-amber-400">{{ formatCurrency(summary.total_timekeeping) }}</td>
          </template>

          <template v-else-if="activeCategory === 'LOANS'">
            <td class="py-3.5 px-4 text-right font-mono">—</td>
            <td class="py-3.5 px-4 text-right font-mono">—</td>
            <td class="py-3.5 px-4 text-right font-mono">—</td>
            <td class="py-3.5 px-4 text-right font-mono text-indigo-600 dark:text-indigo-400">{{ formatCurrency(summary.total_loans) }}</td>
          </template>

          <template v-else-if="activeCategory === 'OTHER'">
            <td class="py-3.5 px-4 text-right font-mono">—</td>
            <td class="py-3.5 px-4 text-right font-mono">—</td>
            <td class="py-3.5 px-4 text-right font-mono">—</td>
            <td class="py-3.5 px-4 text-right font-mono text-purple-600 dark:text-purple-400">{{ formatCurrency(summary.total_other_deductions) }}</td>
          </template>

          <td class="py-3.5 px-4 text-right font-mono font-black text-cyan-600 dark:text-cyan-400 bg-cyan-100/50 dark:bg-cyan-950/50">
            {{ formatCurrency(summary.total_deductions || sumBy('total_deductions')) }}
          </td>
          <td class="py-3.5 px-4 text-right font-mono font-black text-emerald-600 dark:text-emerald-400 bg-emerald-100/50 dark:bg-emerald-950/50">
            {{ formatCurrency(summary.total_net_pay || sumBy('net_pay')) }}
          </td>
          <td class="py-3.5 px-4"></td>
        </tr>
      </tfoot>
    </table>
  </div>
</template>

<script setup lang="ts">
import { ref, onUnmounted } from 'vue';
import { formatCurrency } from '@/src/utils/currency';
import type { DeductionDetailRow, DeductionSummary } from '../types/types.deduction_details';

const props = defineProps<{
  employees: DeductionDetailRow[];
  summary: DeductionSummary;
  activeCategory: string;
}>();

const emit = defineEmits<{
  (e: 'view-detail', employee: DeductionDetailRow): void;
}>();

// Mouse Drag-to-Scroll Logic
const tableContainer = ref<HTMLElement | null>(null);
let isDragging = false;
let startX = 0;
let scrollLeft = 0;

function startDrag(e: MouseEvent) {
  if (!tableContainer.value) return;
  // Ignore clicks on buttons or interactive links
  const target = e.target as HTMLElement;
  if (target.closest('button') || target.closest('a') || target.closest('input')) return;

  isDragging = true;
  startX = e.pageX - tableContainer.value.offsetLeft;
  scrollLeft = tableContainer.value.scrollLeft;

  window.addEventListener('mousemove', onMouseMove);
  window.addEventListener('mouseup', stopDrag);
}

function onMouseMove(e: MouseEvent) {
  if (!isDragging || !tableContainer.value) return;
  e.preventDefault();
  const x = e.pageX - tableContainer.value.offsetLeft;
  const walk = (x - startX) * 1.5;
  tableContainer.value.scrollLeft = scrollLeft - walk;
}

function stopDrag() {
  isDragging = false;
  window.removeEventListener('mousemove', onMouseMove);
  window.removeEventListener('mouseup', stopDrag);
}

onUnmounted(() => {
  stopDrag();
});

// Helper calculation methods
function sumBy(key: keyof DeductionDetailRow): number {
  return props.employees.reduce((acc, row) => acc + (Number(row[key]) || 0), 0);
}

function sumStatutory(key: keyof DeductionDetailRow['statutory']): number {
  return props.employees.reduce((acc, row) => acc + (Number(row.statutory[key]) || 0), 0);
}

function sumTK(key: keyof DeductionDetailRow['timekeeping']): number {
  return props.employees.reduce((acc, row) => acc + (Number(row.timekeeping[key]) || 0), 0);
}

function getLoanAmount(emp: DeductionDetailRow, match: string): number {
  return emp.loans
    .filter((l) => l.loan_type.toLowerCase().includes(match.toLowerCase()))
    .reduce((acc, l) => acc + l.current_period_deduction, 0);
}

function getOtherAmount(emp: DeductionDetailRow, matchCategory: string): number {
  return emp.other_deductions
    .filter((o) => o.category.toLowerCase() === matchCategory.toLowerCase())
    .reduce((acc, o) => acc + o.amount, 0);
}
</script>
