<template>
  <Modal
    :show="show"
    dialogClass="max-w-3xl"
    @update:show="$emit('update:show', $event)"
  >
    <div v-if="run" class="flex flex-col bg-white dark:bg-slate-900 rounded-2xl overflow-hidden shadow-2xl">
      <!-- Header -->
      <div class="px-6 py-4 bg-gradient-to-r from-slate-900 via-slate-800 to-cyan-950 text-white flex items-center justify-between border-b border-slate-700">
        <div class="flex items-center gap-3">
          <div class="w-10 h-10 rounded-xl bg-cyan-500/20 border border-cyan-500/30 flex items-center justify-center text-cyan-400">
            <i class="mdi mdi-clipboard-text-outline text-xl"></i>
          </div>
          <div>
            <div class="flex items-center gap-2">
              <h3 class="text-lg font-bold">{{ run.name }}</h3>
              <span
                class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold"
                :class="
                  run.status === 1
                    ? 'bg-emerald-500/20 text-emerald-300 border border-emerald-500/30'
                    : 'bg-amber-500/20 text-amber-300 border border-amber-500/30'
                "
              >
                {{ run.status === 1 ? 'Posted' : 'Draft' }}
              </span>
            </div>
            <p class="text-xs text-slate-300 flex items-center gap-2 mt-0.5">
              <span><i class="mdi mdi-calendar-range mr-1"></i>{{ run.payperiod_name }}</span>
              <span>•</span>
              <span><i class="mdi mdi-tag-outline mr-1"></i>{{ run.transtype_name }} ({{ run.transtype_code }})</span>
            </p>
          </div>
        </div>

        <button
          @click="$emit('update:show', false)"
          class="text-slate-400 hover:text-white p-1 rounded-lg hover:bg-white/10 transition-colors"
        >
          <i class="mdi mdi-close text-2xl"></i>
        </button>
      </div>

      <!-- Content Body -->
      <div class="p-6 overflow-y-auto max-h-[calc(80vh-100px)] flex flex-col gap-6">
        <!-- Stats Row -->
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
          <div class="bg-slate-50 dark:bg-slate-800 p-3 rounded-xl border border-slate-200 dark:border-slate-700">
            <span class="text-xs text-slate-500 dark:text-slate-400 font-medium">Total Run Amount</span>
            <div class="text-base font-bold font-mono text-slate-900 dark:text-white mt-1">
              {{ formatCurrency(run.total_amount) }}
            </div>
          </div>

          <div class="bg-slate-50 dark:bg-slate-800 p-3 rounded-xl border border-slate-200 dark:border-slate-700">
            <span class="text-xs text-slate-500 dark:text-slate-400 font-medium">Headcount</span>
            <div class="text-base font-bold text-slate-900 dark:text-white mt-1 flex items-center gap-1">
              <i class="mdi mdi-account-group text-slate-400"></i>
              {{ run.headcount }} Employees
            </div>
          </div>

          <div class="bg-slate-50 dark:bg-slate-800 p-3 rounded-xl border border-slate-200 dark:border-slate-700">
            <span class="text-xs text-slate-500 dark:text-slate-400 font-medium">Transaction Kind</span>
            <div class="mt-1">
              <span
                class="inline-flex items-center px-2 py-0.5 rounded-md text-xs font-bold"
                :class="
                  run.kind === 'earning'
                    ? 'bg-emerald-100 text-emerald-800 dark:bg-emerald-950 dark:text-emerald-300'
                    : 'bg-rose-100 text-rose-800 dark:bg-rose-950 dark:text-rose-300'
                "
              >
                {{ run.kind.toUpperCase() }}
              </span>
            </div>
          </div>

          <div class="bg-slate-50 dark:bg-slate-800 p-3 rounded-xl border border-slate-200 dark:border-slate-700">
            <span class="text-xs text-slate-500 dark:text-slate-400 font-medium">Distribution Mode</span>
            <div class="text-xs font-semibold text-slate-800 dark:text-slate-200 mt-1 capitalize">
              {{ run.mode === 'fixed' ? 'Fixed (Uniform)' : 'Per Employee (Custom)' }}
            </div>
          </div>
        </div>

        <!-- Breakdown Table -->
        <div>
          <h4 class="text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-2 flex items-center justify-between">
            <span>Per-Employee Payroll Entry Allocations</span>
            <span class="text-slate-400 font-normal">source: bonus (ref #{{ run.id }})</span>
          </h4>

          <div class="rounded-xl border border-slate-200 dark:border-slate-700 overflow-hidden">
            <table class="w-full text-left border-collapse text-xs">
              <thead class="bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 font-semibold border-b border-slate-200 dark:border-slate-700">
                <tr>
                  <th class="p-3">Employee ID & Name</th>
                  <th class="p-3">Department</th>
                  <th class="p-3">Position</th>
                  <th class="p-3 text-right">Bonus Amount (₱)</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-slate-100 dark:divide-slate-800 bg-white dark:bg-slate-900">
                <tr
                  v-for="entry in entries"
                  :key="entry.id"
                  class="hover:bg-slate-50 dark:hover:bg-slate-800/50"
                >
                  <td class="p-3">
                    <div class="font-semibold text-slate-900 dark:text-white">{{ entry.employee_name }}</div>
                    <div class="text-[11px] font-mono text-slate-400">{{ entry.empid }}</div>
                  </td>
                  <td class="p-3 text-slate-700 dark:text-slate-300">{{ entry.department }}</td>
                  <td class="p-3 text-slate-500 dark:text-slate-400">{{ entry.position }}</td>
                  <td class="p-3 text-right font-mono font-bold text-slate-900 dark:text-white text-sm">
                    {{ formatCurrency(entry.amount) }}
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>

      <!-- Footer -->
      <div class="px-6 py-4 bg-slate-50 dark:bg-slate-800/80 border-t border-slate-200 dark:border-slate-700 flex items-center justify-between">
        <div class="text-xs text-slate-400">
          Created by: {{ run.created_by_name || 'System' }} on {{ run.created_at }}
        </div>
        <button
          @click="$emit('update:show', false)"
          class="px-4 py-2 text-xs font-semibold bg-slate-800 hover:bg-slate-900 text-white dark:bg-slate-700 dark:hover:bg-slate-600 rounded-lg transition-colors"
        >
          Close
        </button>
      </div>
    </div>
  </Modal>
</template>

<script setup lang="ts">
import Modal from '@/src/components/Modal.vue';
import type { BonusRun, BonusRunEntry } from '../types/types.bonus_special';
import { formatCurrency } from '@/src/utils/currency';

defineProps<{
  show: boolean;
  run: BonusRun | null;
  entries: BonusRunEntry[];
}>();

defineEmits<{
  (e: 'update:show', val: boolean): void;
}>();
</script>
