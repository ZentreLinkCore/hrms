<template>
  <HeaderBanner
    portal="payroll"
    :breadcrumbs="[
      { label: 'Payroll' },
      { label: 'Reports', link: '/payroll/payroll-reports' },
      { label: 'Payroll Summary' }
    ]"
    title="Payroll Summary Report"
    description="Consolidated processed payroll register including basic salary, overtime, adjustments, statutory contributions, loans, and net pay ready for validation and export."
    icon-class="mdi-calculator-variant-outline"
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

