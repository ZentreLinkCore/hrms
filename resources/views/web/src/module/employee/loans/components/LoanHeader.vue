<template>
  <HeaderBanner
    portal="employee"
    :breadcrumbs="[
      { label: 'Compensation' },
      { label: 'Company Loans' }
    ]"
    title="Company Loans"
    description="Apply for company financial assistance, track amortization schedules, and monitor active repayment balances."
    iconClass="mdi-cash-multiple"
  >
    <template #actions>
      <button 
        type="button" 
        @click="$emit('open-modal')"
        class="px-5 py-2.5 bg-white hover:bg-amber-50 active:bg-amber-100 text-amber-950 font-extrabold rounded-xl text-xs transition-all flex items-center gap-2 shadow-sm hover:shadow-md cursor-pointer border-none"
      >
        <i class="mdi mdi-plus text-base font-black"></i>
        <span>Apply for Loan</span>
      </button>
    </template>
  </HeaderBanner>
</template>

<script setup lang="ts">
import HeaderBanner from "@/src/components/HeaderBanner.vue";

defineEmits(['open-modal']);
</script>

