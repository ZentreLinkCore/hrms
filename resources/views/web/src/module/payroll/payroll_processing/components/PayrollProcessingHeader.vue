<template>
  <HeaderBanner
    portal="payroll"
    :breadcrumbs="[
      { label: 'Payroll' },
      { label: 'Processing' },
      { label: 'Regular Cycle' }
    ]"
    title="Regular Cycle Processing"
    description="Recalculate rates, compute statutory contributions, and generate payslip entries from locked timekeeping summaries."
    icon-class="mdi-calculator-variant-outline"
  >
    <template #actions>
      <div class="flex flex-col items-end gap-3">
        <div class="flex flex-wrap items-center gap-2">
          <span class="inline-flex items-center gap-1 rounded-full bg-white/15 px-2.5 py-1 text-[10px] font-black uppercase tracking-[0.24em] text-cyan-50">
            <i class="mdi mdi-calculator text-sm"></i>
            Tax: BIR Table
          </span>
          <span class="inline-flex items-center gap-1 rounded-full bg-white/10 px-2.5 py-1 text-[10px] font-black uppercase tracking-[0.24em] text-cyan-100/90">
            <i class="mdi mdi-checkbox-marked-circle-outline text-sm"></i>
            Locked Timesheets Only
          </span>
        </div>
        <div class="rounded-2xl border border-white/15 bg-white/10 px-4 py-3 text-sm text-cyan-50/95 backdrop-blur-sm">
          <div class="flex items-center gap-2 text-[10px] font-black uppercase tracking-[0.24em]">
            <i class="mdi mdi-information-outline"></i>
            Processing workflow
          </div>
          <p class="mt-1 text-sm font-semibold">Verify period inputs, execute runs, and audit employee net pay.</p>
        </div>
      </div>
    </template>
  </HeaderBanner>
</template>

<script setup>
import HeaderBanner from '@/src/components/HeaderBanner.vue';
</script>
