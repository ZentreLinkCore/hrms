<template>
  <HeaderBanner portal="timekeeping" :breadcrumbs="breadcrumbs" :title="config.title" :description="config.description"
    :icon-class="config.icon" />
</template>

<script setup lang="ts">
import { computed } from 'vue';
import HeaderBanner from '@/src/components/HeaderBanner.vue';
import type { ReportConfig } from '../types/types.timesheet_reports';

const props = defineProps<{ config: ReportConfig }>();

const breadcrumbs = computed(() => [
  { label: "TIMEKEEPER'S ACCESS", link: '/timekeeping/dashboard' },
  { label: 'Timesheet Reports', link: '/timekeeping/timesheet-reports' },
  { label: props.config.title, active: true },
]);
</script>

<style scoped></style>
