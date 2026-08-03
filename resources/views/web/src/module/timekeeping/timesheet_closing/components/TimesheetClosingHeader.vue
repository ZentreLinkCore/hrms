<template>
  <HeaderBanner
    portal="timekeeping"
    :breadcrumbs="[
      { label: 'Timekeeping' },
      { label: 'Processing' },
      { label: 'Timesheet Closing' }
    ]"
    title="Timesheet Closing"
    description="Lock the timesheet cutoff period to prevent further edits before exporting payroll files, or unlock past periods for adjustments."
    icon-class="mdi-lock-clock"
  >
    <template #actions>
      <div class="flex flex-col items-end gap-3">
        <div class="flex flex-wrap items-center gap-2">
          <span class="inline-flex items-center gap-1 rounded-full bg-white/15 px-2.5 py-1 text-[10px] font-black uppercase tracking-[0.24em] text-blue-50">
            <i class="mdi mdi-shield-check-outline text-sm"></i>
            Audit Freeze
          </span>
          <span class="inline-flex items-center gap-1 rounded-full bg-white/10 px-2.5 py-1 text-[10px] font-black uppercase tracking-[0.24em] text-blue-100/90">
            <i class="mdi mdi-lock-clock text-sm"></i>
            Period Lock
          </span>
        </div>
        <div class="rounded-2xl border border-white/15 bg-white/10 px-4 py-3 text-sm text-blue-50/95 backdrop-blur-sm">
          <div class="flex items-center gap-2 text-[10px] font-black uppercase tracking-[0.24em]">
            <i class="mdi mdi-information-outline"></i>
            Closing Workflow
          </div>
          <p class="mt-1 text-sm font-semibold">Inspect exceptions, freeze the active cutoff, then hand over to payroll.</p>
        </div>
      </div>
    </template>
  </HeaderBanner>
</template>

<script setup>
import HeaderBanner from '@/src/components/HeaderBanner.vue';
</script>
