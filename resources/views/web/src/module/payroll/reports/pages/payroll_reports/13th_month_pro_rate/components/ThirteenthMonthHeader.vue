<template>
  <HeaderBanner
    portal="payroll"
    :breadcrumbs="[
      { label: 'Payroll' },
      { label: 'Reports', link: '/payroll/payroll-reports' },
      { label: '13th Month Pro-rate' }
    ]"
    title="13th Month Pro-rate Report"
    description="Statutory 13th-month pay projection per employee — total basic salary earned for the year divided by 12, naturally pro-rated by the months actually worked. Review here before running the 13th Month Pay payroll."
    icon-class="mdi-cash-multiple"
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

<script setup>
import HeaderBanner from '@/src/components/HeaderBanner.vue';
</script>
