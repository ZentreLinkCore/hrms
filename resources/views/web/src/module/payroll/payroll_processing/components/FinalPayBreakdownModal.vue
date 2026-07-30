<template>
  <Modal :show="show" @update:show="$emit('close')" dialog-class="max-w-2xl">
    <div class="flex flex-col p-6 space-y-6" v-if="employee">
      <!-- Modal Header -->
      <div class="flex justify-between items-start">
        <div class="flex items-center gap-3">
          <div class="w-10 h-10 rounded-xl bg-cyan-500/10 text-cyan-600 dark:text-cyan-400 flex items-center justify-center shrink-0">
            <i class="mdi mdi-briefcase-check-outline text-xl"></i>
          </div>
          <div>
            <h4 class="text-sm font-black text-slate-900 dark:text-white uppercase tracking-wider">
              Final Pay Breakdown
            </h4>
            <p class="text-[11px] text-slate-450 font-bold uppercase tracking-wider mt-0.5">
              {{ employee.fullname }}
              <span class="text-cyan-600 dark:text-cyan-400">({{ employee.empid }})</span>
            </p>
          </div>
        </div>
        <button type="button" @click="$emit('close')"
          class="text-slate-400 hover:text-slate-650 dark:hover:text-slate-200 transition-colors cursor-pointer">
          <i class="mdi mdi-close text-xl"></i>
        </button>
      </div>

      <!-- Separation Info Band -->
      <div class="rounded-2xl border border-slate-200/70 dark:border-slate-700/80 bg-slate-50/80 dark:bg-slate-900/30 px-5 py-3.5 grid grid-cols-3 gap-4 text-xs">
        <div>
          <p class="text-slate-450 dark:text-slate-500 font-semibold uppercase tracking-wide mb-0.5">Last Day</p>
          <p class="font-black text-slate-800 dark:text-slate-200">{{ employee.last_day || '—' }}</p>
        </div>
        <div>
          <p class="text-slate-450 dark:text-slate-500 font-semibold uppercase tracking-wide mb-0.5">Reason</p>
          <p class="font-black text-slate-800 dark:text-slate-200">{{ employee.separation_reason || '—' }}</p>
        </div>
        <div>
          <p class="text-slate-450 dark:text-slate-500 font-semibold uppercase tracking-wide mb-0.5">Clearance</p>
          <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wide"
            :class="{
              'bg-emerald-500/10 text-emerald-700 dark:text-emerald-400': employee.clearance_status === 'Cleared',
              'bg-rose-500/10 text-rose-700 dark:text-rose-400': employee.clearance_status === 'With Accountability',
              'bg-amber-500/10 text-amber-700 dark:text-amber-400': employee.clearance_status === 'Pending',
            }">
            <i class="mdi text-sm"
              :class="{
                'mdi-check-circle': employee.clearance_status === 'Cleared',
                'mdi-alert': employee.clearance_status === 'With Accountability',
                'mdi-clock-outline': employee.clearance_status === 'Pending',
              }"></i>
            {{ employee.clearance_status }}
          </span>
        </div>
      </div>

      <!-- Earnings + Deductions Grid -->
      <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- Earnings (Left) -->
        <div class="space-y-4">
          <div class="flex items-center gap-2 pb-2 border-b border-slate-100 dark:border-slate-700/80">
            <div class="w-6 h-6 rounded-lg bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 flex items-center justify-center">
              <i class="mdi mdi-trending-up text-sm"></i>
            </div>
            <h5 class="text-xs font-black text-slate-800 dark:text-slate-250 uppercase tracking-wider">
              Final Pay Earnings
            </h5>
          </div>

          <div class="space-y-2.5 text-xs">
            <div class="flex justify-between items-center py-1">
              <span class="text-slate-450 font-medium">Last Worked Salary</span>
              <span class="font-mono font-bold text-slate-750 dark:text-slate-200">{{ formatCurrency(employee.last_salary || 0) }}</span>
            </div>
            <div class="flex justify-between items-center py-1">
              <span class="text-slate-450 font-medium">Pro-rated 13th Month</span>
              <span class="font-mono font-bold text-slate-750 dark:text-slate-200">{{ formatCurrency(employee.thirteenth_month_prorated || 0) }}</span>
            </div>
            <div class="flex justify-between items-center py-1">
              <span class="text-slate-450 font-medium">Unused Leave Conversion</span>
              <span class="font-mono font-bold text-slate-750 dark:text-slate-200">{{ formatCurrency(employee.leave_conversion || 0) }}</span>
            </div>
            <div class="flex justify-between items-center py-1">
              <span class="text-slate-450 font-medium">Separation Pay</span>
              <span class="font-mono font-bold text-slate-750 dark:text-slate-200">{{ formatCurrency(employee.separation_pay || 0) }}</span>
            </div>
          </div>

          <div class="pt-3 border-t border-slate-100 dark:border-slate-700/80 flex justify-between items-center font-bold">
            <span class="text-xs uppercase text-slate-700 dark:text-slate-350">Gross Final Pay</span>
            <span class="font-mono text-sm text-emerald-650 dark:text-emerald-400">{{ formatCurrency(employee.gross_pay || 0) }}</span>
          </div>
        </div>

        <!-- Deductions (Right) -->
        <div class="space-y-4">
          <div class="flex items-center gap-2 pb-2 border-b border-slate-100 dark:border-slate-700/80">
            <div class="w-6 h-6 rounded-lg bg-rose-500/10 text-rose-600 dark:text-rose-450 flex items-center justify-center">
              <i class="mdi mdi-trending-down text-sm"></i>
            </div>
            <h5 class="text-xs font-black text-slate-800 dark:text-slate-250 uppercase tracking-wider">
              Deductions
            </h5>
          </div>

          <div class="space-y-2.5 text-xs">
            <!-- Statutory -->
            <div class="flex justify-between items-center py-0.5">
              <span class="text-slate-450 font-medium">SSS Contribution</span>
              <span class="font-mono font-bold text-slate-750 dark:text-slate-200">{{ formatCurrency((employee.sss || 0) + (employee.sss_wisp || 0)) }}</span>
            </div>
            <template v-if="(employee.sss_wisp || 0) > 0">
              <div class="flex justify-between items-center py-0.5 pl-3 text-[11px] text-cyan-600 dark:text-cyan-400">
                <span class="font-medium">├ SSS Regular</span>
                <span class="font-mono font-bold">{{ formatCurrency(employee.sss || 0) }}</span>
              </div>
              <div class="flex justify-between items-center py-0.5 pl-3 text-[11px] text-purple-600 dark:text-purple-400">
                <span class="font-medium">└ SSS WISP (MPF)</span>
                <span class="font-mono font-bold">{{ formatCurrency(employee.sss_wisp) }}</span>
              </div>
            </template>
            <div class="flex justify-between items-center py-0.5">
              <span class="text-slate-450 font-medium">PhilHealth Contribution</span>
              <span class="font-mono font-bold text-slate-750 dark:text-slate-200">{{ formatCurrency(employee.philhealth || 0) }}</span>
            </div>
            <div class="flex justify-between items-center py-0.5">
              <span class="text-slate-450 font-medium">Pag-IBIG Contribution</span>
              <span class="font-mono font-bold text-slate-750 dark:text-slate-200">{{ formatCurrency(employee.pagibig || 0) }}</span>
            </div>
            <div class="flex justify-between items-center py-0.5">
              <span class="text-slate-450 font-medium">Withholding Tax (BIR)</span>
              <span class="font-mono font-bold text-slate-750 dark:text-slate-200">{{ formatCurrency(employee.withholding_tax || 0) }}</span>
            </div>

            <div class="h-px bg-slate-100 dark:bg-slate-700/60 my-1"></div>

            <!-- Final Pay-specific deductions -->
            <div class="flex justify-between items-center py-0.5">
              <span class="text-slate-450 font-medium">Loan Payoff (Full Balance)</span>
              <span class="font-mono font-bold text-slate-750 dark:text-slate-200">{{ formatCurrency(employee.loan_payoff || 0) }}</span>
            </div>
            <div class="flex justify-between items-center py-0.5">
              <div class="flex items-center gap-1">
                <span class="text-slate-450 font-medium">Accountability Deductions</span>
                <span v-if="(employee.accountability_deduction || 0) > 0"
                  class="text-[9px] bg-rose-100 dark:bg-rose-950/40 text-rose-600 dark:text-rose-400 px-1.5 py-0.5 rounded font-black uppercase tracking-wider">
                  HR
                </span>
              </div>
              <span class="font-mono font-bold text-slate-750 dark:text-slate-200">{{ formatCurrency(employee.accountability_deduction || 0) }}</span>
            </div>
          </div>

          <div class="pt-3 border-t border-slate-100 dark:border-slate-700/80 flex justify-between items-center font-bold">
            <span class="text-xs uppercase text-slate-700 dark:text-slate-350">Total Deductions</span>
            <span class="font-mono text-sm text-rose-650 dark:text-rose-400">{{ formatCurrency(employee.total_deductions || 0) }}</span>
          </div>
        </div>
      </div>

      <!-- Negative Net Warning -->
      <div v-if="(employee.net_pay || 0) < 0"
        class="rounded-2xl border border-rose-200/60 dark:border-rose-800/60 bg-rose-50/70 dark:bg-rose-950/20 p-4 flex items-start gap-3">
        <i class="mdi mdi-alert-circle text-rose-600 dark:text-rose-400 text-xl mt-0.5 shrink-0"></i>
        <div class="text-xs">
          <p class="font-black text-rose-700 dark:text-rose-400 uppercase tracking-wide mb-1">Negative Net Pay Detected</p>
          <p class="text-rose-600 dark:text-rose-500">Liabilities exceed the final pay earnings. This employee's record has been flagged for HR review before disbursement.</p>
        </div>
      </div>

      <!-- Net Pay Banner -->
      <div class="rounded-2xl bg-linear-to-r from-cyan-700 to-teal-600 p-5 text-white flex flex-col sm:flex-row items-center justify-between gap-4 shadow-md">
        <div>
          <h5 class="text-xs font-black uppercase tracking-wider text-cyan-100/90">Final Net Pay</h5>
          <p class="text-[10px] text-cyan-100/70 mt-1 leading-relaxed max-w-sm">
            Gross Final Pay minus all statutory contributions, loan payoffs, accountabilities, and applicable deductions.
          </p>
        </div>
        <div class="text-center sm:text-right shrink-0">
          <span class="text-xs font-bold text-cyan-100 opacity-80 uppercase tracking-widest block mb-0.5">Final Net Pay</span>
          <span class="text-2xl font-black font-mono tracking-tight leading-none"
            :class="(employee.net_pay || 0) < 0 ? 'text-rose-200' : ''">
            {{ formatCurrency(employee.net_pay || 0) }}
          </span>
        </div>
      </div>

      <!-- Modal Footer -->
      <div class="flex justify-between items-center pt-2 border-t border-slate-100 dark:border-slate-700/80 text-[10px] text-slate-400 dark:text-slate-500 font-bold uppercase tracking-wider">
        <span>Computed: {{ employee.last_processed || 'Not yet processed' }}</span>
        <button type="button"
          class="px-4 py-2 border border-slate-200 dark:border-slate-700 rounded-xl text-xs font-bold text-slate-650 dark:text-slate-200 hover:bg-slate-50 dark:hover:bg-slate-800 transition-colors cursor-pointer"
          @click="$emit('close')">
          Close View
        </button>
      </div>
    </div>
  </Modal>
</template>

<script setup lang="ts">
import Modal from '@/src/components/Modal.vue';
import { formatCurrency } from '@/src/utils/currency';

defineProps({
  show: { type: Boolean, required: true, default: false },
  employee: { type: Object as () => any, required: false, default: null },
});

defineEmits(['close']);
</script>
