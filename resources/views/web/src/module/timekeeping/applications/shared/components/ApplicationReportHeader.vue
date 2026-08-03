<template>
  <HeaderBanner
    portal="timekeeping"
    :title="title"
    :description="description"
    :iconClass="iconClass"
    :breadcrumbs="breadcrumbs"
  />
</template>

<script setup lang="ts">
import { computed } from 'vue';
import HeaderBanner from '@/src/components/HeaderBanner.vue';

const props = defineProps<{
  title: string;
  description: string;
  iconClass: string;
}>();

const breadcrumbs = computed(() => [
  { label: 'Timekeeping', link: '/timekeeping/dashboard' },
  { label: 'Applications', link: '/timekeeping/applications' },
  { label: props.title },
]);
</script>
