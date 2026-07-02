<template>
  <div class="flex flex-col bg-white dark:bg-slate-800 border border-slate-200/60 dark:border-slate-700 rounded-2xl shadow-sm overflow-hidden h-full min-h-[500px]">
    <!-- Tab Headers & Controls -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between border-b border-slate-100 dark:border-slate-700 p-4 gap-3 bg-slate-50/50 dark:bg-slate-800/40">
      <div class="flex gap-2">
        <button
          v-for="tab in tabs"
          :key="tab.value"
          :class="[
            'px-4 py-2 rounded-xl text-xs font-bold transition duration-150 flex items-center gap-1.5 border',
            activeTab === tab.value
              ? 'bg-blue-600 border-blue-600 text-white shadow-sm'
              : 'bg-white dark:bg-slate-900 border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-850'
          ]"
          @click="activeTab = tab.value"
        >
          <i :class="[tab.icon, 'text-sm']"></i>
          {{ tab.label }}
        </button>
      </div>

      <!-- Quick status/stats summary for today -->
      <div v-if="activeTab === 'board'" class="flex items-center gap-2 text-xs font-semibold text-slate-500 dark:text-slate-400">
        <span>Today's Roster:</span>
        <span class="px-2 py-0.5 rounded-md bg-slate-100 dark:bg-slate-900 font-bold text-slate-700 dark:text-slate-300">
          {{ store.todayAttendanceBoard.value.length }} total
        </span>
      </div>
    </div>

    <!-- Active Tab Panel -->
    <div class="flex-1 p-5 overflow-y-auto">
      
      <!-- TAB 1: LIVE PUNCH FEED -->
      <div v-if="activeTab === 'live'" class="space-y-4">
        <div class="flex items-center justify-between mb-2">
          <h3 class="text-sm font-bold text-slate-800 dark:text-slate-250 flex items-center gap-1.5">
            <i class="mdi mdi-clock-fast text-blue-500"></i>
            Live Punch Logs Ticker
          </h3>
          <span class="text-[10px] text-slate-450 dark:text-slate-500 font-medium">Auto-updating feed</span>
        </div>

        <div v-if="store.liveLogs.value.length === 0" class="py-12">
          <EmptyState
            title="No Punch Events Yet"
            description="No employee has clocked in or clocked out yet today. Be the first one to log!"
            icon="mdi mdi-clock-outline"
          />
        </div>

        <div v-else class="relative pl-6 border-l border-slate-150 dark:border-slate-700 space-y-6 py-2 ml-3">
          <div
            v-for="(log, idx) in store.liveLogs.value"
            :key="log.id"
            class="relative group"
          >
            <!-- Timeline dot -->
            <span
              :class="[
                'absolute -left-[31px] top-1.5 w-4.5 h-4.5 rounded-full border-4 border-white dark:border-slate-800 flex items-center justify-center shadow-sm transition-all duration-200 group-hover:scale-110',
                log.action === 'Clocked In' 
                  ? 'bg-emerald-500' 
                  : 'bg-blue-500'
              ]"
            >
              <i :class="[log.action === 'Clocked In' ? 'mdi mdi-arrow-down-bold' : 'mdi mdi-arrow-up-bold', 'text-[8px] text-white']"></i>
            </span>

            <!-- Log Card -->
            <div class="flex flex-col sm:flex-row sm:items-center justify-between p-3.5 bg-slate-50 dark:bg-slate-900/40 rounded-2xl border border-slate-100 dark:border-slate-750 transition-all duration-200 hover:border-slate-200/80 dark:hover:border-slate-700 shadow-sm hover:shadow-md">
              <div class="flex items-center gap-3">
                <div :class="[
                  'w-9 h-9 rounded-xl flex items-center justify-center font-bold text-sm shrink-0 border shadow-inner',
                  log.action === 'Clocked In'
                    ? 'bg-emerald-50 dark:bg-emerald-950/20 text-emerald-600 dark:text-emerald-450 border-emerald-100 dark:border-emerald-900/20'
                    : 'bg-blue-50 dark:bg-blue-950/20 text-blue-600 dark:text-blue-450 border-blue-100 dark:border-blue-900/20'
                ]">
                  {{ getInitials(log.fullname) }}
                </div>
                
                <div class="min-w-0">
                  <p class="text-sm font-bold text-slate-800 dark:text-slate-200">
                    {{ log.fullname }}
                  </p>
                  <p class="text-xs text-slate-450 dark:text-slate-400 mt-0.5">
                    {{ log.action }} &bull; via <span class="font-medium text-slate-400">{{ log.device }}</span>
                  </p>
                </div>
              </div>

              <!-- Time display -->
              <div class="mt-2.5 sm:mt-0 flex items-center gap-2">
                <span class="font-mono text-xs font-bold text-slate-700 dark:text-slate-300 bg-white dark:bg-slate-800 px-3 py-1 rounded-lg border border-slate-200/50 dark:border-slate-700 shadow-sm">
                  {{ log.time }}
                </span>
                <span :class="[
                  'text-[10px] font-bold px-2 py-0.5 rounded-full uppercase tracking-wider',
                  log.action === 'Clocked In' 
                    ? 'bg-emerald-50 text-emerald-700 border border-emerald-100 dark:bg-emerald-950/25 dark:text-emerald-400 dark:border-emerald-900/30' 
                    : 'bg-blue-50 text-blue-700 border border-blue-100 dark:bg-blue-950/20 dark:text-blue-400 dark:border-blue-900/30'
                ]">
                  {{ log.action }}
                </span>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- TAB 2: ATTENDANCE BOARD -->
      <div v-if="activeTab === 'board'" class="space-y-4">
        
        <!-- Search and filters -->
        <div class="flex flex-col sm:flex-row gap-3">
          <!-- Text search -->
          <div class="relative flex-1">
            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
              <i class="mdi mdi-magnify text-base"></i>
            </div>
            <input
              v-model="store.boardSearchQuery.value"
              type="text"
              placeholder="Search by name, ID or department..."
              class="w-full pl-9 pr-3 py-2 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white placeholder-slate-400 dark:placeholder-slate-500 rounded-xl focus:outline-none focus:ring-1 focus:ring-blue-500 focus:border-blue-500 text-xs font-medium"
            />
          </div>

          <!-- Status filter -->
          <div class="w-full sm:w-44">
            <select
              v-model="store.boardStatusFilter.value"
              class="w-full px-3 py-2 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white rounded-xl focus:outline-none focus:ring-1 focus:ring-blue-500 focus:border-blue-500 text-xs font-bold cursor-pointer"
            >
              <option value="All">All Statuses</option>
              <option value="Present">Present / Active</option>
              <option value="Late">Late Arrivals</option>
              <option value="Leave">On Leave</option>
              <option value="Absent">Absent</option>
            </select>
          </div>
        </div>

        <!-- Attendance List / Table -->
        <div v-if="store.filteredBoard.value.length === 0" class="py-12">
          <EmptyState
            title="No Attendance Logs Matched"
            description="Adjust your filters or query to find active logs for today."
            icon="mdi mdi-filter-off-outline"
          />
        </div>

        <div v-else class="overflow-x-auto rounded-xl border border-slate-200/60 dark:border-slate-700">
          <table class="w-full text-left border-collapse">
            <thead>
              <tr class="bg-slate-50 dark:bg-slate-900 text-slate-500 dark:text-slate-400 text-[10px] font-black uppercase tracking-wider border-b border-slate-200/60 dark:border-slate-700/80">
                <th class="p-3.5 pl-4">Employee</th>
                <th class="p-3.5">Department</th>
                <th class="p-3.5">Shift Schedule</th>
                <th class="p-3.5">Clock In</th>
                <th class="p-3.5">Clock Out</th>
                <th class="p-3.5 pr-4 text-center">Status</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 dark:divide-slate-700/50 text-xs">
              <tr
                v-for="record in store.filteredBoard.value"
                :key="record.empid"
                class="hover:bg-slate-50/50 dark:hover:bg-slate-800/60 transition-colors duration-150"
              >
                <!-- Name card -->
                <td class="p-3.5 pl-4 flex items-center gap-2.5">
                  <div class="w-8 h-8 rounded-lg bg-slate-100 dark:bg-slate-900 font-bold text-slate-600 dark:text-slate-400 flex items-center justify-center shrink-0 border border-slate-200/50 dark:border-slate-700/40">
                    {{ getInitials(record.fullname) }}
                  </div>
                  <div>
                    <p class="font-bold text-slate-800 dark:text-slate-200">{{ record.fullname }}</p>
                    <p class="text-[10px] text-slate-400 font-medium">{{ record.empid }}</p>
                  </div>
                </td>

                <!-- Department -->
                <td class="p-3.5 text-slate-600 dark:text-slate-400 font-medium">
                  {{ record.unit }}
                </td>

                <!-- Shift -->
                <td class="p-3.5 text-slate-500 dark:text-slate-550 font-medium">
                  {{ record.shift }}
                </td>

                <!-- Clock In -->
                <td class="p-3.5 font-mono font-bold text-slate-700 dark:text-slate-350">
                  {{ record.clock_in }}
                </td>

                <!-- Clock Out -->
                <td class="p-3.5 font-mono font-bold text-slate-700 dark:text-slate-350">
                  {{ record.clock_out }}
                </td>

                <!-- Status -->
                <td class="p-3.5 pr-4 text-center">
                  <StatusBadge
                    :status="getStatusBadgeType(record.status)"
                    :customLabel="record.status"
                  />
                </td>
              </tr>
            </tbody>
          </table>
        </div>

      </div>

    </div>
  </div>
</template>

<script setup>
import { ref } from "vue";
import EmptyState from "@/src/components/EmptyState.vue";
import StatusBadge from "@/src/components/StatusBadge.vue";

const props = defineProps({
  store: {
    type: Object,
    required: true
  }
});

const activeTab = ref("live"); // 'live' or 'board'

const tabs = [
  { value: "live", label: "Live Punches Feed", icon: "mdi mdi-history" },
  { value: "board", label: "Attendance Board", icon: "mdi mdi-clipboard-text-outline" }
];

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
  if (s === "present") return "approved"; // Emerald Green
  if (s === "late") return "warning"; // Amber
  if (s === "absent") return "rejected"; // Red
  if (s === "leave") return "info"; // Blue
  if (s === "under review") return "pending"; // Yellow
  return "info";
};
</script>

<style scoped>
/* Custom Scrollbar for panel body */
::-webkit-scrollbar {
  width: 6px;
}
::-webkit-scrollbar-track {
  background: transparent;
}
::-webkit-scrollbar-thumb {
  background: #cbd5e1;
  border-radius: 4px;
}
.dark ::-webkit-scrollbar-thumb {
  background: #475569;
}
</style>
