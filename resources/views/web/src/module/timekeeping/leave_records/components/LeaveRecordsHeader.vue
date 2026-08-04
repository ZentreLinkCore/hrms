<template>
  <HeaderBanner
    portal="timekeeping"
    :breadcrumbs="[
      { label: 'Timekeeper\'s Access' },
      { label: 'Reports' },
      { label: 'Leave Records' }
    ]"
    title="Leave Records Dashboard"
    description="Monitor individual leave balances (VL/SL/EL), review comprehensive filing usage logs, adjust credits, and track detailed historical audit ledgers."
    icon-class="mdi-account-file-text"
  />
</template>

<script setup lang="ts">
import HeaderBanner from '@/src/components/HeaderBanner.vue';
</script>
