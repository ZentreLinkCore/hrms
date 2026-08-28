<template>
  <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/70 dark:border-slate-700/80 shadow-xs overflow-hidden flex flex-col">
    <!-- Grid Utilities / Legend Row -->
    <div class="flex flex-wrap items-center justify-between gap-3 px-6 py-3.5 border-b border-slate-100 dark:border-slate-700/80 bg-slate-50/60 dark:bg-slate-900/40">
      <div class="flex items-center gap-2">
        <span class="text-xs font-black uppercase tracking-wider text-slate-500 dark:text-slate-400">Legend:</span>
        <div class="flex flex-wrap gap-1.5 ml-1">
          <span class="legend-badge bg-blue-50 dark:bg-blue-950/50 text-blue-700 dark:text-blue-400 border border-blue-200/60 dark:border-blue-800/40">Morning</span>
          <span class="legend-badge bg-purple-50 dark:bg-purple-950/50 text-purple-700 dark:text-purple-400 border border-purple-200/60 dark:border-purple-800/40">Evening</span>
          <span class="legend-badge bg-indigo-50 dark:bg-indigo-950/50 text-indigo-700 dark:text-indigo-400 border border-indigo-200/60 dark:border-indigo-800/40">Night</span>
          <span class="legend-badge bg-teal-50 dark:bg-teal-950/50 text-teal-700 dark:text-teal-400 border border-teal-200/60 dark:border-teal-800/40">WFH</span>
          <span class="legend-badge bg-rose-50 dark:bg-rose-950/50 text-rose-700 dark:text-rose-400 border border-rose-200/60 dark:border-rose-800/40">Leave</span>
          <span class="legend-badge bg-slate-100 dark:bg-slate-900 text-slate-600 dark:text-slate-400 border border-slate-200 dark:border-slate-800">Rest Day</span>
        </div>
      </div>
      <div class="text-xs text-slate-500 dark:text-slate-400 flex items-center gap-1.5 font-semibold">
        <i class="mdi mdi-gesture-drag-horizontal text-base text-rose-500"></i>
        <span>Drag shift cards onto another cell to swap. Click cells to modify.</span>
      </div>
    </div>

    <!-- SKELETON LOADING STATE (USING GLOBAL COMPONENT) -->
    <div v-if="isLoading" class="p-6">
      <TableSkeleton :columns="activePeriodDays.length + 1" :rows="6" :has-avatar="true" />
    </div>

    <!-- ERROR STATE -->
    <div v-else-if="isError" class="p-12 flex flex-col items-center justify-center text-center">
      <div class="w-14 h-14 bg-rose-50 dark:bg-rose-950/50 text-rose-500 border border-rose-200 dark:border-rose-800 rounded-2xl flex items-center justify-center text-3xl mb-4 shadow-sm">
        <i class="mdi mdi-alert-circle-outline"></i>
      </div>
      <h3 class="text-sm font-black text-slate-900 dark:text-white uppercase tracking-wider">Roster Sync Error</h3>
      <p class="text-xs text-slate-500 dark:text-slate-400 mt-1 max-w-sm font-semibold">
        {{ errorMessage || 'Something went wrong while retrieving shift schedules.' }}
      </p>
      <button
        type="button"
        class="mt-4 px-4 py-2 bg-slate-100 hover:bg-slate-200 dark:bg-slate-700 dark:hover:bg-slate-600 rounded-xl text-xs font-bold text-slate-700 dark:text-slate-200 transition-all active:scale-95 cursor-pointer shadow-xs"
        @click="$emit('refetch')"
      >
        Retry Roster Load
      </button>
    </div>

    <!-- EMPTY STATE (USING GLOBAL COMPONENT) -->
    <div v-else-if="employees.length === 0" class="p-8">
      <EmptyState
        title="No Employees Found"
        description="There are no active team member schedules matching your filters or department selector."
        icon="mdi mdi-account-search-outline"
        sub-icon="mdi mdi-calendar-blank-outline"
      />
    </div>

    <!-- ROSTER GRID (DESKTOP / TABLET HORIZONTAL VIEW WITH DRAG-TO-SCROLL) -->
    <div
      v-else
      ref="tableContainerRef"
      class="hidden md:block overflow-x-auto grow max-w-full cursor-grab active:cursor-grabbing select-none"
      @mousedown="startDrag"
    >
      <table class="w-full table-fixed border-collapse">
        <thead>
          <tr class="bg-slate-50/80 dark:bg-slate-900/60 border-b border-slate-200/80 dark:border-slate-700">
            <!-- Sticky Employee Column Header -->
            <th
              class="sticky left-0 z-20 w-60 min-w-60 bg-slate-50 dark:bg-slate-800 border-r border-slate-200/80 dark:border-slate-700 p-4 text-left text-xs font-black uppercase text-slate-500 dark:text-slate-400 tracking-wider shadow-[4px_0_8px_-3px_rgba(0,0,0,0.04)] dark:shadow-none"
            >
              Employee Details
            </th>
            <!-- Horizontal Day Columns Headers -->
            <th
              v-for="date in activePeriodDays"
              :key="date"
              class="w-44 min-w-44 p-3 text-center border-r border-slate-200/80 dark:border-slate-700"
              :class="{ 'bg-rose-500/5 dark:bg-rose-950/20': isToday(date) }"
            >
              <div class="text-[10px] font-black text-slate-400 dark:text-slate-500 uppercase tracking-wider">
                {{ formatDayName(date) }}
              </div>
              <div
                class="text-xs font-black mt-1 inline-flex items-center justify-center w-6 h-6 rounded-full"
                :class="isToday(date) ? 'bg-rose-600 text-white shadow-sm shadow-rose-600/30' : 'text-slate-700 dark:text-white'"
              >
                {{ formatDayNumber(date) }}
              </div>
            </th>
          </tr>
        </thead>

        <tbody class="divide-y divide-slate-100 dark:divide-slate-700/80">
          <tr
            v-for="emp in employees"
            :key="emp.id"
            class="hover:bg-slate-50/60 dark:hover:bg-slate-700/30 transition-colors"
          >
            <!-- Sticky Employee Left Cell -->
            <td
              class="sticky left-0 z-10 bg-white dark:bg-slate-800 border-r border-slate-200/80 dark:border-slate-700 p-4 shadow-[4px_0_8px_-3px_rgba(0,0,0,0.04)] dark:shadow-none"
            >
              <div class="flex items-center gap-3">
                <div
                  class="w-9 h-9 rounded-xl bg-rose-50 dark:bg-rose-950/40 border border-rose-100 dark:border-rose-900/50 flex items-center justify-center text-xs font-black text-rose-700 dark:text-rose-400 uppercase shrink-0"
                >
                  {{ emp.name.charAt(0) }}{{ emp.name.split(' ')[1]?.charAt(0) || '' }}
                </div>
                <div class="min-w-0 flex-1">
                  <div class="flex items-center gap-1.5 min-w-0">
                    <span class="text-xs font-black text-slate-900 dark:text-white truncate" :title="emp.name">
                      {{ emp.name }}
                    </span>
                    <span
                      v-if="emp.is_locked"
                      class="inline-flex items-center gap-0.5 px-1.5 py-0.5 rounded text-[9px] font-black uppercase bg-amber-50 dark:bg-amber-950/50 text-amber-700 dark:text-amber-400 border border-amber-200 dark:border-amber-800/60 shrink-0"
                      title="Unit duty roster is locked for this pay period"
                    >
                      <i class="mdi mdi-lock text-[10px]"></i>
                      Locked
                    </span>
                  </div>
                  <div class="text-[10px] text-slate-400 dark:text-slate-500 mt-0.5 font-bold tracking-wide uppercase">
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
              class="p-2 border-r border-slate-200/80 dark:border-slate-700 transition-all relative group"
              :class="[
                draggedOverCell === `${emp.id}-${date}` ? 'bg-rose-500/10 border-2 border-dashed border-rose-500 z-10' : '',
                isToday(date) ? 'bg-rose-500/2 dark:bg-rose-950/5' : ''
              ]"
              @dragover.prevent="onDragOver($event, emp.id, date)"
              @dragenter.prevent="onDragEnter($event, emp.id, date)"
              @dragleave="onDragLeave($event)"
              @drop.prevent="onDrop($event, emp.id, date)"
            >
              <!-- Shift Card -->
              <div
                v-if="roster[emp.id]?.[date]"
                :draggable="!isCellLocked(emp, date)"
                class="shift-card flex flex-col justify-between p-2.5 rounded-xl border transition-all duration-200 hover:shadow-md hover:-translate-y-0.5 min-h-20"
                :class="[
                  getShiftCardClass(roster[emp.id][date].shiftCode),
                  isCellLocked(emp, date) ? 'cursor-pointer' : 'cursor-grab active:cursor-grabbing'
                ]"
                @dragstart="onDragStart($event, emp.id, date, roster[emp.id][date], emp)"
                @click="$emit('inspect-shift', emp, date, roster[emp.id][date])"
              >
                <!-- Row 1: Icon + Shift Title + Dot/Lock Indicator -->
                <div class="flex items-center justify-between gap-1.5 min-w-0">
                  <div class="flex items-center gap-1.5 min-w-0">
                    <i class="mdi text-sm shrink-0" :class="getShiftIcon(roster[emp.id][date].shiftCode)"></i>
                    <span class="text-[11px] font-black truncate leading-tight tracking-tight" :title="roster[emp.id][date].shiftName">
                      {{ roster[emp.id][date].shiftName }}
                    </span>
                  </div>
                  <span
                    v-if="isCellLocked(emp, date)"
                    class="inline-flex items-center text-amber-500 shrink-0"
                    title="Locked: Unit roster is locked for this pay period"
                  >
                    <i class="mdi mdi-lock text-xs"></i>
                  </span>
                  <span
                    v-else
                    class="w-1.5 h-1.5 rounded-full shrink-0"
                    :class="getShiftDotClass(roster[emp.id][date].shiftCode)"
                  ></span>
                </div>

                <!-- Row 2: Time Range -->
                <div class="text-[10px] font-bold text-slate-500 dark:text-slate-400 truncate my-1">
                  {{ roster[emp.id][date].timeRange }}
                </div>

                <!-- Row 3: Location (Left) and Status Badge (Right) - Never overlaps! -->
                <div class="flex items-center justify-between gap-1 pt-1.5 border-t border-black/5 dark:border-white/5 min-w-0">
                  <div class="text-[9px] font-semibold text-slate-500 dark:text-slate-400 flex items-center gap-0.5 truncate min-w-0" :title="roster[emp.id][date].location">
                    <i class="mdi mdi-map-marker-outline text-[11px] shrink-0 text-slate-400"></i>
                    <span class="truncate">{{ roster[emp.id][date].location || 'Main Office' }}</span>
                  </div>
                  <span
                    v-if="roster[emp.id][date].status"
                    class="text-[8px] px-1.5 py-0.5 rounded font-black uppercase tracking-wider border shrink-0"
                    :class="getStatusBadgeClass(roster[emp.id][date].status)"
                  >
                    {{ roster[emp.id][date].status }}
                  </span>
                </div>
              </div>

              <!-- Empty Slot -->
              <div
                v-else
                class="empty-slot flex flex-col items-center justify-center p-2 rounded-xl border border-dashed transition-all duration-200 min-h-20 group"
                :class="isCellLocked(emp, date)
                  ? 'border-slate-200/60 dark:border-slate-800 bg-slate-50/50 dark:bg-slate-900/30 cursor-not-allowed opacity-60'
                  : 'border-slate-200 dark:border-slate-700 hover:border-rose-500 dark:hover:border-rose-500 hover:bg-rose-50/20 dark:hover:bg-rose-950/20 cursor-pointer'"
                @click="!isCellLocked(emp, date) && $emit('add-shift-at', emp, date)"
              >
                <div v-if="isCellLocked(emp, date)" class="flex items-center gap-1 text-[10px] font-bold text-slate-400">
                  <i class="mdi mdi-lock text-xs text-amber-500"></i>
                  <span class="uppercase tracking-wider text-[9px] font-black">Locked</span>
                </div>
                <div v-else class="flex items-center gap-1 text-[10px] font-bold text-slate-400 dark:text-slate-500 group-hover:text-rose-600 dark:group-hover:text-rose-400 transition-colors">
                  <i class="mdi mdi-plus-circle-outline text-sm group-hover:scale-110 transition-transform"></i>
                  <span class="uppercase tracking-wider text-[9px] font-black">Assign</span>
                </div>
              </div>
            </td>
          </tr>
        </tbody>
      </table>
    </div>

    <!-- ROSTER MOBILE VIEW (COLLAPSIBLE EMPLOYEES LIST) -->
    <div class="block md:hidden grow max-h-150 overflow-y-auto divide-y divide-slate-100 dark:divide-slate-700">
      <div v-for="emp in employees" :key="'mobile-' + emp.id" class="bg-white dark:bg-slate-800 p-4 transition-all">
        <!-- Employee Header Panel toggling daily list -->
        <div class="flex items-center justify-between cursor-pointer" @click="toggleMobileEmpCollapse(emp.id)">
          <div class="flex items-center gap-3">
            <div
              class="w-9 h-9 rounded-xl bg-rose-50 dark:bg-rose-950/40 border border-rose-100 dark:border-rose-900/50 flex items-center justify-center text-xs font-black text-rose-700 dark:text-rose-400"
            >
              {{ emp.name.charAt(0) }}{{ emp.name.split(' ')[1]?.charAt(0) || '' }}
            </div>
            <div>
              <div class="flex items-center gap-1.5">
                <h4 class="text-xs font-black text-slate-800 dark:text-white">{{ emp.name }}</h4>
                <span
                  v-if="emp.is_locked"
                  class="inline-flex items-center gap-0.5 px-1.5 py-0.2 rounded text-[9px] font-black uppercase bg-amber-50 dark:bg-amber-950/50 text-amber-700 dark:text-amber-400 border border-amber-200 dark:border-amber-800/60 shrink-0"
                >
                  <i class="mdi mdi-lock text-[10px]"></i>
                  Locked
                </span>
              </div>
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
              isToday(date) ? 'ring-1 ring-rose-500' : ''
            ]"
            @click="roster[emp.id]?.[date] ? $emit('inspect-shift', emp, date, roster[emp.id][date]) : (!isCellLocked(emp, date) && $emit('add-shift-at', emp, date))"
          >
            <div>
              <span class="font-extrabold text-slate-500 dark:text-slate-400 mr-1.5">{{ formatDayName(date) }} {{ formatDayNumber(date) }}:</span>
              <span v-if="roster[emp.id]?.[date]" class="font-bold inline-flex items-center gap-1 text-[11px]">
                <i class="mdi" :class="getShiftIcon(roster[emp.id][date].shiftCode)"></i>
                {{ roster[emp.id][date].shiftName }}
              </span>
              <span v-else-if="isCellLocked(emp, date)" class="font-bold text-[11px] text-amber-600 dark:text-amber-400 inline-flex items-center gap-1">
                <i class="mdi mdi-lock text-xs"></i> Locked
              </span>
              <span v-else class="font-semibold italic text-[11px] text-rose-500">Missing Schedule</span>
            </div>
            <div class="text-[10px] text-slate-500 dark:text-slate-400 flex items-center gap-1 font-bold">
              <span v-if="isCellLocked(emp, date)" class="inline-flex items-center text-amber-500 mr-1" title="Locked">
                <i class="mdi mdi-lock text-xs"></i>
              </span>
              <span>{{ roster[emp.id]?.[date] ? roster[emp.id][date].location : 'No Location' }}</span>
              <span
                v-if="roster[emp.id]?.[date]?.status"
                class="text-[8px] px-1 rounded-md font-bold uppercase tracking-wider border"
                :class="getStatusBadgeClass(roster[emp.id][date].status)"
              >{{ roster[emp.id][date].status }}</span>
              <i class="mdi mdi-chevron-right text-sm text-slate-400"></i>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Pagination Footer (USING GLOBAL PAGINATION COMPONENT) -->
    <div v-if="employees.length > 0 && pagination.last_page > 1" class="px-6 py-2 border-t border-slate-100 dark:border-slate-700/80 bg-slate-50/40 dark:bg-slate-900/20">
      <Pagination
        :data="{ from: (pagination.current_page - 1) * pagination.per_page + 1, to: Math.min(pagination.current_page * pagination.per_page, pagination.total), total: pagination.total }"
        :current-page="pagination.current_page"
        :total-pages="pagination.last_page"
        :is-loading="isLoading"
        @page-changed="$emit('page-changed', $event)"
      />
    </div>
  </div>
</template>

<script setup>
import { ref } from "vue";
import TableSkeleton from "@/src/components/TableSkeleton.vue";
import EmptyState from "@/src/components/EmptyState.vue";
import Pagination from "@/src/components/Pagination.vue";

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
const tableContainerRef = ref(null);

// Table Drag-to-Scroll Implementation
let isDragging = false;
let startX = 0;
let scrollLeft = 0;

function startDrag(e) {
  if (e.target.closest('.shift-card') || e.target.closest('.empty-slot')) return;
  isDragging = true;
  startX = e.pageX - tableContainerRef.value.offsetLeft;
  scrollLeft = tableContainerRef.value.scrollLeft;

  const onMouseMove = (moveEvent) => {
    if (!isDragging || !tableContainerRef.value) return;
    moveEvent.preventDefault();
    const x = moveEvent.pageX - tableContainerRef.value.offsetLeft;
    const walk = (x - startX) * 1.5;
    tableContainerRef.value.scrollLeft = scrollLeft - walk;
  };

  const onMouseUp = () => {
    isDragging = false;
    window.removeEventListener('mousemove', onMouseMove);
    window.removeEventListener('mouseup', onMouseUp);
  };

  window.addEventListener('mousemove', onMouseMove);
  window.addEventListener('mouseup', onMouseUp);
}

function toggleMobileEmpCollapse(empId) {
  collapsedMobileEmployees.value[empId] = !collapsedMobileEmployees.value[empId];
}

function isMobileEmpCollapsed(empId) {
  return collapsedMobileEmployees.value[empId] === true;
}

function isCellLocked(emp, date) {
  if (emp?.is_locked) return true;
  if (props.roster[emp?.id]?.[date]?.is_locked) return true;
  return false;
}

// Drag actions
function onDragStart(event, employeeId, date, shift, emp) {
  if (isCellLocked(emp, date) || shift?.is_locked) {
    event.preventDefault();
    return;
  }
  event.dataTransfer.effectAllowed = "move";
  const payload = JSON.stringify({ employeeId, date, shift });
  event.dataTransfer.setData("text/plain", payload);
  try {
    event.dataTransfer.setData("application/json", payload);
  } catch (_) {}
  emit("drag-start", employeeId, date, shift);
}

function onDragOver(event, employeeId, date) {
  event.preventDefault();
  if (event.dataTransfer) {
    event.dataTransfer.dropEffect = "move";
  }
  draggedOverCell.value = `${employeeId}-${date}`;
}

function onDragEnter(event, employeeId, date) {
  event.preventDefault();
  draggedOverCell.value = `${employeeId}-${date}`;
}

function onDragLeave(event) {
  draggedOverCell.value = null;
}

function onDrop(event, employeeId, date) {
  event.preventDefault();
  draggedOverCell.value = null;
  const targetEmp = props.employees.find(e => e.id === employeeId);
  if (isCellLocked(targetEmp, date)) {
    return;
  }
  try {
    const rawData = event.dataTransfer.getData("application/json") || event.dataTransfer.getData("text/plain");
    if (rawData) {
      const source = JSON.parse(rawData);
      const sourceEmp = props.employees.find(e => e.id === source.employeeId);
      if (isCellLocked(sourceEmp, source.date)) {
        return;
      }
      emit("drop-shift", source.employeeId, source.date, employeeId, date);
    }
  } catch (err) {
    console.error("Drop parsing error:", err);
  }
}

// Helpers
function isToday(dateStr) {
  const d = new Date();
  const year = d.getFullYear();
  const month = String(d.getMonth() + 1).padStart(2, "0");
  const day = String(d.getDate()).padStart(2, "0");
  return dateStr === `${year}-${month}-${day}`;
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
      return "bg-slate-100 border-slate-200 dark:bg-slate-700/50 dark:border-slate-600 text-slate-700 dark:text-slate-200";
    case "LEAV":
      return "bg-rose-50 border-rose-200 dark:bg-rose-950/40 dark:border-rose-800 text-rose-900 dark:text-rose-200";
    case "WFH":
      return "bg-teal-50 border-teal-200 dark:bg-teal-950/40 dark:border-teal-800 text-teal-900 dark:text-teal-200";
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
    case "WFH": return "bg-teal-500";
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

function getStatusBadgeClass(status) {
  switch (status) {
    case "Draft":
      return "bg-amber-500/10 text-amber-600 dark:text-amber-400 border-amber-500/20";
    case "Pending":
      return "bg-slate-500/10 text-slate-600 dark:text-slate-400 border-slate-500/20";
    case "Approved":
    case "Published":
      return "bg-teal-500/10 text-teal-600 dark:text-teal-400 border-teal-500/20";
    case "Disapproved":
      return "bg-rose-500/10 text-rose-600 dark:text-rose-400 border-rose-500/20";
    default:
      return "bg-slate-500/10 text-slate-600 dark:text-slate-400 border-slate-500/20";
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
  -webkit-user-drag: element;
  user-select: none;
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
