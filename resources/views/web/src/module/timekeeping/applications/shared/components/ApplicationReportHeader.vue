<template>
  <HeaderBanner
    :portal="portalType"
    :title="title"
    :description="description"
    :iconClass="iconClass"
    :breadcrumbs="breadcrumbs"
  />
</template>

<script setup lang="ts">
import { computed } from 'vue';
import HeaderBanner from '@/src/components/HeaderBanner.vue';

const props = withDefaults(
  defineProps<{
    title: string;
    description: string;
    iconClass: string;
    portalType?: string;
  }>(),
  {
    portalType: 'timekeeping',
  }
);

const breadcrumbs = computed(() => {
  if (props.portalType === 'employee') {
    return [
      { label: 'Employee', link: '/employee/dashboard' },
      { label: 'Application Status', link: '/employee/application-status' },
      { label: props.title },
    ];
  }
  return [
    { label: 'Timekeeping', link: '/timekeeping/dashboard' },
    { label: 'Applications', link: '/timekeeping/applications' },
    { label: props.title },
  ];
});
</script>
