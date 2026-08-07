<template>
  <Modal :show="isOpen" dialog-class="max-w-2xl" @update:show="onUpdateShow">
    <div class="p-6 md:p-7 flex flex-col gap-6">
      <!-- Top Header Card -->
      <div class="flex items-start justify-between gap-4 border-b border-slate-100 dark:border-slate-700/80 pb-4">
        <div class="flex items-center gap-3.5 min-w-0">
          <div class="w-12 h-12 rounded-2xl bg-blue-500/10 dark:bg-blue-500/20 text-blue-600 dark:text-blue-400 flex items-center justify-center shrink-0 shadow-xs border border-blue-200/40 dark:border-blue-800/40">
            <i class="mdi mdi-calendar-clock-outline text-2xl"></i>
          </div>
          <div class="min-w-0">
            <div class="flex items-center gap-2">
              <span class="h-3 w-3 rounded-full shrink-0" :class="chipClass(shift?.color)"></span>
              <h3 class="text-base font-black text-slate-900 dark:text-white uppercase tracking-wide truncate">
                {{ shift?.name || 'Weekly Shift Pattern' }}
              </h3>
            </div>
            <p class="text-xs text-slate-500 dark:text-slate-400 font-mono mt-1 flex items-center gap-2 flex-wrap">
              <span class="px-2 py-0.5 rounded-md bg-slate-100 dark:bg-slate-700 font-bold text-slate-700 dark:text-slate-300">{{ shift?.code || 'CODE' }}</span>
              <span>•</span>
              <span>12-hr: {{ format12Hr(shift?.startTime) }} – {{ format12Hr(shift?.endTime) }}</span>
            </p>
          </div>
        </div>

        <button
          type="button"
          class="w-8 h-8 rounded-xl border border-slate-200 dark:border-slate-700 flex items-center justify-center text-slate-400 hover:text-slate-800 dark:hover:text-white hover:bg-slate-50 dark:hover:bg-slate-700 transition-all cursor-pointer shrink-0"
          @click="emit('close')"
        >
          <i class="mdi mdi-close text-lg"></i>
        </button>
      </div>

      <!-- Quick Summary KPI Pills -->
      <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
        <div class="p-3.5 rounded-2xl bg-slate-50/80 dark:bg-slate-900/40 border border-slate-200/60 dark:border-slate-700/60 flex items-center gap-3 min-w-0">
          <div class="w-9 h-9 rounded-xl bg-blue-500/10 dark:bg-blue-500/20 text-blue-600 dark:text-blue-400 flex items-center justify-center shrink-0">
            <i class="mdi mdi-clock-outline text-lg"></i>
          </div>
          <div class="min-w-0">
            <div class="text-[10px] font-black uppercase text-slate-400 tracking-wider">Shift Window</div>
            <div class="text-xs font-bold text-slate-800 dark:text-slate-200 truncate">
              {{ format12Hr(shift?.startTime) }} – {{ format12Hr(shift?.endTime) }}
            </div>
          </div>
        </div>

        <div class="p-3.5 rounded-2xl bg-slate-50/80 dark:bg-slate-900/40 border border-slate-200/60 dark:border-slate-700/60 flex items-center gap-3 min-w-0">
          <div class="w-9 h-9 rounded-xl bg-amber-500/10 dark:bg-amber-500/20 text-amber-600 dark:text-amber-400 flex items-center justify-center shrink-0">
            <i class="mdi mdi-coffee-outline text-lg"></i>
          </div>
          <div class="min-w-0">
            <div class="text-[10px] font-black uppercase text-slate-400 tracking-wider">Break Duration</div>
            <div class="text-xs font-bold text-slate-800 dark:text-slate-200 truncate">
              {{ shift?.breakMinutes || 60 }} Minutes
            </div>
          </div>
        </div>

        <div class="p-3.5 rounded-2xl bg-slate-50/80 dark:bg-slate-900/40 border border-slate-200/60 dark:border-slate-700/60 flex items-center gap-3 min-w-0">
          <div class="w-9 h-9 rounded-xl bg-emerald-500/10 dark:bg-emerald-500/20 text-emerald-600 dark:text-emerald-400 flex items-center justify-center shrink-0">
            <i class="mdi mdi-account-group-outline text-lg"></i>
          </div>
          <div class="min-w-0">
            <div class="text-[10px] font-black uppercase text-slate-400 tracking-wider">Assigned Roster</div>
            <div class="text-xs font-bold text-slate-800 dark:text-slate-200 truncate">
              {{ shift?.assignedEmployees || 0 }} Employees
            </div>
          </div>
        </div>
      </div>

      <!-- 7-Day Pattern Cards Grid -->
      <div class="space-y-3">
        <div class="flex items-center justify-between">
          <p class="text-[10px] font-black uppercase tracking-widest text-slate-500 dark:text-slate-400">
            Weekly 7-Day Schedule Pattern
          </p>
          <span class="text-[11px] font-semibold text-slate-400">
            Sunday – Saturday breakdown
          </span>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
          <div
            v-for="day in daysList"
            :key="day.key"
            class="flex items-center justify-between gap-3 p-3.5 rounded-2xl border border-slate-200/70 dark:border-slate-700/60 bg-white dark:bg-slate-800/80 shadow-xs hover:border-blue-400/50 transition-all duration-200 min-w-0"
          >
            <!-- Left side: Day indicator -->
            <div class="flex items-center gap-3 shrink-0">
              <span
                class="w-9 h-9 rounded-xl flex items-center justify-center text-xs font-black uppercase tracking-wider shrink-0"
                :class="day.key === 'sun' || day.key === 'sat' ? 'bg-amber-100 dark:bg-amber-950/60 text-amber-700 dark:text-amber-400' : 'bg-slate-100 dark:bg-slate-700 text-slate-700 dark:text-slate-200'"
              >
                {{ day.short }}
              </span>
              <div>
                <span class="text-xs font-black text-slate-900 dark:text-white block">
                  {{ day.label }}
                </span>
                <span class="text-[10px] text-slate-400 font-medium">
                  {{ day.key === 'sun' || day.key === 'sat' ? 'Weekend' : 'Workday' }}
                </span>
              </div>
            </div>

            <!-- Right side: Shift Pill & Time -->
            <div class="text-right min-w-0">
              <span
                class="inline-block max-w-full px-2.5 py-1 rounded-xl text-xs font-bold truncate"
                :class="getDayBadgeClass(day.key)"
                :title="getDayText(day.key)"
              >
                {{ getDayText(day.key) }}
              </span>
              <div v-if="getDayText(day.key) !== 'Rest Day'" class="text-[10px] text-slate-400 font-mono mt-0.5 truncate">
                {{ format12Hr(shift?.startTime) }} – {{ format12Hr(shift?.endTime) }}
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Footer Button -->
      <div class="flex items-center justify-end border-t border-slate-100 dark:border-slate-700/80 pt-4">
        <button
          type="button"
          class="px-6 py-2.5 bg-slate-900 dark:bg-slate-100 text-white dark:text-slate-900 rounded-xl text-xs font-bold shadow-sm hover:bg-slate-800 dark:hover:bg-white transition-all duration-200 hover:scale-[1.02] cursor-pointer"
          @click="emit('close')"
        >
          Close Pattern
        </button>
      </div>
    </div>
  </Modal>
</template>

<script setup lang="ts">
import Modal from '@/src/components/Modal.vue';

const props = defineProps<{
  isOpen: boolean;
  shift: any;
}>();

const emit = defineEmits<{
  (e: 'close'): void;
}>();

const daysList = [
  { key: 'sun', short: 'Sun', label: 'Sunday' },
  { key: 'mon', short: 'Mon', label: 'Monday' },
  { key: 'tue', short: 'Tue', label: 'Tuesday' },
  { key: 'wed', short: 'Wed', label: 'Wednesday' },
  { key: 'thu', short: 'Thu', label: 'Thursday' },
  { key: 'fri', short: 'Fri', label: 'Friday' },
  { key: 'sat', short: 'Sat', label: 'Saturday' },
];

function onUpdateShow(val: boolean) {
  if (!val) emit('close');
}

function format12Hr(timeStr?: string) {
  if (!timeStr || timeStr === '—') return '—';
  const parts = String(timeStr).split(':');
  if (parts.length < 2) return timeStr;
  let hrs = parseInt(parts[0], 10);
  const mins = parts[1];
  if (isNaN(hrs)) return timeStr;
  const ampm = hrs >= 12 ? 'PM' : 'AM';
  hrs = hrs % 12;
  if (hrs === 0) hrs = 12;
  return `${hrs}:${mins} ${ampm}`;
}

function chipClass(color?: string) {
  const classes: Record<string, string> = {
    emerald: 'bg-emerald-500',
    blue: 'bg-blue-500',
    indigo: 'bg-indigo-500',
    slate: 'bg-slate-500',
    amber: 'bg-amber-500',
  };
  return classes[color || ''] || 'bg-slate-400';
}

function getDayText(dayKey: string): string {
  if (!props.shift) return '—';

  const isRestShift = props.shift.color === 'slate' || String(props.shift.name).toLowerCase().includes('rest');
  if (isRestShift) return 'Rest Day';

  const propKey = `${dayKey}Shift`;
  if (props.shift[propKey]) {
    return props.shift[propKey];
  }

  if (dayKey === 'sun') return 'Rest Day';

  // Return clean name/code without double appending (timeFormatted)
  return props.shift.code || props.shift.name || 'Workday';
}

function getDayBadgeClass(dayKey: string): string {
  const text = getDayText(dayKey);
  if (text === 'Rest Day') {
    return 'bg-slate-100 dark:bg-slate-800 text-slate-500 dark:text-slate-400 border border-slate-200 dark:border-slate-700';
  }
  if (props.shift?.isNightShift || props.shift?.color === 'indigo') {
    return 'bg-indigo-50 dark:bg-indigo-950/60 text-indigo-700 dark:text-indigo-300 border border-indigo-200/60 dark:border-indigo-800/40';
  }
  return 'bg-blue-50 dark:bg-blue-950/60 text-blue-700 dark:text-blue-300 border border-blue-200/60 dark:border-blue-800/40';
}
</script>
