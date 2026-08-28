<template>
  <DutyRosterLockStats :stats="metrics" />
</template>

<script setup lang="ts">
import DutyRosterLockStats from './DutyRosterLockStats.vue';
import type { RosterLockStats } from '../types/types.duty_roster';

defineProps<{
  metrics: RosterLockStats;
}>();
</script>
