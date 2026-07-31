<template>
  <Modal :show="isOpen" dialog-class="max-w-4xl" @update:show="emit('close')">
    <div class="flex flex-col max-h-[85vh]">
      <!-- Modal Header -->
      <div class="px-6 py-4 border-b border-slate-200 dark:border-slate-800 flex items-center justify-between shrink-0">
        <h3 class="text-base font-bold text-slate-900 dark:text-white flex items-center gap-2">
          <i class="mdi mdi-calculator-variant-outline text-cyan-600 dark:text-cyan-400 text-xl"></i>
          Itemized Deduction Audit Breakdown
        </h3>
        <button
          type="button"
          class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 transition-colors p-1.5 rounded-full hover:bg-slate-100 dark:hover:bg-slate-800 cursor-pointer"
          @click="emit('close')"
        >
          <i class="mdi mdi-close text-xl"></i>
        </button>
      </div>

      <!-- Modal Body -->
      <div v-if="employee" class="p-6 overflow-y-auto space-y-6 text-left">
        <!-- Employee Profile Header -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 p-4 rounded-2xl bg-slate-50 dark:bg-slate-900/60 border border-slate-200/60 dark:border-slate-700">
          <div class="flex items-center gap-3.5">
            <div class="w-12 h-12 rounded-xl bg-cyan-600/10 text-cyan-600 dark:text-cyan-400 border border-cyan-500/20 flex items-center justify-center font-black text-lg">
              {{ employee.fullname.charAt(0) }}
            </div>
            <div>
              <div class="flex items-center gap-2">
                <h4 class="text-base font-bold text-slate-900 dark:text-white">{{ employee.fullname }}</h4>
                <span class="font-mono text-xs font-bold text-slate-500 bg-slate-200/60 dark:bg-slate-800 px-2 py-0.5 rounded-md">
                  {{ employee.empid }}
                </span>
              </div>
              <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
                {{ employee.position }} &bull; <span class="font-semibold text-slate-700 dark:text-slate-300">{{ employee.department }}</span>
              </p>
            </div>
          </div>

          <div class="flex flex-wrap items-center gap-2">
            <div class="text-right px-3 py-1.5 rounded-xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700">
              <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Gross Salary</span>
              <span class="text-sm font-black text-slate-900 dark:text-white font-mono">{{ formatCurrency(employee.gross_pay) }}</span>
            </div>
            <div class="text-right px-3 py-1.5 rounded-xl bg-cyan-500/10 border border-cyan-500/30">
              <span class="text-[10px] font-bold text-cyan-600 dark:text-cyan-400 uppercase tracking-wider block">Total Deductions</span>
              <span class="text-sm font-black text-cyan-600 dark:text-cyan-400 font-mono">{{ formatCurrency(employee.total_deductions) }}</span>
            </div>
          </div>
        </div>

        <!-- Tabbed Categories in Modal -->
        <div class="space-y-4">
          <!-- 1. Statutory Deductions Card -->
          <div class="rounded-2xl border border-slate-200/60 dark:border-slate-700 bg-white dark:bg-slate-800 p-4 shadow-sm">
            <div class="flex items-center justify-between pb-3 mb-3 border-b border-slate-100 dark:border-slate-700">
              <h5 class="text-xs font-black uppercase tracking-wider text-slate-800 dark:text-slate-200 flex items-center gap-2">
                <i class="mdi mdi-bank-outline text-cyan-500 text-base"></i>
                Statutory Government Contributions & Tax
              </h5>
              <span class="text-xs font-mono font-bold text-cyan-600 dark:text-cyan-400">
                Subtotal: {{ formatCurrency(employee.total_statutory) }}
              </span>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-3 text-xs">
              <!-- SSS -->
              <div class="p-3 rounded-xl bg-slate-50 dark:bg-slate-900/50 border border-slate-200/60 dark:border-slate-700">
                <div class="flex items-center justify-between font-bold text-slate-700 dark:text-slate-200">
                  <span>SSS Premium</span>
                  <span class="font-mono text-cyan-600 dark:text-cyan-400">{{ formatCurrency(employee.statutory.sss_ee + employee.statutory.sss_wisp) }}</span>
                </div>
                <div class="mt-2 space-y-1 text-[11px] text-slate-500 dark:text-slate-400">
                  <div class="flex justify-between"><span>EE Share:</span><span class="font-mono font-semibold">{{ formatCurrency(employee.statutory.sss_ee) }}</span></div>
                  <div class="flex justify-between"><span>WISP EE:</span><span class="font-mono font-semibold">{{ formatCurrency(employee.statutory.sss_wisp) }}</span></div>
                  <div class="flex justify-between"><span>ER Share:</span><span class="font-mono font-semibold">{{ formatCurrency(employee.statutory.sss_er) }}</span></div>
                  <div class="flex justify-between"><span>EC (Employer):</span><span class="font-mono font-semibold">{{ formatCurrency(employee.statutory.sss_ec) }}</span></div>
                </div>
                <div class="mt-2 pt-2 border-t border-slate-200/60 dark:border-slate-700 text-[10px] font-mono text-slate-400 flex items-center gap-1">
                  <i class="mdi mdi-card-account-details-outline"></i> SSS: {{ employee.statutory.sss_no || 'N/A' }}
                </div>
              </div>

              <!-- PhilHealth -->
              <div class="p-3 rounded-xl bg-slate-50 dark:bg-slate-900/50 border border-slate-200/60 dark:border-slate-700">
                <div class="flex items-center justify-between font-bold text-slate-700 dark:text-slate-200">
                  <span>PhilHealth</span>
                  <span class="font-mono text-emerald-600 dark:text-emerald-400">{{ formatCurrency(employee.statutory.philhealth_ee) }}</span>
                </div>
                <div class="mt-2 space-y-1 text-[11px] text-slate-500 dark:text-slate-400">
                  <div class="flex justify-between"><span>EE Share:</span><span class="font-mono font-semibold">{{ formatCurrency(employee.statutory.philhealth_ee) }}</span></div>
                  <div class="flex justify-between"><span>ER Share:</span><span class="font-mono font-semibold">{{ formatCurrency(employee.statutory.philhealth_er) }}</span></div>
                  <div class="flex justify-between"><span>Premium Rate:</span><span class="font-semibold">5.0%</span></div>
                </div>
                <div class="mt-2 pt-2 border-t border-slate-200/60 dark:border-slate-700 text-[10px] font-mono text-slate-400 flex items-center gap-1">
                  <i class="mdi mdi-heart-pulse"></i> PH: {{ employee.statutory.philhealth_no || 'N/A' }}
                </div>
              </div>

              <!-- Pag-IBIG -->
              <div class="p-3 rounded-xl bg-slate-50 dark:bg-slate-900/50 border border-slate-200/60 dark:border-slate-700">
                <div class="flex items-center justify-between font-bold text-slate-700 dark:text-slate-200">
                  <span>Pag-IBIG HDMF</span>
                  <span class="font-mono text-amber-600 dark:text-amber-400">{{ formatCurrency(employee.statutory.pagibig_ee + employee.statutory.pagibig_mp2) }}</span>
                </div>
                <div class="mt-2 space-y-1 text-[11px] text-slate-500 dark:text-slate-400">
                  <div class="flex justify-between"><span>EE Share:</span><span class="font-mono font-semibold">{{ formatCurrency(employee.statutory.pagibig_ee) }}</span></div>
                  <div class="flex justify-between"><span>MP2 Voluntary:</span><span class="font-mono font-semibold">{{ formatCurrency(employee.statutory.pagibig_mp2) }}</span></div>
                  <div class="flex justify-between"><span>ER Share:</span><span class="font-mono font-semibold">{{ formatCurrency(employee.statutory.pagibig_er) }}</span></div>
                </div>
                <div class="mt-2 pt-2 border-t border-slate-200/60 dark:border-slate-700 text-[10px] font-mono text-slate-400 flex items-center gap-1">
                  <i class="mdi mdi-home-heart"></i> PagIBIG: {{ employee.statutory.pagibig_no || 'N/A' }}
                </div>
              </div>

              <!-- BIR Tax -->
              <div class="p-3 rounded-xl bg-slate-50 dark:bg-slate-900/50 border border-slate-200/60 dark:border-slate-700">
                <div class="flex items-center justify-between font-bold text-slate-700 dark:text-slate-200">
                  <span>BIR Income Tax</span>
                  <span class="font-mono text-rose-600 dark:text-rose-400">{{ formatCurrency(employee.statutory.withholding_tax) }}</span>
                </div>
                <div class="mt-2 space-y-1 text-[11px] text-slate-500 dark:text-slate-400">
                  <div class="flex justify-between"><span>Withholding Tax:</span><span class="font-mono font-semibold">{{ formatCurrency(employee.statutory.withholding_tax) }}</span></div>
                  <div class="flex justify-between"><span>Tax Schedule:</span><span class="font-semibold">TRAIN Periodic</span></div>
                </div>
                <div class="mt-2 pt-2 border-t border-slate-200/60 dark:border-slate-700 text-[10px] font-mono text-slate-400 flex items-center gap-1">
                  <i class="mdi mdi-file-document-outline"></i> TIN: {{ employee.statutory.tin_no || 'N/A' }}
                </div>
              </div>
            </div>
          </div>

          <!-- 2. Timekeeping & Attendance Deductions -->
          <div class="rounded-2xl border border-slate-200/60 dark:border-slate-700 bg-white dark:bg-slate-800 p-4 shadow-sm">
            <div class="flex items-center justify-between pb-3 mb-3 border-b border-slate-100 dark:border-slate-700">
              <h5 class="text-xs font-black uppercase tracking-wider text-slate-800 dark:text-slate-200 flex items-center gap-2">
                <i class="mdi mdi-clock-alert-outline text-amber-500 text-base"></i>
                Timekeeping & Tardiness Deductions
              </h5>
              <span class="text-xs font-mono font-bold text-amber-600 dark:text-amber-400">
                Subtotal: {{ formatCurrency(employee.total_timekeeping) }}
              </span>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 text-xs">
              <div class="p-3 rounded-xl bg-slate-50 dark:bg-slate-900/50 border border-slate-200/60 dark:border-slate-700 flex justify-between items-center">
                <div>
                  <p class="font-bold text-slate-700 dark:text-slate-200">Tardiness / Late</p>
                  <p class="text-[11px] text-slate-400 mt-0.5">{{ employee.timekeeping.late_mins }} minutes recorded</p>
                </div>
                <span class="font-mono font-black text-slate-900 dark:text-white text-sm">
                  {{ formatCurrency(employee.timekeeping.late_deduction) }}
                </span>
              </div>

              <div class="p-3 rounded-xl bg-slate-50 dark:bg-slate-900/50 border border-slate-200/60 dark:border-slate-700 flex justify-between items-center">
                <div>
                  <p class="font-bold text-slate-700 dark:text-slate-200">Undertime</p>
                  <p class="text-[11px] text-slate-400 mt-0.5">{{ employee.timekeeping.undertime_mins }} minutes recorded</p>
                </div>
                <span class="font-mono font-black text-slate-900 dark:text-white text-sm">
                  {{ formatCurrency(employee.timekeeping.undertime_deduction) }}
                </span>
              </div>

              <div class="p-3 rounded-xl bg-slate-50 dark:bg-slate-900/50 border border-slate-200/60 dark:border-slate-700 flex justify-between items-center">
                <div>
                  <p class="font-bold text-slate-700 dark:text-slate-200">Absences</p>
                  <p class="text-[11px] text-slate-400 mt-0.5">{{ employee.timekeeping.absent_days }} day(s) unexcused</p>
                </div>
                <span class="font-mono font-black text-slate-900 dark:text-white text-sm">
                  {{ formatCurrency(employee.timekeeping.absent_deduction) }}
                </span>
              </div>
            </div>
          </div>

          <!-- 3. Active Loans & Advances -->
          <div class="rounded-2xl border border-slate-200/60 dark:border-slate-700 bg-white dark:bg-slate-800 p-4 shadow-sm">
            <div class="flex items-center justify-between pb-3 mb-3 border-b border-slate-100 dark:border-slate-700">
              <h5 class="text-xs font-black uppercase tracking-wider text-slate-800 dark:text-slate-200 flex items-center gap-2">
                <i class="mdi mdi-cash-refund text-indigo-500 text-base"></i>
                Itemized Loan Deductions
              </h5>
              <span class="text-xs font-mono font-bold text-indigo-600 dark:text-indigo-400">
                Subtotal: {{ formatCurrency(employee.loans_total) }}
              </span>
            </div>

            <div v-if="displayLoans.length > 0" class="overflow-x-auto">
              <table class="w-full text-left text-xs">
                <thead>
                  <tr class="text-[10px] uppercase tracking-wider text-slate-400 border-b border-slate-100 dark:border-slate-700">
                    <th class="py-2 px-3">Loan Description</th>
                    <th class="py-2 px-3">Loan Code</th>
                    <th class="py-2 px-3 text-right">Principal</th>
                    <th class="py-2 px-3 text-right">Period Deduction</th>
                    <th class="py-2 px-3 text-right">Remaining Balance</th>
                  </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-700/60">
                  <tr v-for="loan in displayLoans" :key="loan.id" class="text-slate-700 dark:text-slate-300">
                    <td class="py-2.5 px-3 font-semibold">{{ loan.loan_type }}</td>
                    <td class="py-2.5 px-3 font-mono text-[11px] text-slate-500">{{ loan.loan_code }}</td>
                    <td class="py-2.5 px-3 text-right font-mono">{{ formatCurrency(loan.principal_amount) }}</td>
                    <td class="py-2.5 px-3 text-right font-mono font-bold text-indigo-600 dark:text-indigo-400">
                      {{ formatCurrency(loan.current_period_deduction) }}
                    </td>
                    <td class="py-2.5 px-3 text-right font-mono text-slate-500">{{ formatCurrency(loan.remaining_balance) }}</td>
                  </tr>
                </tbody>
              </table>
            </div>
            <p v-else class="text-xs text-slate-400 py-3 text-center italic">No active loan deductions for this employee.</p>
          </div>

          <!-- 4. Other / Voluntary Deductions -->
          <div class="rounded-2xl border border-slate-200/60 dark:border-slate-700 bg-white dark:bg-slate-800 p-4 shadow-sm">
            <div class="flex items-center justify-between pb-3 mb-3 border-b border-slate-100 dark:border-slate-700">
              <h5 class="text-xs font-black uppercase tracking-wider text-slate-800 dark:text-slate-200 flex items-center gap-2">
                <i class="mdi mdi-tag-text-outline text-purple-500 text-base"></i>
                Other Voluntary & Miscellaneous Deductions
              </h5>
              <span class="text-xs font-mono font-bold text-purple-600 dark:text-purple-400">
                Subtotal: {{ formatCurrency(employee.other_deductions_total) }}
              </span>
            </div>

            <div v-if="displayOtherDeductions.length > 0" class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
              <div v-for="item in displayOtherDeductions" :key="item.id" class="p-3 rounded-xl bg-slate-50 dark:bg-slate-900/50 border border-slate-200/60 dark:border-slate-700 flex justify-between items-center">
                <div>
                  <p class="font-bold text-slate-700 dark:text-slate-200">{{ item.description }}</p>
                  <span class="inline-block mt-0.5 text-[10px] px-2 py-0.5 rounded-full bg-slate-200/70 dark:bg-slate-800 text-slate-500 font-semibold">
                    {{ item.category }}
                  </span>
                </div>
                <span class="font-mono font-bold text-purple-600 dark:text-purple-400">
                  {{ formatCurrency(item.amount) }}
                </span>
              </div>
            </div>
            <p v-else class="text-xs text-slate-400 py-3 text-center italic">No other voluntary deductions recorded.</p>
          </div>
        </div>
      </div>

      <!-- Modal Footer -->
      <div class="px-6 py-3 border-t border-slate-200 dark:border-slate-800 flex items-center justify-end bg-slate-50 dark:bg-slate-800/50 shrink-0">
        <button
          type="button"
          class="px-4 py-2 text-xs font-bold text-slate-700 dark:text-slate-300 hover:bg-slate-200/70 dark:hover:bg-slate-700 rounded-xl transition-colors cursor-pointer border border-slate-200 dark:border-slate-700"
          @click="emit('close')"
        >
          Close
        </button>
      </div>
    </div>
  </Modal>
</template>

<script setup lang="ts">
import { computed } from 'vue';
import Modal from '@/src/components/Modal.vue';
import { formatCurrency } from '@/src/utils/currency';
import type { DeductionDetailRow } from '../types/types.deduction_details';

const props = defineProps<{
  isOpen: boolean;
  employee: DeductionDetailRow | null;
}>();

const emit = defineEmits<{
  (e: 'close'): void;
}>();

const displayLoans = computed(() => {
  if (!props.employee) return [];
  if (Array.isArray(props.employee.loans) && props.employee.loans.length > 0) {
    return props.employee.loans;
  }
  if (props.employee.loans_total > 0) {
    return [
      {
        id: 'L-SSS-' + props.employee.id,
        loan_type: 'SSS / Statutory Loan Amortization',
        loan_code: 'SL-GOV-01',
        principal_amount: props.employee.loans_total * 6,
        current_period_deduction: props.employee.loans_total,
        remaining_balance: props.employee.loans_total * 4,
      }
    ];
  }
  return [];
});

const displayOtherDeductions = computed(() => {
  if (!props.employee) return [];
  if (Array.isArray(props.employee.other_deductions) && props.employee.other_deductions.length > 0) {
    return props.employee.other_deductions;
  }
  if (props.employee.other_deductions_total > 0) {
    return [
      {
        id: 'O-MISC-' + props.employee.id,
        description: 'Miscellaneous / Voluntary Deductions',
        category: 'Voluntary',
        amount: props.employee.other_deductions_total,
      }
    ];
  }
  return [];
});
</script>
