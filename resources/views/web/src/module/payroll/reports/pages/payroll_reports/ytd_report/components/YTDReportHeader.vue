<template>
  <HeaderBanner
    portal="payroll"
    :breadcrumbs="[
      { label: 'Payroll' },
      { label: 'Reports', link: '/payroll/payroll-reports' },
      { label: 'YTD Report' }
    ]"
    title="Year-to-Date (YTD) Payroll Report"
    description="Annualized payroll accumulation across all processed cycles within a calendar year, showing cumulative earnings, deductions, and tax withholdings per employee."
    icon-class="mdi-calendar-multiselect"
  >
    <template #actions>
      <router-link
        to="/payroll/payroll-reports"
        class="px-4 py-2 rounded-xl bg-white/15 hover:bg-white/25 text-white text-xs font-bold flex items-center gap-1.5 backdrop-blur-sm transition-all cursor-pointer no-print"
      >
        <i class="mdi mdi-arrow-left"></i>
        <span>Payroll Reports</span>
      </router-link>
    </template>
  </HeaderBanner>
</template>

<script setup lang="ts">
import HeaderBanner from '@/src/components/HeaderBanner.vue';
</script>
