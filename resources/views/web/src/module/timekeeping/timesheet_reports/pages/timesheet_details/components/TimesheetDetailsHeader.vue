<template>
  <HeaderBanner
    portal="timekeeping"
    :breadcrumbs="[
      { label: 'Timekeeping' },
      { label: 'Reports' },
      { label: 'Timesheet Details' }
    ]"
    title="Timesheet Details"
    description="View and manage detailed records of employee working hours, attendance, and time entries."
    icon-class="mdi-calendar-clock"
  />
</template>

<script setup>
import HeaderBanner from '@/src/components/HeaderBanner.vue';
</script>
