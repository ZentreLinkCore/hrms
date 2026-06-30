<template>
  <div class="bg-white dark:bg-slate-800 rounded-xl border border-slate-200/60 dark:border-slate-700/80 shadow-sm overflow-hidden flex flex-col">
    <!-- Grid Utilities / Legend Row -->
    <div class="flex flex-wrap items-center justify-between gap-3 px-5 py-3 border-b border-slate-100 dark:border-slate-700/80 bg-slate-50/50 dark:bg-slate-900/30">
      <div class="flex items-center gap-1">
        <span class="text-xs font-bold text-slate-700 dark:text-slate-300">Legend:</span>
        <div class="flex flex-wrap gap-2 ml-2">
          <span class="legend-badge bg-blue-50 dark:bg-blue-950/40 text-blue-700 dark:text-blue-400 border border-blue-200 dark:border-blue-900/40">Morning</span>
          <span class="legend-badge bg-purple-50 dark:bg-purple-950/40 text-purple-700 dark:text-purple-400 border border-purple-200 dark:border-purple-900/40">Evening</span>
          <span class="legend-badge bg-indigo-50 dark:bg-indigo-950/40 text-indigo-700 dark:text-indigo-400 border border-indigo-200 dark:border-indigo-900/40">Night</span>
          <span class="legend-badge bg-teal-50 dark:bg-teal-950/40 text-teal-700 dark:text-teal-400 border border-teal-200 dark:border-teal-900/40">WFH</span>
          <span class="legend-badge bg-rose-50 dark:bg-rose-950/40 text-rose-700 dark:text-rose-400 border border-rose-200 dark:border-rose-900/40">Leave</span>
          <span class="legend-badge bg-slate-100 dark:bg-slate-900 text-slate-600 dark:text-slate-400 border border-slate-200 dark:border-slate-800">Rest Day</span>
        </div>
      </div>
      <div class="text-xs text-slate-600 dark:text-slate-300 flex items-center gap-1.5 font-medium">
        <i class="mdi mdi-gesture-drag-horizontal text-base text-teal-500 animate-bounce"></i>
        <span>Drag shift cards onto another cell to swap. Click cells to modify.</span>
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
      <div class="w-12 h-12 bg-rose-50 dark:bg-rose-950/40 text-rose-500 rounded-full flex items-center justify-center text-2xl mb-4 shadow-sm">
        <i class="mdi mdi-alert-circle"></i>
      </div>
      <h3 class="text-sm font-bold text-slate-900 dark:text-white">Roster Sync Error</h3>
      <p class="text-sm text-slate-600 dark:text-slate-300 mt-1 max-w-sm">
        {{ errorMessage || 'Something went wrong while retrieving shift schedules.' }}
      </p>
      <button 
        type="button" 
        class="mt-4 px-4 py-2 bg-slate-100 hover:bg-slate-200 dark:bg-slate-700 dark:hover:bg-slate-600 rounded-xl text-xs font-bold text-slate-700 dark:text-slate-200 transition-colors"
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
      <p class="text-xs font-semibold text-slate-500 dark:text-slate-400 mt-1 max-w-xs">
        Try adjusting your filters or department selector to view employee schedules.
      </p>
    </div>

    <!-- ROSTER GRID (DESKTOP / TABLET HORIZONTAL VIEW) -->
    <div v-else class="hidden md:block overflow-x-auto grow max-w-full">
      <table class="w-full table-fixed border-collapse select-none">
        <thead>
          <tr class="bg-slate-50/80 dark:bg-slate-900/50 border-b border-slate-200 dark:border-slate-700">
            <!-- Sticky Employee Column Header -->
            <th class="sticky left-0 z-20 w-[240px] bg-slate-50 dark:bg-slate-800 border-r border-slate-200 dark:border-slate-700 p-4 text-left text-xs font-black uppercase text-slate-500 dark:text-slate-300 tracking-wider">
              Employee Details
            </th>
            <!-- Horizontal Day Columns Headers -->
            <th 
              v-for="date in activePeriodDays" 
              :key="date"
              class="w-[150px] p-3 text-center border-r border-slate-200 dark:border-slate-700"
              :class="{ 'bg-teal-500/5 dark:bg-teal-950/10': isToday(date) }"
            >
              <div class="text-[10px] font-black text-slate-400 dark:text-slate-500 uppercase tracking-wider">
                {{ formatDayName(date) }}
              </div>
              <div 
                class="text-xs font-black mt-1 inline-flex items-center justify-center w-6 h-6 rounded-full"
                :class="isToday(date) ? 'bg-teal-500 text-white shadow-sm shadow-teal-500/20' : 'text-slate-700 dark:text-white'"
              >
                {{ formatDayNumber(date) }}
              </div>
            </th>
          </tr>
        </thead>

        <tbody class="divide-y divide-slate-100 dark:divide-slate-700">
          <tr v-for="emp in employees" :key="emp.id" class="hover:bg-slate-50/50 dark:hover:bg-slate-700/20 transition-colors">
            <!-- Sticky Employee Left Cell -->
            <td class="sticky left-0 z-10 bg-white dark:bg-slate-800 border-r border-slate-200 dark:border-slate-700 p-4 shadow-[5px_0_10px_-5px_rgba(0,0,0,0.03)] dark:shadow-none">
              <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-teal-50 dark:bg-teal-900/30 border border-teal-100 dark:border-teal-800 flex items-center justify-center text-xs font-black text-teal-700 dark:text-teal-400 uppercase shrink-0">
                  {{ emp.name.charAt(0) }}{{ emp.name.split(' ')[1]?.charAt(0) || '' }}
                </div>
                <div class="min-w-0">
                  <div class="text-xs font-black text-slate-800 dark:text-white truncate" :title="emp.name">
                    {{ emp.name }}
                  </div>
                  <div class="text-[10px] text-slate-400 mt-0.5 font-bold tracking-wide uppercase">
                    {{ emp.id }}
                  </div>
                  <div class="text-[11px] text-slate-500 dark:text-slate-400 font-medium truncate mt-0.5" :title="emp.position">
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
                  <span class="text-[11px] font-black truncate leading-tight flex items-center gap-0.5">
                    <i class="mdi mr-0.5" :class="getShiftIcon(roster[emp.id][date].shiftCode)"></i>
                    {{ roster[emp.id][date].shiftName }}
                  </span>
                  <span 
                    class="w-1.5 h-1.5 rounded-full shrink-0 mt-1"
                    :class="getShiftDotClass(roster[emp.id][date].shiftCode)"
                  ></span>
                </div>
                <div class="text-[10px] font-bold mt-1 text-slate-500 dark:text-slate-400 truncate">
                  {{ roster[emp.id][date].timeRange }}
                </div>
                <div class="text-[10px] font-semibold mt-0.5 text-slate-400 dark:text-slate-500 flex items-center gap-0.5 truncate">
                  <i class="mdi mdi-map-marker-outline text-xs"></i>
                  {{ roster[emp.id][date].location }}
                </div>
                <div v-if="roster[emp.id][date].status === 'Draft'" class="absolute right-1 bottom-1">
                  <span class="text-[8px] px-1 bg-amber-500/10 text-amber-600 dark:text-amber-400 rounded-md font-bold uppercase tracking-wider border border-amber-500/20">Draft</span>
                </div>
              </div>

              <!-- Empty Slot -->
              <div
                v-else
                class="empty-slot border-slate-200 dark:border-slate-700/80 hover:border-teal-500 dark:hover:border-teal-700 hover:bg-teal-50/5 dark:hover:bg-teal-950/5"
                @click="$emit('add-shift-at', emp, date)"
              >
                <div class="empty-slot-content group-hover:opacity-0 transition-opacity duration-200">
                  <div class="inline-flex items-center justify-center gap-1 text-[10px] font-bold text-rose-600/70 dark:text-rose-500/80 uppercase tracking-wide">
                    <i class="mdi mdi-alert-outline"></i>
                    <span>No Shift</span>
                  </div>
                </div>
                <div class="empty-slot-content opacity-0 group-hover:opacity-100 transition-opacity duration-200 text-teal-600 dark:text-teal-400">
                  <i class="mdi mdi-plus-circle text-lg"></i>
                  <span class="text-[8px] font-black uppercase mt-0.5 tracking-wider">Assign</span>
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
            <div class="w-9 h-9 rounded-xl bg-teal-50 dark:bg-teal-900/30 border border-teal-100 dark:border-teal-800 flex items-center justify-center text-xs font-black text-teal-700 dark:text-teal-400">
              {{ emp.name.charAt(0) }}{{ emp.name.split(' ')[1]?.charAt(0) || '' }}
            </div>
            <div>
              <h4 class="text-xs font-black text-slate-800 dark:text-white">{{ emp.name }}</h4>
              <p class="text-[10px] text-slate-500 mt-0.5 font-bold">{{ emp.position }} • {{ emp.department }}</p>
            </div>
          </div>

          <button class="text-slate-500">
            <i 
              class="mdi text-xl transition-transform duration-200 block"
              :class="isMobileEmpCollapsed(emp.id) ? 'mdi-chevron-down' : 'mdi-chevron-up'"
            ></i>
          </button>
        </div>

        <!-- Expanded Days list of Shifts -->
        <div 
          v-show="!isMobileEmpCollapsed(emp.id)" 
          class="mt-4 pl-10 space-y-2 border-l border-slate-200 dark:border-slate-700"
        >
          <div 
            v-for="date in activePeriodDays" 
            :key="'mob-day-' + emp.id + '-' + date"
            class="flex items-center justify-between p-2.5 rounded-lg border text-xs cursor-pointer shadow-xs"
            :class="[
              roster[emp.id]?.[date] ? getShiftCardClass(roster[emp.id][date].shiftCode) : 'border-dashed border-rose-200 bg-rose-50 dark:bg-rose-950/30 dark:border-rose-900/40 text-rose-700 dark:text-rose-400',
              isToday(date) ? 'ring-1 ring-teal-500' : ''
            ]"
            @click="roster[emp.id]?.[date] ? $emit('inspect-shift', emp, date, roster[emp.id][date]) : $emit('add-shift-at', emp, date)"
          >
            <div>
              <span class="font-extrabold text-slate-500 dark:text-slate-400 mr-1.5">{{ formatDayName(date) }} {{ formatDayNumber(date) }}:</span>
              <span v-if="roster[emp.id]?.[date]" class="font-bold inline-flex items-center gap-1 text-[11px]">
                <i class="mdi" :class="getShiftIcon(roster[emp.id][date].shiftCode)"></i>
                {{ roster[emp.id][date].shiftName }}
              </span>
              <span v-else class="font-semibold italic text-[11px] text-rose-500">Missing Schedule</span>
            </div>
            <div class="text-[10px] text-slate-500 dark:text-slate-400 flex items-center gap-1 font-bold">
              <span>{{ roster[emp.id]?.[date] ? roster[emp.id][date].location : 'No Location' }}</span>
              <i class="mdi mdi-chevron-right text-sm text-slate-400"></i>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Pagination Footer -->
    <div v-if="employees.length > 0 && pagination.last_page > 1" class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 px-5 py-4 border-t border-slate-100 dark:border-slate-700 bg-slate-50/30 dark:bg-slate-900/10">
      <p class="text-xs font-semibold text-slate-500 dark:text-slate-400">
        Showing page <span class="text-slate-800 dark:text-slate-200 font-extrabold">{{ pagination.current_page }}</span> of <span class="text-slate-800 dark:text-slate-200 font-extrabold">{{ pagination.last_page }}</span> (Total {{ pagination.total }} employees)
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
  isLoading: { type: Boolean, required: true },
  isError: { type: Boolean, default: false },
  errorMessage: { type: String, default: "" },
  employees: { type: Array, required: true, default: () => [] },
  roster: { type: Object, required: true, default: () => ({}) },
  activePeriodDays: { type: Array, required: true },
  pagination: { type: Object, default: () => ({ current_page: 1, last_page: 1, total: 0, per_page: 10 }) }
});

const emit = defineEmits([
  "drag-start",
  "drop-shift",
  "inspect-shift",
  "add-shift-at",
  "refetch",
  "page-changed"
]);

const collapsedMobileEmployees = ref({});
const draggedOverCell = ref(null);

function toggleMobileEmpCollapse(empId) {
  collapsedMobileEmployees.value[empId] = !collapsedMobileEmployees.value[empId];
}

function isMobileEmpCollapsed(empId) {
  return collapsedMobileEmployees.value[empId] === true;
}

// Drag actions
function onDragStart(event, employeeId, date, shift) {
  event.dataTransfer.effectAllowed = "move";
  // Package coordinates as JSON
  event.dataTransfer.setData("application/json", JSON.stringify({ employeeId, date, shift }));
  emit("drag-start", employeeId, date, shift);
}

function onDrop(event, employeeId, date) {
  draggedOverCell.value = null;
  try {
    const rawData = event.dataTransfer.getData("application/json");
    if (rawData) {
      const source = JSON.parse(rawData);
      emit("drop-shift", source.employeeId, source.date, employeeId, date);
    }
  } catch (err) {
    console.error("Drop parsing error:", err);
  }
}

// Helpers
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

function getShiftCardClass(code) {
  switch (code) {
    case "MORN":
      return "bg-blue-50 border-blue-200 dark:bg-blue-950/40 dark:border-blue-800 text-blue-900 dark:text-blue-200";
    case "EVEN":
      return "bg-purple-50 border-purple-200 dark:bg-purple-950/40 dark:border-purple-800 text-purple-900 dark:text-purple-200";
    case "NIGH":
    case "NGHT":
      return "bg-indigo-50 border-indigo-200 dark:bg-indigo-950/40 dark:border-indigo-800 text-indigo-900 dark:text-indigo-200";
    case "REST":
      return "bg-slate-100 border-slate-200 dark:bg-slate-700/50 dark:border-slate-650 text-slate-700 dark:text-slate-200";
    case "LEAV":
      return "bg-rose-50 border-rose-200 dark:bg-rose-950/40 dark:border-rose-800 text-rose-900 dark:text-rose-200";
    case "WFH":
      return "bg-teal-50 border-teal-200 dark:bg-teal-950/40 dark:border-teal-850 text-teal-900 dark:text-teal-250";
    default:
      return "bg-slate-50 border-slate-200 dark:bg-slate-700/50 dark:border-slate-600 text-slate-800 dark:text-slate-200";
  }
}

function getShiftDotClass(code) {
  switch (code) {
    case "MORN": return "bg-blue-500";
    case "EVEN": return "bg-purple-500";
    case "NIGH":
    case "NGHT": return "bg-indigo-500";
    case "REST": return "bg-slate-400";
    case "LEAV": return "bg-rose-500";
    case "WFH": return "bg-teal-550";
    default: return "bg-slate-500";
  }
}

function getShiftIcon(code) {
  switch (code) {
    case "MORN": return "mdi-weather-sunny text-amber-500";
    case "EVEN": return "mdi-weather-sunset text-purple-500";
    case "NIGH":
    case "NGHT": return "mdi-weather-night text-indigo-400";
    case "REST": return "mdi-coffee-to-go-outline text-slate-400";
    case "LEAV": return "mdi-calendar-remove text-rose-500";
    case "WFH": return "mdi-home-outline text-teal-500";
    default: return "mdi-clock-outline text-slate-500";
  }
}
</script>

<style scoped>
.legend-badge {
  padding: 0.25rem 0.625rem;
  border-radius: 0.5rem;
  font-size: 10px;
  font-weight: 800;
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
  transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
  position: relative;
}
.shift-card:active {
  cursor: grabbing;
}
.shift-card:hover {
  transform: translateY(-1.5px);
  box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03);
}
.empty-slot {
  position: relative;
  border-width: 1px;
  border-style: dashed;
  border-radius: 0.75rem;
  min-height: 72px;
  cursor: pointer;
  transition: all 0.25s ease;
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
