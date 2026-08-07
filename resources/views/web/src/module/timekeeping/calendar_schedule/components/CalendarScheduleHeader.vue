<template>
  <HeaderBanner
    portal="timekeeping"
    :breadcrumbs="[
      { label: 'Timekeeper\'s Access' },
      { label: 'Calendar Schedule' }
    ]"
    title="Calendar Schedule"
    description="Track weekly coverage, review shift assignments, and keep roster publishing on schedule."
    icon-class="mdi-calendar-month-outline"
  >
    <template #actions>
      <button
        type="button"
        :disabled="isLoading"
        class="flex items-center gap-2 rounded-xl border border-white/20 bg-white/15 px-4 py-2.5 text-xs font-bold uppercase tracking-wider text-white disabled:opacity-50 transition-all cursor-pointer"
        @click="$emit('refresh')"
      >
        <i class="mdi mdi-refresh" :class="{ 'animate-spin': isLoading }"></i>
        Refresh
      </button>
      <button
        type="button"
        :disabled="isPublishing"
        class="flex items-center gap-2 rounded-xl bg-white px-4 py-2.5 text-xs font-bold uppercase tracking-wider text-blue-700 shadow-sm disabled:opacity-50 transition-all cursor-pointer"
        @click="$emit('publish')"
      >
        <i class="mdi mdi-calendar-check"></i>
        {{ isPublishing ? 'Publishing…' : 'Publish Week' }}
      </button>
    </template>
  </HeaderBanner>
</template>

<script setup lang="ts">
import HeaderBanner from '@/src/components/HeaderBanner.vue';

defineProps<{
  isLoading: boolean;
  isPublishing: boolean;
}>();

defineEmits<{
  (e: 'refresh'): void;
  (e: 'publish'): void;
}>();
</script>
