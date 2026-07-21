<template>
  <Modal
    :show="show"
    @update:show="$emit('close')"
    dialog-class="max-w-5xl"
  >
    <div class="flex flex-col p-6 space-y-6" v-if="employee">
      <!-- Modal Header -->
      <div class="flex justify-between items-start">
        <div class="flex items-center gap-3">
          <div class="w-10 h-10 rounded-xl bg-cyan-500/10 text-cyan-600 dark:text-cyan-400 flex items-center justify-center shrink-0">
            <i class="mdi mdi-calendar-text text-xl"></i>
          </div>
          <div>
            <h4 class="text-sm font-black text-slate-900 dark:text-white uppercase tracking-wider">
              Year-to-Date Pay Period Breakdown
            </h4>
            <p class="text-[11px] text-slate-450 font-bold uppercase tracking-wider mt-0.5">
              {{ employee.fullname }} <span class="text-cyan-600 dark:text-cyan-400">({{ employee.empid }})</span>
            </p>
          </div>
        </div>
        <button
          type="button"
          @click="$emit('close')"
          class="text-slate-400 hover:text-slate-650 dark:hover:text-slate-200 transition-colors cursor-pointer"
        >
          <i class="mdi mdi-close text-xl"></i>
        </button>
      </div>

      <!-- Breakdown Table Wrapper -->
      <div class="border border-slate-200/60 dark:border-slate-700/60 rounded-xl bg-slate-50 dark:bg-slate-900 overflow-hidden">
        <div class="overflow-x-auto max-h-[380px] overflow-y-auto">
          <table class="w-full text-left border-collapse min-w-[900px]">
            <thead>
              <tr class="bg-slate-100 dark:bg-slate-800 text-[10px] font-black text-slate-500 dark:text-slate-450 uppercase tracking-wider border-b border-slate-200 dark:border-slate-700 sticky top-0 z-10">
                <th class="px-4 py-3">Pay Period</th>
                <th class="px-4 py-3 text-center">Status</th>
                <th class="px-4 py-3 text-right">Gross Pay</th>
                <th class="px-4 py-3 text-right">SSS</th>
                <th class="px-4 py-3 text-right">PHIC</th>
                <th class="px-4 py-3 text-right">HDMF</th>
                <th class="px-4 py-3 text-right">Withholding Tax</th>
                <th class="px-4 py-3 text-right">Loans</th>
                <th class="px-4 py-3 text-right">Total Ded.</th>
                <th class="px-4 py-3 text-right">Net Pay</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-slate-200 dark:divide-slate-700 text-xs bg-white dark:bg-slate-800">
              <tr v-for="p in employee.periods" :key="p.period_id" class="hover:bg-slate-50/50 dark:hover:bg-slate-900/30 transition-colors">
                <td class="px-4 py-3 font-semibold text-slate-700 dark:text-slate-200">
                  {{ p.period_start }} to {{ p.period_end }}
                </td>
                <td class="px-4 py-3 text-center">
                  <StatusBadge 
                    :status="p.pay_process_status === 1 ? 'Closed' : 'Draft'"
                    :custom-label="p.pay_process_status === 1 ? 'Final' : 'Draft'"
                  />
                </td>
                <td class="px-4 py-3 text-right font-mono font-semibold text-emerald-650 dark:text-emerald-400 bg-emerald-500/1">
                  {{ formatCurrency(p.gross_pay) }}
                </td>
                <td class="px-4 py-3 text-right font-mono text-slate-600 dark:text-slate-400 bg-rose-500/1">
                  {{ formatCurrency(p.sss) }}
                </td>
                <td class="px-4 py-3 text-right font-mono text-slate-600 dark:text-slate-400 bg-rose-500/1">
                  {{ formatCurrency(p.philhealth) }}
                </td>
                <td class="px-4 py-3 text-right font-mono text-slate-600 dark:text-slate-400 bg-rose-500/1">
                  {{ formatCurrency(p.pagibig) }}
                </td>
                <td class="px-4 py-3 text-right font-mono text-slate-600 dark:text-slate-400 bg-rose-500/1">
                  {{ formatCurrency(p.withholding_tax) }}
                </td>
                <td class="px-4 py-3 text-right font-mono text-slate-600 dark:text-slate-400 bg-rose-500/1">
                  {{ formatCurrency(p.loans) }}
                </td>
                <td class="px-4 py-3 text-right font-mono font-bold text-rose-650 dark:text-rose-455 bg-rose-500/3 dark:bg-rose-500/6">
                  {{ formatCurrency(p.total_deductions) }}
                </td>
                <td class="px-4 py-3 text-right font-mono font-black text-cyan-650 dark:text-cyan-400">
                  {{ formatCurrency(p.net_pay) }}
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

      <!-- Modal Footer -->
      <div class="flex justify-between items-center pt-2 border-t border-slate-200 dark:border-slate-700/80">
        <span class="text-[10px] text-slate-400 dark:text-slate-500 font-bold uppercase tracking-wider">
          Total periods: {{ employee.periods.length }}
        </span>
        <button
          type="button"
          class="px-4 py-2 border border-slate-200 dark:border-slate-700 rounded-xl text-xs font-bold text-slate-650 dark:text-slate-200 hover:bg-slate-50 dark:hover:bg-slate-800 transition-colors cursor-pointer"
          @click="$emit('close')"
        >
          Close View
        </button>
      </div>
    </div>
  </Modal>
</template>

<script setup lang="ts">
import Modal from '@/src/components/Modal.vue';
import StatusBadge from '@/src/components/StatusBadge.vue';
import { formatCurrency } from '@/src/utils/currency';
import type { YtdEmployeeRow } from '../types/types.ytd_report';

defineProps<{
  show: boolean;
  employee: YtdEmployeeRow | null;
}>();

defineEmits<{
  (e: 'close'): void;
}>();
</script>
