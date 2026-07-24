<template>
  <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm p-5 space-y-4">
    <!-- Card Header -->
    <div class="flex items-center gap-2.5 pb-3 border-b border-slate-100 dark:border-slate-700/80">
      <div class="w-9 h-9 rounded-xl bg-cyan-500/10 dark:bg-cyan-500/20 text-cyan-600 dark:text-cyan-400 flex items-center justify-center shrink-0">
        <i class="mdi mdi-cash-multiple text-lg"></i>
      </div>
      <div>
        <h5 class="text-xs font-black text-slate-800 dark:text-white uppercase tracking-wider">Service Charge Pool</h5>
        <p class="text-[11px] text-slate-500 dark:text-slate-400">Collected pool for the period, distributed across eligible employees.</p>
      </div>
    </div>

    <!-- Form Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
      <!-- Pay Period -->
      <div>
        <label class="block text-[11px] font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1">
          Pay Period <span class="text-rose-500">*</span>
        </label>
        <CSelect
          :modelValue="form.idpayperiod"
          @update:modelValue="$emit('update:idpayperiod', $event ? Number($event) : undefined)"
          :options="payPeriods.map(p => ({ value: p.id, label: p.period_name + (p.is_closed ? ' (Closed)' : '') }))"
          placeholder="Select Pay Period"
        />
      </div>

      <!-- Pool Amount -->
      <div>
        <label class="block text-[11px] font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1">
          Pool Amount <span class="text-rose-500">*</span>
        </label>
        <div class="relative">
          <span class="absolute left-3 top-1/2 -translate-y-1/2 text-sm font-bold text-slate-400 pointer-events-none">₱</span>
          <input
            :value="form.pool_amount || ''"
            @input="$emit('update:pool_amount', Number(($event.target as HTMLInputElement).value) || 0)"
            type="number"
            min="0"
            step="0.01"
            placeholder="0.00"
            class="w-full pl-7 pr-3 py-2.5 text-sm font-mono font-bold bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl text-slate-900 dark:text-white focus:outline-none focus:border-cyan-500 focus:ring-4 focus:ring-cyan-500/10 transition-all"
          />
        </div>
      </div>

      <!-- Distribution Method -->
      <div>
        <label class="block text-[11px] font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1">
          Method <span class="text-rose-500">*</span>
        </label>
        <div class="flex items-center bg-slate-100 dark:bg-slate-700/60 p-1 rounded-xl">
          <button
            v-for="m in methods"
            :key="m.value"
            type="button"
            @click="$emit('update:method', m.value)"
            class="flex-1 px-2 py-1.5 text-[11px] font-semibold rounded-lg transition-all cursor-pointer"
            :class="
              form.method === m.value
                ? 'bg-white dark:bg-slate-900 text-cyan-600 dark:text-cyan-400 shadow'
                : 'text-slate-600 dark:text-slate-300 hover:text-slate-900 dark:hover:text-white'
            "
          >
            {{ m.label }}
          </button>
        </div>
      </div>

      <!-- Transaction Type -->
      <div>
        <label class="block text-[11px] font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1">
          Post Under
        </label>
        <CSelect
          :modelValue="form.idtranstype"
          @update:modelValue="$emit('update:idtranstype', $event ? Number($event) : null)"
          :options="transactionTypes.map(tt => ({ value: tt.id, label: `${tt.name} (${tt.code})` }))"
          placeholder="Earning Type"
          clearable
        />
      </div>
    </div>

    <!-- Footer: closed-period notice + distribute -->
    <div class="flex flex-col sm:flex-row items-center justify-between gap-3 pt-1">
      <div class="text-[11px] text-slate-500 dark:text-slate-400 flex items-center gap-1.5">
        <template v-if="isPeriodClosed">
          <i class="mdi mdi-lock-outline text-rose-500"></i>
          <span class="text-rose-600 dark:text-rose-400 font-semibold">Selected period is closed — distribution disabled.</span>
        </template>
        <template v-else>
          <i class="mdi mdi-information-outline text-slate-400"></i>
          <span>{{ headcount }} eligible employee(s) · total weight {{ formatWeight }}</span>
        </template>
      </div>

      <button
        type="button"
        :disabled="!canDistribute || isDistributing"
        @click="$emit('distribute')"
        class="px-5 py-2.5 text-xs font-bold rounded-xl shadow-sm transition-all flex items-center gap-2 shrink-0"
        :class="
          !canDistribute || isDistributing
            ? 'bg-slate-200 dark:bg-slate-700 text-slate-400 dark:text-slate-500 cursor-not-allowed'
            : 'bg-gradient-to-r from-cyan-600 to-sky-600 hover:from-cyan-700 hover:to-sky-700 text-white shadow-cyan-600/20 cursor-pointer'
        "
      >
        <i v-if="isDistributing" class="mdi mdi-loading mdi-spin text-base"></i>
        <i v-else class="mdi mdi-share-variant-outline text-base"></i>
        Distribute Pool
      </button>
    </div>
  </div>
</template>

<script setup lang="ts">
import { computed } from 'vue';
import type { PayPeriodOption, TransactionTypeOption, ServiceChargeMethod } from '../types/types.service_charges';

const props = defineProps<{
  form: {
    idpayperiod: number | undefined;
    idtranstype: number | null;
    pool_amount: number;
    method: ServiceChargeMethod;
  };
  payPeriods: PayPeriodOption[];
  transactionTypes: TransactionTypeOption[];
  headcount: number;
  totalWeight: number;
  isPeriodClosed: boolean;
  canDistribute: boolean;
  isDistributing: boolean;
}>();

defineEmits<{
  (e: 'update:idpayperiod', val: number | undefined): void;
  (e: 'update:idtranstype', val: number | null): void;
  (e: 'update:pool_amount', val: number): void;
  (e: 'update:method', val: ServiceChargeMethod): void;
  (e: 'distribute'): void;
}>();

const methods: { value: ServiceChargeMethod; label: string }[] = [
  { value: 'equal', label: 'Equal' },
  { value: 'points', label: 'Points' },
  { value: 'hours', label: 'Hours' },
];

const formatWeight = computed(() =>
  props.form.method === 'equal' ? `${props.headcount}` : props.totalWeight.toLocaleString('en-US')
);
</script>
