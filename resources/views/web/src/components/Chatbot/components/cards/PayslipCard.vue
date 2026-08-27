<template>
  <div v-if="payslip" class="mt-3 pt-3 border-t border-slate-100 dark:border-slate-800 space-y-2.5">
    <div class="bg-slate-50 dark:bg-slate-950/70 p-3 rounded-2xl border border-slate-200/80 dark:border-slate-800 text-[11px] space-y-1.5 shadow-xs">
      <div class="flex justify-between items-center pb-1 border-b border-slate-200/60 dark:border-slate-800">
        <span class="text-[10px] font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Pay Period</span>
        <span class="font-bold text-slate-800 dark:text-slate-100">{{ payslip.pay_period }}</span>
      </div>
      <div class="flex justify-between">
        <span class="text-slate-500 dark:text-slate-400">Basic Salary:</span>
        <span class="font-medium text-slate-800 dark:text-slate-100">
          ${{ Number(payslip.basic_salary).toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 }) }}
        </span>
      </div>
      <div class="flex justify-between">
        <span class="text-slate-500 dark:text-slate-400">Allowances:</span>
        <span class="font-medium text-emerald-600 dark:text-emerald-400">
          +${{ Number(payslip.allowances).toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 }) }}
        </span>
      </div>
      <div class="flex justify-between border-b border-dashed border-slate-200 dark:border-slate-800 pb-1.5">
        <span class="text-slate-500 dark:text-slate-400">Deductions:</span>
        <span class="font-medium text-rose-500 dark:text-rose-400">
          -${{ Number(payslip.deductions).toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 }) }}
        </span>
      </div>
      <div class="flex justify-between pt-0.5 font-bold text-slate-900 dark:text-white">
        <span class="text-xs">Net Take Home:</span>
        <span class="text-xs text-cyan-600 dark:text-cyan-400">
          ${{ Number(payslip.net_pay).toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 }) }}
        </span>
      </div>
    </div>

    <button v-if="downloadState === 'idle'" @click="triggerDownload"
      class="w-full py-2 bg-slate-900 hover:bg-slate-850 dark:bg-slate-800 dark:hover:bg-slate-750 text-white rounded-xl font-bold text-xs tracking-wider transition-all flex items-center justify-center gap-1.5 border border-slate-800 dark:border-slate-700/60 shadow-xs">
      <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
          d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
      </svg>
      Download Payslip PDF
    </button>

    <div v-else-if="downloadState === 'loading'"
      class="w-full py-2 text-center bg-slate-100 dark:bg-slate-900 rounded-xl border border-slate-200 dark:border-slate-800">
      <span class="text-[9.5px] text-slate-500 dark:text-slate-400 font-bold block mb-1">Retrieving securely...</span>
      <div class="w-[85%] mx-auto bg-slate-200 dark:bg-slate-800 h-1.5 rounded-full overflow-hidden">
        <div class="bg-cyan-500 h-full animate-marquee" style="width: 40%"></div>
      </div>
    </div>

    <div v-else
      class="py-2 text-center bg-emerald-50 dark:bg-emerald-950/30 text-emerald-600 dark:text-emerald-400 rounded-xl border border-emerald-200 dark:border-emerald-900/60 font-bold text-[10px] uppercase tracking-wider flex items-center justify-center gap-1.5">
      <i class="mdi mdi-check-circle text-xs"></i> Payslip Downloaded Successfully!
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue';

defineProps({
  payslip: { type: Object, default: null }
});

const downloadState = ref('idle');

const triggerDownload = () => {
  downloadState.value = 'loading';
  setTimeout(() => {
    downloadState.value = 'complete';
  }, 1800);
};
</script>

<style scoped>
@keyframes marquee {
  0% {
    transform: translateX(-100%);
  }
  100% {
    transform: translateX(250%);
  }
}

.animate-marquee {
  animation: marquee 1.8s infinite linear;
}
</style>
