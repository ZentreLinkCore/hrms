<template>
  <HeaderBanner
    portal="payroll"
    :breadcrumbs="[
      { label: 'Payroll' },
      { label: 'Processing' },
      { label: isRetro ? 'Retro Active' : 'Regular Cycle' }
    ]"
    :title="isRetro ? 'Retroactive Adjustment Processing' : 'Regular Cycle Processing'"
    :description="isRetro ? 'Compute retroactive back-pay differences from historical salary adjustments and post to payroll run entries.' : 'Recalculate rates, compute statutory contributions, and generate payslip entries from locked timekeeping summaries.'"
    icon-class="mdi-calculator-variant-outline"
  >
    <template #actions>
      <div class="flex flex-col items-end gap-3">
        <div class="flex flex-wrap items-center gap-2">
          <span v-if="!isRetro" class="inline-flex items-center gap-1 rounded-full bg-white/15 px-2.5 py-1 text-[10px] font-black uppercase tracking-[0.24em] text-cyan-50">
            <i class="mdi mdi-calculator text-sm"></i>
            Tax: BIR Table
          </span>
          <span v-else class="inline-flex items-center gap-1 rounded-full bg-white/15 px-2.5 py-1 text-[10px] font-black uppercase tracking-[0.24em] text-cyan-50">
            <i class="mdi mdi-calculator text-sm"></i>
            Cycle: Retro Pay
          </span>
          <span class="inline-flex items-center gap-1 rounded-full bg-white/10 px-2.5 py-1 text-[10px] font-black uppercase tracking-[0.24em] text-cyan-100/90">
            <i class="mdi mdi-checkbox-marked-circle-outline text-sm"></i>
            {{ isRetro ? 'Salary History Diffs' : 'Locked Timesheets Only' }}
          </span>
        </div>
        <div class="rounded-2xl border border-white/15 bg-white/10 px-4 py-3 text-sm text-cyan-50/95 backdrop-blur-sm">
          <div class="flex items-center gap-2 text-[10px] font-black uppercase tracking-[0.24em]">
            <i class="mdi mdi-information-outline"></i>
            {{ isRetro ? 'Retroactive workflow' : 'Processing workflow' }}
          </div>
          <p class="mt-1 text-sm font-semibold">
            {{ isRetro ? 'Processes back-pay differences per cutoff between effective date and current period.' : 'Verify period inputs, execute runs, and audit employee net pay.' }}
          </p>
        </div>
      </div>
    </template>
  </HeaderBanner>
</template>

<script setup>
import { computed } from 'vue';
import HeaderBanner from '@/src/components/HeaderBanner.vue';

const props = defineProps({
  activeTab: {
    type: String,
    default: 'regular'
  }
});

const isRetro = computed(() => props.activeTab === 'retro');
</script>

