<template>
  <div class="rounded-2xl border border-slate-200/60 dark:border-slate-700 bg-white dark:bg-slate-800 p-5 shadow-sm space-y-4">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-3 border-b border-slate-100 dark:border-slate-700/60">
      <div class="flex items-center gap-2.5">
        <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-cyan-50 dark:bg-cyan-950/60 text-cyan-600 dark:text-cyan-400">
          <i class="mdi mdi-calculator text-xl"></i>
        </div>
        <div>
          <h3 class="text-sm font-bold text-slate-900 dark:text-white">Pag-IBIG Contribution Simulator & Calculator</h3>
          <p class="text-xs text-slate-500 dark:text-slate-400">Simulate monthly basic salary & optional voluntary employee savings top-up</p>
        </div>
      </div>
      <span class="inline-flex items-center gap-1 text-xs font-semibold text-cyan-600 dark:text-cyan-400 bg-cyan-50 dark:bg-cyan-950/50 px-2.5 py-1 rounded-lg border border-cyan-200/50 dark:border-cyan-800/50">
        <i class="mdi mdi-flash-outline"></i> Instant Evaluation
      </span>
    </div>

    <!-- Inputs Row -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 items-end">
      <!-- Monthly Salary Input -->
      <div>
        <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1.5">
          Monthly Compensation (Basic Salary)
        </label>
        <div class="relative rounded-xl shadow-sm">
          <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
            <span class="text-slate-400 font-bold text-xs">₱</span>
          </div>
          <input
            type="number"
            min="0"
            step="500"
            :value="testSalary"
            @input="$emit('update:testSalary', Number(($event.target as HTMLInputElement).value))"
            class="block w-full rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900/60 pl-8 pr-3 py-2 text-xs font-bold font-mono text-slate-900 dark:text-white focus:border-cyan-500 focus:outline-none focus:ring-1 focus:ring-cyan-500"
            placeholder="e.g. 25000"
          />
        </div>
      </div>

      <!-- Voluntary EE Top-up Input -->
      <div>
        <label class="flex items-center justify-between text-xs font-bold text-slate-700 dark:text-slate-300 mb-1.5">
          <span>Voluntary EE Top-up</span>
          <span class="text-[10px] text-slate-400 font-normal">(Optional EE Savings)</span>
        </label>
        <div class="relative rounded-xl shadow-sm">
          <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
            <span class="text-slate-400 font-bold text-xs">₱</span>
          </div>
          <input
            type="number"
            min="0"
            step="100"
            :value="voluntaryEe"
            @input="$emit('update:voluntaryEe', Number(($event.target as HTMLInputElement).value))"
            class="block w-full rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900/60 pl-8 pr-3 py-2 text-xs font-bold font-mono text-slate-900 dark:text-white focus:border-cyan-500 focus:outline-none focus:ring-1 focus:ring-cyan-500"
            placeholder="e.g. 300"
          />
        </div>
      </div>

      <!-- Calculate Button -->
      <div>
        <button
          type="button"
          @click="$emit('calculate')"
          :disabled="isCalculating"
          class="w-full inline-flex items-center justify-center gap-2 rounded-xl bg-cyan-600 hover:bg-cyan-500 active:bg-cyan-700 text-white px-4 py-2 text-xs font-bold shadow-sm transition-all cursor-pointer disabled:opacity-50"
        >
          <i v-if="isCalculating" class="mdi mdi-loading mdi-spin text-sm"></i>
          <i v-else class="mdi mdi-calculator-variant text-sm"></i>
          Calculate Breakdown
        </button>
      </div>
    </div>

    <!-- Calculation Results Breakdown Card -->
    <div v-if="lookupResult" class="rounded-xl border border-cyan-200/60 dark:border-cyan-900/50 bg-gradient-to-br from-cyan-50/50 via-white to-sky-50/30 dark:from-cyan-950/30 dark:via-slate-800 dark:to-slate-800 p-4 space-y-3">
      <div class="flex items-center justify-between text-xs pb-2 border-b border-cyan-100 dark:border-cyan-900/40">
        <span class="font-semibold text-slate-600 dark:text-slate-400">Rule Applied:</span>
        <span class="font-bold text-cyan-700 dark:text-cyan-300">{{ lookupResult.rule_applied }}</span>
      </div>

      <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 text-xs">
        <div>
          <span class="block text-[11px] text-slate-500 dark:text-slate-400">Salary Basis</span>
          <span class="font-bold font-mono text-slate-900 dark:text-white text-sm">₱{{ lookupResult.salary_basis.toLocaleString(undefined, { minimumFractionDigits: 2 }) }}</span>
        </div>
        <div>
          <span class="block text-[11px] text-slate-500 dark:text-slate-400">Employee Share (EE)</span>
          <span class="font-bold font-mono text-cyan-600 dark:text-cyan-400 text-sm">₱{{ lookupResult.total_ee.toLocaleString(undefined, { minimumFractionDigits: 2 }) }}</span>
          <span v-if="lookupResult.voluntary_ee > 0" class="block text-[10px] text-slate-400">
            (₱{{ lookupResult.mandatory_ee }} + ₱{{ lookupResult.voluntary_ee }} top-up)
          </span>
        </div>
        <div>
          <span class="block text-[11px] text-slate-500 dark:text-slate-400">Employer Share (ER)</span>
          <span class="font-bold font-mono text-indigo-600 dark:text-indigo-400 text-sm">₱{{ lookupResult.total_er.toLocaleString(undefined, { minimumFractionDigits: 2 }) }}</span>
          <span class="block text-[10px] text-slate-400">(2.0% Capped @ ₱200)</span>
        </div>
        <div>
          <span class="block text-[11px] text-slate-500 dark:text-slate-400">Total Contribution</span>
          <span class="font-bold font-mono text-emerald-600 dark:text-emerald-400 text-sm">₱{{ lookupResult.total_contribution.toLocaleString(undefined, { minimumFractionDigits: 2 }) }}</span>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import type { PagibigLookupResult } from '../types/types.pagibig_contribution';

defineProps<{
  testSalary: number;
  voluntaryEe: number;
  lookupResult: PagibigLookupResult | null;
  isCalculating: boolean;
}>();

defineEmits(['update:testSalary', 'update:voluntaryEe', 'calculate']);
</script>
