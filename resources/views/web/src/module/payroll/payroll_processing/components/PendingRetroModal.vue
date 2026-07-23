<template>
  <Modal :show="show" @update:show="$emit('dismiss')" dialog-class="max-w-lg">
    <div class="flex flex-col p-6 space-y-5">
      <!-- Header -->
      <div class="flex items-start gap-3">
        <div class="w-10 h-10 rounded-xl bg-amber-500/10 text-amber-600 dark:text-amber-400 flex items-center justify-center shrink-0">
          <i class="mdi mdi-cash-clock text-xl"></i>
        </div>
        <div>
          <h4 class="text-sm font-black text-slate-900 dark:text-white uppercase tracking-wider">
            Retro Adjustment Pending
          </h4>
          <p class="text-[11px] text-slate-450 font-bold uppercase tracking-wider mt-0.5">
            {{ employees.length }} employee{{ employees.length === 1 ? '' : 's' }} need finalizing
          </p>
        </div>
      </div>

      <!-- Body -->
      <p class="text-xs text-slate-500 dark:text-slate-400 leading-relaxed">
        The regular run was computed at the old rate. A salary raise took effect within
        this cutoff for the employees below. Process the retro differential now to fold it
        into the payroll and finalize the register.
      </p>

      <!-- Affected list -->
      <div class="rounded-xl border border-slate-200/70 dark:border-slate-700/70 divide-y divide-slate-100 dark:divide-slate-700/60 max-h-56 overflow-y-auto">
        <div
          v-for="emp in employees"
          :key="emp.empid"
          class="flex justify-between items-center px-4 py-2.5 text-xs"
        >
          <div class="min-w-0">
            <p class="font-bold text-slate-750 dark:text-slate-200 truncate">{{ emp.fullname }}</p>
            <p class="text-[10px] text-slate-400 font-medium">{{ emp.empid }} · eff. {{ emp.effective_date }}</p>
          </div>
          <span class="font-mono font-bold text-amber-600 dark:text-amber-400 shrink-0 ml-3">
            {{ formatCurrency(retroAmount(emp)) }}
          </span>
        </div>
      </div>

      <!-- Total -->
      <div class="flex justify-between items-center pt-1 text-xs font-bold">
        <span class="uppercase tracking-wider text-slate-700 dark:text-slate-350">Total Retro</span>
        <span class="font-mono text-sm text-amber-650 dark:text-amber-400">{{ formatCurrency(totalRetro) }}</span>
      </div>

      <!-- Footer -->
      <div class="flex justify-end items-center gap-3 pt-2">
        <button
          type="button"
          :disabled="processing"
          class="px-4 py-2 border border-slate-200 dark:border-slate-700 rounded-xl text-xs font-bold text-slate-650 dark:text-slate-200 hover:bg-slate-50 dark:hover:bg-slate-800 transition-colors cursor-pointer disabled:opacity-50"
          @click="$emit('dismiss')"
        >
          Later
        </button>
        <button
          type="button"
          class="px-4 py-2 rounded-xl text-xs font-bold text-white bg-linear-to-r from-amber-600 to-orange-500 hover:opacity-90 transition-opacity cursor-pointer flex items-center gap-2"
          @click="$emit('process')"
        >
          <i class="mdi mdi-arrow-right-circle-outline text-sm"></i>
          Review &amp; Process
        </button>
      </div>
    </div>
  </Modal>
</template>

<script setup>
import { computed } from "vue";
import Modal from "@/src/components/Modal.vue";
import { formatCurrency } from "@/src/utils/currency";

const props = defineProps({
  show: { type: Boolean, required: true, default: false },
  employees: { type: Array, required: false, default: () => [] }
});

defineEmits(["process", "dismiss"]);

// Sum the per-employee retro breakdown (amount_owed across affected periods).
const retroAmount = (emp) =>
  (emp.breakdown || []).reduce((sum, r) => sum + Number(r.amount_owed || 0), 0);

const totalRetro = computed(() =>
  props.employees.reduce((sum, e) => sum + retroAmount(e), 0)
);
</script>
