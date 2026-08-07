<template>
  <HeaderBanner
    portal="timekeeping"
    :breadcrumbs="[
      { label: 'Timekeeper\'s Access' },
      { label: 'Shift Schedule' }
    ]"
    title="Shift Schedule"
    description="Configure shift templates, manage default schedule rules, and keep your duty roster aligned with approved templates."
    icon-class="mdi-clock-time-four-outline"
  >
    <template #actions>
      <router-link
        to="/timekeeping/applications/duty-roster"
        class="flex items-center gap-2 px-4 py-2.5 rounded-xl font-bold text-xs uppercase tracking-wider text-white bg-white/15 hover:bg-white/25 border border-white/20 transition-all duration-200"
      >
        <i class="mdi mdi-calendar-multiselect text-sm"></i>
        <span>Open Duty Roster</span>
      </router-link>
      <button
        type="button"
        class="flex items-center gap-2 px-4 py-2.5 rounded-xl font-bold text-xs uppercase tracking-wider text-blue-700 bg-white hover:bg-slate-50 transition-all duration-200 shadow-sm"
        @click="store.openAddModal"
      >
        <i class="mdi mdi-plus text-sm"></i>
        <span>Add Shift Template</span>
      </button>
    </template>
  </HeaderBanner>
</template>

<script setup lang="ts">
import HeaderBanner from '@/src/components/HeaderBanner.vue';
defineProps({
  store: { type: Object, required: true }
});
</script>
