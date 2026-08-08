<template>
  <Modal :show="show" dialog-class="max-w-2xl" @update:show="$emit('update:show', $event)">
    <div class="px-6 py-4 border-b border-slate-200 dark:border-slate-800 flex items-center justify-between">
      <h3 class="text-base font-bold text-slate-900 dark:text-white flex items-center gap-2">
        <i class="mdi mdi-cash-multiple text-amber-500"></i>
        Compensation & Other Benefits
      </h3>
      <button @click="$emit('update:show', false)" class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 transition-colors p-1 rounded-full hover:bg-slate-100 dark:hover:bg-slate-800">
        <i class="mdi mdi-close text-xl"></i>
      </button>
    </div>

    <div class="p-6 space-y-6">
      <!-- Compensation Overview -->
      <div>
        <h4 class="text-xs font-bold uppercase tracking-wider text-slate-400 dark:text-slate-500 mb-3 flex items-center gap-1.5">
          <i class="mdi mdi-currency-php"></i>
          Compensation Structure
        </h4>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <div class="p-4 rounded-xl bg-amber-50/60 dark:bg-amber-950/30 border border-amber-200/60 dark:border-amber-900/50">
            <span class="text-xs font-medium text-amber-700 dark:text-amber-400">Monthly Base Salary</span>
            <div class="text-xl font-extrabold text-amber-900 dark:text-amber-200 mt-1 font-mono">
              ₱{{ formatCurrency(user.salary) }}
            </div>
          </div>

          <div class="p-4 rounded-xl bg-slate-50 dark:bg-slate-800/60 border border-slate-200/60 dark:border-slate-700">
            <span class="text-xs font-medium text-slate-400 dark:text-slate-500">Bank Account #</span>
            <div class="text-base font-bold text-slate-800 dark:text-slate-200 mt-1 font-mono">
              {{ user.bank_acc_no || 'N/A' }}
            </div>
          </div>

          <div class="p-4 rounded-xl bg-slate-50 dark:bg-slate-800/60 border border-slate-200/60 dark:border-slate-700">
            <span class="text-xs font-medium text-slate-400 dark:text-slate-500">Pay Group</span>
            <div class="text-sm font-semibold text-slate-800 dark:text-slate-200 mt-1">
              {{ user.paygroupname || 'N/A' }}
            </div>
          </div>

          <div class="p-4 rounded-xl bg-slate-50 dark:bg-slate-800/60 border border-slate-200/60 dark:border-slate-700">
            <span class="text-xs font-medium text-slate-400 dark:text-slate-500">Working Days / Month Factor</span>
            <div class="text-sm font-semibold text-slate-800 dark:text-slate-200 mt-1">
              {{ user.daysmonth || '21.75' }} days
            </div>
          </div>
        </div>
      </div>

      <hr class="border-slate-200 dark:border-slate-800" />

      <!-- Allowances & Benefits Breakdown -->
      <div>
        <h4 class="text-xs font-bold uppercase tracking-wider text-slate-400 dark:text-slate-500 mb-3 flex items-center gap-1.5">
          <i class="mdi mdi-gift-outline"></i>
          Assigned Allowances & Benefits
        </h4>

        <div v-if="!allowance.data || allowance.data.length === 0" class="text-center py-6 text-slate-400 text-xs">
          No additional allowances or benefits assigned.
        </div>

        <div v-else class="grid grid-cols-1 sm:grid-cols-2 gap-3">
          <div
            v-for="allw in allowance.data"
            :key="allw.idtype"
            class="p-3.5 rounded-xl border border-slate-200/60 dark:border-slate-700 bg-white dark:bg-slate-800/80 shadow-2xs"
          >
            <div class="text-xs font-bold text-slate-800 dark:text-slate-200 flex items-center justify-between">
              <span>{{ allw.type }}</span>
              <span class="font-mono text-emerald-600 dark:text-emerald-400 font-extrabold">₱{{ formatCurrency(allw.amount) }}</span>
            </div>
            <div class="mt-2 text-[11px] text-slate-500 dark:text-slate-400 flex items-center justify-between">
              <span>Method: <strong>{{ allw.method }}</strong></span>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="px-6 py-4 border-t border-slate-200 dark:border-slate-800 flex items-center justify-end bg-slate-50 dark:bg-slate-800/50">
      <button
        type="button"
        @click="$emit('update:show', false)"
        class="px-4 py-2 text-xs font-semibold text-slate-700 dark:text-slate-300 hover:bg-slate-200 dark:hover:bg-slate-700 rounded-xl transition-colors"
      >
        Close
      </button>
    </div>
  </Modal>
</template>

<script setup lang="ts">
import Modal from '@/src/components/Modal.vue';
import type { UserProfile, AllowanceData } from '../../types/employee_details.types';

defineProps<{
  show: boolean;
  user: UserProfile;
  allowance: AllowanceData;
}>();

defineEmits<{
  (e: 'update:show', value: boolean): void;
}>();

function formatCurrency(val?: number): string {
  if (val === null || val === undefined) return '0.00';
  const num = Number(val);
  return isNaN(num) ? '0.00' : num.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
}
</script>
