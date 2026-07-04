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
  />
</template>

<script setup>
import HeaderBanner from '@/src/components/HeaderBanner.vue';
// Presentation component
</script>
