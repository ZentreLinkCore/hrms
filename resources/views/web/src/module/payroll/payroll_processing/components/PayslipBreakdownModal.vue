<template>
  <Modal :show="show" @update:show="$emit('close')" dialog-class="max-w-2xl">
    <div class="flex flex-col p-6 space-y-6" v-if="employee">
      <!-- Modal Header -->
      <div class="flex justify-between items-start">
        <div class="flex items-center gap-3">
          <div
            class="w-10 h-10 rounded-xl bg-cyan-500/10 text-cyan-600 dark:text-cyan-400 flex items-center justify-center shrink-0">
            <i class="mdi mdi-receipt-text-outline text-xl"></i>
          </div>
          <div>
            <h4 class="text-sm font-black text-slate-900 dark:text-white uppercase tracking-wider">
              Payslip Calculation Drill-down
            </h4>
            <p class="text-[11px] text-slate-450 font-bold uppercase tracking-wider mt-0.5">
              {{ employee.fullname }} <span class="text-cyan-600 dark:text-cyan-400">({{ employee.empid }})</span>
            </p>
          </div>
        </div>
        <button type="button" @click="$emit('close')"
          class="text-slate-400 hover:text-slate-650 dark:hover:text-slate-200 transition-colors cursor-pointer">
          <i class="mdi mdi-close text-xl"></i>
        </button>
      </div>

      <!-- Main Columns Grid -->
      <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- Earnings Section (Left Column) -->
        <div class="space-y-4">
          <div class="flex items-center gap-2 pb-2 border-b border-slate-100 dark:border-slate-700/80">
            <div
              class="w-6 h-6 rounded-lg bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 flex items-center justify-center">
              <i class="mdi mdi-trending-up text-sm"></i>
            </div>
            <h5 class="text-xs font-black text-slate-800 dark:text-slate-250 uppercase tracking-wider">
              Earnings (Gross Pay)
            </h5>
          </div>

          <div class="space-y-2.5 text-xs">
            <div class="flex justify-between items-center py-1">
              <span class="text-slate-450 font-medium">Basic Salary (Prorated/Semi-monthly)</span>
              <span class="font-mono font-bold text-slate-750 dark:text-slate-200">{{ formatCurrency(employee.basic_pay
                || 0) }}</span>
            </div>

            <!-- Mid-cutoff raise split — only when a raise took effect inside this period.
                 Basic pays the old rate; the raise increment is surfaced under Retro Pay or deferred. -->
            <div v-if="midPeriod"
              class="ml-3 pl-3 border-l-2 border-amber-300 dark:border-amber-500/50 space-y-1.5 py-1">
              <div
                class="flex items-center gap-1.5 text-[10px] font-bold uppercase tracking-wider text-amber-600 dark:text-amber-400">
                <i class="mdi mdi-cash-clock text-xs"></i>
                Mid-Period Rate Change (eff. {{ midPeriod.effective_date }})
              </div>
              <div
                class="flex justify-between items-center text-[11px] py-1 border-b border-slate-100 dark:border-slate-800/40">
                <div class="flex flex-col space-y-0.5">
                  <span class="text-slate-700 dark:text-slate-300 font-medium">
                    Basic at old rate <span class="text-slate-400 dark:text-slate-500 font-normal">({{
                      formatCurrency(midPeriod.old_salary) }}/mo)</span>
                  </span>
                  <span class="text-[10px] text-slate-400 dark:text-slate-500 font-medium">
                    — {{ midPeriod.total_days }} day(s)
                  </span>
                </div>
                <span class="font-mono font-bold text-slate-700 dark:text-slate-200 text-right shrink-0">
                  {{ formatCurrency(midPeriod.basic_at_old_rate) }}
                </span>
              </div>

              <div class="flex justify-between items-center text-[11px] py-1">
                <div class="flex flex-col space-y-0.5">
                  <div class="flex items-center gap-1.5 text-slate-700 dark:text-slate-300 font-medium">
                    <span>Raise increment <span class="text-slate-400 dark:text-slate-500 font-normal">({{
                      formatCurrency(midPeriod.new_salary) }}/mo)</span></span>
                    <span v-if="isRetroPending"
                      class="px-1.5 py-0.5 rounded text-[8px] font-black uppercase tracking-wider bg-orange-500/10 text-orange-600 dark:text-orange-400 border border-orange-400/20 shrink-0">
                      Requires Retro
                    </span>
                  </div>
                  <span class="text-[10px] text-slate-400 dark:text-slate-500 font-medium">
                    — {{ midPeriod.days_after }} day(s)
                  </span>
                </div>
                <span class="font-mono font-bold text-right shrink-0"
                  :class="isRetroPending ? 'text-orange-600 dark:text-orange-400' : 'text-slate-700 dark:text-slate-200'">
                  {{ formatCurrency(midPeriod.retro_increment) }}
                </span>
              </div>
              <!-- Only show the notice box when Retro Active is STILL pending -->
              <div v-if="isRetroPending"
                class="p-2 bg-orange-500/10 border border-orange-400/25 rounded-lg text-[10px] text-orange-700 dark:text-orange-300 font-medium flex items-start gap-1.5 mt-1">
                <i class="mdi mdi-information-outline text-xs mt-0.5 shrink-0"></i>
                <span>
                  <strong>Retro Notice:</strong> Basic pay is computed using the old salary for this regular run. Go to
                  the <strong>Retro Active</strong> tab to process the {{ formatCurrency(midPeriod.retro_increment) }}
                  raise adjustment.
                </span>
              </div>
            </div>

            <div class="flex justify-between items-center py-1">
              <span class="text-slate-450 font-medium">Overtime Pay (OT)</span>
              <span class="font-mono font-bold text-slate-750 dark:text-slate-200">{{ formatCurrency(employee.ot_pay ||
                0) }}</span>
            </div>
            <div class="flex justify-between items-center py-1">
              <span class="text-slate-450 font-medium">Night Differential</span>
              <span class="font-mono font-bold text-slate-750 dark:text-slate-200">{{
                formatCurrency(employee.night_diff_pay || 0) }}</span>
            </div>
            <div class="flex justify-between items-center py-1">
              <span class="text-slate-450 font-medium">Holiday Premium Pay</span>
              <span class="font-mono font-bold text-slate-750 dark:text-slate-200">{{
                formatCurrency(employee.holiday_pay || 0) }}</span>
            </div>
            <div class="flex justify-between items-center py-1">
              <span class="text-slate-450 font-medium">Paid Leaves Pay</span>
              <span class="font-mono font-bold text-slate-750 dark:text-slate-200">{{ formatCurrency(employee.leave_pay
                || 0) }}</span>
            </div>
            <div v-if="(employee.retro || 0) !== 0 || retroBreakdown.length"
              class="flex justify-between items-center py-1">
              <span class="text-slate-450 font-medium">Retro Pay</span>
              <span class="font-mono font-bold text-slate-750 dark:text-slate-200">{{ formatCurrency(employee.retro ||
                0) }}</span>
            </div>

            <!-- Merged retro differential per prior cutoff — only in merged mode -->
            <div v-if="retroBreakdown.length"
              class="ml-3 pl-3 border-l-2 border-cyan-300 dark:border-cyan-500/50 space-y-1.5 py-1">
              <div
                class="flex items-center gap-1.5 text-[10px] font-bold uppercase tracking-wider text-cyan-600 dark:text-cyan-400">
                <i class="mdi mdi-history text-xs"></i>
                Retro Differential ({{ retroBreakdown.length }} period{{ retroBreakdown.length > 1 ? 's' : '' }})
              </div>
              <div v-for="(r, i) in retroBreakdown" :key="i" class="flex justify-between items-center text-[11px]">
                <span class="text-slate-400 font-medium">
                  {{ r.period_start }} – {{ r.period_end }}
                  <span class="text-slate-350">({{ formatCurrency(r.old_daily_rate) }}→{{
                    formatCurrency(r.new_daily_rate) }}/day × {{ r.days_paid }}d)</span>
                </span>
                <span class="font-mono font-bold text-slate-650 dark:text-slate-300">{{ formatCurrency(r.amount_owed)
                  }}</span>
              </div>
            </div>

            <!-- Adjustments / Backpay (only for late-approved adjustments not included in bonus special items) -->
            <div v-if="netAdjustments > 0" class="flex justify-between items-center py-1">
              <span class="text-slate-450 font-medium">Adjustments / Backpay</span>
              <span class="font-mono font-bold text-slate-750 dark:text-slate-200">{{ formatCurrency(netAdjustments)
                }}</span>
            </div>

            <!-- Dynamic Earning Special Items (placed directly after Adjustments / Backpay) -->
            <div v-for="(item, i) in earningSpecialItems" :key="'esi-' + i"
              class="flex justify-between items-center py-1">
              <span class="text-slate-450 font-medium">{{ item.transtype_name || item.description }}</span>
              <span class="font-mono font-bold text-emerald-600 dark:text-emerald-400">+{{ formatCurrency(item.amount)
                }}</span>
            </div>
          </div>

          <div
            class="pt-3 border-t border-slate-100 dark:border-slate-700/80 flex justify-between items-center font-bold">
            <span class="text-xs uppercase text-slate-700 dark:text-slate-350">Gross Earnings</span>
            <span class="font-mono text-sm text-emerald-650 dark:text-emerald-400">{{ formatCurrency(employee.gross_pay
              || 0) }}</span>
          </div>
        </div>

        <!-- Deductions Section (Right Column) -->
        <div class="space-y-4">
          <div class="flex items-center gap-2 pb-2 border-b border-slate-100 dark:border-slate-700/80">
            <div
              class="w-6 h-6 rounded-lg bg-rose-500/10 text-rose-600 dark:text-rose-450 flex items-center justify-center">
              <i class="mdi mdi-trending-down text-sm"></i>
            </div>
            <h5 class="text-xs font-black text-slate-800 dark:text-slate-250 uppercase tracking-wider">
              Deductions
            </h5>
          </div>

          <div class="space-y-2.5 text-xs">
            <!-- Attendance Deductions -->
            <div class="flex justify-between items-center py-0.5">
              <span class="text-slate-450 font-medium">Late Deductions</span>
              <span class="font-mono font-bold text-slate-750 dark:text-slate-200">{{
                formatCurrency(employee.late_deduction || 0) }}</span>
            </div>
            <div class="flex justify-between items-center py-0.5">
              <span class="text-slate-450 font-medium">Undertime Deductions</span>
              <span class="font-mono font-bold text-slate-750 dark:text-slate-200">{{
                formatCurrency(employee.undertime_deduction || 0) }}</span>
            </div>
            <div class="flex justify-between items-center py-0.5">
              <span class="text-slate-450 font-medium">Absence Deductions</span>
              <span class="font-mono font-bold text-slate-750 dark:text-slate-200">{{
                formatCurrency(employee.absent_deduction || 0) }}</span>
            </div>

            <div class="h-px bg-slate-100 dark:bg-slate-700/60 my-1"></div>

            <!-- Statutory Deductions -->
            <div class="flex justify-between items-center py-0.5">
              <span class="text-slate-450 font-medium">SSS Contribution</span>
              <span class="font-mono font-bold text-slate-750 dark:text-slate-200">{{ formatCurrency((employee.sss || 0)
                + (employee.sss_wisp || 0)) }}</span>
            </div>
            <template v-if="(employee.sss_wisp || 0) > 0">
              <div class="flex justify-between items-center py-0.5 pl-3 text-[11px] text-cyan-600 dark:text-cyan-400">
                <span class="font-medium">├ SSS Regular</span>
                <span class="font-mono font-bold">{{ formatCurrency(employee.sss || 0) }}</span>
              </div>
              <div
                class="flex justify-between items-center py-0.5 pl-3 text-[11px] text-purple-600 dark:text-purple-400">
                <span class="font-medium">└ SSS WISP (MPF)</span>
                <span class="font-mono font-bold">{{ formatCurrency(employee.sss_wisp) }}</span>
              </div>
            </template>
            <div class="flex justify-between items-center py-0.5">
              <span class="text-slate-450 font-medium">PhilHealth Contribution</span>
              <span class="font-mono font-bold text-slate-750 dark:text-slate-200">{{ formatCurrency(employee.philhealth
                || 0)
                }}</span>
            </div>
            <div class="flex justify-between items-center py-0.5">
              <span class="text-slate-450 font-medium">Pag-IBIG Contribution</span>
              <span class="font-mono font-bold text-slate-750 dark:text-slate-200">{{ formatCurrency(employee.pagibig ||
                0)
                }}</span>
            </div>
            <div class="flex justify-between items-center py-0.5">
              <span class="text-slate-450 font-medium">Withholding Tax (BIR)</span>
              <span class="font-mono font-bold text-slate-750 dark:text-slate-200">{{
                formatCurrency(employee.withholding_tax || 0)
                }}</span>
            </div>
            <div v-if="midPeriod && !isRetroPending"
              class="flex justify-between items-center py-0.5 text-amber-600 dark:text-amber-400">
              <span class="font-medium">Retro Withholding Tax (10%)</span>
              <span class="font-mono font-bold">{{ formatCurrency(retroTax) }}</span>
            </div>

            <div class="h-px bg-slate-100 dark:bg-slate-700/60 my-1"></div>

            <!-- Other Deductions / Loans -->
            <div v-if="!hasItemizedLoanDeductions && (employee.loans || 0) > 0"
              class="flex justify-between items-center py-0.5">
              <span class="text-slate-450 font-medium">Loan Amortizations</span>
              <span class="font-mono font-bold text-rose-500">-{{ formatCurrency(employee.loans) }}</span>
            </div>
            <!-- Other Deductions / Dynamic Transaction Type Deductions -->
            <template v-if="deductionSpecialItems.length">
              <div v-for="(item, i) in deductionSpecialItems" :key="'dsi-' + i"
                class="flex justify-between items-center py-0.5">
                <span class="text-slate-450 font-medium">{{ item.transtype_name || item.description }}</span>
                <span class="font-mono font-bold text-rose-500">-{{ formatCurrency(item.amount) }}</span>
              </div>
            </template>
            <template v-if="netOtherDeductions > 0">
              <div class="flex justify-between items-center py-0.5">
                <span class="text-slate-450 font-medium">Other Deductions</span>
                <span class="font-mono font-bold text-slate-750 dark:text-slate-200">{{
                  formatCurrency(netOtherDeductions) }}</span>
              </div>
            </template>
          </div>

          <div
            class="pt-3 border-t border-slate-100 dark:border-slate-700/80 flex justify-between items-center font-bold">
            <span class="text-xs uppercase text-slate-700 dark:text-slate-350">Total Deductions</span>
            <span class="font-mono text-sm text-rose-650 dark:text-rose-400">{{ formatCurrency(employee.total_deductions
              || 0)
              }}</span>
          </div>
        </div>
      </div>

      <!-- Bottom Net Pay Summary Card -->
      <div
        class="rounded-2xl bg-linear-to-r from-cyan-700 to-teal-600 p-5 text-white flex flex-col sm:flex-row items-center justify-between gap-4 shadow-md">
        <div>
          <h5 class="text-xs font-black uppercase tracking-wider text-cyan-100/90">
            Net Pay Result
          </h5>
          <p class="text-[10px] text-cyan-100/70 mt-1 leading-relaxed max-w-sm">
            Gross Earnings minus all attendance, statutory, and loan deductions for this regular pay period cutoff.
          </p>
        </div>
        <div class="text-center sm:text-right shrink-0">
          <span class="text-xs font-bold text-cyan-100 opacity-80 uppercase tracking-widest block mb-0.5">
            Estimated Net Pay
          </span>
          <span class="text-2xl font-black font-mono tracking-tight leading-none">
            {{ formatCurrency(employee.net_pay || 0) }}
          </span>
        </div>
      </div>

      <!-- Modal Footer -->
      <div
        class="flex justify-between items-center pt-2 border-t border-slate-100 dark:border-slate-700/80 text-[10px] text-slate-400 dark:text-slate-500 font-bold uppercase tracking-wider">
        <span>Calculated: {{ employee.last_processed || 'N/A' }}</span>
        <button type="button"
          class="px-4 py-2 border border-slate-200 dark:border-slate-700 rounded-xl text-xs font-bold text-slate-650 dark:text-slate-200 hover:bg-slate-50 dark:hover:bg-slate-800 transition-colors cursor-pointer"
          @click="$emit('close')">
          Close View
        </button>
      </div>
    </div>
  </Modal>
</template>

<script setup>
import { computed } from "vue";
import Modal from "@/src/components/Modal.vue";
import { formatCurrency } from "@/src/utils/currency";

const props = defineProps({
  show: {
    type: Boolean,
    required: true,
    default: false
  },
  employee: {
    type: Object,
    required: false,
    default: null
  }
});

defineEmits(["close"]);

// Safely parse breakdown_json whether it is an object or a JSON string
const parsedBreakdown = computed(() => {
  const bj = props.employee?.breakdown_json;
  if (!bj) return {};
  if (typeof bj === 'string') {
    try {
      return JSON.parse(bj);
    } catch (e) {
      return {};
    }
  }
  return bj;
});

// Mid-cutoff raise split — stored as an object when a raise landed inside the period.
const midPeriod = computed(() => {
  const m = parsedBreakdown.value?.mid_period_breakdown;
  return m && typeof m === 'object' && Object.keys(m).length ? m : null;
});

// Merged retro differential rows for prior cutoffs (empty array when none).
const retroBreakdown = computed(() => parsedBreakdown.value?.retro_breakdown || []);

// Itemized special pay / bonus items list
const specialItems = computed(() => parsedBreakdown.value?.special_items || []);
const earningSpecialItems = computed(() => specialItems.value.filter(i => (i.kind || 'earning') === 'earning'));
const deductionSpecialItems = computed(() => specialItems.value.filter(i => i.kind === 'deduction'));

const hasItemizedLoanDeductions = computed(() => {
  return deductionSpecialItems.value.some(i => {
    const name = String(i.transtype_name || i.description || '').toUpperCase();
    return i.source === 'loan' || name.startsWith('LOAN-') || name.includes('LOAN');
  });
});

// Subtract special item earnings from total adjustments to isolate late-approved timesheet adjustments
const netAdjustments = computed(() => {
  const totalAdjustments = Number(props.employee?.adjustments || 0);
  const specialEarningsTotal = earningSpecialItems.value.reduce((sum, i) => sum + Number(i.amount || 0), 0);
  return Math.max(0, Math.round((totalAdjustments - specialEarningsTotal) * 100) / 100);
});

// Subtract special item deductions from total other_deductions
const netOtherDeductions = computed(() => {
  const totalOtherDed = Number(props.employee?.other_deductions || 0);
  const specialDedTotal = deductionSpecialItems.value.reduce((sum, i) => sum + Number(i.amount || 0), 0);
  return Math.max(0, Math.round((totalOtherDed - specialDedTotal) * 100) / 100);
});

// Determines if retro active adjustment is STILL pending for this employee.
// If retro active has already been processed, isRetroPending becomes false.
const isRetroPending = computed(() => {
  if (props.employee?.has_pending_retro) return true;
  if (props.employee?.payroll_status === 'Pending Retro') return true;
  return false;
});

const retroTax = computed(() => {
  const retroAmount = Number(props.employee?.retro || midPeriod.value?.retro_increment || 0);
  if (!retroAmount || isRetroPending.value) return 0;
  return Math.round(retroAmount * 0.10 * 100) / 100;
});

const retroNetPay = computed(() => {
  if (!midPeriod.value || isRetroPending.value) return 0;
  const gross = midPeriod.value.retro_increment || 0;
  return Math.round((gross - retroTax.value) * 100) / 100;
});
</script>
