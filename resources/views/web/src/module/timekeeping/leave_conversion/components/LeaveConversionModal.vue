<template>
  <Modal :show="show" @update:show="$emit('update:show', $event)" dialogClass="max-w-xl">
    <div class="px-6 py-4 border-b border-slate-200 dark:border-slate-800 flex items-center justify-between">
      <h3 class="text-sm font-black text-slate-800 dark:text-white uppercase tracking-wider flex items-center gap-2">
        <i class="mdi mdi-swap-horizontal-bold text-blue-600 text-lg"></i>
        New Leave Conversion
      </h3>
      <button 
        @click="$emit('update:show', false)"
        class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 cursor-pointer"
      >
        <i class="mdi mdi-close text-xl"></i>
      </button>
    </div>

    <form @submit.prevent="$emit('submit')" class="px-6 py-5 space-y-5 text-xs">
      <!-- Active Conversion Period Alert Banner -->
      <div 
        class="p-3.5 rounded-xl border flex items-center justify-between gap-3"
        :class="activePeriod.status === 'Open'
          ? 'bg-blue-500/5 dark:bg-blue-500/10 border-blue-500/20 text-blue-800 dark:text-blue-300'
          : 'bg-rose-500/5 dark:bg-rose-500/10 border-rose-500/20 text-rose-800 dark:text-rose-300'"
      >
        <div class="flex items-center gap-2.5">
          <i :class="activePeriod.status === 'Open' ? 'mdi mdi-calendar-check text-base text-blue-600' : 'mdi mdi-alert-circle text-base text-rose-600'"></i>
          <div>
            <p class="font-bold text-[11px]">{{ activePeriod.title }}</p>
            <p class="text-[10px] opacity-80 mt-0.5">Active Period Range: {{ activePeriod.range }}</p>
          </div>
        </div>
        <span 
          class="px-2 py-0.5 rounded-full text-[8px] font-black uppercase tracking-wider border shrink-0"
          :class="activePeriod.status === 'Open' ? 'bg-emerald-500/10 text-emerald-600 border-emerald-500/20' : 'bg-rose-500/10 text-rose-600 border-rose-500/20'"
        >
          {{ activePeriod.status }}
        </span>
      </div>

      <!-- Employee Select -->
      <div>
        <label class="block text-[10px] font-black uppercase text-slate-500 dark:text-slate-400 tracking-wider mb-1.5">
          Select Employee <span class="text-rose-500">*</span>
        </label>
        <select
          v-model="form.empid"
          class="w-full rounded-xl border border-slate-200 dark:border-slate-700 p-2.5 text-xs bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-200 focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500"
          required
        >
          <option v-for="emp in allEmployees" :key="emp.empid" :value="emp.empid">
            {{ emp.fullname }} ({{ emp.empid }}) — {{ emp.unit }}
          </option>
        </select>
      </div>

      <!-- Leave Type Selection & Credits Input -->
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
          <label class="block text-[10px] font-black uppercase text-slate-500 dark:text-slate-400 tracking-wider mb-1.5">
            Leave Credit Type <span class="text-rose-500">*</span>
          </label>
          <select
            v-model="form.leaveType"
            class="w-full rounded-xl border border-slate-200 dark:border-slate-700 p-2.5 text-xs bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-200 focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500"
            required
          >
            <option value="Vacation Leave">Vacation Leave (VL)</option>
            <option value="Sick Leave">Sick Leave (SL)</option>
          </select>
        </div>

        <div>
          <label class="block text-[10px] font-black uppercase text-slate-500 dark:text-slate-400 tracking-wider mb-1.5">
            Credits to Convert <span class="text-rose-500">*</span>
          </label>
          <input
            v-model.number="form.creditsToConvert"
            type="number"
            step="0.5"
            min="0.5"
            :max="convertibleLimit"
            class="w-full rounded-xl border border-slate-200 dark:border-slate-700 p-2.5 text-xs bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-200 focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500 font-mono font-bold"
            required
          />
        </div>
      </div>

      <!-- Leave Balance Audit Box -->
      <div class="bg-slate-50 dark:bg-slate-900/40 rounded-xl p-4 border border-slate-200/50 dark:border-slate-800 space-y-2 text-[11px]">
        <div class="flex items-center justify-between text-slate-600 dark:text-slate-400">
          <span>Available Leave Balance:</span>
          <span class="font-mono font-bold text-slate-800 dark:text-slate-200">{{ availableBalance.toFixed(1) }} Days</span>
        </div>
        <div class="flex items-center justify-between text-slate-600 dark:text-slate-400">
          <span>Required Minimum Retention:</span>
          <span class="font-mono font-bold text-slate-800 dark:text-slate-200">{{ activePeriod.minLeaveRetain.toFixed(1) }} Days</span>
        </div>
        <div class="flex items-center justify-between text-blue-600 dark:text-blue-400 pt-1 border-t border-dashed border-slate-200 dark:border-slate-800">
          <span class="font-bold">Max Convertible Credit Limit:</span>
          <span class="font-mono font-black text-xs">{{ convertibleLimit.toFixed(1) }} Days</span>
        </div>
      </div>

      <!-- Financial Calculation Audit Card -->
      <div class="bg-blue-500/5 dark:bg-blue-500/10 border border-blue-500/15 rounded-xl p-4 space-y-2">
        <span class="text-[9px] uppercase font-black text-blue-600 dark:text-blue-400 tracking-wider block">Financial Audit Computation</span>
        
        <div class="flex items-center justify-between text-slate-600 dark:text-slate-400">
          <span>Employee Daily Rate (Salary / 22):</span>
          <span class="font-mono font-bold text-slate-800 dark:text-slate-200">₱{{ formatCurrency(selectedEmpRate) }}</span>
        </div>
        <div class="flex items-center justify-between text-slate-600 dark:text-slate-400">
          <span>Gross Payout (Credits × Daily Rate):</span>
          <span class="font-mono font-bold text-slate-800 dark:text-slate-200">₱{{ formatCurrency(formGrossAmount) }}</span>
        </div>
        <div class="flex items-center justify-between text-rose-500">
          <span>Withholding Tax (10% if > ₱10,000):</span>
          <span class="font-mono font-bold">- ₱{{ formatCurrency(formTaxDeduction) }}</span>
        </div>
        <div class="flex items-center justify-between pt-2 border-t border-blue-500/20 text-blue-700 dark:text-blue-300">
          <span class="font-black uppercase tracking-wider text-[10px]">Net Payout Amount:</span>
          <span class="font-mono font-black text-sm text-blue-600 dark:text-blue-400">₱{{ formatCurrency(formNetAmount) }}</span>
        </div>
      </div>

      <!-- Filing Remarks -->
      <div>
        <label class="block text-[10px] font-black uppercase text-slate-500 dark:text-slate-400 tracking-wider mb-1.5">
          Remarks / Conversion Notes
        </label>
        <textarea
          v-model="form.remarks"
          rows="2"
          placeholder="Provide optional notes or comments..."
          class="w-full rounded-xl border border-slate-200 dark:border-slate-700 p-2.5 text-xs bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-200 focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500"
        ></textarea>
      </div>

      <!-- Action Buttons -->
      <div class="pt-3 border-t border-slate-200 dark:border-slate-800 flex items-center justify-end gap-2">
        <button
          type="button"
          @click="$emit('update:show', false)"
          class="px-4 py-2 text-xs font-bold text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 rounded-lg transition-colors border border-slate-200 dark:border-slate-700 cursor-pointer"
          :disabled="isActionLoading"
        >
          Cancel
        </button>
        <button
          type="submit"
          class="px-4 py-2 text-xs font-bold bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition-colors shadow-xs cursor-pointer disabled:opacity-50 inline-flex items-center gap-1.5"
          :disabled="isActionLoading || activePeriod.status === 'Closed'"
        >
          <i class="mdi mdi-check-circle-outline"></i>
          <span>Save Conversion</span>
        </button>
      </div>
    </form>
  </Modal>
</template>

<script setup>
import { computed } from 'vue';
import Modal from '@/src/components/Modal.vue';

const props = defineProps({
  show: { type: Boolean, required: true },
  form: { type: Object, required: true },
  allEmployees: { type: Array, required: true },
  activePeriod: { type: Object, required: true },
  isActionLoading: { type: Boolean, default: false },
  availableBalance: { type: Number, default: 0 },
  convertibleLimit: { type: Number, default: 0 },
  formGrossAmount: { type: Number, default: 0 },
  formTaxDeduction: { type: Number, default: 0 },
  formNetAmount: { type: Number, default: 0 }
});

defineEmits(['update:show', 'submit']);

const selectedEmpRate = computed(() => {
  const emp = props.allEmployees.find(e => e.empid === props.form.empid);
  return emp ? emp.dailyRate : 1850.50;
});

function formatCurrency(val) {
  if (val === undefined || isNaN(val)) return '0.00';
  return parseFloat(val).toLocaleString(undefined, {
    minimumFractionDigits: 2,
    maximumFractionDigits: 2
  });
}
</script>
