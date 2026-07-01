<template>
  <div class="card p-6 flex flex-col">
    <!-- Calendar Header -->
    <div class="flex items-center justify-between border-b border-slate-200 dark:border-slate-800 pb-4 mb-4">
      <div>
        <h3 class="text-sm font-bold tracking-tight text-slate-900 dark:text-white uppercase">Team Schedules</h3>
        <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">Interactive roster & active shift status</p>
      </div>
      
      <div class="flex items-center gap-4">
        <!-- Month Navigation -->
        <div class="flex items-center gap-1 bg-slate-100 dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded p-0.5">
          <button 
            type="button" 
            class="p-1 rounded text-slate-500 dark:text-slate-400 hover:text-slate-800 dark:hover:text-white hover:bg-slate-200 dark:hover:bg-slate-800 transition-colors"
            @click="triggerToast('Only June 2026 is mocked for this preview.', 'warning')"
          >
            <i class="mdi mdi-chevron-left text-base"></i>
          </button>
          <span class="text-xs font-bold text-slate-800 dark:text-slate-200 px-3 py-0.5">June 2026</span>
          <button 
            type="button" 
            class="p-1 rounded text-slate-500 dark:text-slate-400 hover:text-slate-800 dark:hover:text-white hover:bg-slate-200 dark:hover:bg-slate-800 transition-colors"
            @click="triggerToast('Only June 2026 is mocked for this preview.', 'warning')"
          >
            <i class="mdi mdi-chevron-right text-base"></i>
          </button>
        </div>

        <!-- View Toggle (Grid / List) -->
        <div class="flex items-center bg-slate-100 dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded p-0.5">
          <button 
            type="button" 
            class="px-2 py-0.5 rounded text-[11px] font-bold transition-colors"
            :class="viewMode === 'grid' ? 'bg-white dark:bg-slate-800 text-slate-900 dark:text-white shadow-sm' : 'text-slate-500 dark:text-slate-400 hover:text-slate-800 dark:hover:text-slate-300'"
            @click="viewMode = 'grid'"
          >
            Grid
          </button>
          <button 
            type="button" 
            class="px-2 py-0.5 rounded text-[11px] font-bold transition-colors"
            :class="viewMode === 'list' ? 'bg-white dark:bg-slate-800 text-slate-900 dark:text-white shadow-sm' : 'text-slate-500 dark:text-slate-400 hover:text-slate-800 dark:hover:text-slate-300'"
            @click="viewMode = 'list'"
          >
            List
          </button>
        </div>
      </div>
    </div>

    <!-- Calendar Legend & Filter Info -->
    <div class="flex flex-wrap items-center justify-between gap-3 text-[11px] mb-4">
      <div class="flex items-center gap-4 text-slate-500 dark:text-slate-400 font-semibold">
        <span class="flex items-center gap-1.5">
          <span class="w-2.5 h-2.5 rounded bg-emerald-500"></span>
          Day Shift
        </span>
        <span class="flex items-center gap-1.5">
          <span class="w-2.5 h-2.5 rounded bg-blue-500"></span>
          Evening Shift
        </span>
        <span class="flex items-center gap-1.5">
          <span class="w-2.5 h-2.5 rounded bg-indigo-500"></span>
          Night Shift
        </span>
      </div>
      <div class="text-slate-500 dark:text-slate-400 italic">
        * Click a cell to inspect specific day schedule
      </div>
    </div>

    <!-- Calendar Grid View -->
    <div v-show="viewMode === 'grid'" class="flex-grow">
      <!-- Weekday Headers -->
      <div class="grid grid-cols-7 gap-1 text-center text-[10px] font-black text-slate-400 dark:text-slate-500 uppercase tracking-wider mb-1">
        <div>Sun</div>
        <div>Mon</div>
        <div>Tue</div>
        <div>Wed</div>
        <div>Thu</div>
        <div>Fri</div>
        <div>Sat</div>
      </div>

      <!-- Calendar Days Grid -->
      <div class="grid grid-cols-7 gap-1 border border-slate-200 dark:border-slate-800 bg-slate-50/50 dark:bg-slate-900/40 p-1 rounded-lg">
        <!-- Empty slots before June 1 (June 1st, 2026 is Monday, so Sunday May 31 is blank) -->
        <div class="min-h-[85px] bg-slate-100/40 dark:bg-[#070a12]/40 rounded border border-transparent"></div>

        <!-- Active Calendar Days -->
        <div 
          v-for="day in 30" 
          :key="'day-' + day"
          class="min-h-[85px] border rounded p-1.5 transition-all cursor-pointer flex flex-col justify-between"
          :class="[
            formatDate(day) === selectedDate 
              ? 'border-emerald-500 bg-emerald-500/5 dark:bg-emerald-950/10 shadow-[0_0_8px_rgba(16,185,129,0.1)]' 
              : 'bg-white dark:bg-[#0B0F19]/60 border-slate-200 dark:border-slate-800/80 hover:border-slate-400 dark:hover:border-slate-700 hover:bg-slate-50/60 dark:hover:bg-slate-900/30'
          ]"
          @click="selectDay(day)"
        >
          <div class="flex items-center justify-between">
            <span 
              class="text-xs font-bold"
              :class="formatDate(day) === selectedDate ? 'text-emerald-600 dark:text-emerald-400' : 'text-slate-500 dark:text-slate-400'"
            >
              {{ day }}
            </span>
            <span 
              v-if="day === 19" 
              class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"
              title="Today"
            ></span>
          </div>

          <!-- Shifts on this day -->
          <div class="mt-1.5 space-y-1 flex-grow overflow-hidden flex flex-col justify-end">
            <div 
              v-for="(shift, index) in getDayShifts(day)" 
              :key="'shift-' + day + '-' + index"
              class="text-[9px] px-1 py-0.5 rounded font-bold border truncate w-full"
              :class="getShiftClass(shift.color)"
              :title="`${shift.name}: ${shift.shift}`"
            >
              {{ shift.name.split(' ')[0] }}
            </div>
            <!-- If no shifts assigned -->
            <div v-if="getDayShifts(day).length === 0" class="text-[9px] text-slate-400 dark:text-slate-600 text-center py-1">
              Off
            </div>
          </div>
        </div>

        <!-- Empty slots after June 30 (June 30th is Tuesday, so 4 empty slots to fill Saturday) -->
        <div 
          v-for="empty in 4" 
          :key="'empty-end-' + empty"
          class="min-h-[85px] bg-slate-100/40 dark:bg-[#070a12]/40 rounded border border-transparent"
        ></div>
      </div>
    </div>

    <!-- Calendar List View -->
    <div v-show="viewMode === 'list'" class="flex-grow max-h-[480px] overflow-y-auto pr-1">
      <div class="border border-slate-200 dark:border-slate-800 rounded-lg divide-y divide-slate-200 dark:divide-slate-800/50 bg-white dark:bg-[#0B0F19]/60">
        <div 
          v-for="day in 30" 
          :key="'list-day-' + day"
          class="p-3 flex items-center justify-between hover:bg-slate-50 dark:hover:bg-slate-900/30 cursor-pointer"
          :class="[formatDate(day) === selectedDate ? 'bg-emerald-500/5 dark:bg-emerald-950/10 border-l-2 border-l-emerald-500' : '']"
          @click="selectDay(day)"
        >
          <div class="flex items-center gap-4">
            <span class="text-sm font-bold w-6" :class="formatDate(day) === selectedDate ? 'text-emerald-600 dark:text-emerald-400' : 'text-slate-500 dark:text-slate-400'">
              {{ day }}
            </span>
            <span class="text-xs text-slate-500">June {{ day }}, 2026 ({{ getDayOfWeek(day) }})</span>
          </div>

          <div class="flex items-center gap-2 flex-wrap justify-end">
            <span 
              v-for="(s, idx) in getDayShifts(day)" 
              :key="idx"
              class="text-[10px] px-2 py-0.5 border rounded font-semibold animate-fade-in"
              :class="getShiftClass(s.color)"
            >
              {{ s.name }}: {{ s.shift }}
            </span>
            <span v-if="getDayShifts(day).length === 0" class="text-[10px] text-slate-400 dark:text-slate-500 italic">
              No shifts assigned
            </span>
          </div>
        </div>
      </div>
    </div>

    <!-- Selected Day Detail View Panel -->
    <div class="mt-4 border border-slate-200 dark:border-slate-800 bg-slate-50/50 dark:bg-[#070A12]/80 rounded-lg p-4">
      <div class="flex items-center justify-between mb-3 border-b border-slate-200 dark:border-slate-800 pb-2">
        <span class="text-xs font-bold text-slate-700 dark:text-slate-300">
          Assignments for June {{ selectedDayNumber }}, 2026 ({{ getDayOfWeek(selectedDayNumber) }})
        </span>
        <button 
          v-if="getDayShifts(selectedDayNumber).length > 0"
          type="button" 
          class="text-[11px] font-bold text-emerald-600 dark:text-emerald-400 hover:text-emerald-500 dark:hover:text-emerald-300 transition-colors flex items-center gap-1"
          @click="triggerToast('Edit schedule modal is not implemented in this demo.', 'info')"
        >
          <i class="mdi mdi-pencil-outline"></i> Adjust Roster
        </button>
      </div>

      <!-- Schedule Assignees -->
      <div v-if="getDayShifts(selectedDayNumber).length > 0" class="grid grid-cols-1 sm:grid-cols-2 gap-3">
        <div 
          v-for="(s, i) in getDayShifts(selectedDayNumber)" 
          :key="i"
          class="flex items-center gap-3 bg-white dark:bg-slate-900/60 border border-slate-200 dark:border-slate-800/80 rounded-lg p-2.5 shadow-sm"
        >
          <div class="w-8 h-8 rounded-lg bg-slate-100 dark:bg-slate-800 flex items-center justify-center text-xs font-extrabold text-slate-700 dark:text-white uppercase border border-slate-200 dark:border-slate-700">
            {{ s.name.charAt(0) }}{{ s.name.split(' ')[1] ? s.name.split(' ')[1].charAt(0) : '' }}
          </div>
          <div>
            <div class="text-xs font-bold text-slate-900 dark:text-white">{{ s.name }}</div>
            <div class="text-[10px] text-slate-500 dark:text-slate-400 flex items-center gap-1 mt-0.5">
              <span class="w-1.5 h-1.5 rounded-full" :class="getDotClass(s.color)"></span>
              {{ s.shift }}
            </div>
          </div>
        </div>
      </div>
      <div v-else class="text-xs text-slate-400 dark:text-slate-500 text-center py-4 italic">
        No shifts scheduled for this day. (Weekend roster or company holiday)
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed } from "vue";

const props = defineProps({
  shifts: {
    type: Array,
    default: () => []
  },
  selectedDate: {
    type: String,
    required: true
  },
  loading: {
    type: Boolean,
    default: false
  }
});

const emit = defineEmits(["update:selectedDate", "toast"]);

const viewMode = ref("grid");

// Convert day number to YYYY-MM-DD
function formatDate(day) {
  const pad = (n) => (n < 10 ? "0" + n : n);
  return `2026-06-${pad(day)}`;
}

const selectedDayNumber = computed(() => {
  const parts = props.selectedDate.split("-");
  return parseInt(parts[2], 10) || 19;
});

function selectDay(day) {
  emit("update:selectedDate", formatDate(day));
}

function getDayShifts(day) {
  const dt = formatDate(day);
  const list = Array.isArray(props.shifts) ? props.shifts : [];
  return list.filter((s) => s.date === dt);
}

function triggerToast(msg, type) {
  emit("toast", msg, type);
}

function getDayOfWeek(day) {
  const days = ["Sunday", "Monday", "Tuesday", "Wednesday", "Thursday", "Friday", "Saturday"];
  // June 1, 2026 is Monday
  const index = (day - 1 + 1) % 7;
  return days[index];
}

// Map shift color property to custom Tailwind flat designs
function getShiftClass(color) {
  switch (color) {
    case "emerald":
      return "bg-emerald-500/10 text-emerald-400 border-emerald-500/20";
    case "indigo":
      return "bg-indigo-500/10 text-indigo-400 border-indigo-500/20";
    case "blue":
      return "bg-blue-500/10 text-blue-400 border-blue-500/20";
    default:
      return "bg-slate-500/10 text-slate-400 border-slate-500/20";
  }
}

function getDotClass(color) {
  switch (color) {
    case "emerald": return "bg-emerald-500";
    case "indigo": return "bg-indigo-500";
    case "blue": return "bg-blue-500";
    default: return "bg-slate-500";
  }
}
</script>
