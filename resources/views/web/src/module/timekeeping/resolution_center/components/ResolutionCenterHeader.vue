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
  />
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
