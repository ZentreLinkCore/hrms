<template>
  <Modal :show="isOpen" @update:show="(val: boolean) => !val && $emit('close')" dialogClass="max-w-4xl">
    <div v-if="employee" class="p-6 space-y-6">
      <!-- Modal Header -->
      <div class="flex items-start justify-between pb-4 border-b border-slate-200 dark:border-slate-700">
        <div class="flex items-center gap-3.5">
          <div class="w-12 h-12 rounded-full overflow-hidden shrink-0 border-2 border-cyan-500/30 bg-slate-100 dark:bg-slate-800 flex items-center justify-center shadow-xs">
            <img
              v-if="hasCustomProfile(employee.profile || null)"
              :src="getProfileImage(employee.profile || null)"
              :alt="employee.fullname"
              class="w-full h-full object-cover"
            />
            <span v-else class="text-base font-black text-cyan-600 dark:text-cyan-400">
              {{ getInitials(employee.fullname) }}
            </span>
          </div>
          <div>
            <h3 class="text-base font-black text-slate-800 dark:text-slate-100 flex items-center gap-2">
              <span>{{ employee.fullname }}</span>
            </h3>
            <div class="text-xs text-slate-500 dark:text-slate-400 font-medium flex items-center gap-2 mt-1">
              <span class="font-mono bg-slate-100 dark:bg-slate-700/60 text-slate-700 dark:text-slate-300 px-2 py-0.5 rounded-md text-[11px] font-bold border border-slate-200/60 dark:border-slate-700">
                {{ employee.empid }}
              </span>
              <span class="text-slate-300 dark:text-slate-600">•</span>
              <span class="font-mono font-bold text-slate-700 dark:text-slate-300 flex items-center gap-1">
                <i class="mdi mdi-card-account-details-outline text-slate-400"></i>
                TIN: {{ employee.tin || 'N/A' }}
              </span>
            </div>
          </div>
        </div>

        <button
          type="button"
          @click="$emit('close')"
          class="w-8 h-8 rounded-xl bg-slate-100 dark:bg-slate-700/60 hover:bg-slate-200 dark:hover:bg-slate-700 text-slate-500 dark:text-slate-400 flex items-center justify-center transition-all cursor-pointer"
        >
          <i class="mdi mdi-close text-lg"></i>
        </button>
      </div>

      <!-- Employee Overview Stat Cards -->
      <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
        <!-- Card 1: Department -->
        <div class="bg-slate-50 dark:bg-slate-900/60 p-3 rounded-xl border border-slate-200/60 dark:border-slate-700 space-y-1">
          <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block flex items-center gap-1">
            <i class="mdi mdi-domain text-cyan-600 text-xs"></i>
            Department
          </span>
          <span class="font-bold text-xs text-slate-800 dark:text-slate-200 block truncate" :title="employee.unit">
            {{ employee.unit || 'N/A' }}
          </span>
        </div>

        <!-- Card 2: Position -->
        <div class="bg-slate-50 dark:bg-slate-900/60 p-3 rounded-xl border border-slate-200/60 dark:border-slate-700 space-y-1">
          <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block flex items-center gap-1">
            <i class="mdi mdi-briefcase-outline text-cyan-600 text-xs"></i>
            Position
          </span>
          <span class="font-bold text-xs text-slate-800 dark:text-slate-200 block truncate" :title="employee.position">
            {{ employee.position || 'N/A' }}
          </span>
        </div>

        <!-- Card 3: Pay Group -->
        <div class="bg-slate-50 dark:bg-slate-900/60 p-3 rounded-xl border border-slate-200/60 dark:border-slate-700 space-y-1">
          <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block flex items-center gap-1">
            <i class="mdi mdi-account-group-outline text-cyan-600 text-xs"></i>
            Pay Group
          </span>
          <span class="font-bold text-xs text-slate-800 dark:text-slate-200 block truncate" :title="employee.paygroup_name">
            {{ employee.paygroup_name || 'Regular' }}
          </span>
        </div>

        <!-- Card 4: Net Monthly ITW -->
        <div class="bg-emerald-500/10 dark:bg-emerald-500/20 p-3 rounded-xl border border-emerald-500/30 space-y-1">
          <span class="text-[10px] font-bold uppercase tracking-wider text-emerald-700 dark:text-emerald-300 block flex items-center gap-1">
            <i class="mdi mdi-cash-register text-emerald-600 text-xs"></i>
            Net Monthly ITW
          </span>
          <span class="font-black text-sm text-emerald-600 dark:text-emerald-400 block">
            {{ formatCurrency(employee.net_tax_withheld) }}
          </span>
        </div>
      </div>

      <!-- Payroll Cutoff Transactions Breakdown Table -->
      <div class="space-y-3">
        <div class="flex items-center justify-between">
          <h4 class="text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300 flex items-center gap-1.5">
            <i class="mdi mdi-format-list-bulleted text-cyan-600 text-sm"></i>
            Payroll Cutoff Transactions Breakdown ({{ employee.details?.length || 0 }} Runs)
          </h4>
          <span class="text-[11px] text-slate-400 font-medium">
            Finalized Ledger Records
          </span>
        </div>

        <div class="border border-slate-200/60 dark:border-slate-700 rounded-xl overflow-hidden shadow-xs">
          <table class="w-full text-left text-xs">
            <thead>
              <tr class="bg-slate-100/90 dark:bg-slate-900/90 border-b border-slate-200 dark:border-slate-700 font-black uppercase text-[10px] tracking-wider text-slate-500 dark:text-slate-400">
                <th class="py-2.5 px-3 whitespace-nowrap">Cutoff Period / Run</th>
                <th class="py-2.5 px-3 text-center whitespace-nowrap">Cycle</th>
                <th class="py-2.5 px-3 whitespace-nowrap">Pay Date</th>
                <th class="py-2.5 px-3 text-right whitespace-nowrap">Taxable Pay</th>
                <th class="py-2.5 px-3 text-right whitespace-nowrap">Base ITW</th>
                <th class="py-2.5 px-3 text-right whitespace-nowrap">Adj / Refund</th>
                <th class="py-2.5 px-3 text-right whitespace-nowrap text-emerald-600 dark:text-emerald-400 font-black">Net ITW</th>
              </tr>
            </thead>

            <!-- Data Rows -->
            <tbody v-if="employee.details && employee.details.length > 0" class="divide-y divide-slate-100 dark:divide-slate-700/60">
              <tr
                v-for="detail in employee.details"
                :key="detail.run_id"
                class="hover:bg-slate-50/80 dark:hover:bg-slate-700/40 transition-colors"
              >
                <!-- Cutoff Period / Run Label -->
                <td class="py-2.5 px-3 whitespace-nowrap">
                  <div class="font-bold text-slate-800 dark:text-slate-200 flex items-center gap-1.5 whitespace-nowrap">
                    <i class="mdi mdi-calendar-range text-cyan-500 text-xs shrink-0"></i>
                    <span>{{ detail.cutoff_label }}</span>
                  </div>
                  <div class="text-[10px] text-slate-400 font-mono pl-4 mt-0.5 whitespace-nowrap">
                    {{ detail.period_start && detail.period_end ? `${detail.period_start} - ${detail.period_end}` : `Ref: ${detail.period_code}` }}
                  </div>
                </td>

                <!-- Cycle Badge -->
                <td class="py-2.5 px-3 text-center whitespace-nowrap">
                  <span
                    :class="[
                      'inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold whitespace-nowrap border',
                      detail.cycle === 'regular'
                        ? 'bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 border-emerald-500/20'
                        : (detail.cycle === 'special'
                        ? 'bg-amber-500/10 text-amber-600 dark:text-amber-400 border-amber-500/20'
                        : 'bg-cyan-500/10 text-cyan-600 dark:text-cyan-400 border-cyan-500/20')
                    ]"
                  >
                    <span class="w-1.5 h-1.5 rounded-full bg-current shrink-0"></span>
                    <span>{{ formatCycleLabel(detail.cycle) }}</span>
                  </span>
                </td>

                <!-- Pay Date -->
                <td class="py-2.5 px-3 text-slate-700 dark:text-slate-300 font-mono text-[11px] whitespace-nowrap">
                  {{ detail.pay_date || 'N/A' }}
                </td>

                <!-- Taxable Pay -->
                <td class="py-2.5 px-3 text-right font-bold text-slate-800 dark:text-slate-200 whitespace-nowrap">
                  {{ formatCurrency(detail.taxable_compensation) }}
                </td>

                <!-- Base ITW -->
                <td class="py-2.5 px-3 text-right font-medium text-slate-700 dark:text-slate-300 whitespace-nowrap">
                  {{ formatCurrency(detail.withholding_tax) }}
                </td>

                <!-- Adj / Refund -->
                <td class="py-2.5 px-3 text-right font-medium whitespace-nowrap">
                  <div v-if="detail.tax_adjustment !== 0 || detail.tax_refund !== 0" class="whitespace-nowrap">
                    <span v-if="detail.tax_adjustment > 0" class="text-emerald-600 font-bold">
                      +{{ formatCurrency(detail.tax_adjustment) }}
                    </span>
                    <span v-if="detail.tax_refund < 0" class="text-rose-500 font-bold ml-1">
                      {{ formatCurrency(detail.tax_refund) }}
                    </span>
                  </div>
                  <span v-else class="text-slate-400 whitespace-nowrap">₱0.00</span>
                </td>

                <!-- Net ITW Tax -->
                <td class="py-2.5 px-3 text-right font-black text-emerald-600 dark:text-emerald-400 text-xs bg-emerald-500/5 dark:bg-emerald-500/10 whitespace-nowrap">
                  {{ formatCurrency(detail.net_tax_withheld) }}
                </td>
              </tr>
            </tbody>

            <!-- Empty Cutoffs Fallback -->
            <tbody v-else>
              <tr>
                <td colspan="7" class="py-6 px-4 text-center text-slate-400 text-xs italic">
                  No individual cutoff transactions recorded for this employee.
                </td>
              </tr>
            </tbody>

            <!-- Total Cutoff Sum Footer -->
            <tfoot v-if="employee.details && employee.details.length > 0" class="bg-slate-50 dark:bg-slate-900/90 border-t-2 border-slate-200 dark:border-slate-700 font-extrabold text-slate-800 dark:text-slate-100 text-xs">
              <tr>
                <td colspan="3" class="py-2.5 px-3 uppercase tracking-wider text-[10px] text-slate-500 dark:text-slate-400 whitespace-nowrap">
                  Total Monthly Sum
                </td>
                <td class="py-2.5 px-3 text-right whitespace-nowrap">{{ formatCurrency(employee.taxable_compensation) }}</td>
                <td class="py-2.5 px-3 text-right whitespace-nowrap">{{ formatCurrency(employee.tax_cutoff_1 + employee.tax_cutoff_2 + employee.tax_special_retro) }}</td>
                <td class="py-2.5 px-3 text-right whitespace-nowrap">{{ formatCurrency((employee.tax_adjustments || 0) + (employee.tax_refunds || 0)) }}</td>
                <td class="py-2.5 px-3 text-right text-emerald-600 dark:text-emerald-400 font-black text-xs bg-emerald-500/10 dark:bg-emerald-500/20 whitespace-nowrap">
                  {{ formatCurrency(employee.net_tax_withheld) }}
                </td>
              </tr>
            </tfoot>
          </table>
        </div>
      </div>

      <!-- Modal Footer -->
      <div class="flex justify-end pt-3 border-t border-slate-200 dark:border-slate-700">
        <button
          type="button"
          @click="$emit('close')"
          class="px-4 py-2 rounded-xl bg-slate-100 dark:bg-slate-700 hover:bg-slate-200 dark:hover:bg-slate-600 text-slate-700 dark:text-slate-200 text-xs font-bold transition-all cursor-pointer"
        >
          Close Detail View
        </button>
      </div>
    </div>
  </Modal>
</template>

<script setup lang="ts">
import Modal from '@/src/components/Modal.vue';
import { formatCurrency } from '@/src/utils/currency';
import { useInitialProfile } from '@/src/composables/useInitialProfile';
import type { BirMonthlyItwEmployeeRow } from '../../../../types/bir_monthly_itw.types';

const { getInitials, getProfileImage, hasCustomProfile } = useInitialProfile();

defineProps<{
  isOpen: boolean;
  employee?: BirMonthlyItwEmployeeRow | null;
}>();

defineEmits<{
  (e: 'close'): void;
}>();

function formatCycleLabel(cycle?: string): string {
  if (!cycle) return 'Regular Run';
  switch (cycle.toLowerCase()) {
    case 'regular':
      return 'Regular Run';
    case 'retro':
      return 'Retro Pay';
    case 'special':
      return 'Special Run';
    case 'final':
      return 'Final Pay';
    default:
      return cycle.charAt(0).toUpperCase() + cycle.slice(1);
  }
}
</script>
