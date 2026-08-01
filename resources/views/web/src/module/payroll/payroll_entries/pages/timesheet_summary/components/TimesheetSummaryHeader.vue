<template>
  <HeaderBanner
    portal="payroll"
    :breadcrumbs="[
      { label: 'Payroll' },
      { label: 'Payroll Entries', link: '/payroll/payroll-entries' },
      { label: 'Timesheet Summary' }
    ]"
    title="Timesheet Summary"
    description="Consolidated processed metrics including worked hours, overtime, tardiness, leaves, and absents ready for payroll validation."
    icon-class="mdi-clock-check-outline"
  >
    <template #actions>
      <router-link
        to="/payroll/payroll-entries"
        class="px-4 py-2 rounded-xl bg-white/15 hover:bg-white/25 text-white text-xs font-bold flex items-center gap-1.5 backdrop-blur-sm transition-all cursor-pointer no-print"
      >
        <i class="mdi mdi-arrow-left"></i>
        <span>Payroll Entries</span>
      </router-link>
    </template>
  </HeaderBanner>
</template>

<script setup>
import HeaderBanner from '@/src/components/HeaderBanner.vue';
</script>
