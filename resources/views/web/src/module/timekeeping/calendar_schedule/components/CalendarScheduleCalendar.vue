<template>
  <div class="rounded-2xl border border-slate-200/60 dark:border-slate-700 bg-white dark:bg-slate-800 shadow-sm p-4 md:p-5">
    <div class="mb-4 flex items-center justify-between gap-3">
      <div>
        <h2 class="text-lg font-bold text-slate-900 dark:text-white">Roster calendar</h2>
        <p class="text-sm text-slate-500 dark:text-slate-400">
          Review scheduled shifts and pending roster requests in a month or week view.
        </p>
      </div>
      <div class="rounded-full bg-blue-50 px-3 py-1 text-xs font-semibold text-blue-700 dark:bg-blue-950/30 dark:text-blue-400 border border-blue-200/40 dark:border-blue-800/40">
        {{ dateRange.start }} – {{ dateRange.end }}
      </div>
    </div>

    <CalendarComponent
      :events="events"
      :loading="isLoading"
      initial-view="dayGridMonth"
      :show-view-selector="true"
      :available-views="[
        { value: 'dayGridMonth', text: 'Month View' },
        { value: 'timeGridWeek', text: 'Week View' },
        { value: 'listWeek',     text: 'List View' }
      ]"
      @dates-set="onDatesSet"
      @date-select="$emit('dateSelect', $event)"
    />
  </div>
</template>

<script setup lang="ts">
import CalendarComponent from '@/src/components/calendar/CalendarComponent.vue';

defineProps<{
  events: any[];
  isLoading: boolean;
  dateRange: { start: string; end: string };
}>();

const emit = defineEmits<{
  (e: 'datesSet', range: { start: string; end: string }): void;
  (e: 'dateSelect', payload: any): void;
}>();

function onDatesSet(info: { startStr: string; endStr: string }) {
  // FullCalendar endStr is exclusive — trim 1 day to get inclusive range end date
  const exclusiveEnd = info.endStr;
  const inclusiveEnd = new Date(new Date(exclusiveEnd).getTime() - 24 * 60 * 60 * 1000)
    .toISOString()
    .slice(0, 10);
  emit('datesSet', {
    start: info.startStr.slice(0, 10),
    end: inclusiveEnd,
  });
}
</script>
