<template>
  <div class="relative flex-1 flex flex-col p-4 md:p-6 lg:p-8 space-y-6">
    <LoadingState :isVisible="store.isLoading.value" message="Loading Calendar Schedule…" />

    <!-- Header Banner & Top Actions -->
    <CalendarScheduleHeader
      :is-loading="store.isLoading.value"
      :is-publishing="store.isPublishing.value"
      @refresh="store.refresh()"
      @publish="store.publishWeek()"
    />

    <!-- KPI Metric Cards -->
    <CalendarScheduleMetrics
      :stats="store.stats.value"
    />

    <!-- Roster Search & Department Filters -->
    <CalendarScheduleFilters
      v-model:search-query="store.searchQuery.value"
      v-model:selected-department="store.selectedDepartment.value"
      :departments="store.departments.value"
    />

    <!-- Full Calendar Roster View -->
    <CalendarScheduleCalendar
      :events="calendarEvents"
      :is-loading="store.isLoading.value"
      :date-range="store.dateRange.value"
      @dates-set="handleDatesSet"
      @date-select="store.selectDay"
    />
  </div>
</template>

<script setup lang="ts">
import { computed } from 'vue';
import LoadingState from '@/src/components/LoadingState.vue';
import CalendarScheduleHeader from '../components/CalendarScheduleHeader.vue';
import CalendarScheduleMetrics from '../components/CalendarScheduleMetrics.vue';
import CalendarScheduleFilters from '../components/CalendarScheduleFilters.vue';
import CalendarScheduleCalendar from '../components/CalendarScheduleCalendar.vue';
import { useCalendarSchedule } from '../composables/useCalendarSchedule';

const store = useCalendarSchedule();

function handleDatesSet(range: { start: string; end: string }) {
  store.setDateRange(range.start, range.end);
}

/**
 * Map backend schedule data & assignments to FullCalendar event objects.
 */
const calendarEvents = computed(() => {
  const events: any[] = [];

  store.scheduleDays.value.forEach((day) => {
    events.push({
      id: `schedule-${day.date}`,
      title: day.shift,
      start: `${day.date}T08:00:00`,
      end: `${day.date}T17:00:00`,
      extendedProps: {
        isApplication: false,
        type: 'schedule',
        status: 1,
      },
    });
  });

  store.assignments.value.forEach((assignment) => {
    events.push({
      id: `assignment-${assignment.id}`,
      title: assignment.employee,
      start: assignment.date,
      end: assignment.date,
      extendedProps: {
        id: assignment.id,
        isApplication: true,
        type: 'cs',
        status: assignment.status,
        docnumber: assignment.id,
      },
    });
  });

  return events;
});
</script>
