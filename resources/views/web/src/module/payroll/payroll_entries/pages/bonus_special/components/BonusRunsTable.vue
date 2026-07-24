<template>
  <div class="w-full">
    <!-- Loading State -->
    <TableSkeleton v-if="isLoading" :cols="7" :rows="5" />

    <!-- Table Content -->
    <div v-else-if="runs.length > 0" class="overflow-x-auto">
      <table class="w-full text-left border-collapse min-w-[900px]">
        <thead>
          <tr class="bg-slate-50/80 dark:bg-slate-700/50 text-slate-500 dark:text-slate-400 text-[11px] font-bold uppercase tracking-wider border-b border-slate-200 dark:border-slate-700">
            <th class="py-3 px-4">Bonus Run Name / Pay Period</th>
            <th class="py-3 px-4">Transaction Type</th>
            <th class="py-3 px-4 text-center">Kind / Mode</th>
            <th class="py-3 px-4 text-center">Headcount</th>
            <th class="py-3 px-4 text-right">Total Amount</th>
            <th class="py-3 px-4 text-center">Status</th>
            <th class="py-3 px-4 text-center">Actions</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100 dark:divide-slate-700/60 text-xs">
          <tr
            v-for="run in runs"
            :key="run.id"
            class="hover:bg-slate-50/60 dark:hover:bg-slate-700/30 transition-colors"
          >
            <!-- Run Name & Pay Period -->
            <td class="py-3.5 px-4">
              <div class="font-bold text-slate-900 dark:text-white hover:text-cyan-600 dark:hover:text-cyan-400 cursor-pointer" @click="$emit('view', run)">
                {{ run.name }}
              </div>
              <div class="text-[11px] text-slate-500 dark:text-slate-400 flex items-center gap-1.5 mt-0.5">
                <i class="mdi mdi-calendar-range text-slate-400"></i>
                {{ run.payperiod_name }}
              </div>
            </td>

            <!-- Transaction Type -->
            <td class="py-3.5 px-4">
              <div class="font-semibold text-slate-800 dark:text-slate-200">
                {{ run.transtype_name }}
              </div>
              <div class="text-[11px] font-mono text-slate-400">
                {{ run.transtype_code }}
              </div>
            </td>

            <!-- Kind & Mode -->
            <td class="py-3.5 px-4 text-center">
              <div class="flex flex-col items-center gap-1">
                <span
                  class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider"
                  :class="
                    run.kind === 'earning'
                      ? 'bg-emerald-50 text-emerald-700 dark:bg-emerald-950/30 dark:text-emerald-400 border border-emerald-200 dark:border-emerald-800'
                      : 'bg-rose-50 text-rose-700 dark:bg-rose-950/30 dark:text-rose-400 border border-rose-200 dark:border-rose-800'
                  "
                >
                  <i :class="run.kind === 'earning' ? 'mdi mdi-plus-circle-outline mr-1' : 'mdi mdi-minus-circle-outline mr-1'"></i>
                  {{ run.kind === 'earning' ? 'Earning' : 'Deduction' }}
                </span>
                <span class="text-[10px] text-slate-400 font-medium">
                  {{ run.mode === 'fixed' ? 'Fixed (All)' : 'Per Employee' }}
                </span>
              </div>
            </td>

            <!-- Headcount -->
            <td class="py-3.5 px-4 text-center font-medium text-slate-700 dark:text-slate-300">
              <div class="inline-flex items-center gap-1.5 px-2.5 py-1 bg-slate-100 dark:bg-slate-700/60 rounded-lg text-xs font-bold">
                <i class="mdi mdi-account-group text-slate-400"></i>
                <span>{{ run.headcount }} emp</span>
              </div>
            </td>

            <!-- Total Amount -->
            <td class="py-3.5 px-4 text-right">
              <div class="font-bold text-slate-900 dark:text-white font-mono text-sm">
                {{ formatCurrency(run.total_amount) }}
              </div>
            </td>

            <!-- Status Badge -->
            <td class="py-3.5 px-4 text-center">
              <StatusBadge
                :status="Number(run.status) === 1 ? 'Approved' : 'Draft'"
                :customLabel="Number(run.status) === 1 ? 'Posted' : 'Draft'"
              />
            </td>

            <!-- Actions -->
            <td class="py-3.5 px-4 text-center">
              <div class="flex items-center justify-center gap-1">
                <!-- View Details -->
                <button
                  @click="$emit('view', run)"
                  title="View Details"
                  class="p-1.5 rounded-lg text-slate-500 hover:text-cyan-600 hover:bg-slate-100 dark:hover:bg-slate-700 dark:hover:text-cyan-400 transition-colors cursor-pointer"
                >
                  <i class="mdi mdi-eye-outline text-base"></i>
                </button>

                <!-- Edit -->
                <button
                  @click="$emit('edit', run)"
                  title="Edit Run"
                  class="p-1.5 rounded-lg text-slate-500 hover:text-amber-600 hover:bg-slate-100 dark:hover:bg-slate-700 dark:hover:text-amber-400 transition-colors cursor-pointer"
                >
                  <i class="mdi mdi-pencil-outline text-base"></i>
                </button>

                <!-- Post (Draft only) -->
                <button
                  v-if="Number(run.status) === 0"
                  @click="$emit('post', run)"
                  title="Post to Payroll"
                  class="p-1.5 rounded-lg text-slate-500 hover:text-emerald-600 hover:bg-slate-100 dark:hover:bg-slate-700 dark:hover:text-emerald-400 transition-colors cursor-pointer"
                >
                  <i class="mdi mdi-check-circle-outline text-base"></i>
                </button>

                <!-- Delete -->
                <button
                  @click="$emit('delete', run)"
                  title="Delete Run"
                  class="p-1.5 rounded-lg text-slate-500 hover:text-rose-600 hover:bg-slate-100 dark:hover:bg-slate-700 dark:hover:text-rose-400 transition-colors cursor-pointer"
                >
                  <i class="mdi mdi-trash-can-outline text-base"></i>
                </button>
              </div>
            </td>
          </tr>
        </tbody>
      </table>
    </div>

    <!-- Empty State -->
    <EmptyState
      v-else
      title="No Bonus Runs Found"
      description="No bonus or special pay runs match your filter parameters. Click 'Create Bonus Run' to set up a new incentive."
      icon="mdi-gift-outline"
    />
  </div>
</template>

<script setup lang="ts">
import type { BonusRun } from '../types/types.bonus_special';
import { formatCurrency } from '@/src/utils/currency';
import StatusBadge from '@/src/components/StatusBadge.vue';

defineProps<{
  runs: BonusRun[];
  isLoading: boolean;
}>();

defineEmits<{
  (e: 'view', run: BonusRun): void;
  (e: 'edit', run: BonusRun): void;
  (e: 'post', run: BonusRun): void;
  (e: 'delete', run: BonusRun): void;
}>();
</script>
