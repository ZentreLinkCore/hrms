<template>
  <div class="rounded-2xl bg-white dark:bg-slate-800 border border-slate-200/80 dark:border-slate-700/80 border-t-2 border-t-[#CB793A]/50 dark:border-t-[#E2A35A]/40 p-4 md:p-5 shadow-sm">
    <div>
      <!-- Header with Clean Calendar Link -->
      <div class="flex items-center justify-between pb-3.5 border-b border-slate-100 dark:border-slate-750">
        <div>
          <h3 class="text-sm md:text-base font-extrabold text-slate-900 dark:text-white">
            Upcoming Work Schedule
          </h3>
          <p class="text-[11px] text-slate-500 dark:text-slate-400 mt-0.5">
            7-Day Weekly Schedule & Philippine public holidays
          </p>
        </div>

        <router-link
          to="/employee/calendar"
          class="inline-flex items-center gap-1 text-xs font-bold text-[#CB793A] dark:text-[#E2A35A] hover:underline shrink-0 ml-2"
        >
          <span>Full Calendar</span>
          <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
          </svg>
        </router-link>
      </div>

      <!-- Horizontal Schedule Carousel with Side Prev / Next Buttons -->
      <div class="mt-3.5 space-y-3">
        <div class="relative flex items-center gap-1 sm:gap-1.5">
          <!-- Left Prev Button -->
          <button
            type="button"
            class="w-7 h-7 shrink-0 rounded-full flex items-center justify-center bg-white dark:bg-slate-750 border border-slate-200/80 dark:border-slate-700 shadow-sm text-slate-600 dark:text-slate-300 hover:bg-[#CB793A] hover:text-white dark:hover:bg-[#CB793A] dark:hover:text-white hover:border-[#CB793A] disabled:opacity-20 disabled:pointer-events-none transition-all duration-200"
            :disabled="!canScrollLeft"
            title="Previous schedule days"
            aria-label="Previous schedule days"
            @click="scrollPrev"
          >
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7" />
            </svg>
          </button>

          <!-- Scrollable Carousel Viewport (Comfortable Card Size Preserved) -->
          <div
            ref="carouselRef"
            class="flex-1 flex items-center gap-2 overflow-x-auto no-scrollbar scroll-smooth snap-x py-1 px-0.5 cursor-grab active:cursor-grabbing select-none"
            @mousedown="startDrag"
            @mousemove="onDrag"
            @mouseup="stopDrag"
            @mouseleave="stopDrag"
            @scroll="updateScrollState"
          >
            <div
              v-for="day in schedule"
              :key="day.date"
              :data-today="day.is_today ? 'true' : undefined"
              :class="[
                'min-w-[66px] w-[66px] shrink-0 snap-start py-2 px-1 rounded-xl border text-center transition-all duration-200 flex flex-col items-center justify-between min-h-[78px] group shadow-xs',
                day.is_today
                  ? 'bg-[#CB793A]/15 border-[#CB793A]/60 dark:bg-[#E2A35A]/20 dark:border-[#E2A35A]/60 ring-2 ring-[#CB793A]/50 shadow-md'
                  : day.is_restday
                    ? 'bg-purple-50/70 dark:bg-purple-950/30 border-purple-200/60 dark:border-purple-900/40 hover:border-purple-400'
                    : day.is_holiday
                      ? 'bg-amber-50/70 dark:bg-amber-950/30 border-amber-200/60 dark:border-amber-900/40 hover:border-amber-400'
                      : day.leave_code
                        ? 'bg-teal-50/70 dark:bg-teal-950/30 border-teal-200/60 dark:border-teal-900/40 hover:border-teal-400'
                        : day.is_absent
                          ? 'bg-rose-50/70 dark:bg-rose-950/30 border-rose-200/60 dark:border-rose-900/40 hover:border-rose-400'
                          : 'bg-slate-50/80 dark:bg-slate-900/50 border-slate-200/70 dark:border-slate-750 hover:border-[#CB793A]/40'
              ]"
            >
              <!-- Day of Week -->
              <span
                :class="[
                  'text-[10px] uppercase font-black tracking-tight',
                  day.is_today ? 'text-[#CB793A] dark:text-[#E2A35A]' : 'text-slate-400 dark:text-slate-500'
                ]"
              >
                {{ day.day_name }}
              </span>

              <!-- Day Number -->
              <span
                :class="[
                  'w-6 h-6 rounded-full flex items-center justify-center text-xs font-black my-0.5 transition-transform group-hover:scale-110',
                  day.is_today
                    ? 'bg-[#CB793A] text-white dark:bg-[#E2A35A] dark:text-slate-950 shadow-xs'
                    : 'text-slate-800 dark:text-slate-200'
                ]"
              >
                {{ day.day_number }}
              </span>

              <!-- Bottom Status Tag: WORK / REST / HOLIDAY / SL / VL / ABSENT / TODAY -->
              <span
                v-if="day.is_restday"
                class="text-[9px] font-black uppercase tracking-wider text-purple-600 dark:text-purple-400"
              >
                REST
              </span>
              <span
                v-else-if="day.is_holiday"
                class="text-[9px] font-black uppercase tracking-wider text-amber-600 dark:text-amber-400 truncate max-w-[60px]"
                :title="day.holiday_name"
              >
                HOLIDAY
              </span>
              <span
                v-else-if="day.leave_code"
                class="text-[9px] font-black uppercase tracking-wider text-teal-600 dark:text-teal-400 font-mono"
                :title="day.leave_name || 'Approved Leave'"
              >
                {{ day.leave_code }}
              </span>
              <span
                v-else-if="day.is_absent"
                class="text-[9px] font-black uppercase tracking-wider text-rose-600 dark:text-rose-400 font-mono"
                title="Unfiled Absence / No Log"
              >
                ABSENT
              </span>
              <span
                v-else-if="day.is_today"
                class="text-[9px] font-black uppercase tracking-tight text-[#CB793A] dark:text-[#E2A35A]"
                :title="`${day.shift_name} (${day.shift_time})`"
              >
                TODAY
              </span>
              <span
                v-else
                class="text-[9px] font-black uppercase tracking-wider text-slate-600 dark:text-slate-300"
                :title="`${day.shift_name} (${day.shift_time})`"
              >
                WORK
              </span>
            </div>
          </div>

          <!-- Right Next Button -->
          <button
            type="button"
            class="w-7 h-7 shrink-0 rounded-full flex items-center justify-center bg-white dark:bg-slate-750 border border-slate-200/80 dark:border-slate-700 shadow-sm text-slate-600 dark:text-slate-300 hover:bg-[#CB793A] hover:text-white dark:hover:bg-[#CB793A] dark:hover:text-white hover:border-[#CB793A] disabled:opacity-20 disabled:pointer-events-none transition-all duration-200"
            :disabled="!canScrollRight"
            title="Next schedule days"
            aria-label="Next schedule days"
            @click="scrollNext"
          >
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7" />
            </svg>
          </button>
        </div>

        <!-- Weekly Summary Line -->
        <div class="flex items-center justify-between text-[11px] text-slate-400 dark:text-slate-500 pt-2 border-t border-slate-100 dark:border-slate-750">
          <span>Weekly Overview</span>
          <span class="font-bold text-slate-700 dark:text-slate-300">
            {{ workShiftsCount }} Work Shifts &bull; {{ restDaysCount }} Rest Days
          </span>
        </div>

        <!-- Upcoming Philippine Holiday Spotlight Cards (This Month) -->
        <div v-if="displayHolidays.length > 0" class="space-y-2 pt-1">
          <div class="flex items-center justify-between text-[11px] font-extrabold uppercase tracking-wider text-slate-400 dark:text-slate-500">
            <span>Holidays This Month</span>
            <span class="text-[10px] font-bold text-amber-600 dark:text-amber-400">
              {{ displayHolidays.length }} Holiday{{ displayHolidays.length > 1 ? 's' : '' }}
            </span>
          </div>

          <div
            v-for="holiday in displayHolidays"
            :key="holiday.id || holiday.name"
            class="p-2.5 rounded-xl bg-slate-50/80 dark:bg-slate-900/50 border border-slate-200/70 dark:border-slate-750 flex items-center justify-between gap-3 hover:border-amber-500/40 transition-colors"
          >
            <div class="flex items-center gap-2.5 min-w-0">
              <div class="w-7 h-7 rounded-lg bg-amber-500/10 text-amber-600 dark:text-amber-400 flex items-center justify-center font-bold shrink-0">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
              </div>
              <div class="min-w-0">
                <p class="text-xs font-extrabold text-slate-900 dark:text-white truncate">
                  {{ holiday.name }}
                </p>
                <p class="text-[10px] text-slate-500 dark:text-slate-400 truncate">
                  {{ holiday.formatted_date || formatHolidayDate(holiday.date) }} &bull; {{ holiday.type }}
                </p>
              </div>
            </div>

            <span
              :class="[
                'text-[10px] font-extrabold px-2 py-0.5 rounded-full border shrink-0',
                (holiday.days_away ?? 0) < 0
                  ? 'bg-slate-100 dark:bg-slate-800 text-slate-500 dark:text-slate-400 border-slate-200 dark:border-slate-700'
                  : 'bg-amber-100 dark:bg-amber-950/60 text-amber-700 dark:text-amber-400 border-amber-200 dark:border-amber-800/60'
              ]"
            >
              {{ formatDaysRemaining(holiday) }}
            </span>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, computed, onMounted, nextTick } from 'vue';
import { ScheduleDayItem, HolidayItem } from '../../types/dashboard.types';

const props = defineProps<{
  schedule: ScheduleDayItem[];
  holidays?: HolidayItem[];
  nextHoliday?: HolidayItem | null;
}>();

const displayHolidays = computed(() => {
  const allHolidays = props.holidays && props.holidays.length > 0
    ? props.holidays
    : (props.nextHoliday ? [props.nextHoliday] : []);

  if (!allHolidays.length) return [];

  const now = new Date();
  const currentMonthIndex = now.getMonth();
  const currentYear = now.getFullYear();

  // Filter strictly to holidays occurring in the current month
  return allHolidays.filter((h) => {
    if (!h.date) return false;
    const cleanDate = h.date.split(' ')[0];
    const parts = cleanDate.split('-');
    if (parts.length === 3) {
      const hYear = parseInt(parts[0], 10);
      const hMonth = parseInt(parts[1], 10) - 1;
      return hYear === currentYear && hMonth === currentMonthIndex;
    }
    return false;
  });
});

const formatHolidayDate = (dateStr?: string) => {
  if (!dateStr) return '';
  const cleanDate = dateStr.split(' ')[0];
  const parts = cleanDate.split('-');
  if (parts.length === 3) {
    const d = new Date(parseInt(parts[0]), parseInt(parts[1]) - 1, parseInt(parts[2]));
    return d.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' });
  }
  return cleanDate;
};

const workShiftsCount = computed(() => {
  return (props.schedule || []).filter((d) => !d.is_restday && !d.is_holiday).length;
});

const restDaysCount = computed(() => {
  return (props.schedule || []).filter((d) => d.is_restday).length;
});

const formatDaysRemaining = (holiday: HolidayItem) => {
  const days = holiday.days_away ?? holiday.days_remaining ?? 0;
  if (days < 0) return `${Math.abs(days)}d ago`;
  if (days === 0) return 'Today';
  if (days === 1) return 'Tomorrow';
  return `In ${days} days`;
};

const formatShiftBadge = (shiftTime?: string) => {
  if (!shiftTime || shiftTime === 'Rest Day') return 'Rest';
  const match = shiftTime.match(/(\d+):(\d+)\s*(AM|PM)\s*-\s*(\d+):(\d+)\s*(AM|PM)/i);
  if (match) {
    const sHour = match[1];
    const sMin = match[2] !== '00' ? `:${match[2]}` : '';
    const sMeridiem = match[3].toLowerCase()[0];
    const eHour = match[4];
    const eMin = match[5] !== '00' ? `:${match[5]}` : '';
    const eMeridiem = match[6].toLowerCase()[0];
    return `${sHour}${sMin}${sMeridiem}-${eHour}${eMin}${eMeridiem}`;
  }
  return shiftTime.length > 11 ? shiftTime.slice(0, 10) : shiftTime;
};

const carouselRef = ref<HTMLElement | null>(null);
const canScrollLeft = ref(false);
const canScrollRight = ref(true);

// Drag to scroll logic
const isDragging = ref(false);
const startX = ref(0);
const scrollLeftPos = ref(0);

const updateScrollState = () => {
  if (!carouselRef.value) return;
  const el = carouselRef.value;
  canScrollLeft.value = el.scrollLeft > 4;
  canScrollRight.value = el.scrollLeft + el.clientWidth < el.scrollWidth - 4;
};

const scrollPrev = () => {
  if (!carouselRef.value) return;
  carouselRef.value.scrollBy({ left: -210, behavior: 'smooth' });
};

const scrollNext = () => {
  if (!carouselRef.value) return;
  carouselRef.value.scrollBy({ left: 210, behavior: 'smooth' });
};

const startDrag = (e: MouseEvent) => {
  if (!carouselRef.value) return;
  isDragging.value = true;
  startX.value = e.pageX - carouselRef.value.offsetLeft;
  scrollLeftPos.value = carouselRef.value.scrollLeft;
};

const onDrag = (e: MouseEvent) => {
  if (!isDragging.value || !carouselRef.value) return;
  e.preventDefault();
  const x = e.pageX - carouselRef.value.offsetLeft;
  const walk = (x - startX.value) * 1.5;
  carouselRef.value.scrollLeft = scrollLeftPos.value - walk;
};

const stopDrag = () => {
  isDragging.value = false;
};

onMounted(async () => {
  await nextTick();
  updateScrollState();

  // Scroll internally inside carousel container only (without scrolling the page window)
  if (carouselRef.value) {
    const todayEl = carouselRef.value.querySelector('[data-today="true"]') as HTMLElement | null;
    if (todayEl) {
      const scrollTarget = todayEl.offsetLeft - carouselRef.value.offsetLeft;
      carouselRef.value.scrollLeft = Math.max(0, scrollTarget - 8);
      updateScrollState();
    }
  }
});
</script>

<style scoped>
/* Hide scrollbar for Chrome, Safari and Opera */
.no-scrollbar::-webkit-scrollbar {
  display: none;
}
/* Hide scrollbar for IE, Edge and Firefox */
.no-scrollbar {
  -ms-overflow-style: none;  /* IE and Edge */
  scrollbar-width: none;  /* Firefox */
}
</style>
