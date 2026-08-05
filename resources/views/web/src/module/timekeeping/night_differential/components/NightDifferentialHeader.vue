<template>
  <HeaderBanner
    portal="timekeeping"
    :breadcrumbs="[
      { label: 'Timekeeper\'s Access' },
      { label: 'Night Differential' }
    ]"
    title="Night Differential"
    description="Audit night shift attendance logs (10 PM – 6 AM), review auto-detected NSD calculations, and manage organization-wide night premium policies."
    icon-class="mdi-weather-night"
  />
</template>

<script setup>
import HeaderBanner from '@/src/components/HeaderBanner.vue';

defineProps({
  store: { type: Object, required: true }
});
</script>
