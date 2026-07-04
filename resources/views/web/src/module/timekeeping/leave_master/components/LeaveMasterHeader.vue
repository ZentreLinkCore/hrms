<template>
  <HeaderBanner
    portal="timekeeping"
    :breadcrumbs="[
      { label: 'Timekeeper\'s Access' },
      { label: 'Leave Master' }
    ]"
    title="Leave Master Policy Settings"
    description="Define leave policies, allocate default annual credits caps, structure accrual rates, set gender restrictions, and configure document attachment thresholds for compliance audits."
    icon-class="mdi-table-cog"
  >
    <template #actions>
      <!-- Add Button -->
      <button 
        type="button"
        class="flex items-center gap-2 px-4 py-2.5 rounded-xl font-bold text-xs uppercase tracking-wider text-white bg-blue-600 hover:bg-blue-500 active:bg-blue-700 shadow-lg shadow-blue-500/25 border border-blue-400/20 transition-all duration-200 cursor-pointer"
        @click="store.openAddModal"
      >
        <i class="mdi mdi-plus-thick text-sm"></i>
        <span>Add Leave Policy</span>
      </button>
    </template>
  </HeaderBanner>
</template>

<script setup>
import HeaderBanner from '@/src/components/HeaderBanner.vue';

defineProps({
  store: {
    type: Object,
    required: true
  }
});
</script>
