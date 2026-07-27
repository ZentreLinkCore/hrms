<template>
  <div class="w-full overflow-x-auto">
    <table class="w-full text-left border-collapse">
      <thead>
        <tr class="bg-slate-50/80 dark:bg-slate-900/50 border-b border-slate-200/60 dark:border-slate-700 text-[11px] font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">
          <th class="py-3.5 px-4">Employee</th>
          <th class="py-3.5 px-4">Transaction Item</th>
          <th class="py-3.5 px-4 text-center">Type</th>
          <th class="py-3.5 px-4 text-right">Amount</th>
          <th class="py-3.5 px-4 text-center">Frequency</th>
          <th class="py-3.5 px-4">Effective Window</th>
          <th class="py-3.5 px-4 text-center">Period Status</th>
          <th class="py-3.5 px-4 text-center">Active</th>
          <th class="py-3.5 px-4 text-center">Actions</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-slate-100 dark:divide-slate-700/60 text-xs">
        <tr
          v-for="entry in entries"
          :key="entry.id"
          class="hover:bg-slate-50/60 dark:hover:bg-slate-700/30 transition-colors"
        >
          <!-- Employee Info -->
          <td class="py-3.5 px-4">
            <div class="flex flex-col">
              <span class="font-bold text-slate-900 dark:text-slate-100">
                {{ entry.employee_name }}
              </span>
              <div class="flex items-center gap-1.5 text-[11px] text-slate-400 mt-0.5">
                <span class="font-mono bg-slate-100 dark:bg-slate-700/60 px-1.5 py-0.5 rounded text-slate-600 dark:text-slate-300 font-medium">
                  {{ entry.empid }}
                </span>
                <span>•</span>
                <span>{{ entry.department_name || 'General' }}</span>
              </div>
            </div>
          </td>

          <!-- Transaction Item -->
          <td class="py-3.5 px-4">
            <div class="flex flex-col">
              <span class="font-bold text-slate-800 dark:text-slate-200">
                {{ entry.transtype_name }}
              </span>
              <span class="text-[11px] font-mono text-cyan-600 dark:text-cyan-400 mt-0.5">
                {{ entry.transtype_code }}
              </span>
            </div>
          </td>

          <!-- Type Badge -->
          <td class="py-3.5 px-4 text-center">
            <span
              v-if="entry.kind === 'earning'"
              class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-emerald-50 dark:bg-emerald-950/50 text-emerald-700 dark:text-emerald-300 border border-emerald-200 dark:border-emerald-800"
            >
              <i class="mdi mdi-arrow-up-bold text-xs"></i>
              Earning
            </span>
            <span
              v-else
              class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-rose-50 dark:bg-rose-950/50 text-rose-700 dark:text-rose-300 border border-rose-200 dark:border-rose-800"
            >
              <i class="mdi mdi-arrow-down-bold text-xs"></i>
              Deduction
            </span>
          </td>

          <!-- Amount -->
          <td class="py-3.5 px-4 text-right font-mono font-bold text-slate-900 dark:text-slate-100 text-sm">
            {{ formatCurrency(entry.amount) }}
          </td>

          <!-- Frequency Badge -->
          <td class="py-3.5 px-4 text-center">
            <span
              v-if="entry.frequency === 'every'"
              class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-[11px] font-medium bg-blue-50 dark:bg-blue-950/50 text-blue-700 dark:text-blue-300 border border-blue-200 dark:border-blue-800"
            >
              <i class="mdi mdi-repeat text-xs"></i>
              Every Cutoff
            </span>
            <span
              v-else-if="entry.frequency === 'monthly'"
              class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-[11px] font-medium bg-purple-50 dark:bg-purple-950/50 text-purple-700 dark:text-purple-300 border border-purple-200 dark:border-purple-800"
            >
              <i class="mdi mdi-calendar-month text-xs"></i>
              Monthly
            </span>
            <span
              v-else-if="entry.frequency === 'first_half'"
              class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-[11px] font-medium bg-amber-50 dark:bg-amber-950/50 text-amber-700 dark:text-amber-300 border border-amber-200 dark:border-amber-800"
            >
              <i class="mdi mdi-numeric-1-box-outline text-xs"></i>
              1st Half Only
            </span>
            <span
              v-else-if="entry.frequency === 'second_half'"
              class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-[11px] font-medium bg-cyan-50 dark:bg-cyan-950/50 text-cyan-700 dark:text-cyan-300 border border-cyan-200 dark:border-cyan-800"
            >
              <i class="mdi mdi-numeric-2-box-outline text-xs"></i>
              2nd Half Only
            </span>
          </td>

          <!-- Effective Window -->
          <td class="py-3.5 px-4">
            <div class="flex flex-col text-[11px]">
              <div v-if="entry.start_period_name || entry.end_period_name" class="flex flex-col gap-0.5 text-slate-700 dark:text-slate-300">
                <span><span class="text-slate-400 font-medium">From:</span> {{ entry.start_period_name || 'Start' }}</span>
                <span><span class="text-slate-400 font-medium">To:</span> {{ entry.end_period_name || 'Open-ended' }}</span>
              </div>
              <span v-else class="text-slate-400 italic">Open-ended</span>
            </div>
          </td>

          <!-- Generated Status Badge -->
          <td class="py-3.5 px-4 text-center">
            <span
              v-if="entry.is_generated"
              class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-emerald-100 dark:bg-emerald-950/80 text-emerald-700 dark:text-emerald-300 border border-emerald-300 dark:border-emerald-800"
              title="Materialized in payroll_entry for this pay period"
            >
              <i class="mdi mdi-check-decagram text-xs"></i>
              Generated
            </span>
            <span
              v-else-if="entry.active === 1"
              class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-amber-50 dark:bg-amber-950/50 text-amber-700 dark:text-amber-300 border border-amber-200 dark:border-amber-800"
              title="Ready to be materialized when Generate for Period is clicked"
            >
              <i class="mdi mdi-clock-outline text-xs"></i>
              Pending
            </span>
            <span
              v-else
              class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-medium bg-slate-100 dark:bg-slate-800 text-slate-400 dark:text-slate-500 border border-slate-200 dark:border-slate-700"
            >
              <i class="mdi mdi-minus-circle-outline text-xs"></i>
              Inactive
            </span>
          </td>

          <!-- Active Switch -->
          <td class="py-3.5 px-4 text-center">
            <button
              type="button"
              @click="$emit('toggleActive', entry)"
              :class="[
                'relative inline-flex h-5 w-9 shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none',
                entry.active === 1 ? 'bg-emerald-500' : 'bg-slate-300 dark:bg-slate-600'
              ]"
            >
              <span
                :class="[
                  'pointer-events-none inline-block h-4 w-4 transform rounded-full bg-white shadow ring-0 transition duration-200 ease-in-out',
                  entry.active === 1 ? 'translate-x-4' : 'translate-x-0'
                ]"
              />
            </button>
          </td>

          <!-- Action Buttons -->
          <td class="py-3.5 px-4 text-center">
            <div class="flex items-center justify-center gap-1">
              <button
                type="button"
                @click="$emit('edit', entry)"
                class="p-1.5 rounded-lg text-slate-500 hover:text-cyan-600 hover:bg-slate-100 dark:hover:bg-slate-700 dark:hover:text-cyan-400 transition-colors cursor-pointer"
                title="Edit Recurring Entry"
              >
                <i class="mdi mdi-pencil-outline text-base"></i>
              </button>

              <button
                type="button"
                @click="$emit('delete', entry)"
                class="p-1.5 rounded-lg text-slate-500 hover:text-rose-600 hover:bg-slate-100 dark:hover:bg-slate-700 dark:hover:text-rose-400 transition-colors cursor-pointer"
                title="Delete Recurring Entry"
              >
                <i class="mdi mdi-trash-can-outline text-base"></i>
              </button>
            </div>
          </td>
        </tr>
      </tbody>
    </table>
  </div>
</template>

<script setup lang="ts">
import type { PayrollRecurringEntry } from '../types/types.recurring_entries';
import { formatCurrency } from '@/src/utils/currency';

defineProps<{
  entries: PayrollRecurringEntry[];
}>();

defineEmits<{
  (e: 'edit', entry: PayrollRecurringEntry): void;
  (e: 'delete', entry: PayrollRecurringEntry): void;
  (e: 'toggleActive', entry: PayrollRecurringEntry): void;
}>();
</script>
