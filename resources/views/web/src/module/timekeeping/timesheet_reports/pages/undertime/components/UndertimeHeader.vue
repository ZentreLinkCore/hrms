<template>
  <HeaderBanner
    portal="timekeeping"
    :breadcrumbs="[
      { label: 'Timekeeping' },
      { label: 'Reports', link: '/timekeeping/timesheet-reports' },
      { label: 'Undertime' }
    ]"
    title="Undertime Report"
    description="Monitors early check-outs, early departure logs, and undertime hours to identify roster shift deviation compliance."
    icon-class="mdi-account-clock-outline"
  >
    <template #actions>
      <router-link
        to="/timekeeping/timesheet-reports"
        class="px-4 py-2 rounded-xl bg-white/15 hover:bg-white/25 text-white text-xs font-bold flex items-center gap-1.5 backdrop-blur-sm transition-all cursor-pointer no-print"
      >
        <i class="mdi mdi-arrow-left"></i>
        <span>Timesheet Reports</span>
      </router-link>
    </template>
  </HeaderBanner>
</template>

<script setup>
import HeaderBanner from '@/src/components/HeaderBanner.vue';
</script>
