<script setup>
const props = defineProps({
  requestType: { type: String, required: true },
  generatedEvents: { type: [Array, Object], default: () => [] },
  showGeneratedData: { type: Boolean, default: false },
  shiftsOption: { type: Array, default: () => [] },
  isGenerating: { type: Boolean, default: false },
  previewError: { type: String, default: '' },
  sectionTitle: { type: String, default: 'Schedule Preview' },
});

const emit = defineEmits(['generate', 'reset']);

defineExpose({});

const calculateOtHours = () => {
  const ev = props.generatedEvents;
  if (!ev || !ev.stime || !ev.etime) return '0.00';
  const [sh, sm] = ev.stime.split(':').map(Number);
  const [eh, em] = ev.etime.split(':').map(Number);
  let diff = eh * 60 + em - (sh * 60 + sm);
  if (diff < 0) diff += 24 * 60;
  return (diff / 60).toFixed(2);
};

const changeObtPeriod = (data) => {
  if (data.period == 2) {
    data.reghrs = data.origreghrs / 2;
    data.ftime = data.breakin;
    data.stime = data.origstime;
  } else if (data.period == 3) {
    data.reghrs = data.origreghrs / 2;
    data.stime = data.breakout;
    data.ftime = data.origftime;
  } else {
    data.reghrs = data.origreghrs;
    data.stime = data.origstime;
    data.ftime = data.origftime;
  }
};

const formatTime = (timeStr) => {
  if (!timeStr) return '';
  const parts = timeStr.split(':');
  if (parts.length < 2) return timeStr;
  const h = parseInt(parts[0], 10);
  const m = parts[1];
  const ampm = h >= 12 ? 'PM' : 'AM';
  const formattedHrs = h % 12 === 0 ? 12 : h % 12;
  return `${formattedHrs}:${m} ${ampm}`;
};

const calculateHours = (breakDuration, timein, timeout) => {
  if (!timein || !timeout) return '0.00';
  const parseTime = (time) => {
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
};
</script>

<template>
  <div class="space-y-3">
    <div class="flex items-center justify-between gap-3">
      <h4 class="text-sm font-semibold text-slate-700 dark:text-slate-300 flex items-center gap-2">
        <svg class="w-4 h-4 text-teal-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17V7m0 10a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2h2a2 2 0 012 2m0 10a2 2 0 002 2h2a2 2 0 002-2M9 7a2 2 0 012-2h2a2 2 0 012 2m0 10V7" />
        </svg>
        {{ sectionTitle }}
      </h4>
      <div class="flex items-center gap-2">
        <button
          type="button"
          @click="emit('reset')"
          class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-medium rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-600 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-700 transition-colors"
        >
          <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
          </svg>
          Reset
        </button>
        <button
          type="button"
          :disabled="isGenerating"
          @click="emit('generate')"
          class="inline-flex items-center gap-1.5 px-4 py-1.5 text-xs font-semibold rounded-lg bg-teal-600 hover:bg-teal-700 text-white shadow-sm disabled:opacity-60 transition-colors"
        >
          <span v-if="isGenerating" class="w-3.5 h-3.5 border-2 border-white/30 border-t-white rounded-full animate-spin"></span>
          <svg v-else class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
          </svg>
          {{ isGenerating ? 'Generating…' : 'Generate' }}
        </button>
      </div>
    </div>

    <div v-if="showGeneratedData" class="rounded-xl border border-slate-200 dark:border-slate-700 overflow-hidden shadow-sm">
      <!-- Change Shift -->
      <div v-if="requestType === 'cs'" class="flex flex-col">
        <div class="grid grid-cols-3 bg-teal-600 px-4 py-2.5 text-[10px] font-semibold uppercase tracking-wider text-white">
          <span>Date</span>
          <span class="text-center">Current Shift</span>
          <span class="text-right">New Shift</span>
        </div>
        <div class="divide-y divide-slate-100 dark:divide-slate-800 max-h-52 overflow-y-auto">
          <div
            v-for="(cs, i) in generatedEvents"
            :key="i"
            class="grid grid-cols-3 items-center gap-3 px-4 py-2.5 bg-white dark:bg-slate-800 hover:bg-slate-50/50 dark:hover:bg-slate-900/20"
          >
            <span class="text-xs font-medium text-slate-700 dark:text-slate-300">{{ cs.start }}</span>
            <span class="text-xs text-slate-500 text-center truncate">{{ cs.title }}</span>
            <select
              v-model="cs.newshift"
              class="w-full px-2 py-1.5 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-lg text-xs focus:outline-none focus:ring-2 focus:ring-teal-500/30"
            >
              <option value="">Select shift</option>
              <option v-for="s in shiftsOption" :key="s.id" :value="s.text">{{ s.text }}</option>
            </select>
          </div>
        </div>
      </div>

      <!-- Missed Logs -->
      <div v-else-if="requestType === 'aa'" class="flex flex-col">
        <div class="grid grid-cols-5 bg-teal-600 px-3 py-2.5 text-[10px] font-semibold uppercase tracking-wider text-white gap-1">
          <span>Date</span>
          <span class="truncate">Shift</span>
          <span class="text-center">In</span>
          <span class="text-center">Out</span>
          <span class="text-right">Hrs</span>
        </div>
        <div class="divide-y divide-slate-100 dark:divide-slate-800 max-h-52 overflow-y-auto">
          <div
            v-for="(aa, i) in generatedEvents"
            :key="i"
            class="grid grid-cols-5 items-center gap-2 px-3 py-2.5 bg-white dark:bg-slate-800"
          >
            <span class="text-[10px] font-medium text-slate-700 dark:text-slate-300 truncate">{{ aa.start }}</span>
            <span class="text-[10px] text-slate-500 truncate">{{ aa.title }}</span>
            <v-date-picker v-model:value="aa.timein" format="hh:mm a" value-type="format" type="time" placeholder="Time in" inputClass="tk-date-input" />
            <v-date-picker v-model:value="aa.timeout" format="hh:mm a" value-type="format" type="time" placeholder="Time out" inputClass="tk-date-input" />
            <span class="text-right text-xs font-bold text-teal-600 dark:text-teal-400">
              {{ calculateHours(aa.break, aa.timein, aa.timeout) }}
            </span>
          </div>
        </div>
      </div>

      <!-- Overtime -->
      <div v-else-if="requestType === 'ot'" class="p-4 bg-white dark:bg-slate-800 grid grid-cols-4 items-center gap-3">
        <span class="text-xs font-medium text-slate-700 dark:text-slate-300">{{ generatedEvents.title }}</span>
        <input type="time" v-model="generatedEvents.stime" disabled class="px-2 py-1.5 bg-slate-100 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-lg text-xs text-center text-slate-500" />
        <input type="time" v-model="generatedEvents.etime" class="px-2 py-1.5 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-lg text-xs text-center font-semibold focus:ring-2 focus:ring-teal-500/30" />
        <span class="text-right text-sm font-bold text-teal-600 dark:text-teal-400">{{ calculateOtHours() }} hrs</span>
      </div>

      <!-- OBT -->
      <div v-else-if="requestType === 'obt'" class="flex flex-col">
        <div class="grid grid-cols-4 bg-teal-600 px-3 py-2.5 text-[10px] font-semibold uppercase tracking-wider text-white gap-1">
          <span>Date</span>
          <span>Shift / Hrs</span>
          <span class="text-center">Period</span>
          <span class="text-right">Time</span>
        </div>
        <div class="divide-y divide-slate-100 dark:divide-slate-800 max-h-52 overflow-y-auto">
          <div
            v-for="(obt, i) in generatedEvents"
            :key="i"
            class="grid grid-cols-4 items-center gap-2 px-3 py-2.5 bg-white dark:bg-slate-800"
          >
            <span class="text-xs font-medium text-slate-700 dark:text-slate-300">{{ obt.start }}</span>
            <div>
              <p class="text-xs font-medium text-slate-800 dark:text-slate-200 truncate">{{ obt.title }}</p>
              <p class="text-[10px] font-semibold text-teal-600">{{ obt.reghrs }}h</p>
            </div>
            <select
              v-model="obt.period"
              @change="changeObtPeriod(obt)"
              class="px-1.5 py-1 text-xs rounded-lg border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900"
            >
              <option :value="1">Whole</option>
              <option :value="2">1st Half</option>
              <option :value="3">2nd Half</option>
            </select>
            <span class="text-right text-[10px] text-slate-500 whitespace-nowrap">{{ formatTime(obt.stime) }}–{{ formatTime(obt.ftime) }}</span>
          </div>
        </div>
      </div>
    </div>

    <!-- Empty state -->
    <div
      v-else
      class="flex flex-col items-center justify-center py-12 rounded-xl border-2 border-dashed border-slate-200 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-900/20"
    >
      <div class="w-12 h-12 rounded-xl bg-slate-100 dark:bg-slate-800 flex items-center justify-center mb-3">
        <svg class="w-6 h-6 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 17V7m0 10a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2h2a2 2 0 012 2m0 10a2 2 0 002 2h2a2 2 0 002-2M9 7a2 2 0 012-2h2a2 2 0 012 2m0 10V7" />
        </svg>
      </div>
      <p class="text-sm font-medium text-slate-600 dark:text-slate-400">No preview generated yet</p>
      <p class="text-xs text-slate-400 mt-1">Select dates and click <strong>Generate</strong></p>
    </div>

    <p v-if="previewError" class="text-xs font-medium text-rose-500">{{ previewError }}</p>
  </div>
</template>
