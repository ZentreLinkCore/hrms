<template>
  <div class="rounded-2xl border border-slate-200/60 dark:border-slate-700 bg-white dark:bg-slate-800 shadow-sm overflow-hidden space-y-0">
    <!-- Loading Skeleton -->
    <TableSkeleton v-if="isLoading" :rows="8" :cols="11" />

    <!-- Data Table Content -->
    <div v-else-if="employees.length > 0" class="overflow-x-auto">
      <table class="w-full text-left text-xs border-collapse">
        <thead>
          <tr class="border-b border-slate-200 dark:border-slate-700 bg-slate-50/80 dark:bg-slate-900/60 text-slate-600 dark:text-slate-300 font-bold uppercase tracking-wider">
            <th class="py-3.5 px-4">Employee Details</th>
            <th class="py-3.5 px-4 text-center">SSS No.</th>
            <th class="py-3.5 px-4 text-right">MSC Basis (₱)</th>
            <th class="py-3.5 px-4 text-right">Regular EE (4.5%)</th>
            <th class="py-3.5 px-4 text-right">Regular ER (9.5%)</th>
            <th class="py-3.5 px-4 text-right">EC Share</th>
            <th class="py-3.5 px-4 text-right">WISP EE</th>
            <th class="py-3.5 px-4 text-right">WISP ER</th>
            <th class="py-3.5 px-4 text-right">Total EE Share</th>
            <th class="py-3.5 px-4 text-right">Total ER Share (+EC)</th>
            <th class="py-3.5 px-4 text-right">Grand Total SSS</th>
            <th class="py-3.5 px-4 text-center">Status</th>
          </tr>
        </thead>

        <tbody class="divide-y divide-slate-100 dark:divide-slate-700/60 font-medium">
          <tr
            v-for="emp in employees"
            :key="emp.idacct"
            class="hover:bg-slate-50/60 dark:hover:bg-slate-700/40 transition-colors"
          >
            <!-- Employee Info & Unit -->
            <td class="py-3 px-4">
              <div class="flex items-center gap-3">
                <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-slate-100 dark:bg-slate-700 text-slate-600 dark:text-slate-200 font-bold text-xs">
                  {{ emp.fullname.charAt(0) }}
                </div>
                <div>
                  <div class="flex items-center gap-1.5">
                    <span class="font-bold text-slate-900 dark:text-white">{{ emp.fullname }}</span>
                    <!-- Missing SSS ID Alert Icon -->
                    <span
                      v-if="!emp.gov_ids.sss_no"
                      title="Warning: SSS Number is missing for this employee."
                      class="inline-flex items-center text-amber-500 cursor-help"
                    >
                      <i class="mdi mdi-alert-circle text-sm"></i>
                    </span>
                  </div>
                  <div class="text-[11px] text-slate-500 dark:text-slate-400 flex items-center gap-2">
                    <span class="font-mono">{{ emp.empid }}</span>
                    <span>•</span>
                    <span>{{ emp.unit }}</span>
                  </div>
                </div>
              </div>
            </td>

            <!-- SSS No -->
            <td class="py-3 px-4 text-center font-mono">
              <span v-if="emp.gov_ids.sss_no" class="text-slate-700 dark:text-slate-300">{{ emp.gov_ids.sss_no }}</span>
              <span v-else class="px-2 py-0.5 rounded bg-amber-100 dark:bg-amber-950/60 text-amber-700 dark:text-amber-300 text-[10px] font-bold">
                Missing SSS #
              </span>
            </td>

            <!-- MSC -->
            <td class="py-3 px-4 text-right font-mono font-semibold">{{ formatCurrency(emp.sss.msc) }}</td>

            <!-- Regular EE -->
            <td class="py-3 px-4 text-right font-mono text-slate-700 dark:text-slate-300">{{ formatCurrency(emp.sss.ee) }}</td>

            <!-- Regular ER -->
            <td class="py-3 px-4 text-right font-mono text-slate-700 dark:text-slate-300">{{ formatCurrency(emp.sss.er) }}</td>

            <!-- EC Share -->
            <td class="py-3 px-4 text-right font-mono text-emerald-600 dark:text-emerald-400 font-bold">{{ formatCurrency(emp.sss.ec) }}</td>

            <!-- WISP EE -->
            <td class="py-3 px-4 text-right font-mono">
              <span v-if="emp.sss.wisp_ee > 0" class="text-purple-600 dark:text-purple-400 font-bold">{{ formatCurrency(emp.sss.wisp_ee) }}</span>
              <span v-else class="text-slate-300 dark:text-slate-600">-</span>
            </td>

            <!-- WISP ER -->
            <td class="py-3 px-4 text-right font-mono">
              <span v-if="emp.sss.wisp_er > 0" class="text-purple-600 dark:text-purple-400 font-bold">{{ formatCurrency(emp.sss.wisp_er) }}</span>
              <span v-else class="text-slate-300 dark:text-slate-600">-</span>
            </td>

            <!-- Total EE Share -->
            <td class="py-3 px-4 text-right font-mono font-bold text-cyan-600 dark:text-cyan-400">
              {{ formatCurrency(emp.sss.ee + emp.sss.wisp_ee) }}
            </td>

            <!-- Total ER Share (+EC) -->
            <td class="py-3 px-4 text-right font-mono font-bold text-teal-600 dark:text-teal-400">
              {{ formatCurrency(emp.sss.er + emp.sss.wisp_er + emp.sss.ec) }}
            </td>

            <!-- Grand Total SSS -->
            <td class="py-3 px-4 text-right font-mono font-black text-emerald-600 dark:text-emerald-400 text-sm">
              {{ formatCurrency(emp.sss.total) }}
            </td>

            <!-- Status -->
            <td class="py-3 px-4 text-center">
              <StatusBadge status="active" />
            </td>
          </tr>
        </tbody>

        <!-- Sticky Footer Row for SSS Totals -->
        <tfoot class="border-t-2 border-slate-300 dark:border-slate-700 bg-slate-100/90 dark:bg-slate-900/90 font-black text-slate-900 dark:text-white">
          <tr>
            <td class="py-3 px-4 font-bold uppercase tracking-wider" colspan="2">Filtered SSS Result Totals</td>
            <td class="py-3 px-4 text-right font-mono">-</td>
            <td class="py-3 px-4 text-right font-mono">{{ formatCurrency(agencyTotals.sss?.ee || 0) }}</td>
            <td class="py-3 px-4 text-right font-mono">{{ formatCurrency(agencyTotals.sss?.er || 0) }}</td>
            <td class="py-3 px-4 text-right font-mono text-emerald-600 dark:text-emerald-400">{{ formatCurrency(agencyTotals.sss?.ec || 0) }}</td>
            <td class="py-3 px-4 text-right font-mono text-purple-600 dark:text-purple-400" colspan="2">{{ formatCurrency(agencyTotals.sss?.wisp || 0) }}</td>
            <td class="py-3 px-4 text-right font-mono text-cyan-600 dark:text-cyan-400">{{ formatCurrency(summaryTotals.total_ee_share || 0) }}</td>
            <td class="py-3 px-4 text-right font-mono text-teal-600 dark:text-teal-400">{{ formatCurrency(summaryTotals.total_er_share || 0) }}</td>
            <td class="py-3 px-4 text-right font-mono text-emerald-600 dark:text-emerald-400 text-sm">{{ formatCurrency(summaryTotals.grand_total_remittance || 0) }}</td>
            <td></td>
          </tr>
        </tfoot>
      </table>
    </div>

    <!-- Empty State -->
    <div v-else class="p-8">
      <EmptyState
        title="No SSS Remittance Records Found"
        description="No SSS contribution records match your selected period or active department filter."
        icon="mdi-file-cancel-outline"
      >
        <template #actions>
          <button
            @click="$emit('resetFilters')"
            class="mt-3 inline-flex items-center gap-2 rounded-xl bg-cyan-600 px-4 py-2 text-xs font-bold text-white hover:bg-cyan-500 transition-colors cursor-pointer"
          >
            <i class="mdi mdi-refresh"></i>
            Reset Filters
          </button>
        </template>
      </EmptyState>
    </div>

    <!-- Pagination Footer -->
    <div
      v-if="employees.length > 0"
      class="border-t border-slate-200 dark:border-slate-700 px-4 py-3 bg-slate-50/50 dark:bg-slate-900/40 flex justify-end"
    >
      <Pagination
        :data="paginationData"
        :currentPage="currentPage"
        :totalPages="totalPages"
        :isLoading="isLoading"
        @page-changed="$emit('page-changed', $event)"
      />
    </div>
  </div>
</template>

<script setup>
import { computed } from 'vue';
import { formatCurrency } from '@/src/utils/currency';
import TableSkeleton from '@/src/components/TableSkeleton.vue';
import EmptyState from '@/src/components/EmptyState.vue';
import StatusBadge from '@/src/components/StatusBadge.vue';
import Pagination from '@/src/components/Pagination.vue';

const props = defineProps({
  isLoading: { type: Boolean, default: false },
  employees: { type: Array, default: () => [] },
  summaryTotals: { type: Object, default: () => ({}) },
  agencyTotals: { type: Object, default: () => ({}) },
  totalItems: { type: Number, default: 0 },
  currentPage: { type: Number, default: 1 },
  itemsPerPage: { type: Number, default: 15 }
});

defineEmits(['page-changed', 'resetFilters']);

const totalPages = computed(() => Math.ceil(props.totalItems / props.itemsPerPage) || 1);

const paginationData = computed(() => {
  const from = props.totalItems === 0 ? 0 : (props.currentPage - 1) * props.itemsPerPage + 1;
  const to = Math.min(props.currentPage * props.itemsPerPage, props.totalItems);
  return {
    from,
    to,
    total: props.totalItems
  };
});
</script>
