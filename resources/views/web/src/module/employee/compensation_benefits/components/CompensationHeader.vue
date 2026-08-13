<template>
  <HeaderBanner
    portal="employee"
    :breadcrumbs="breadcrumbs"
    title="Compensation & Benefits"
    description="Inspect your base salary package, track statutory contribution portions, manage HMO dependent lines, and file medical claims."
    iconClass="mdi-gift"
  >
    <template #actions v-if="activeTab === 'claims'">
      <button 
        type="button" 
        class="px-5 py-2.5 bg-amber-500 hover:bg-amber-400 active:bg-amber-600 text-slate-950 font-black rounded-xl text-xs transition-all flex items-center gap-2 shadow-md shadow-amber-500/20 hover:shadow-lg cursor-pointer border-none"
        @click="$emit('open-modal')"
      >
        <i class="mdi mdi-plus text-base font-bold"></i>
        <span>File Reimbursement</span>
      </button>
    </template>
  </HeaderBanner>
</template>

<script setup>
import HeaderBanner from "@/src/components/HeaderBanner.vue";

defineProps({
  activeTab: {
    type: String,
    required: true
  }
});
defineEmits(['open-modal']);

const breadcrumbs = [
  { label: 'Employee', to: '/employee/dashboard' },
  { label: 'Compensation' },
  { label: 'Compensation & Benefits' }
];
</script>


