<template>
  <div class="relative flex-1 flex flex-col p-4 md:p-6 lg:p-8 space-y-6 select-none">
    <LoadingState :isVisible="store.isLoading.value" message="Loading Calendar Schedule…" />

    <header class="space-y-6">
      <nav aria-label="Breadcrumb" class="no-print">
        <ol class="flex items-center gap-2 text-sm">
          <li>
            <a href="#" class="text-slate-400 dark:text-slate-500 hover:text-blue-600 transition-colors">
              <i class="mdi mdi-home text-base"></i>
            </a>
          </li>
          <li class="text-slate-300 dark:text-slate-650">/</li>
          <li>
            <span class="text-slate-400 dark:text-slate-500 uppercase font-bold tracking-wider text-[10px]">Timekeeper's Access</span>
          </li>
          <li class="text-slate-300 dark:text-slate-650">/</li>
          <li>
            <span class="text-slate-700 dark:text-slate-300 font-bold uppercase tracking-wider text-[10px]">Calendar Schedule</span>
          </li>
        </ol>
      </nav>

      <div class="relative overflow-hidden rounded-2xl border border-slate-200 dark:border-slate-700 bg-linear-to-r from-blue-700 via-blue-600 to-indigo-600 p-6 md:p-8 shadow-sm">
        <div class="absolute inset-0 bg-[url('data:image/svg+xml,%3Csvg%20width%3D%2260%22%20height%3D%2260%22%20viewBox%3D%220%200%2060%2060%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%3E%3Cg%20fill%3D%22none%22%20fill-rule%3D%22evenodd%22%3E%3Cg%20fill%3D%22%23ffffff%22%20fill-opacity%3D%220.08%22%3E%3Cpath%20d%3D%22M36%2034v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6%2034v-4H4v4H0v2h4v4h2V36h4v-2H6zM6%204V0H4v4H0v2h4v4h2V6h4V4H6z%22%2F%3E%3C%2Fg%3E%3C%2Fg%3E%3C%2Fsvg%3E')] opacity-40"></div>
        <div class="absolute -right-24 -top-24 w-80 h-80 rounded-full bg-indigo-500/20 blur-3xl pointer-events-none"></div>
        <div class="relative flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
          <div class="flex items-center gap-5">
            <div class="w-14 h-14 rounded-2xl bg-white/15 backdrop-blur-sm flex items-center justify-center shrink-0 shadow-inner">
              <i class="mdi mdi-calendar-month-outline text-3xl text-white"></i>
            </div>
            <div>
              <h1 class="text-2xl md:text-3xl font-black text-white tracking-tight">Calendar Schedule</h1>
              <p class="mt-1 text-xs md:text-sm text-blue-50/90 max-w-2xl leading-relaxed">Track weekly coverage, review shift assignments, and keep roster publishing on schedule.</p>
            </div>
          </div>
          <div class="flex flex-wrap items-center gap-3">
            <button type="button" class="flex items-center gap-2 rounded-xl border border-white/20 bg-white/15 px-4 py-2.5 text-xs font-bold uppercase tracking-wider text-white">
              <i class="mdi mdi-refresh"></i>
              Refresh
            </button>
            <button type="button" class="flex items-center gap-2 rounded-xl bg-white px-4 py-2.5 text-xs font-bold uppercase tracking-wider text-blue-700 shadow-sm">
              <i class="mdi mdi-plus"></i>
              Publish Week
            </button>
          </div>
        </div>
      </div>
    </header>

    <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
      <div class="rounded-2xl border border-slate-200/60 dark:border-slate-700 bg-white dark:bg-slate-800 p-4 shadow-sm">
        <p class="text-[10px] font-black uppercase tracking-widest text-slate-500">Active schedules</p>
        <p class="mt-2 text-2xl font-black text-slate-900 dark:text-white">{{ store.stats.value.activeSchedules }}</p>
      </div>
      <div class="rounded-2xl border border-slate-200/60 dark:border-slate-700 bg-white dark:bg-slate-800 p-4 shadow-sm">
        <p class="text-[10px] font-black uppercase tracking-widest text-slate-500">Coverage rate</p>
        <p class="mt-2 text-2xl font-black text-slate-900 dark:text-white">{{ store.stats.value.coverageRate }}</p>
      </div>
      <div class="rounded-2xl border border-slate-200/60 dark:border-slate-700 bg-white dark:bg-slate-800 p-4 shadow-sm">
        <p class="text-[10px] font-black uppercase tracking-widest text-slate-500">Pending swaps</p>
        <p class="mt-2 text-2xl font-black text-slate-900 dark:text-white">{{ store.stats.value.pendingSwaps }}</p>
      </div>
      <div class="rounded-2xl border border-slate-200/60 dark:border-slate-700 bg-white dark:bg-slate-800 p-4 shadow-sm">
        <p class="text-[10px] font-black uppercase tracking-widest text-slate-500">Next publish</p>
        <p class="mt-2 text-2xl font-black text-slate-900 dark:text-white">{{ store.stats.value.nextPublish }}</p>
      </div>
    </div>

    <div class="rounded-2xl border border-slate-200/60 dark:border-slate-700 bg-white dark:bg-slate-800 shadow-sm p-4 md:p-5">
      <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
        <div class="flex-1">
          <label class="block text-[10px] font-black uppercase tracking-widest text-slate-500 dark:text-slate-400 mb-2">Search roster</label>
          <div class="relative">
            <i class="mdi mdi-magnify absolute left-3 top-1/2 -translate-y-1/2 text-slate-400"></i>
            <input v-model="store.searchQuery.value" type="text" placeholder="Search employee or role" class="w-full rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900/60 py-2.5 pl-10 pr-3 text-sm text-slate-700 dark:text-slate-200 focus:border-blue-500 focus:outline-none" />
          </div>
        </div>
        <div class="w-full lg:w-56">
          <label class="block text-[10px] font-black uppercase tracking-widest text-slate-500 dark:text-slate-400 mb-2">Department</label>
          <select v-model="store.selectedDepartment.value" class="w-full rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900/60 px-3 py-2.5 text-sm text-slate-700 dark:text-slate-200 focus:border-blue-500 focus:outline-none">
            <option value="All">All departments</option>
            <option value="Operations">Operations</option>
            <option value="Front">Front</option>
            <option value="Night">Night</option>
          </select>
        </div>
      </div>
    </div>

    <div class="grid gap-6 xl:grid-cols-[1.4fr_0.9fr]">
      <div class="rounded-2xl border border-slate-200/60 dark:border-slate-700 bg-white dark:bg-slate-800 shadow-sm p-4 md:p-5">
        <div class="mb-4 flex items-center justify-between">
          <div>
            <h2 class="text-lg font-bold text-slate-900 dark:text-white">Weekly view</h2>
            <p class="text-sm text-slate-500">A high-level snapshot of the current calendar schedule.</p>
          </div>
          <div class="rounded-full bg-blue-50 px-3 py-1 text-xs font-semibold text-blue-700 dark:bg-blue-950/30 dark:text-blue-400">{{ store.filters.week }}</div>
        </div>

        <div class="grid gap-3 md:grid-cols-2 xl:grid-cols-4">
          <button v-for="day in store.scheduleDays.value" :key="day.date" type="button" class="rounded-2xl border p-4 text-left transition-all" :class="store.selectedDate.value === day.date ? 'border-blue-500 bg-blue-50/70 dark:bg-blue-950/20' : 'border-slate-200/60 dark:border-slate-700 hover:border-blue-300 dark:hover:border-slate-600'" @click="store.selectDay(day)">
            <div class="flex items-center justify-between">
              <span class="text-sm font-semibold text-slate-700 dark:text-slate-200">{{ day.label }}</span>
              <span class="text-xs text-slate-400">{{ day.day }}</span>
            </div>
            <div class="mt-3 flex items-center gap-2">
              <span class="h-2.5 w-2.5 rounded-full" :class="chipClass(day.color)"></span>
              <span class="text-sm font-semibold text-slate-900 dark:text-white">{{ day.shift }}</span>
            </div>
            <div class="mt-3 text-xs text-slate-500">Coverage {{ day.coverage }} • {{ day.count }} staff</div>
          </button>
        </div>
      </div>

      <div class="rounded-2xl border border-slate-200/60 dark:border-slate-700 bg-white dark:bg-slate-800 shadow-sm p-4 md:p-5">
        <div class="mb-4 flex items-center justify-between">
          <div>
            <h2 class="text-lg font-bold text-slate-900 dark:text-white">Assignments</h2>
            <p class="text-sm text-slate-500">Current roster assignments for the selected day.</p>
          </div>
        </div>

        <div v-if="!store.assignments.value.length" class="rounded-2xl border border-dashed border-slate-200 dark:border-slate-700 p-6 text-center text-sm text-slate-500">
          No assignments match the current filters.
        </div>

        <div v-else class="space-y-3">
          <div v-for="assignment in store.assignments.value" :key="assignment.id" class="rounded-2xl border border-slate-200/60 dark:border-slate-700 p-3">
            <div class="flex items-start justify-between gap-3">
              <div>
                <div class="font-semibold text-slate-900 dark:text-white">{{ assignment.employee }}</div>
                <div class="text-sm text-slate-500">{{ assignment.role }}</div>
              </div>
              <span class="rounded-full border border-slate-200 px-2.5 py-1 text-xs font-semibold text-slate-600 dark:border-slate-700 dark:text-slate-300">{{ assignment.shift }}</span>
            </div>
            <div class="mt-3 flex items-center justify-between text-xs text-slate-500">
              <span>{{ assignment.date }}</span>
              <span class="rounded-full bg-slate-100 px-2 py-1 dark:bg-slate-700">{{ assignment.status }}</span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import LoadingState from '@/src/components/LoadingState.vue';
import { useCalendarSchedule } from '../script/useCalendarSchedule';

const store = useCalendarSchedule();

function chipClass(color) {
  const classes = {
    emerald: 'bg-emerald-500',
    blue: 'bg-blue-500',
    indigo: 'bg-indigo-500',
    slate: 'bg-slate-500',
    amber: 'bg-amber-500'
  };
  return classes[color] || 'bg-slate-400';
}
</script>
