<template>
  <Modal :show="show" @update:show="$emit('update:show', $event)" dialogClass="max-w-md">
    <div class="px-6 py-4 border-b border-slate-200 dark:border-slate-800 flex items-center justify-between">
      <h3 class="text-sm font-black text-slate-800 dark:text-white uppercase tracking-wider flex items-center gap-2">
        <i class="mdi mdi-square-edit-outline text-blue-600 text-lg"></i>
        Adjust Encashment Credits
      </h3>
      <button 
        @click="$emit('update:show', false)"
        class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 cursor-pointer"
      >
        <i class="mdi mdi-close text-xl"></i>
      </button>
    </div>

    <div class="px-6 py-5 space-y-4 text-xs" v-if="employee">
      <!-- Profile Header -->
      <div class="flex items-center gap-3 p-3 bg-slate-50 dark:bg-slate-900/30 rounded-xl border border-slate-200/50 dark:border-slate-800/60">
        <div class="w-8 h-8 rounded-full bg-blue-500/10 text-blue-600 dark:text-blue-400 font-extrabold flex items-center justify-center text-xs">
          {{ getInitials(employee.fullname) }}
        </div>
        <div>
          <h4 class="font-bold text-slate-850 dark:text-white">{{ employee.fullname }}</h4>
          <p class="text-[10px] font-mono text-slate-450 dark:text-slate-500 mt-0.5">{{ employee.empid }} • {{ employee.unit }}</p>
        </div>
      </div>

      <!-- Credit Input & Calculation Breakdown -->
      <div class="space-y-3">
        <div>
          <label class="block text-[10px] font-black uppercase text-slate-500 dark:text-slate-400 tracking-wider mb-1">
            Convertible Credits (Days)
          </label>
          <input
            type="number"
            step="0.5"
            min="0"
            :max="maxLimit"
            v-model.number="tempCredits"
            class="w-full rounded-xl border border-slate-200 dark:border-slate-700 p-2.5 text-xs bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-200 focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500 font-mono font-bold"
          />
        </div>

        <div class="bg-blue-500/5 dark:bg-blue-500/10 border border-blue-500/15 rounded-xl p-3.5 space-y-2">
          <div class="flex items-center justify-between text-slate-600 dark:text-slate-400">
            <span>Daily Rate (Salary / 22):</span>
            <span class="font-mono font-bold text-slate-800 dark:text-slate-200">₱{{ formatCurrency(employee.dailyRate) }}</span>
          </div>
          <div class="flex items-center justify-between text-slate-600 dark:text-slate-400">
            <span>Gross Amount:</span>
            <span class="font-mono font-bold text-slate-800 dark:text-slate-200">₱{{ formatCurrency(computedGross) }}</span>
          </div>
          <div class="flex items-center justify-between text-rose-500">
            <span>Withholding Tax (10% if > ₱10k):</span>
            <span class="font-mono font-bold">- ₱{{ formatCurrency(computedTax) }}</span>
          </div>
          <div class="flex items-center justify-between pt-2 border-t border-blue-500/20 text-blue-700 dark:text-blue-300">
            <span class="font-black uppercase text-[10px]">Net Payout:</span>
            <span class="font-mono font-black text-sm text-blue-600 dark:text-blue-400">₱{{ formatCurrency(computedNet) }}</span>
          </div>
        </div>
      </div>

      <!-- Action Buttons -->
      <div class="pt-3 border-t border-slate-200 dark:border-slate-800 flex items-center justify-end gap-2">
        <button
          @click="$emit('update:show', false)"
          class="px-4 py-2 text-xs font-bold text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 rounded-lg transition-colors border border-slate-200 dark:border-slate-700 cursor-pointer"
        >
          Cancel
        </button>
        <button
          @click="saveAdjustment"
          class="px-4 py-2 text-xs font-bold bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition-colors shadow-xs cursor-pointer inline-flex items-center gap-1"
        >
          <i class="mdi mdi-check-circle-outline"></i>
          <span>Save Adjustment</span>
        </button>
      </div>
    </div>
  </Modal>
</template>

<script setup>
import { ref, computed, watch } from 'vue';
import Modal from '@/src/components/Modal.vue';

const props = defineProps({
  show: { type: Boolean, required: true },
  employee: { type: Object, default: null },
  activePeriod: { type: Object, required: true }
});

const emit = defineEmits(['update:show', 'save']);

const tempCredits = ref(5.0);

watch(() => props.employee, (newEmp) => {
  if (newEmp) {
    tempCredits.value = newEmp.creditsToConvert || 5.0;
  }
}, { immediate: true });

const maxLimit = computed(() => props.activePeriod?.maxConvertibleCredits || 15.0);

const computedGross = computed(() => {
  if (!props.employee) return 0;
  return tempCredits.value * (props.employee.dailyRate || 0);
});

const computedTax = computed(() => {
  const gross = computedGross.value;
  return gross > 10000 ? gross * 0.10 : 0;
});

const computedNet = computed(() => {
  return computedGross.value - computedTax.value;
});

function saveAdjustment() {
  if (!props.employee) return;
  emit('save', {
    empid: props.employee.empid,
    creditsToConvert: tempCredits.value,
    grossAmount: computedGross.value,
    deductions: computedTax.value,
    netAmount: computedNet.value
  });
  emit('update:show', false);
}

function getInitials(name) {
  if (!name) return '';
  return name.split(' ').map(n => n[0]).join('').slice(0, 2);
}

function formatCurrency(val) {
  if (val === undefined || isNaN(val)) return '0.00';
  return parseFloat(val).toLocaleString(undefined, {
    minimumFractionDigits: 2,
    maximumFractionDigits: 2
  });
}
</script>
