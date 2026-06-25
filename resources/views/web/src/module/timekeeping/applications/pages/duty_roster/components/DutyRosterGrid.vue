<template>
  <div class="bg-white dark:bg-slate-800 rounded-xl border border-slate-200/60 dark:border-slate-700 shadow-sm overflow-hidden flex flex-col">
    <!-- Grid Utilities / Legend Row -->
    <div class="flex flex-wrap items-center justify-between gap-3 px-5 py-3 border-b border-slate-100 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-900/30">
      <div class="flex items-center gap-1">
        <span class="text-xs font-bold text-slate-700 dark:text-slate-300">Legend:</span>
        <div class="flex flex-wrap gap-2 ml-2">
          <span class="legend-badge bg-blue-50 dark:bg-blue-950/40 text-blue-700 dark:text-blue-400 border border-blue-200 dark:border-blue-900/40">Scheduled</span>
          <span class="legend-badge bg-emerald-50 dark:bg-emerald-950/40 text-emerald-700 dark:text-emerald-400 border border-emerald-200 dark:border-emerald-900/40">Approved</span>
          <span class="legend-badge bg-amber-50 dark:bg-amber-950/40 text-amber-700 dark:text-amber-400 border border-amber-200 dark:border-amber-900/40">Pending</span>
          <span class="legend-badge bg-purple-50 dark:bg-purple-950/40 text-purple-700 dark:text-purple-400 border border-purple-200 dark:border-purple-900/40">WFH</span>
          <span class="legend-badge bg-rose-50 dark:bg-rose-950/40 text-rose-700 dark:text-rose-400 border border-rose-200 dark:border-rose-900/40">Leave</span>
          <span class="legend-badge bg-slate-100 dark:bg-slate-900 text-slate-600 dark:text-slate-400 border border-slate-200 dark:border-slate-800">Rest Day</span>
        </div>
      </div>
      <div class="text-xs text-slate-600 dark:text-slate-300 flex items-center gap-1.5">
        <i class="mdi mdi-gesture-drag-horizontal text-base animate-bounce"></i>
        <span>Drag & drop shift cards to swap or reschedule. Click a cell for details.</span>
      </div>
    </div>

    <!-- SKELETON LOADING STATE -->
    <div v-if="isLoading" class="p-6 space-y-4">
      <div class="flex items-center gap-4 border-b border-slate-200 dark:border-slate-800 pb-4">
        <div class="w-[200px] h-4 bg-slate-200 dark:bg-slate-800 rounded animate-pulse"></div>
        <div class="grow grid grid-cols-7 gap-2">
          <div v-for="i in 7" :key="i" class="h-4 bg-slate-200 dark:bg-slate-700 rounded animate-pulse"></div>
        </div>
      </div>
      <div v-for="r in 4" :key="r" class="flex items-center gap-4 py-2 border-b border-slate-100 dark:border-slate-900">
        <div class="w-[200px] flex items-center gap-3">
          <div class="w-9 h-9 rounded-full bg-slate-200 dark:bg-slate-800 animate-pulse"></div>
          <div class="space-y-2">
            <div class="w-24 h-3 bg-slate-200 dark:bg-slate-800 rounded animate-pulse"></div>
            <div class="w-16 h-2 bg-slate-200 dark:bg-slate-700 rounded animate-pulse"></div>
          </div>
        </div>
        <div class="grow grid grid-cols-7 gap-2">
          <div v-for="c in 7" :key="c" class="h-16 bg-slate-100 dark:bg-slate-900 rounded-lg animate-pulse"></div>
        </div>
      </div>
    </div>

    <!-- ERROR STATE -->
    <div v-else-if="isError" class="p-12 flex flex-col items-center justify-center text-center">
      <div class="w-12 h-12 bg-rose-50 dark:bg-rose-950/40 text-rose-500 rounded-full flex items-center justify-center text-2xl mb-4">
        <i class="mdi mdi-alert-circle"></i>
      </div>
      <h3 class="text-sm font-bold text-slate-900 dark:text-white">Roster Sync Error</h3>
      <p class="text-sm text-slate-600 dark:text-slate-300 mt-1 max-w-sm">
        {{ errorMessage || 'Something went wrong while retrieving shift schedules. Please try again.' }}
      </p>
      <button 
        type="button" 
        class="mt-4 px-4 py-1.5 bg-slate-100 dark:bg-slate-700 hover:bg-slate-200 dark:hover:bg-slate-600 rounded-lg text-xs font-semibold text-slate-700 dark:text-slate-200 transition-colors"
        @click="$emit('refetch')"
      >
        Retry Roster Load
      </button>
    </div>

    <!-- EMPTY STATE -->
    <div v-else-if="employees.length === 0" class="p-16 flex flex-col items-center justify-center text-center">
      <div class="w-12 h-12 bg-slate-100 dark:bg-slate-700 text-slate-400 dark:text-slate-400 rounded-full flex items-center justify-center text-2xl mb-4 border border-dashed border-slate-300 dark:border-slate-600">
        <i class="mdi mdi-account-search-outline"></i>
      </div>
      <h3 class="text-sm font-bold text-slate-900 dark:text-white">No Employees Found</h3>
      <p class="text-sm text-slate-600 dark:text-slate-300 mt-1 max-w-sm">
        Your current filters did not return any employees. Try adjusting your search query or department selections.
      </p>
    </div>

    <!-- ROSTER GRID (DESKTOP / TABLET HORIZONTAL VIEW) -->
    <div v-else class="hidden md:block overflow-x-auto grow max-w-full">
      <table class="w-full table-fixed border-collapse select-none">
        <!-- Table Head -->
        <thead>
          <tr class="bg-slate-50/80 dark:bg-slate-900/50 border-b border-slate-200 dark:border-slate-700">
            <!-- Sticky Employee Column Header -->
            <th class="sticky left-0 z-20 w-[260px] bg-slate-50/80 dark:bg-slate-800 border-r border-slate-200 dark:border-slate-700 p-4 text-left text-xs font-black uppercase text-slate-500 dark:text-slate-300 tracking-wider">
              Employee Details
            </th>
            <!-- Horizontal Day Columns Headers -->
            <th 
              v-for="date in activePeriodDays" 
              :key="date"
              class="w-[160px] p-3 text-center border-r border-slate-200 dark:border-slate-700"
              :class="{ 'bg-teal-500/5 dark:bg-teal-950/10': isToday(date) }"
            >
              <div class="text-xs font-black text-slate-500 dark:text-slate-300 uppercase tracking-wider">
                {{ formatDayName(date) }}
              </div>
              <div 
                class="text-sm font-black mt-1 inline-flex items-center justify-center w-6 h-6 rounded-full"
                :class="isToday(date) ? 'bg-teal-500 text-white shadow-sm shadow-teal-500/20' : 'text-slate-800 dark:text-white'"
              >
                {{ formatDayNumber(date) }}
              </div>
            </th>
          </tr>
        </thead>

        <!-- Table Body -->
        <tbody class="divide-y divide-slate-100 dark:divide-slate-700">
          <tr v-for="emp in employees" :key="emp.id" class="hover:bg-slate-50/80 dark:hover:bg-slate-700/30 transition-colors">
            <!-- Sticky Employee Left Cell -->
            <td class="sticky left-0 z-10 bg-white dark:bg-slate-800 border-r border-slate-200 dark:border-slate-700 p-4 shadow-[5px_0_10px_-5px_rgba(0,0,0,0.03)] dark:shadow-none">
              <div class="flex items-center gap-3">
                <!-- Avatar with fallback initials -->
                <div class="w-9 h-9 rounded-xl bg-slate-100 dark:bg-slate-700 border border-slate-200 dark:border-slate-600 flex items-center justify-center text-xs font-extrabold text-slate-700 dark:text-slate-200 uppercase shrink-0">
                  {{ emp.name.charAt(0) }}{{ emp.name.split(' ')[1]?.charAt(0) || '' }}
                </div>
                <div class="min-w-0">
                  <div class="text-sm font-bold text-slate-900 dark:text-white truncate" :title="emp.name">
                    {{ emp.name }}
                  </div>
                  <div class="text-xs text-slate-500 dark:text-slate-400 mt-0.5 font-semibold">
                    {{ emp.id }}
                  </div>
                  <div class="text-xs text-slate-600 dark:text-slate-300 font-medium truncate mt-0.5" :title="emp.position">
                    {{ emp.position }}
                  </div>
                </div>
              </div>
            </td>

            <!-- Horizontal Day Schedule Cells -->
            <td 
              v-for="date in activePeriodDays" 
              :key="date"
              class="p-2 border-r border-slate-200 dark:border-slate-700 transition-all select-none relative group"
              :class="[
                draggedOverCell === `${emp.id}-${date}` ? 'bg-teal-500/10 border-2 border-dashed border-teal-500 z-10' : '',
                isToday(date) ? 'bg-teal-500/2 dark:bg-teal-950/4' : ''
              ]"
              @dragover.prevent
              @dragenter.prevent="draggedOverCell = `${emp.id}-${date}`"
              @dragleave="draggedOverCell = null"
              @drop="onDrop($event, emp.id, date)"
            >
              <!-- Shift Card -->
              <div 
                v-if="roster[emp.id]?.[date]"
                draggable="true"
                class="shift-card"
                :class="getShiftCardClass(roster[emp.id][date].shiftCode)"
                @dragstart="onDragStart($event, emp.id, date, roster[emp.id][date])"
                @click="$emit('inspect-shift', emp, date, roster[emp.id][date])"
              >
                <div class="flex items-start justify-between min-w-0 gap-1">
                  <span class="text-xs font-bold truncate leading-tight flex items-center gap-1">
                    <i class="mdi" :class="getShiftIcon(roster[emp.id][date].shiftCode)"></i>
                    {{ roster[emp.id][date].shiftName }}
                  </span>
                  <span 
                    class="w-1.5 h-1.5 rounded-full shrink-0 mt-1"
                    :class="getShiftDotClass(roster[emp.id][date].shiftCode)"
                  ></span>
                </div>
                <div class="text-[11px] font-semibold mt-1 text-slate-600 dark:text-slate-300 truncate">
                  {{ roster[emp.id][date].timeRange }}
                </div>
                <div class="text-[11px] font-medium mt-0.5 text-slate-500 dark:text-slate-400 flex items-center gap-0.5 truncate">
                  <i class="mdi mdi-map-marker-outline"></i>
                  {{ roster[emp.id][date].location }}
                </div>
              </div>

              <!-- Empty / Missing schedule slot -->
              <div
                v-else
                class="empty-slot border-slate-200 dark:border-slate-700 hover:border-teal-400 dark:hover:border-teal-700 hover:bg-teal-50/5 dark:hover:bg-teal-950/5"
                @click="$emit('add-shift-at', emp, date)"
              >
                <div class="empty-slot-content group-hover:opacity-0 transition-opacity duration-200">
                  <div class="inline-flex items-center justify-center gap-1 text-xs font-semibold text-rose-600 dark:text-rose-400">
                    <i class="mdi mdi-alert-outline"></i>
                    <span>No Shift</span>
                  </div>
                </div>
                <div class="empty-slot-content opacity-0 group-hover:opacity-100 transition-opacity duration-200 text-teal-500 dark:text-teal-400">
                  <i class="mdi mdi-plus-circle-outline text-lg"></i>
                  <span class="text-[10px] font-bold uppercase mt-0.5">Assign</span>
                </div>
              </div>
            </td>
          </tr>
        </tbody>
      </table>
    </div>

    <!-- ROSTER MOBILE VIEW (COLLAPSIBLE EMPLOYEES LIST) -->
    <div class="block md:hidden grow max-h-[600px] overflow-y-auto divide-y divide-slate-100 dark:divide-slate-700">
      <div
        v-for="emp in employees"
        :key="'mobile-' + emp.id"
        class="bg-white dark:bg-slate-800 p-4 transition-all"
      >
        <!-- Employee Header Panel toggling daily list -->
        <div 
          class="flex items-center justify-between cursor-pointer"
          @click="toggleMobileEmpCollapse(emp.id)"
        >
          <div class="flex items-center gap-3">
            <div class="w-9 h-9 rounded-xl bg-slate-100 dark:bg-slate-700 border border-slate-200 dark:border-slate-600 flex items-center justify-center text-xs font-black text-slate-700 dark:text-slate-200">
              {{ emp.name.charAt(0) }}{{ emp.name.split(' ')[1]?.charAt(0) || '' }}
            </div>
            <div>
              <h4 class="text-sm font-bold text-slate-900 dark:text-white">{{ emp.name }}</h4>
              <p class="text-xs text-slate-600 dark:text-slate-300 mt-0.5">{{ emp.position }} • {{ emp.department }}</p>
            </div>
          </div>

          <button class="text-slate-500 dark:text-slate-400">
            <i 
              class="mdi text-xl transition-transform duration-250 block"
              :class="isMobileEmpCollapsed(emp.id) ? 'mdi-chevron-down' : 'mdi-chevron-up'"
            ></i>
          </button>
        </div>

        <!-- Expanded Days list of Shifts -->
        <div 
          v-show="!isMobileEmpCollapsed(emp.id)" 
          class="mt-4 pl-12 space-y-2 border-l border-slate-200 dark:border-slate-700"
        >
          <div 
            v-for="date in activePeriodDays" 
            :key="'mob-day-' + emp.id + '-' + date"
            class="flex items-center justify-between p-2.5 rounded-lg border text-sm"
            :class="[
              roster[emp.id]?.[date] ? getShiftCardClass(roster[emp.id][date].shiftCode) : 'border-dashed border-rose-200 bg-rose-50 dark:bg-rose-950/30 dark:border-rose-900/40 text-rose-700 dark:text-rose-400',
              isToday(date) ? 'ring-1 ring-teal-500' : ''
            ]"
            @click="roster[emp.id]?.[date] ? $emit('inspect-shift', emp, date, roster[emp.id][date]) : $emit('add-shift-at', emp, date)"
          >
            <div>
              <span class="font-bold text-slate-700 dark:text-slate-200 mr-1.5">{{ formatDayName(date) }} {{ formatDayNumber(date) }}:</span>
              <span v-if="roster[emp.id]?.[date]" class="font-bold inline-flex items-center gap-1 text-sm">
                <i class="mdi" :class="getShiftIcon(roster[emp.id][date].shiftCode)"></i>
                {{ roster[emp.id][date].shiftName }}
              </span>
              <span v-else class="font-semibold text-sm italic">Missing Schedule</span>
            </div>
            <div class="text-xs text-slate-600 dark:text-slate-300 flex items-center gap-2">
              <span>{{ roster[emp.id]?.[date] ? roster[emp.id][date].location : 'No Location' }}</span>
              <i class="mdi mdi-chevron-right text-base text-slate-400"></i>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Pagination Footer -->
    <div v-if="employees.length > 0 && pagination.last_page > 1" class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 px-5 py-4 border-t border-slate-100 dark:border-slate-700 bg-slate-50/30 dark:bg-slate-900/10">
      <p class="text-xs font-semibold text-slate-500 dark:text-slate-400">
        Showing page <span class="text-slate-800 dark:text-slate-200">{{ pagination.current_page }}</span> of <span class="text-slate-800 dark:text-slate-200">{{ pagination.last_page }}</span> (Total {{ pagination.total }} employees)
      </p>
      <div class="flex items-center gap-1.5 self-end sm:self-auto">
        <!-- Prev Button -->
        <button
          type="button"
          class="px-2.5 py-1.5 border border-slate-200 dark:border-slate-700 rounded-lg text-xs font-bold bg-white dark:bg-slate-800 text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700 transition-all disabled:opacity-50 disabled:pointer-events-none"
          :disabled="pagination.current_page <= 1"
          @click="$emit('page-changed', pagination.current_page - 1)"
        >
          <i class="mdi mdi-chevron-left"></i> Previous
        </button>
        <!-- Page Numbers -->
        <button
          v-for="page in pagination.last_page"
          :key="page"
          type="button"
          class="w-8 h-8 rounded-lg text-xs font-bold transition-all"
          :class="page === pagination.current_page 
            ? 'bg-teal-600 text-white shadow-sm shadow-teal-500/20' 
            : 'border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700'"
          @click="$emit('page-changed', page)"
        >
          {{ page }}
        </button>
        <!-- Next Button -->
        <button
          type="button"
          class="px-2.5 py-1.5 border border-slate-200 dark:border-slate-700 rounded-lg text-xs font-bold bg-white dark:bg-slate-800 text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700 transition-all disabled:opacity-50 disabled:pointer-events-none"
          :disabled="pagination.current_page >= pagination.last_page"
          @click="$emit('page-changed', pagination.current_page + 1)"
        >
          Next <i class="mdi mdi-chevron-right"></i>
        </button>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref } from "vue";

const props = defineProps({
  isLoading: {
    type: Boolean,
    required: true
  },
  isError: {
    type: Boolean,
    default: false
  },
  errorMessage: {
    type: String,
    default: ""
  },
  employees: {
    type: Array,
    required: true,
    default: () => []
  },
  roster: {
    type: Object,
    required: true,
    default: () => ({})
  },
  activePeriodDays: {
    type: Array,
    required: true
  },
  pagination: {
    type: Object,
    default: () => ({ current_page: 1, last_page: 1, total: 0, per_page: 10 })
  }
});

const emit = defineEmits([
  "drag-start",
  "drop-shift",
  "inspect-shift",
  "add-shift-at",
  "refetch",
  "page-changed"
]);

// Keep track of which employee rows are collapsed in mobile view
const collapsedMobileEmployees = ref({});

// Track the dragged over table cells
const draggedOverCell = ref(null);

function toggleMobileEmpCollapse(empId) {
  collapsedMobileEmployees.value[empId] = !collapsedMobileEmployees.value[empId];
}

function isMobileEmpCollapsed(empId) {
  // Default is expanded
  return collapsedMobileEmployees.value[empId] === true;
}

// Drag actions
function onDragStart(event, employeeId, date, shift) {
  event.dataTransfer.effectAllowed = "move";
  // Firefox requires dataTransfer.setData to work
  event.dataTransfer.setData("text/plain", `${employeeId}|${date}`);
  emit("drag-start", employeeId, date, shift);
}

function onDrop(event, employeeId, date) {
  draggedOverCell.value = null;
  emit("drop-shift", employeeId, date);
}

// Date Format Helpers
function isToday(dateStr) {
  return dateStr === "2026-06-19";
}

function formatDayName(dateStr) {
  const days = ["Sun", "Mon", "Tue", "Wed", "Thu", "Fri", "Sat"];
  return days[new Date(dateStr).getDay()];
}

function formatDayNumber(dateStr) {
  return new Date(dateStr).getDate();
}

// Style helpers mapping shift type code to Tailwind UI styles
function getShiftCardClass(code) {
  switch (code) {
    case "MORN":
      return "bg-blue-50 border-blue-200 dark:bg-blue-950/40 dark:border-blue-800 text-blue-900 dark:text-blue-200";
    case "NGHT":
      return "bg-indigo-50 border-indigo-200 dark:bg-indigo-950/40 dark:border-indigo-800 text-indigo-900 dark:text-indigo-200";
    case "REST":
      return "bg-slate-100 border-slate-200 dark:bg-slate-700/50 dark:border-slate-600 text-slate-700 dark:text-slate-200";
    case "LEAV":
      return "bg-rose-50 border-rose-200 dark:bg-rose-950/40 dark:border-rose-800 text-rose-900 dark:text-rose-200";
    case "WFH":
      return "bg-purple-50 border-purple-200 dark:bg-purple-950/40 dark:border-purple-800 text-purple-900 dark:text-purple-200";
    default:
      return "bg-slate-50 border-slate-200 dark:bg-slate-700/50 dark:border-slate-600 text-slate-800 dark:text-slate-200";
  }
}

function getShiftDotClass(code) {
  switch (code) {
    case "MORN": return "bg-blue-500";
    case "NGHT": return "bg-indigo-500";
    case "REST": return "bg-slate-400";
    case "LEAV": return "bg-rose-500";
    case "WFH": return "bg-purple-500";
    default: return "bg-slate-500";
  }
}

function getShiftIcon(code) {
  switch (code) {
    case "MORN": return "mdi-weather-sunny";
    case "NGHT": return "mdi-weather-night";
    case "REST": return "mdi-coffee-to-go-outline";
    case "LEAV": return "mdi-calendar-remove-outline";
    case "WFH": return "mdi-home-city-outline";
    default: return "mdi-clock-outline";
  }
}
</script>

<style scoped>
.legend-badge {
  padding: 0.25rem 0.625rem;
  border-radius: 0.375rem;
  font-size: 11px;
  font-weight: 700;
  user-select: none;
}
.shift-card {
  display: flex;
  flex-direction: column;
  padding: 0.625rem;
  border-radius: 0.75rem;
  border-width: 1px;
  cursor: grab;
  min-height: 72px;
  transition: all 0.3s ease;
}
.shift-card:active {
  cursor: grabbing;
}
.shift-card:hover {
  transform: translateY(-2px);
}
.empty-slot {
  position: relative;
  border-width: 1px;
  border-style: dashed;
  border-radius: 0.75rem;
  min-height: 72px;
  cursor: pointer;
  transition: all 0.3s ease;
}
.empty-slot-content {
  position: absolute;
  inset: 0;
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
}
</style>
