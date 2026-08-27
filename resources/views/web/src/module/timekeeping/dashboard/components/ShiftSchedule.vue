<template>
  <TimekeepingAnalytics
    :roster="roster"
    :attendance="attendance"
    :period="period"
    :closing="closing"
    :queue-counts="queueCounts"
    :alerts="alerts"
  />
</template>

<script setup lang="ts">
import TimekeepingAnalytics from './TimekeepingAnalytics.vue';
import type {
  RosterData,
  AttendanceInfo,
  PeriodInfo,
  ClosingInfo,
  QueueCounts,
  UrgentAlertsData
} from '../types/types.dashboard';

defineProps<{
  roster?: RosterData | null;
  attendance?: AttendanceInfo | null;
  period?: PeriodInfo | null;
  closing?: ClosingInfo | null;
  queueCounts?: QueueCounts | null;
  alerts?: UrgentAlertsData | null;
}>();
</script>
