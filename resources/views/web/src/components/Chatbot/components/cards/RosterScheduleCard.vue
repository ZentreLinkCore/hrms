<template>
  <div v-if="schedule && schedule.length" class="mt-3 pt-3 border-t border-slate-100 dark:border-slate-800">
    <div class="bg-slate-50 dark:bg-slate-950/70 p-3 rounded-2xl border border-slate-200/80 dark:border-slate-800 space-y-2 shadow-xs">
      <div class="flex items-center justify-between pb-1.5 border-b border-slate-200/60 dark:border-slate-800">
        <span class="text-[10px] font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Weekly Schedule</span>
        <span class="text-[9.5px] text-cyan-600 dark:text-cyan-400 font-semibold">Roster View</span>
      </div>
      <div class="space-y-1.5">
        <div v-for="roster in schedule" :key="roster.day"
          class="flex justify-between items-center text-[11px] py-1 border-b border-slate-100 dark:border-slate-800/60 last:border-0">
          <span class="font-bold text-slate-700 dark:text-slate-300">{{ roster.day }}</span>
          <span
            :class="['px-2 py-0.5 rounded-lg text-[10px] font-semibold border transition-colors',
              roster.off
                ? 'bg-slate-100 dark:bg-slate-900 text-slate-400 dark:text-slate-500 border-slate-200/60 dark:border-slate-800'
                : 'bg-cyan-50 dark:bg-cyan-950/40 text-cyan-700 dark:text-cyan-300 border-cyan-200 dark:border-cyan-800/80']">
            {{ roster.shift }}
          </span>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
defineProps({
  schedule: { type: Array, default: () => [] }
});
</script>
