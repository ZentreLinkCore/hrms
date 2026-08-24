<template>
  <div class="rounded-2xl border border-red-100 dark:border-red-950/50 bg-gradient-to-b from-red-50/50 to-white dark:from-red-950/15 dark:to-slate-900/40 overflow-hidden shadow-xs">
    <!-- Section Header Bar -->
    <div class="flex items-center justify-between gap-3 px-4 py-3.5 border-b border-red-100/80 dark:border-red-950/40 bg-white/60 dark:bg-slate-900/40">
      <div class="flex items-center gap-2.5 min-w-0">
        <div class="w-9 h-9 rounded-xl bg-red-600/10 border border-red-600/20 text-red-600 dark:text-red-400 flex items-center justify-center shrink-0">
          <i :class="['mdi text-lg', headerIcon]"></i>
        </div>
        <div class="min-w-0">
          <p class="text-xs font-black text-slate-800 dark:text-slate-100 uppercase tracking-wide truncate">{{ headerTitle }}</p>
          <p class="text-[10.5px] text-slate-500 dark:text-slate-400 truncate">{{ headerSubtitle }}</p>
        </div>
      </div>
      <div class="flex items-center gap-2 shrink-0">
        <button
          v-if="showGeneratedData"
          type="button"
          @click="$emit('reset')"
          class="inline-flex items-center gap-1 px-2.5 py-1.5 text-[11px] font-bold rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-600 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-700 transition-colors cursor-pointer"
        >
          <i class="mdi mdi-restore text-xs"></i>
          <span>Reset</span>
        </button>
        <button
          type="button"
          :disabled="isGenerating"
          @click="$emit('generate')"
          class="inline-flex items-center gap-1.5 px-3.5 py-1.5 bg-red-600 hover:bg-red-700 disabled:opacity-50 disabled:cursor-not-allowed text-white text-[11px] font-bold rounded-xl shadow-xs shadow-red-600/20 transition-all active:scale-95 cursor-pointer"
        >
          <i :class="['mdi text-sm leading-none', isGenerating ? 'mdi-loading mdi-spin' : 'mdi-calendar-sync-outline']"></i>
          <span>{{ isGenerating ? 'Generating…' : 'Generate Schedule' }}</span>
        </button>
      </div>
    </div>

    <div class="p-4">
      <!-- Empty State (before generation) -->
      <div
        v-if="!showGeneratedData"
        class="flex flex-col items-center justify-center text-center py-7 px-4 rounded-xl border border-dashed border-red-200 dark:border-red-950/60 bg-white/70 dark:bg-slate-900/30"
      >
        <div class="w-11 h-11 rounded-full bg-red-50 dark:bg-red-950/50 text-red-500 flex items-center justify-center mb-2">
          <i class="mdi mdi-calendar-search text-xl"></i>
        </div>
        <p class="text-xs font-bold text-slate-700 dark:text-slate-200">{{ emptyTitle }}</p>
        <p class="text-[10.5px] text-slate-400 mt-0.5 max-w-[260px]">
          Select the date range above, then click <strong class="text-red-600 dark:text-red-400">Generate Schedule</strong> to preview.
        </p>
      </div>

      <!-- Loading Skeleton -->
      <div v-else-if="isGenerating" class="space-y-2.5">
        <div v-for="n in 3" :key="n" class="h-16 rounded-xl bg-slate-100 dark:bg-slate-800/60 animate-pulse"></div>
      </div>

      <!-- 1. CHANGE SHIFT (cs) -->
      <div v-else-if="requestType === 'cs'" class="space-y-3">
        <!-- Bulk Apply Bar -->
        <div class="flex items-center gap-2.5 p-2.5 rounded-xl bg-white dark:bg-slate-900/60 border border-slate-200/80 dark:border-slate-800 shadow-2xs">
          <div class="w-7 h-7 rounded-lg bg-red-50 dark:bg-red-950/50 text-red-500 flex items-center justify-center shrink-0">
            <i class="mdi mdi-lightning-bolt text-sm"></i>
          </div>
          <span class="text-[10.5px] font-bold text-slate-500 dark:text-slate-400 shrink-0 hidden sm:inline">Apply to all:</span>
          <c-select
            :model-value="masterShift"
            @update:model-value="handleMasterShiftChange"
            :options="shiftsOption"
            placeholder="Choose a new shift for every day"
            searchable
            class="flex-1 text-xs"
          />
        </div>

        <!-- Progress Indicator -->
        <div class="flex items-center gap-2.5 px-0.5">
          <div class="flex-1 h-1.5 rounded-full bg-slate-100 dark:bg-slate-800 overflow-hidden">
            <div class="h-full bg-red-600 transition-all duration-300" :style="{ width: csConfiguredPercent + '%' }"></div>
          </div>
          <span class="text-[10px] font-bold text-slate-400 shrink-0">{{ csConfiguredCount }}/{{ (generatedEvents as any[]).length }} configured</span>
        </div>

        <!-- Shift Day Cards List -->
        <div class="space-y-2 max-h-64 overflow-y-auto pr-0.5 scrollbar-thin">
          <div
            v-for="(ev, idx) in (generatedEvents as any[])"
            :key="idx"
            class="flex items-center gap-3 p-2.5 rounded-xl border transition-all"
            :class="ev.newshift ? 'border-red-200 dark:border-red-900/60 bg-red-50/40 dark:bg-red-950/20' : 'border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900/40'"
          >
            <!-- Date Badge -->
            <div
              class="flex flex-col items-center justify-center w-11 h-11 rounded-lg shrink-0 transition-colors shadow-2xs"
              :class="ev.newshift ? 'bg-red-600 text-white' : 'bg-slate-100 dark:bg-slate-800 text-slate-500 dark:text-slate-400'"
            >
              <span class="text-[8px] font-bold uppercase leading-none">{{ dayNameOf(ev.start) }}</span>
              <span class="text-sm font-black leading-tight">{{ dayNumberOf(ev.start) }}</span>
            </div>

            <!-- Current -> New Shift Flow -->
            <div class="flex-1 min-w-0 flex items-center gap-2">
              <div class="min-w-0 flex-1">
                <p class="text-[8px] font-extrabold uppercase text-slate-400 dark:text-slate-500 tracking-wide">Current</p>
                <p class="text-[11px] font-semibold text-slate-700 dark:text-slate-300 truncate">{{ ev.title }}</p>
              </div>
              <i class="mdi mdi-arrow-right text-slate-300 dark:text-slate-600 shrink-0"></i>
              <div class="min-w-0 flex-1">
                <p class="text-[8px] font-extrabold uppercase text-red-500 dark:text-red-400 tracking-wide">New Shift</p>
                <c-select
                  v-model="ev.newshift"
                  :options="shiftsOption"
                  placeholder="Select Shift"
                  searchable
                  class="w-full text-xs"
                />
              </div>
            </div>

            <!-- Clear button -->
            <button
              v-if="ev.newshift"
              type="button"
              @click="ev.newshift = null"
              class="text-slate-300 hover:text-rose-500 p-1 rounded-lg transition-colors shrink-0"
              title="Clear selection"
            >
              <i class="mdi mdi-close-circle text-base leading-none"></i>
            </button>
            <div v-else class="w-3 h-3 rounded-full border-2 border-dashed border-slate-300 dark:border-slate-600 shrink-0" title="Pending"></div>
          </div>
        </div>
      </div>

      <!-- 2. MISSED LOGS (aa) -->
      <div v-else-if="requestType === 'aa'" class="space-y-2 max-h-64 overflow-y-auto pr-0.5 scrollbar-thin">
        <div
          v-for="(ev, idx) in (generatedEvents as any[])"
          :key="idx"
          class="flex items-center gap-3 p-2.5 rounded-xl border transition-all"
          :class="(ev.timein && ev.timeout) ? 'border-emerald-200 dark:border-emerald-900/60 bg-emerald-50/40 dark:bg-emerald-950/20' : 'border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900/40'"
        >
          <!-- Date Badge -->
          <div
            class="flex flex-col items-center justify-center w-11 h-11 rounded-lg shrink-0 transition-colors shadow-2xs"
            :class="(ev.timein && ev.timeout) ? 'bg-emerald-600 text-white' : 'bg-slate-100 dark:bg-slate-800 text-slate-500 dark:text-slate-400'"
          >
            <span class="text-[8px] font-bold uppercase leading-none">{{ dayNameOf(ev.start) }}</span>
            <span class="text-sm font-black leading-tight">{{ dayNumberOf(ev.start) }}</span>
          </div>

          <!-- Time Inputs Grid -->
          <div class="flex-1 min-w-0 grid grid-cols-3 gap-2 items-end">
            <div class="min-w-0">
              <p class="text-[8px] font-extrabold uppercase text-slate-400 dark:text-slate-500 tracking-wide mb-0.5">Time In</p>
              <v-date-picker
                v-model:value="ev.timein"
                format="hh:mm a"
                value-type="format"
                type="time"
                placeholder="In"
                class="w-full"
                inputClass="tk-date-input"
              />
            </div>
            <div class="min-w-0">
              <p class="text-[8px] font-extrabold uppercase text-slate-400 dark:text-slate-500 tracking-wide mb-0.5">Time Out</p>
              <v-date-picker
                v-model:value="ev.timeout"
                format="hh:mm a"
                value-type="format"
                type="time"
                placeholder="Out"
                class="w-full"
                inputClass="tk-date-input"
              />
            </div>
            <div class="min-w-0 text-right">
              <p class="text-[8px] font-extrabold uppercase text-emerald-500 dark:text-emerald-400 tracking-wide mb-0.5">Hours</p>
              <p class="text-xs font-black text-emerald-700 dark:text-emerald-300 font-mono">
                {{ calculateHours(ev.break, ev.timein, ev.timeout) }}h
              </p>
            </div>
          </div>
        </div>
      </div>

      <!-- 3. OVERTIME (ot) -->
      <div v-else-if="requestType === 'ot'" class="space-y-3">
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5">
          <div class="p-3 rounded-xl bg-white dark:bg-slate-900/60 border border-slate-200/80 dark:border-slate-800 shadow-2xs">
            <p class="text-[8px] font-extrabold uppercase text-slate-400 tracking-wide mb-0.5">Shift</p>
            <p class="text-xs font-bold text-slate-800 dark:text-slate-200 truncate">{{ (generatedEvents as any)?.title || 'Regular Shift' }}</p>
          </div>
          <div class="p-3 rounded-xl bg-white dark:bg-slate-900/60 border border-slate-200/80 dark:border-slate-800 shadow-2xs">
            <p class="text-[8px] font-extrabold uppercase text-slate-400 tracking-wide mb-0.5">Reference Time</p>
            <p class="text-xs font-bold text-slate-800 dark:text-slate-200 font-mono">
              {{ formatTimeDisplay((generatedEvents as any)?.stime) }} – {{ formatTimeDisplay((generatedEvents as any)?.etime) }}
            </p>
          </div>
          <div
            class="p-3 rounded-xl border shadow-2xs"
            :class="otPlanHours < 1 ? 'bg-rose-50/60 dark:bg-rose-950/30 border-rose-200/70 dark:border-rose-800/50' : 'bg-purple-50/60 dark:bg-purple-950/30 border-purple-200/70 dark:border-purple-800/50'"
          >
            <p class="text-[8px] font-extrabold uppercase tracking-wide mb-0.5" :class="otPlanHours < 1 ? 'text-rose-500' : 'text-purple-500'">Est. OT Hours</p>
            <p class="text-xs font-black" :class="otPlanHours < 1 ? 'text-rose-700 dark:text-rose-300' : 'text-purple-700 dark:text-purple-300'">
              {{ otPlanHours }}h
            </p>
          </div>
        </div>

        <div v-if="otPlanHours < 1" class="flex items-start gap-1.5 p-2.5 rounded-xl bg-rose-50/70 dark:bg-rose-950/20 border border-rose-200/70 dark:border-rose-800/40">
          <i class="mdi mdi-alert-circle-outline text-rose-500 text-sm shrink-0 mt-px"></i>
          <p class="text-[10.5px] font-semibold text-rose-600 dark:text-rose-400">
            Estimated overtime is less than 1 hour. Overtime must be at least 1 hour beyond regular shift hours.
          </p>
        </div>
        <p v-else class="text-[10px] text-slate-400 flex items-center gap-1">
          <i class="mdi mdi-information-outline"></i>
          Final overtime hours will be validated against the employee's verified timesheet logs upon review.
        </p>
      </div>

      <!-- 4. OFFICIAL BUSINESS (obt) -->
      <div v-else-if="requestType === 'obt'" class="space-y-2 max-h-60 overflow-y-auto pr-0.5 scrollbar-thin">
        <div
          v-for="(ev, idx) in (generatedEvents as any[])"
          :key="idx"
          class="flex items-center gap-3 p-3 rounded-xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900/40 hover:border-indigo-400 dark:hover:border-indigo-500 transition-all shadow-2xs"
        >
          <!-- Date Badge -->
          <div class="flex flex-col items-center justify-center w-11 h-11 rounded-lg shrink-0 bg-indigo-600 text-white shadow-2xs">
            <span class="text-[8px] font-bold uppercase leading-none">{{ dayNameOf(ev.start) }}</span>
            <span class="text-sm font-black leading-tight">{{ dayNumberOf(ev.start) }}</span>
          </div>
          <div class="flex-1 min-w-0">
            <p class="text-xs font-bold text-slate-800 dark:text-slate-100 truncate">{{ ev.title }}</p>
            <p class="text-[10.5px] font-bold text-indigo-600 dark:text-indigo-400 mt-0.5 font-mono">
              {{ ev.reghrs }}h · {{ formatTimeDisplay(ev.stime) }} – {{ formatTimeDisplay(ev.ftime) }}
            </p>
          </div>
          <div class="w-32 shrink-0">
            <c-select
              v-model="ev.period"
              :options="periodOptions"
              placeholder="Period"
              class="w-full text-xs"
              @change="changeObtPeriod(ev)"
            />
          </div>
        </div>
      </div>

      <!-- 5. LEAVES (leave) -->
      <div v-else-if="requestType === 'leave'" class="space-y-2 max-h-60 overflow-y-auto pr-0.5 scrollbar-thin">
        <div
          v-for="(ev, idx) in (generatedEvents as any[])"
          :key="idx"
          class="flex items-center gap-3 p-3 rounded-xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900/40 hover:border-teal-400 dark:hover:border-teal-500 transition-all shadow-2xs"
        >
          <!-- Date Badge -->
          <div class="flex flex-col items-center justify-center w-11 h-11 rounded-lg shrink-0 bg-teal-600 text-white shadow-2xs">
            <span class="text-[8px] font-bold uppercase leading-none">{{ dayNameOf(ev.start) }}</span>
            <span class="text-sm font-black leading-tight">{{ dayNumberOf(ev.start) }}</span>
          </div>
          <div class="flex-1 min-w-0">
            <p class="text-xs font-bold text-slate-800 dark:text-slate-100 truncate">{{ ev.title }}</p>
            <p class="text-[10.5px] font-bold text-teal-600 dark:text-teal-400 mt-0.5 font-mono">
              {{ ev.days }} day(s) · {{ ev.reghrs }}h
            </p>
          </div>
          <div class="w-32 shrink-0">
            <c-select
              v-model="ev.period"
              :options="periodOptions"
              placeholder="Period"
              class="w-full text-xs"
              @change="changeLeavePeriod(ev)"
            />
          </div>
        </div>
      </div>
    </div>

    <!-- Error message if any -->
    <div v-if="previewError" class="px-4 pb-3">
      <p class="text-xs font-bold text-rose-500 flex items-center gap-1">
        <i class="mdi mdi-alert-circle text-sm"></i>
        {{ previewError }}
      </p>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, computed } from 'vue';
import type { ShiftOption } from '../../../types/types.myteam';

const props = withDefaults(
  defineProps<{
    requestType: string;
    generatedEvents?: any;
    showGeneratedData?: boolean;
    shiftsOption?: ShiftOption[];
    isGenerating?: boolean;
    previewError?: string;
    sectionTitle?: string;
  }>(),
  {
    generatedEvents: () => [],
    showGeneratedData: false,
    shiftsOption: () => [],
    isGenerating: false,
    previewError: '',
    sectionTitle: 'Schedule Preview',
  }
);

defineEmits<{
  (e: 'generate'): void;
  (e: 'reset'): void;
}>();

const masterShift = ref<number | null>(null);

const periodOptions = [
  { id: 1, text: 'Whole Day' },
  { id: 2, text: '1st Half' },
  { id: 3, text: '2nd Half' },
];

const headerTitle = computed(() => {
  const titles: Record<string, string> = {
    cs: 'Shift Change Setup',
    aa: 'Time Log Correction',
    ot: 'Overtime Summary',
    obt: 'Trip Schedule Details',
    leave: 'Leave Schedule Breakdown',
  };
  return titles[props.requestType] || 'Schedule Preview';
});

const headerSubtitle = computed(() => {
  const subtitles: Record<string, string> = {
    cs: 'Set the new shift for each day in range',
    aa: 'Set the actual time in / out for each day',
    ot: 'Pulled from shift schedule & actual time logs',
    obt: 'Confirm the covered period for each day',
    leave: 'Confirm the covered leave period per day',
  };
  return subtitles[props.requestType] || 'Preview generated schedule';
});

const headerIcon = computed(() => {
  const icons: Record<string, string> = {
    cs: 'mdi-swap-horizontal',
    aa: 'mdi-clock-alert-outline',
    ot: 'mdi-account-clock-outline',
    obt: 'mdi-briefcase-outline',
    leave: 'mdi-calendar-minus',
  };
  return icons[props.requestType] || 'mdi-calendar-check';
});

const emptyTitle = computed(() => {
  const titles: Record<string, string> = {
    cs: 'No shift comparison yet',
    aa: 'No time logs generated yet',
    ot: 'No overtime summary yet',
    obt: 'No trip schedule yet',
    leave: 'No leave schedule generated yet',
  };
  return titles[props.requestType] || 'No schedule generated yet';
});

const csConfiguredCount = computed(() => {
  if (!Array.isArray(props.generatedEvents)) return 0;
  return props.generatedEvents.filter((ev: any) => ev.newshift).length;
});

const csConfiguredPercent = computed(() => {
  if (!Array.isArray(props.generatedEvents) || props.generatedEvents.length === 0) return 0;
  return Math.round((csConfiguredCount.value / props.generatedEvents.length) * 100);
});

const otPlanHours = computed(() => {
  const ev = props.generatedEvents;
  if (!ev || !ev.stime || !ev.etime) return 0;
  const [sh, sm] = ev.stime.split(':').map(Number);
  const [eh, em] = ev.etime.split(':').map(Number);
  let diff = eh * 60 + em - (sh * 60 + sm);
  if (diff < 0) diff += 24 * 60;
  return parseFloat((diff / 60).toFixed(2));
});

function handleMasterShiftChange(val: number | null) {
  masterShift.value = val;
  if (Array.isArray(props.generatedEvents)) {
    props.generatedEvents.forEach((ev: any) => {
      ev.newshift = val;
    });
  }
}

function dayNameOf(dateStr?: string): string {
  if (!dateStr) return '';
  const clean = dateStr.split('T')[0].split(' ')[0];
  const [y, m, d] = clean.split('-').map(Number);
  if (!y || !m || !d) return '';
  return new Date(y, m - 1, d).toLocaleDateString('en-US', { weekday: 'short' }).toUpperCase();
}

function dayNumberOf(dateStr?: string): string {
  if (!dateStr) return '';
  const clean = dateStr.split('T')[0].split(' ')[0];
  return clean.split('-').pop() || '';
}

function formatTimeDisplay(timeStr?: string): string {
  if (!timeStr || timeStr === '0' || timeStr === 0) return '—';
  const parts = String(timeStr).split(':');
  if (parts.length < 2) return String(timeStr);
  const h = parseInt(parts[0], 10);
  const m = parts[1];
  const ampm = h >= 12 ? 'PM' : 'AM';
  const formattedHrs = h % 12 === 0 ? 12 : h % 12;
  return `${formattedHrs}:${m} ${ampm}`;
}

function changeObtPeriod(data: any) {
  if (data.period === 2) {
    data.reghrs = (data.origreghrs || 8) / 2;
    data.ftime = data.breakin || data.origftime;
    data.stime = data.origstime;
  } else if (data.period === 3) {
    data.reghrs = (data.origreghrs || 8) / 2;
    data.stime = data.breakout || data.origstime;
    data.ftime = data.origftime;
  } else {
    data.reghrs = data.origreghrs;
    data.stime = data.origstime;
    data.ftime = data.origftime;
  }
}

function changeLeavePeriod(data: any) {
  if (data.period === 2) {
    data.reghrs = (data.origreghrs || 8) / 2;
    data.days = (data.origdays || 1) / 2;
    data.etime = data.breakin || data.origftime;
    data.stime = data.origstime;
  } else if (data.period === 3) {
    data.reghrs = (data.origreghrs || 8) / 2;
    data.days = (data.origdays || 1) / 2;
    data.stime = data.breakout || data.origstime;
    data.etime = data.origftime;
  } else {
    data.days = data.origdays || 1;
    data.reghrs = data.origreghrs || 8;
    data.stime = data.origstime;
    data.etime = data.origftime;
  }
}

function calculateHours(breakDuration: number, timein?: string, timeout?: string): string {
  if (!timein || !timeout) return '0.00';
  const parseTime = (time: string): number => {
    const match = time.match(/(\d+):(\d+)\s*(AM|PM)?/i);
    if (!match) return 0;
    let hours = parseInt(match[1], 10);
    const minutes = parseInt(match[2], 10);
    const period = match[3];
    if (period) {
      if (period.toUpperCase() === 'PM' && hours !== 12) hours += 12;
      if (period.toUpperCase() === 'AM' && hours === 12) hours = 0;
    }
    return hours * 60 + minutes;
  };
  let totalMinutes = parseTime(timeout) - parseTime(timein);
  if (totalMinutes < 0) totalMinutes += 24 * 60;
  const totalHours = totalMinutes / 60 - (breakDuration || 0);
  return totalHours > 0 ? totalHours.toFixed(2) : '0.00';
}
</script>
