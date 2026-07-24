<template>
  <HeaderBanner
    portal="payroll"
    :breadcrumbs="[
      { label: 'Payroll' },
      { label: 'Processing' },
      { label: headerInfo.breadcrumb }
    ]"
    :title="headerInfo.title"
    :description="headerInfo.description"
    :icon-class="headerInfo.icon"
  >
    <template #actions>
      <div class="flex flex-col items-end gap-3">
        <div class="flex flex-wrap items-center gap-2">
          <span class="inline-flex items-center gap-1 rounded-full bg-white/15 px-2.5 py-1 text-[10px] font-black uppercase tracking-[0.24em] text-cyan-50">
            <i class="mdi mdi-calculator text-sm"></i>
            {{ headerInfo.badge1 }}
          </span>
          <span class="inline-flex items-center gap-1 rounded-full bg-white/10 px-2.5 py-1 text-[10px] font-black uppercase tracking-[0.24em] text-cyan-100/90">
            <i class="mdi mdi-checkbox-marked-circle-outline text-sm"></i>
            {{ headerInfo.badge2 }}
          </span>
        </div>
        <div class="rounded-2xl border border-white/15 bg-white/10 px-4 py-3 text-sm text-cyan-50/95 backdrop-blur-sm">
          <div class="flex items-center gap-2 text-[10px] font-black uppercase tracking-[0.24em]">
            <i class="mdi mdi-information-outline"></i>
            {{ headerInfo.workflowLabel }}
          </div>
          <p class="mt-1 text-sm font-semibold">
            {{ headerInfo.workflowText }}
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

const headerInfo = computed(() => {
  if (props.activeTab === 'retro') {
    return {
      breadcrumb: 'Retro Active',
      title: 'Retroactive Adjustment Processing',
      description: 'Compute retroactive back-pay differences from historical salary adjustments and post to payroll run entries.',
      icon: 'mdi-history',
      badge1: 'Cycle: Retro Pay',
      badge2: 'Salary History Diffs',
      workflowLabel: 'Retroactive workflow',
      workflowText: 'Processes back-pay differences per cutoff between effective date and current period.'
    };
  }
  if (props.activeTab === 'special') {
    return {
      breadcrumb: 'Special Pay',
      title: 'Special Pay Processing',
      description: 'Off-cycle payroll run for ad-hoc disbursements including bonuses, incentives, allowances, and correction pay.',
      icon: 'mdi-gift-outline',
      badge1: 'Cycle: Special Pay',
      badge2: 'Off-Cycle Run',
      workflowLabel: 'Processing Details',
      workflowText: 'Processes special payroll entries (bonus, incentive, manual) per selected period.'
    };
  }
  return {
    breadcrumb: 'Regular Cycle',
    title: 'Regular Cycle Processing',
    description: 'Recalculate rates, compute statutory contributions, and generate payslip entries from locked timekeeping summaries.',
    icon: 'mdi-calculator-variant-outline',
    badge1: 'Tax: BIR Table',
    badge2: 'Locked Timesheets Only',
    workflowLabel: 'Processing workflow',
    workflowText: 'Verify period inputs, execute runs, and audit employee net pay.'
  };
});
</script>

