<template>
  <HeaderBanner portal="timekeeping" :breadcrumbs="breadcrumbs" title="Change Shift Applications"
    description="View-only report of employee schedule adjustments and shift swap filings, including each application's current approval status."
    icon-class="mdi-account-edit-outline" />

</template>

<script setup lang="ts">
import HeaderBanner from '@/src/components/HeaderBanner.vue';

const breadcrumbs = [
  { label: "TIMEKEEPER'S ACCESS", link: "/timekeeping/dashboard" },
  { label: "Applications", link: "/timekeeping/applications" },
  { label: "Change Shift", active: true }
];
</script>

<style scoped></style>
