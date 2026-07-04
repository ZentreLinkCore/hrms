<template>
  <HeaderBanner
    portal="timekeeping"
    :breadcrumbs="[
      { label: 'Timekeeper\'s Access' },
      { label: 'Night Differential' }
    ]"
    title="Night Differential"
    description="Audit night shift punches (10 PM – 6 AM), override calculated NSD hours, and manage organization-wide night premium policies."
    icon-class="mdi-weather-night"
  >
    <template #actions>
      <button
        type="button"
        class="flex items-center gap-2 px-4 py-2.5 rounded-xl font-bold text-xs uppercase tracking-wider text-white bg-white/15 hover:bg-white/25 border border-white/20 transition-all duration-200 cursor-pointer disabled:opacity-75 disabled:cursor-not-allowed"
        :disabled="store.isRecalculating.value"
        @click="store.recalculatePeriod"
      >
        <i v-if="store.isRecalculating.value" class="mdi mdi-loading mdi-spin text-sm"></i>
        <i v-else class="mdi mdi-refresh text-sm"></i>
        <span>{{ store.isRecalculating.value ? 'Recalculating…' : 'Recalculate NSD Period' }}</span>
      </button>
    </template>

    <template v-if="store.isRecalculating.value" #bottom>
      <div class="relative flex items-center gap-2 px-4 py-2 rounded-xl bg-white/10 border border-white/20 text-blue-50 text-xs font-medium animate-pulse">
        <i class="mdi mdi-loading mdi-spin"></i>
        <span>Recalculating night differential hours for the current payroll period…</span>
      </div>
    </template>
  </HeaderBanner>
</template>

<script setup>
import HeaderBanner from '@/src/components/HeaderBanner.vue';

defineProps({
  store: { type: Object, required: true }
});
</script>
