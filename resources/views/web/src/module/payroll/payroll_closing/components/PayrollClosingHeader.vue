<template>
  <HeaderBanner
    portal="payroll"
    :breadcrumbs="[
      { label: 'Payroll' },
      { label: 'Processing' },
      { label: 'Payroll Closing' }
    ]"
    title="Payroll Closing"
    description="Finalize and lock the payroll cutoff period to freeze payslips, generate bank files, and output stable government tax reports."
    icon-class="mdi-lock-outline"
  />
</template>

<script setup>
import HeaderBanner from '@/src/components/HeaderBanner.vue';
</script>
