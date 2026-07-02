<template>
  <div class="relative flex-1 flex flex-col p-4 md:p-6 lg:p-8 space-y-6 select-none">
    <!-- Global Preloader/Spinner overlay when loading -->
    <LoadingState :isVisible="store.isLoading.value" message="Syncing Punch Data..." />

    <!-- Breadcrumbs & Header -->
    <header class="space-y-4">
      <nav aria-label="Breadcrumb" class="no-print">
        <ol class="flex items-center gap-2 text-sm">
          <li>
            <a href="#" class="text-slate-400 dark:text-slate-500 hover:text-blue-600 transition-colors">
              <i class="mdi mdi-home text-base"></i>
            </a>
          </li>
          <li class="text-slate-300 dark:text-slate-650">/</li>
          <li>
            <span class="text-slate-400 dark:text-slate-500 uppercase font-bold tracking-wider text-[10px]">Timekeeper's Access</span>
          </li>
          <li class="text-slate-300 dark:text-slate-650">/</li>
          <li>
            <span class="text-slate-700 dark:text-slate-300 font-bold uppercase tracking-wider text-[10px]">Time Recorder</span>
          </li>
        </ol>
      </nav>

      <!-- Welcome Banner -->
      <div class="relative overflow-hidden rounded-2xl border border-slate-200 dark:border-slate-700 bg-gradient-to-r from-blue-700 via-blue-800 to-slate-800 p-6 md:p-8 shadow-sm">
        <!-- Grid pattern overlay -->
        <div class="absolute inset-0 bg-[url('data:image/svg+xml,%3Csvg%20width%3D%2260%22%20height%3D%2260%22%20viewBox%3D%220%200%2060%2060%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%3E%3Cg%20fill%3D%22none%22%20fill-rule%3D%22evenodd%22%3E%3Cg%20fill%3D%22%23ffffff%22%20fill-opacity%3D%220.08%22%3E%3Cpath%20d%3D%22M36%2034v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6%2034v-4H4v4H0v2h4v4h2V36h4v-2H6zM6%204V0H4v4H0v2h4v4h2V6h4V4H6z%22%2F%3E%3C%2Fg%3E%3C%2Fg%3E%3C%2Fsvg%3E')] opacity-45"></div>
        <div class="absolute -right-20 -top-20 w-72 h-72 rounded-full bg-blue-500/20 blur-3xl pointer-events-none"></div>

        <div class="relative flex items-center justify-between">
          <div class="flex items-center gap-5">
            <div class="w-14 h-14 rounded-2xl bg-white/15 backdrop-blur-sm flex items-center justify-center shrink-0 shadow-inner">
              <i class="mdi mdi-clock-check-outline text-3xl text-white animate-pulse"></i>
            </div>
            <div>
              <h1 class="text-2xl md:text-3xl font-black text-white tracking-tight">Time Recorder Terminal</h1>
              <p class="mt-1 text-xs md:text-sm text-blue-50/90 max-w-2xl leading-relaxed">
                Log employee shift hours securely. Search active profiles to record daily Clock-In/Clock-Out punches and monitor today's attendance roster.
              </p>
            </div>
          </div>
        </div>
      </div>
    </header>

    <!-- Main Content Layout -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
      
      <!-- Left Column: Kiosk Controller (Clock + Selector + Action Card) -->
      <div class="lg:col-span-5 space-y-6">
        
        <!-- Live Clock Widget -->
        <TimeRecorderClock 
          :time="store.clockTime.value" 
          :date="store.clockDate.value" 
        />

        <!-- Action Panel Card -->
        <div class="bg-white dark:bg-slate-800 border border-slate-200/60 dark:border-slate-700 rounded-2xl shadow-sm p-6 space-y-5">
          
          <!-- State 1: No Employee Selected -->
          <div v-if="!store.selectedEmployee.value" class="space-y-4">
            <div class="text-center space-y-1 py-2">
              <h2 class="text-base font-bold text-slate-800 dark:text-white">Attendance Registration</h2>
              <p class="text-xs text-slate-450 dark:text-slate-450">Please select an employee to register a punch.</p>
            </div>
            
            <EmployeeSearch :store="store" />

            <div class="flex flex-col items-center justify-center border border-dashed border-slate-200 dark:border-slate-700 rounded-xl p-8 text-center text-slate-400 bg-slate-50/30 dark:bg-slate-800/10">
              <i class="mdi mdi-fingerprint text-4xl mb-2 text-slate-300 dark:text-slate-600"></i>
              <p class="text-xs font-semibold text-slate-500 dark:text-slate-400">Terminal awaiting input...</p>
            </div>
          </div>

          <!-- State 2: Employee Selected -->
          <div v-else class="space-y-5">
            <!-- Header with Back Button -->
            <div class="flex items-center justify-between border-b border-slate-100 dark:border-slate-700 pb-3">
              <h2 class="text-sm font-black uppercase tracking-wider text-slate-800 dark:text-slate-300">
                Employee Profile Loaded
              </h2>
              <button
                class="text-xs font-bold text-slate-500 hover:text-slate-700 dark:text-slate-400 dark:hover:text-slate-255 flex items-center gap-1 bg-slate-100 dark:bg-slate-700/60 px-2.5 py-1 rounded-lg transition"
                @click="store.clearSelection"
              >
                <i class="mdi mdi-arrow-left"></i>
                <span>Back</span>
              </button>
            </div>

            <!-- Employee Info Header -->
            <div class="flex items-center gap-4 bg-slate-50 dark:bg-slate-900/50 p-4 rounded-xl border border-slate-100 dark:border-slate-750">
              <!-- Colored Circle Initials -->
              <div class="w-14 h-14 rounded-2xl bg-blue-100 dark:bg-blue-950 text-blue-600 dark:text-blue-400 font-black text-lg flex items-center justify-center border border-blue-200/55 dark:border-blue-900 shadow-sm shrink-0">
                {{ getInitials(store.selectedEmployee.value.fullname) }}
              </div>
              <div class="min-w-0 flex-1">
                <p class="text-base font-black text-slate-900 dark:text-white truncate">
                  {{ store.selectedEmployee.value.fullname }}
                </p>
                <p class="text-xs font-semibold text-slate-450 dark:text-slate-400 truncate mt-0.5">
                  {{ store.selectedEmployee.value.position }}
                </p>
                <div class="flex items-center gap-1.5 mt-1">
                  <span class="text-[10px] bg-slate-200/60 dark:bg-slate-800 text-slate-650 dark:text-slate-400 px-2 py-0.5 rounded-md font-bold uppercase tracking-wider">
                    {{ store.selectedEmployee.value.empid }}
                  </span>
                  <span class="text-[10px] text-slate-400 font-bold uppercase tracking-wider">
                    &bull; {{ store.selectedEmployee.value.unit }}
                  </span>
                </div>
              </div>
            </div>

            <!-- Shift and Logs Timeline Details -->
            <div class="bg-slate-50 dark:bg-slate-900/30 p-4 rounded-xl border border-slate-150/40 dark:border-slate-700/50 space-y-3.5 text-xs">
              <div class="flex justify-between items-center">
                <span class="text-slate-450 dark:text-slate-400 font-semibold">Today's Shift:</span>
                <span class="font-bold text-slate-800 dark:text-slate-200">
                  {{ store.selectedEmployee.value.unit === 'HR' || store.selectedEmployee.value.unit === 'Operations' || store.selectedEmployee.value.unit === 'Finance' ? '08:30 AM - 05:30 PM' : '09:00 AM - 06:00 PM' }}
                </span>
              </div>
              
              <div class="flex justify-between items-center">
                <span class="text-slate-450 dark:text-slate-400 font-semibold">Clock-In Registered:</span>
                <span class="font-mono font-bold" :class="store.selectedEmployeeLog.value?.clock_in !== '--:--' ? 'text-slate-800 dark:text-slate-200' : 'text-slate-400'">
                  {{ store.selectedEmployeeLog.value?.clock_in || '--:--' }}
                </span>
              </div>

              <div class="flex justify-between items-center">
                <span class="text-slate-450 dark:text-slate-400 font-semibold">Clock-Out Registered:</span>
                <span class="font-mono font-bold" :class="store.selectedEmployeeLog.value?.clock_out !== '--:--' ? 'text-slate-800 dark:text-slate-200' : 'text-slate-400'">
                  {{ store.selectedEmployeeLog.value?.clock_out || '--:--' }}
                </span>
              </div>

              <div class="flex justify-between items-center border-t border-slate-100 dark:border-slate-750/70 pt-2.5">
                <span class="text-slate-450 dark:text-slate-400 font-semibold">Attendance State:</span>
                <div>
                  <span
                    v-if="!store.selectedEmployeeLog.value"
                    class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-600 dark:bg-slate-900 dark:text-slate-400 border border-slate-200/50 dark:border-slate-700/50"
                  >
                    <span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span>
                    Pending Check-in
                  </span>
                  <StatusBadge
                    v-else
                    :status="getStatusBadgeType(store.selectedEmployeeLog.value.status)"
                    :customLabel="store.selectedEmployeeLog.value.status"
                  />
                </div>
              </div>
            </div>

            <!-- Warning Notice -->
            <div 
              v-if="store.selectedEmployeeLog.value?.status === 'Leave'"
              class="flex items-start gap-2.5 p-3.5 bg-amber-50 dark:bg-amber-950/20 text-amber-800 dark:text-amber-300 rounded-xl border border-amber-200/50 dark:border-amber-900/30 text-xs leading-relaxed"
            >
              <i class="mdi mdi-alert-circle-outline text-lg shrink-0 mt-0.5"></i>
              <p>
                <strong>Leave Policy Hold</strong>: This employee is scheduled for an approved leave of absence today. Shift registration is restricted.
              </p>
            </div>

            <div 
              v-else-if="store.selectedEmployeeLog.value?.clock_in !== '--:--' && store.selectedEmployeeLog.value?.clock_out !== '--:--'"
              class="flex items-start gap-2.5 p-3.5 bg-emerald-50 dark:bg-emerald-950/20 text-emerald-800 dark:text-emerald-300 rounded-xl border border-emerald-200/50 dark:border-emerald-900/30 text-xs leading-relaxed"
            >
              <i class="mdi mdi-checkbox-marked-circle-outline text-lg shrink-0 mt-0.5"></i>
              <p>
                <strong>Shift Completed</strong>: Clock-in and clock-out cycles are locked for today. No further time entries can be processed to prevent duplicate records.
              </p>
            </div>

            <!-- Clock-In and Clock-Out Buttons -->
            <div v-else class="grid grid-cols-2 gap-4">
              <!-- Clock-In Button -->
              <button
                type="button"
                :disabled="store.selectedEmployeeLog.value?.clock_in && store.selectedEmployeeLog.value?.clock_in !== '--:--'"
                :class="[
                  'flex flex-col items-center justify-center gap-2 p-4 rounded-2xl border text-center transition-all duration-200 shadow-sm active:scale-[0.98] select-none',
                  store.selectedEmployeeLog.value?.clock_in && store.selectedEmployeeLog.value?.clock_in !== '--:--'
                    ? 'bg-slate-100 dark:bg-slate-900 border-slate-200 dark:border-slate-800 text-slate-400 dark:text-slate-650 cursor-not-allowed'
                    : 'bg-emerald-600 hover:bg-emerald-550 border-emerald-600 text-white hover:shadow-md cursor-pointer hover:scale-[1.01]'
                ]"
                @click="store.handleClockIn"
              >
                <i class="mdi mdi-clock-in text-2xl"></i>
                <span class="text-xs font-bold uppercase tracking-wider">Clock In</span>
              </button>

              <!-- Clock-Out Button -->
              <button
                type="button"
                :disabled="!store.selectedEmployeeLog.value || store.selectedEmployeeLog.value?.clock_in === '--:--' || (store.selectedEmployeeLog.value?.clock_out && store.selectedEmployeeLog.value?.clock_out !== '--:--')"
                :class="[
                  'flex flex-col items-center justify-center gap-2 p-4 rounded-2xl border text-center transition-all duration-200 shadow-sm active:scale-[0.98] select-none',
                  !store.selectedEmployeeLog.value || store.selectedEmployeeLog.value?.clock_in === '--:--' || (store.selectedEmployeeLog.value?.clock_out && store.selectedEmployeeLog.value?.clock_out !== '--:--')
                    ? 'bg-slate-100 dark:bg-slate-900 border-slate-200 dark:border-slate-800 text-slate-400 dark:text-slate-650 cursor-not-allowed'
                    : 'bg-blue-600 hover:bg-blue-550 border-blue-600 text-white hover:shadow-md cursor-pointer hover:scale-[1.01]'
                ]"
                @click="store.handleClockOut"
              >
                <i class="mdi mdi-clock-out text-2xl"></i>
                <span class="text-xs font-bold uppercase tracking-wider">Clock Out</span>
              </button>
            </div>
          </div>

        </div>

      </div>

      <!-- Right Column: Recent Logs and Attendance Roster -->
      <div class="lg:col-span-7 h-full">
        <RecentLogs :store="store" />
      </div>

    </div>
  </div>
</template>

<script setup>
import { useTimeRecorder } from "../script/useTimeRecorder";
import LoadingState from "@/src/components/LoadingState.vue";
import TimeRecorderClock from "../components/TimeRecorderClock.vue";
import EmployeeSearch from "../components/EmployeeSearch.vue";
import RecentLogs from "../components/RecentLogs.vue";
import StatusBadge from "@/src/components/StatusBadge.vue";

const store = useTimeRecorder();

const getInitials = (name) => {
  if (!name) return "?";
  return name
    .split(" ")
    .map((n) => n[0])
    .slice(0, 2)
    .join("")
    .toUpperCase();
};

const getStatusBadgeType = (status) => {
  const s = String(status).toLowerCase();
  if (s === "present") return "approved";
  if (s === "late") return "warning";
  if (s === "absent") return "rejected";
  if (s === "leave") return "info";
  if (s === "under review") return "pending";
  return "info";
};
</script>

<style scoped>
</style>