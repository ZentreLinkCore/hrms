<template>
  <HeaderBanner
    portal="timekeeping"
    :breadcrumbs="[
      { label: 'Timekeeping' },
      { label: 'Processing' },
      { label: 'Timesheet Processing' }
    ]"
    title="Timesheet Processing"
    description="Recalculate, review, and lock employee timesheets for the selected cutoff period before payroll finalization."
    icon-class="mdi-cog-sync"
  >
    <template #actions>
      <div class="flex flex-col items-end gap-3">
        <div class="flex flex-wrap items-center gap-2">
          <span class="inline-flex items-center gap-1 rounded-full bg-white/15 px-2.5 py-1 text-[10px] font-black uppercase tracking-[0.24em] text-blue-50">
            <i class="mdi mdi-lightning-bolt-outline text-sm"></i>
            Payroll Ready
          </span>
          <span class="inline-flex items-center gap-1 rounded-full bg-white/10 px-2.5 py-1 text-[10px] font-black uppercase tracking-[0.24em] text-blue-100/90">
            <i class="mdi mdi-clock-check-outline text-sm"></i>
            Batch Processing
          </span>
        </div>
        <div class="rounded-2xl border border-white/15 bg-white/10 px-4 py-3 text-sm text-blue-50/95 backdrop-blur-sm">
          <div class="flex items-center gap-2 text-[10px] font-black uppercase tracking-[0.24em]">
            <i class="mdi mdi-information-outline"></i>
            Processing workflow
          </div>
          <p class="mt-1 text-sm font-semibold">Run a batch, review the roster, then lock the period when ready.</p>
        </div>
      </div>
    </template>
  </HeaderBanner>
</template>

<script setup>
import HeaderBanner from '@/src/components/HeaderBanner.vue';
// Pure presentation component
</script>
