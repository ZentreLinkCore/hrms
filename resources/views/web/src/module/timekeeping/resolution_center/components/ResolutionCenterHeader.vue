<template>
  <HeaderBanner
    portal="timekeeping"
    :breadcrumbs="[
      { label: 'Timekeeper\'s Access' },
      { label: 'Resolution Center' }
    ]"
    title="Resolution Center"
    description="Scan timesheets to audit system exceptions, adjust punches, verify schedule variances, and coordinate directly with employees to resolve attendance disputes."
    icon-class="mdi-shield-alert-outline"
  >
    <template #actions>
      <!-- Premium scan trigger button with loading state -->
      <div class="shrink-0 no-print">
        <button 
          type="button"
          class="flex items-center gap-2 px-5 py-3 rounded-xl font-bold text-xs uppercase tracking-wider text-white bg-blue-600 hover:bg-blue-500 active:bg-blue-700 shadow-lg shadow-blue-500/25 border border-blue-400/20 transition-all duration-200 cursor-pointer disabled:opacity-75 disabled:cursor-not-allowed"
          :disabled="store.isScanning.value"
          @click="store.runAuditScan"
        >
          <i v-if="store.isScanning.value" class="mdi mdi-loading mdi-spin text-sm"></i>
          <i v-else class="mdi mdi-radar text-sm"></i>
          <span>{{ store.isScanning.value ? 'Scanning Logs...' : 'Run Auto-Audit Scan' }}</span>
        </button>
      </div>
    </template>

    <template #bottom>
      <!-- Progressive Audit Scanning Bar Overlay -->
      <div 
        v-if="store.isScanning.value" 
        class="relative pt-3 border-t border-white/10 flex flex-col gap-2 transition-all duration-300"
      >
        <div class="flex items-center justify-between text-xs text-blue-100/90 font-semibold">
          <span>{{ store.scanMessage.value }}</span>
          <span>{{ store.scanProgress.value }}%</span>
        </div>
        <div class="w-full h-1.5 bg-white/10 rounded-full overflow-hidden">
          <div 
            class="h-full bg-blue-400 transition-all duration-200" 
            :style="{ width: `${store.scanProgress.value}%` }"
          ></div>
        </div>
      </div>
    </template>
  </HeaderBanner>
</template>

<script setup>
import HeaderBanner from '@/src/components/HeaderBanner.vue';

const props = defineProps({
  store: {
    type: Object,
    required: true
  }
});
</script>
