<template>
  <div class="page-content p-6 space-y-6">
    <!-- Loading Screen -->
    <LoadingState :isVisible="isLoading" message="Loading attendance records..." />

    <!-- Breadcrumb & Header -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
      <div>
        <nav class="flex items-center gap-2 text-slate-500 dark:text-slate-400 text-sm mb-2 font-medium">
          <span class="hover:text-teal-600 cursor-pointer">Manager Portal</span>
          <i class="mdi mdi-chevron-right text-xs"></i>
          <span class="hover:text-teal-600 cursor-pointer">My Team</span>
          <i class="mdi mdi-chevron-right text-xs"></i>
          <span class="text-teal-600 dark:text-teal-400">Attendance</span>
        </nav>
        <h1 class="text-3xl font-extrabold text-slate-900 dark:text-white tracking-tight">
          My Team Attendance Today
        </h1>
        <p class="text-slate-500 dark:text-slate-400 text-sm mt-1">
          Monitor your team members' real-time shifts, check-in statuses, and clock logs.
        </p>
      </div>

      <!-- Quick Actions -->
      <div class="flex flex-wrap items-center gap-2">
        <button 
          @click="refresh" 
          class="btn-secondary h-10 px-4 gap-2 text-sm cursor-pointer"
          title="Sync Records"
        >
          <i class="mdi mdi-sync text-lg"></i>
          <span>Refresh</span>
        </button>
        <button 
          @click="print" 
          class="btn-secondary h-10 px-4 gap-2 text-sm cursor-pointer"
        >
          <i class="mdi mdi-printer text-lg"></i>
          <span>Print</span>
        </button>
        <div class="h-6 w-px bg-slate-200 dark:bg-slate-700 hidden sm:block"></div>
        <button 
          @click="exportToExcel('attendanceTable', 'MyTeamAttendance.xlsx')" 
          class="btn-secondary h-10 px-4 gap-2 text-sm cursor-pointer hover:bg-emerald-50 dark:hover:bg-emerald-950/20 hover:text-emerald-600 dark:hover:text-emerald-400 border border-transparent hover:border-emerald-200 dark:hover:border-emerald-800"
        >
          <i class="mdi mdi-file-excel text-lg text-emerald-600 dark:text-emerald-400"></i>
          <span>Export Excel</span>
        </button>
        <button 
          @click="exportToPDF('attendanceTable', 'MyTeamAttendance.pdf')" 
          class="btn-primary h-10 px-4 gap-2 text-sm cursor-pointer"
        >
          <i class="mdi mdi-file-pdf-box text-lg"></i>
          <span>Export PDF</span>
        </button>
      </div>
    </div>

    <!-- Statistics Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
      <!-- Total Employees Card -->
      <div class="card p-5 relative overflow-hidden group hover:scale-[1.02] duration-300">
        <div class="flex items-center justify-between">
          <div>
            <p class="text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Total Members</p>
            <h3 class="text-3xl font-extrabold text-slate-800 dark:text-white mt-1">
              {{ statistics.total }}
            </h3>
          </div>
          <div class="w-12 h-12 bg-slate-100 dark:bg-slate-700/50 rounded-xl flex items-center justify-center text-slate-600 dark:text-slate-300">
            <i class="mdi mdi-account-group text-2xl"></i>
          </div>
        </div>
        <div class="absolute bottom-0 left-0 right-0 h-1 bg-slate-400 dark:bg-slate-600"></div>
      </div>

      <!-- Present Today Card -->
      <div class="card p-5 relative overflow-hidden group hover:scale-[1.02] duration-300">
        <div class="flex items-center justify-between">
          <div>
            <p class="text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Present Today</p>
            <h3 class="text-3xl font-extrabold text-emerald-600 dark:text-emerald-400 mt-1">
              {{ statistics.present }}
            </h3>
          </div>
          <div class="w-12 h-12 bg-emerald-50 dark:bg-emerald-950/20 rounded-xl flex items-center justify-center text-emerald-600 dark:text-emerald-400">
            <i class="mdi mdi-account-check text-2xl"></i>
          </div>
        </div>
        <div class="absolute bottom-0 left-0 right-0 h-1 bg-emerald-500"></div>
      </div>

      <!-- Late Arrivals Card -->
      <div class="card p-5 relative overflow-hidden group hover:scale-[1.02] duration-300">
        <div class="flex items-center justify-between">
          <div>
            <p class="text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Late Arrivals</p>
            <h3 class="text-3xl font-extrabold text-amber-600 dark:text-amber-400 mt-1">
              {{ statistics.late }}
            </h3>
          </div>
          <div class="w-12 h-12 bg-amber-50 dark:bg-amber-950/20 rounded-xl flex items-center justify-center text-amber-600 dark:text-amber-400">
            <i class="mdi mdi-clock-alert text-2xl"></i>
          </div>
        </div>
        <div class="absolute bottom-0 left-0 right-0 h-1 bg-amber-500"></div>
      </div>

      <!-- Absent Card -->
      <div class="card p-5 relative overflow-hidden group hover:scale-[1.02] duration-300">
        <div class="flex items-center justify-between">
          <div>
            <p class="text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Absent Today</p>
            <h3 class="text-3xl font-extrabold text-rose-600 dark:text-rose-400 mt-1">
              {{ statistics.absent }}
            </h3>
          </div>
          <div class="w-12 h-12 bg-rose-50 dark:bg-rose-950/20 rounded-xl flex items-center justify-center text-rose-600 dark:text-rose-400">
            <i class="mdi mdi-account-remove text-2xl"></i>
          </div>
        </div>
        <div class="absolute bottom-0 left-0 right-0 h-1 bg-rose-500"></div>
      </div>

      <!-- On Leave Card -->
      <div class="card p-5 relative overflow-hidden group hover:scale-[1.02] duration-300">
        <div class="flex items-center justify-between">
          <div>
            <p class="text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider">On Leave</p>
            <h3 class="text-3xl font-extrabold text-indigo-600 dark:text-indigo-400 mt-1">
              {{ statistics.leave }}
            </h3>
          </div>
          <div class="w-12 h-12 bg-indigo-50 dark:bg-indigo-950/20 rounded-xl flex items-center justify-center text-indigo-600 dark:text-indigo-400">
            <i class="mdi mdi-account-off text-2xl"></i>
          </div>
        </div>
        <div class="absolute bottom-0 left-0 right-0 h-1 bg-indigo-500"></div>
      </div>
    </div>

    <!-- Filter & Toolbar Panel -->
    <div class="card p-4 flex flex-col md:flex-row gap-4 items-center justify-between bg-white dark:bg-slate-800">
      <!-- Search Field -->
      <div class="relative w-full md:w-80">
        <span class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none text-slate-400">
          <i class="mdi mdi-magnify text-xl"></i>
        </span>
        <input 
          v-model="searchQuery" 
          type="search" 
          placeholder="Search by name, ID, or position..." 
          class="input-field pl-10 pr-8"
        />
        <button 
          v-if="searchQuery" 
          @click="searchQuery = ''"
          class="absolute inset-y-0 right-0 flex items-center pr-3 text-slate-400 hover:text-slate-600 dark:hover:text-slate-200"
        >
          <i class="mdi mdi-close-circle text-lg"></i>
        </button>
      </div>

      <!-- Filters Group -->
      <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 w-full md:w-auto">
        <!-- Status Dropdown -->
        <div class="flex items-center gap-2">
          <span class="text-sm font-semibold text-slate-500 dark:text-slate-400 whitespace-nowrap">Status:</span>
          <select v-model="statusFilter" class="input-field py-2 text-sm w-full sm:w-40">
            <option value="all">All Statuses</option>
            <option value="present">Present</option>
            <option value="late">Late Arrival</option>
            <option value="absent">Absent</option>
            <option value="leave">On Leave</option>
          </select>
        </div>

        <!-- Limit Dropdown -->
        <div class="flex items-center gap-2">
          <span class="text-sm font-semibold text-slate-500 dark:text-slate-400 whitespace-nowrap">Show:</span>
          <select v-model="entriesPerPage" class="input-field py-2 text-sm w-20">
            <option value="10">10</option>
            <option value="20">20</option>
            <option value="30">30</option>
            <option value="50">50</option>
            <option value="all">All</option>
          </select>
        </div>
      </div>
    </div>

    <!-- Attendance Table Card -->
    <div class="card overflow-hidden bg-white dark:bg-slate-800">
      <div class="overflow-x-auto scrollbar-thin">
        <table id="attendanceTable" class="w-full text-left border-collapse">
          <thead>
            <tr class="bg-slate-50 dark:bg-slate-900 border-b border-slate-100 dark:border-slate-800 text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider">
              <th class="py-4 px-6">Emp ID</th>
              <th class="py-4 px-6">Employee Info</th>
              <th class="py-4 px-6">Job Details</th>
              <th class="py-4 px-6">Shift schedule</th>
              <th class="py-4 px-6 text-center">Clock In</th>
              <th class="py-4 px-6 text-center">Clock Out</th>
              <th class="py-4 px-6 text-center">Status</th>
              <th class="py-4 px-6 text-right">Logs resolution</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-100 dark:divide-slate-700/50">
            <!-- Row Template -->
            <tr 
              v-for="item in attendanceList" 
              :key="item.id"
              class="hover:bg-slate-50/50 dark:hover:bg-slate-900/10 transition-colors duration-150"
            >
              <!-- Emp ID -->
              <td class="py-4 px-6 font-mono text-sm text-slate-600 dark:text-slate-300">
                {{ item.emp_id }}
              </td>

              <!-- Employee Name with Avatar -->
              <td class="py-4 px-6">
                <div class="flex items-center gap-3">
                  <div :class="[item.avatar_bg, 'w-10 h-10 rounded-full flex items-center justify-center text-white font-extrabold text-sm shadow-inner shrink-0']">
                    {{ item.initials }}
                  </div>
                  <div>
                    <h4 class="font-bold text-slate-800 dark:text-white text-sm hover:text-teal-600 duration-150 cursor-pointer">
                      {{ item.name }}
                    </h4>
                  </div>
                </div>
              </td>

              <!-- Job Details -->
              <td class="py-4 px-6">
                <div class="text-sm font-semibold text-slate-700 dark:text-slate-300">
                  {{ item.position }}
                </div>
                <div class="text-xs text-slate-400 dark:text-slate-500 mt-0.5">
                  {{ item.level }}
                </div>
              </td>

              <!-- Shift Time -->
              <td class="py-4 px-6 text-sm text-slate-600 dark:text-slate-300">
                <span class="inline-flex items-center gap-1.5">
                  <i class="mdi mdi-calendar-clock text-slate-400"></i>
                  {{ item.shift }}
                </span>
              </td>

              <!-- Clock In -->
              <td class="py-4 px-6 text-center font-semibold text-sm">
                <span 
                  v-if="item.time_in" 
                  :class="item.status === 'late' ? 'text-amber-600 dark:text-amber-400' : 'text-emerald-600 dark:text-emerald-400'"
                  class="inline-flex items-center gap-1"
                >
                  <i class="mdi mdi-login-variant"></i>
                  {{ item.time_in }}
                </span>
                <span v-else class="text-slate-300 dark:text-slate-600">-</span>
              </td>

              <!-- Clock Out -->
              <td class="py-4 px-6 text-center font-semibold text-sm text-slate-600 dark:text-slate-300">
                <span v-if="item.time_out" class="inline-flex items-center gap-1">
                  <i class="mdi mdi-logout-variant"></i>
                  {{ item.time_out }}
                </span>
                <span v-else class="text-slate-300 dark:text-slate-600">-</span>
              </td>

              <!-- Status Pill Badge -->
              <td class="py-4 px-6 text-center">
                <span 
                  v-if="item.status === 'present'"
                  class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-600 border border-emerald-200 dark:bg-emerald-500/10 dark:text-emerald-400 dark:border-emerald-500/20"
                >
                  <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                  Present
                </span>
                <span 
                  v-else-if="item.status === 'late'"
                  class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-amber-50 text-amber-600 border border-amber-200 dark:bg-amber-500/10 dark:text-amber-400 dark:border-amber-500/20 animate-pulse"
                >
                  <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                  Late In
                </span>
                <span 
                  v-else-if="item.status === 'absent'"
                  class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-rose-50 text-rose-600 border border-rose-200 dark:bg-rose-500/10 dark:text-rose-400 dark:border-rose-500/20"
                >
                  <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                  Absent
                </span>
                <span 
                  v-else-if="item.status === 'leave'"
                  class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-indigo-50 text-indigo-600 border border-indigo-200 dark:bg-indigo-500/10 dark:text-indigo-400 dark:border-indigo-500/20"
                >
                  <span class="w-1.5 h-1.5 rounded-full bg-indigo-500"></span>
                  On Leave
                </span>
              </td>

              <!-- Resolution / Remarks -->
              <td class="py-4 px-6 text-right">
                <span 
                  :class="[
                    item.resolution.includes('Complete') ? 'text-slate-500 dark:text-slate-400' : 'text-teal-600 dark:text-teal-400 font-medium',
                    'text-xs'
                  ]"
                >
                  {{ item.resolution }}
                </span>
              </td>
            </tr>

            <!-- No Records Row -->
            <tr v-if="attendanceList.length === 0">
              <td colspan="8" class="py-12 text-center">
                <div class="flex flex-col items-center justify-center text-slate-400 dark:text-slate-500 space-y-3">
                  <i class="mdi mdi-text-search-variant text-5xl"></i>
                  <p class="text-sm font-semibold">No attendance records found</p>
                  <p class="text-xs">Try adjusting your filters or search terms</p>
                </div>
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <!-- Table Footer / Pagination -->
      <div v-if="attendanceList.length > 0" class="px-6 py-4 border-t border-slate-100 dark:border-slate-800 bg-slate-50/50 dark:bg-slate-900/10">
        <Pagination 
          :data="paginationData" 
          :currentPage="currentPage" 
          :totalPages="totalPages" 
          :isLoading="isLoading"
          @page-changed="currentPage = $event"
        />
      </div>
    </div>
  </div>
</template>

<script setup>
import { useMyTeamAttendance } from "../../composables/useMyTeamAttendance";
import LoadingState from "@/src/components/LoadingState.vue";
import Pagination from "@/src/components/Pagination.vue";

const {
  isLoading,
  attendanceList,
  statistics,
  searchQuery,
  statusFilter,
  currentPage,
  entriesPerPage,
  totalPages,
  paginationData,
  refresh,
  print,
  exportToExcel,
  exportToPDF
} = useMyTeamAttendance();
</script>

<style scoped>
/* Specific components overlays and typography alignment are resolved in the custom Tailwind theme classes */
@media print {
  /* Simple printing layout optimizations */
  .page-content {
    padding: 0 !important;
  }
  .btn-primary, .btn-secondary, nav, .card:not(#attendanceTable), input, select {
    display: none !important;
  }
  #attendanceTable {
    width: 100% !important;
    border-collapse: collapse !important;
  }
}
</style>