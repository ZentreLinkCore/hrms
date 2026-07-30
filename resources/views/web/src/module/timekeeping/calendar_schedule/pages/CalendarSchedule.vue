<template>
  <div class="relative flex-1 flex flex-col p-4 md:p-6 lg:p-8 space-y-6">
    <LoadingState :isVisible="store.isLoading.value" message="Loading Calendar Schedule…" />

    <HeaderBanner portal="timekeeping" :breadcrumbs="[
      { label: 'Timekeeper\'s Access' },
      { label: 'Calendar Schedule' }
    ]" title="Calendar Schedule"
      description="Track weekly coverage, review shift assignments, and keep roster publishing on schedule."
      icon-class="mdi-calendar-month-outline">
      <template #actions>
        <button type="button"
          class="flex items-center gap-2 rounded-xl border border-white/20 bg-white/15 px-4 py-2.5 text-xs font-bold uppercase tracking-wider text-white">
          <i class="mdi mdi-refresh"></i>
          Refresh
        </button>
        <button type="button"
          class="flex items-center gap-2 rounded-xl bg-white px-4 py-2.5 text-xs font-bold uppercase tracking-wider text-blue-700 shadow-sm">
          <i class="mdi mdi-plus"></i>
          Publish Week
        </button>
      </template>
    </HeaderBanner>

    <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
      <div
        class="rounded-2xl border border-slate-200/60 dark:border-slate-700 bg-white dark:bg-slate-800 p-4 shadow-sm">
        <p class="text-[10px] font-black uppercase tracking-widest text-slate-500">Active schedules</p>
        <p class="mt-2 text-2xl font-black text-slate-900 dark:text-white">{{ store.stats.value.activeSchedules }}</p>
      </div>
      <div
        class="rounded-2xl border border-slate-200/60 dark:border-slate-700 bg-white dark:bg-slate-800 p-4 shadow-sm">
        <p class="text-[10px] font-black uppercase tracking-widest text-slate-500">Coverage rate</p>
        <p class="mt-2 text-2xl font-black text-slate-900 dark:text-white">{{ store.stats.value.coverageRate }}</p>
      </div>
      <div
        class="rounded-2xl border border-slate-200/60 dark:border-slate-700 bg-white dark:bg-slate-800 p-4 shadow-sm">
        <p class="text-[10px] font-black uppercase tracking-widest text-slate-500">Pending swaps</p>
        <p class="mt-2 text-2xl font-black text-slate-900 dark:text-white">{{ store.stats.value.pendingSwaps }}</p>
      </div>
      <div
        class="rounded-2xl border border-slate-200/60 dark:border-slate-700 bg-white dark:bg-slate-800 p-4 shadow-sm">
        <p class="text-[10px] font-black uppercase tracking-widest text-slate-500">Next publish</p>
        <p class="mt-2 text-2xl font-black text-slate-900 dark:text-white">{{ store.stats.value.nextPublish }}</p>
      </div>
    </div>

    <div
      class="rounded-2xl border border-slate-200/60 dark:border-slate-700 bg-white dark:bg-slate-800 shadow-sm p-4 md:p-5">
      <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
        <div class="flex-1">
          <label
            class="block text-[10px] font-black uppercase tracking-widest text-slate-500 dark:text-slate-400 mb-2">Search
            roster</label>
          <div class="relative">
            <i class="mdi mdi-magnify absolute left-3 top-1/2 -translate-y-1/2 text-slate-400"></i>
            <input v-model="store.searchQuery.value" type="text" placeholder="Search employee or role"
              class="w-full rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900/60 py-2.5 pl-10 pr-3 text-sm text-slate-700 dark:text-slate-200 focus:border-blue-500 focus:outline-none" />
          </div>
        </div>
        <div class="w-full lg:w-56">
          <label
            class="block text-[10px] font-black uppercase tracking-widest text-slate-500 dark:text-slate-400 mb-2">Department</label>
          <select v-model="store.selectedDepartment.value"
            class="w-full rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900/60 px-3 py-2.5 text-sm text-slate-700 dark:text-slate-200 focus:border-blue-500 focus:outline-none">
            <option value="All">All departments</option>
            <option value="Operations">Operations</option>
            <option value="Front">Front</option>
            <option value="Night">Night</option>
          </select>
        </div>
      </div>
    </div>

    <div
      class="rounded-2xl border border-slate-200/60 dark:border-slate-700 bg-white dark:bg-slate-800 shadow-sm p-4 md:p-5">
      <div class="mb-4 flex items-center justify-between gap-3">
        <div>
          <h2 class="text-lg font-bold text-slate-900 dark:text-white">Roster calendar</h2>
          <p class="text-sm text-slate-500">Review scheduled shifts and pending roster requests in a month or week view.
          </p>
        </div>
        <div
          class="rounded-full bg-blue-50 px-3 py-1 text-xs font-semibold text-blue-700 dark:bg-blue-950/30 dark:text-blue-400">
          {{ store.filters.week }}</div>
      </div>

      <CalendarComponent :events="calendarEvents" :loading="store.isLoading.value" initial-view="dayGridMonth"
        :show-view-selector="true" :available-views="[
          { value: 'dayGridMonth', text: 'Month View' },
          { value: 'timeGridWeek', text: 'Week View' },
          { value: 'listWeek', text: 'List View' }
        ]" @date-select="handleDateSelect" />
    </div>
  </div>
</template>

<script setup>
import { computed } from 'vue';
import HeaderBanner from '@/src/components/HeaderBanner.vue';
import LoadingState from '@/src/components/LoadingState.vue';
import CalendarComponent from '@/src/components/calendar/CalendarComponent.vue';
import { useCalendarSchedule } from '../composables/useCalendarSchedule';

const store = useCalendarSchedule();

const calendarEvents = computed(() => {
  const events = [];

  store.scheduleDays.value.forEach((day) => {
    events.push({
      id: `schedule-${day.date}`,
      title: day.shift,
      start: `${day.date}T08:00:00`,
      end: `${day.date}T17:00:00`,
      extendedProps: {
        isApplication: false,
        type: 'schedule',
        status: 'scheduled'
      }
    });
  });

  store.assignments.value.forEach((assignment) => {
    const statusValue = assignment.status === 'confirmed' ? 1 : assignment.status === 'review' ? 2 : 0;
    events.push({
      id: `assignment-${assignment.id}`,
      title: assignment.employee,
      start: assignment.date,
      end: assignment.date,
      extendedProps: {
        id: assignment.id,
        isApplication: true,
        type: 'cs',
        status: statusValue,
        docnumber: assignment.id
      }
    });
  });

  return events;
});

function handleDateSelect(payload) {
  store.selectedDate.value = payload?.startStr || null;
}
</script>
