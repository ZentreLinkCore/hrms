<script setup>
import { computed } from 'vue';

const props = defineProps({
  holidays: { type: Array, default: () => [] },
  loading: { type: Boolean, default: false }
});

const displayedHolidays = computed(() => (props.holidays || []).slice(0, 5));

const getDaysUntil = (holiday) => {
  if (!holiday?.monthname || !holiday?.day) return null;
  const now = new Date();
  now.setHours(0, 0, 0, 0);
  const monthNames = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
  const monthIdx = monthNames.findIndex(m =>
    m.toLowerCase() === holiday.monthname.toLowerCase().slice(0, 3)
  );
  if (monthIdx < 0) return null;
  const target = new Date(now.getFullYear(), monthIdx, parseInt(holiday.day));
  if (target < now) target.setFullYear(now.getFullYear() + 1);
  return Math.ceil((target - now) / (1000 * 60 * 60 * 24));
};

const formatCountdown = (days) => {
  if (days === null) return '';
  if (days === 0) return 'Today';
  if (days === 1) return 'Tomorrow';
  if (days <= 7) return `${days} days away`;
  if (days <= 30) return `${days} days`;
  const weeks = Math.floor(days / 7);
  return `~${weeks} week${weeks !== 1 ? 's' : ''}`;
};
</script>

<template>
  <div class="card flex flex-col h-full overflow-hidden border-t-2 border-t-[#CB793A]/50 dark:border-t-[#E2A35A]/40">
    <div class="p-5 md:p-6 border-b border-slate-100 dark:border-slate-700">
      <h3 class="text-lg font-semibold text-slate-900 dark:text-white">Upcoming Holidays</h3>
      <p class="text-sm text-slate-500 dark:text-slate-400 mt-0.5">Public and company holidays</p>
    </div>

    <div class="p-5 md:p-6 flex-1 flex flex-col gap-3 overflow-y-auto max-h-[380px]">
      <div v-if="loading" class="space-y-3">
        <div v-for="i in 3" :key="i" class="animate-pulse flex gap-3 p-2">
          <div class="w-12 h-12 bg-slate-200 dark:bg-slate-700 rounded-xl"></div>
          <div class="flex-1 space-y-2 mt-1">
            <div class="h-3.5 w-3/4 bg-slate-200 dark:bg-slate-700 rounded"></div>
            <div class="h-2.5 w-1/2 bg-slate-200 dark:bg-slate-700 rounded"></div>
          </div>
        </div>
      </div>

      <div v-else-if="displayedHolidays.length === 0" class="flex flex-col items-center justify-center py-10 text-center">
        <div class="w-14 h-14 rounded-2xl bg-slate-50 dark:bg-slate-800 flex items-center justify-center mb-3">
          <svg class="w-7 h-7 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 15a4 4 0 004 4h9a5 5 0 10-.1-9.999 5.002 5.002 0 10-9.78 2.096A4.001 4.001 0 003 15z" />
          </svg>
        </div>
        <p class="text-sm font-semibold text-slate-600 dark:text-slate-400">No upcoming holidays</p>
      </div>

      <div v-else class="flex flex-col gap-2.5">
        <div
          v-for="(holiday, index) in displayedHolidays"
          :key="index"
          class="flex items-center gap-3.5 p-3 rounded-xl border transition-all duration-200 group hover:shadow-sm cursor-default"
          :class="[
            index === 0
              ? 'border-teal-200 dark:border-teal-900/50 bg-teal-50/40 dark:bg-teal-950/20'
              : 'border-slate-200 dark:border-slate-700 bg-slate-50/30 dark:bg-slate-900/10 hover:bg-slate-50 dark:hover:bg-slate-900/20'
          ]"
        >
          <!-- Calendar block -->
          <div
            class="w-12 h-12 rounded-xl flex flex-col items-center justify-center shrink-0 shadow-sm transition-transform duration-200 group-hover:scale-105"
            :class="[
              index === 0
                ? 'bg-teal-600 text-white'
                : 'bg-white dark:bg-slate-800 text-teal-600 dark:text-teal-400 border border-slate-200 dark:border-slate-700'
            ]"
          >
            <span class="text-[9px] font-bold uppercase tracking-wider leading-none opacity-80">{{ holiday.monthname }}</span>
            <span class="text-base font-bold font-mono leading-none mt-0.5">{{ holiday.day }}</span>
          </div>

          <div class="min-w-0 flex-1">
            <h4 class="text-sm font-medium text-slate-900 dark:text-white truncate">
              {{ holiday.title }}
            </h4>
            <div class="flex flex-wrap items-center gap-2 mt-1">
              <span
                :class="[
                  'inline-block text-[10px] font-semibold px-2 py-0.5 rounded-md',
                  holiday.type === 'Regular Holiday'
                    ? 'bg-rose-100 dark:bg-rose-900/30 text-rose-700 dark:text-rose-400'
                    : 'bg-amber-100 dark:bg-amber-900/30 text-amber-700 dark:text-amber-400'
                ]"
              >
                {{ holiday.type }}
              </span>
              <span
                v-if="getDaysUntil(holiday) !== null"
                class="text-[10px] font-medium text-slate-400 dark:text-slate-500"
              >
                {{ formatCountdown(getDaysUntil(holiday)) }}
              </span>
            </div>
          </div>

          <!-- Next badge for first item -->
          <span
            v-if="index === 0"
            class="shrink-0 px-2 py-0.5 rounded-full text-[9px] font-bold uppercase tracking-wider bg-teal-600 text-white"
          >
            Next
          </span>
        </div>
      </div>
    </div>
  </div>
</template>
