<template>
  <HeaderBanner
    portal="timekeeping"
    :breadcrumbs="[
      { label: 'Timekeeping' },
      { label: 'Reports', link: '/timekeeping/timesheet-reports' },
      { label: 'Absences' }
    ]"
    title="Absences Report"
    description="Monitors active absences, missing shift logs, unexcused leaves, and dynamic breakdown of paid/unpaid leave day totals."
    icon-class="mdi-account-minus-outline"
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
