<template>
  <HeaderBanner
    portal="timekeeping"
    :breadcrumbs="[
      { label: 'Timekeeper\'s Access' },
      { label: 'Reports' },
      { label: 'Transaction Logs' }
    ]"
    title="Audit Transaction Logs"
    description="Monitor and inspect detailed history logs of all biometric clock data uploads, overtime approvals, leave balance adjustments, and system transaction operations."
    icon-class="mdi-clipboard-text-search-outline"
  />
</template>

<script setup>
import HeaderBanner from '@/src/components/HeaderBanner.vue';
// Presentation component - no logic required.
</script>
