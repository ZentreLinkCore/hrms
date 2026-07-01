<template>
  <div class="space-y-6">
    <!-- Filter Controls Card -->
    <div class="p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm">
      <div class="flex flex-col md:flex-row gap-4 items-center justify-between">
        <!-- Search and Dropdowns -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-3 w-full md:w-auto md:flex-1">
          <!-- Search -->
          <div class="relative">
            <i class="mdi mdi-magnify absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 dark:text-slate-500 text-lg"></i>
            <input 
              v-model="store.boardSearchQuery.value" 
              type="text" 
              placeholder="Search employee or ID..." 
              class="w-full pl-10 pr-4 py-2 text-xs font-bold rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-900 text-slate-800 dark:text-slate-200 focus:outline-hidden focus:border-blue-500 dark:focus:border-blue-400 transition-colors"
            />
          </div>

          <!-- Department Selector -->
          <div>
            <select 
              v-model="store.boardSelectedDept.value" 
              class="w-full px-3.5 py-2 text-xs font-bold rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-900 text-slate-850 dark:text-slate-200 focus:outline-hidden focus:border-blue-500 dark:focus:border-blue-400 transition-colors cursor-pointer"
            >
              <option value="All">All Departments</option>
              <option value="Engineering">Engineering</option>
              <option value="HR">HR</option>
              <option value="Operations">Operations</option>
              <option value="Finance">Finance</option>
              <option value="Marketing">Marketing</option>
              <option value="Product">Product</option>
            </select>
          </div>

          <!-- Status Selector -->
          <div>
            <select 
              v-model="store.boardSelectedStatus.value" 
              class="w-full px-3.5 py-2 text-xs font-bold rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-900 text-slate-850 dark:text-slate-200 focus:outline-hidden focus:border-blue-500 dark:focus:border-blue-400 transition-colors cursor-pointer"
            >
              <option value="All">All Statuses</option>
              <option value="Present">Present / Clocked In</option>
              <option value="Late">Late</option>
              <option value="Absent">Absent</option>
              <option value="Leave">On Leave</option>
              <option value="Under Review">Under Review</option>
            </select>
          </div>
        </div>

        <!-- View Mode Toggle Buttons -->
        <div class="flex items-center gap-2 border border-slate-200 dark:border-slate-700 rounded-xl p-1 bg-slate-50/50 dark:bg-slate-900 shrink-0">
          <button 
            type="button" 
            class="w-8 h-8 rounded-lg flex items-center justify-center transition-all duration-150 cursor-pointer"
            :class="store.boardViewMode.value === 'table' 
              ? 'bg-blue-600 text-white shadow-sm' 
              : 'text-slate-400 dark:text-slate-500 hover:text-slate-700 dark:hover:text-slate-300'"
            @click="store.boardViewMode.value = 'table'"
            title="List Table View"
          >
            <i class="mdi mdi-view-list text-lg"></i>
          </button>
          <button 
            type="button" 
            class="w-8 h-8 rounded-lg flex items-center justify-center transition-all duration-150 cursor-pointer"
            :class="store.boardViewMode.value === 'grid' 
              ? 'bg-blue-600 text-white shadow-sm' 
              : 'text-slate-400 dark:text-slate-500 hover:text-slate-700 dark:hover:text-slate-300'"
            @click="store.boardViewMode.value = 'grid'"
            title="Grid Cards View"
          >
            <i class="mdi mdi-view-grid text-lg"></i>
          </button>
        </div>
      </div>
    </div>

    <!-- Main List/Grid View Container -->
    <div class="w-full">
      <div v-if="store.boardList.value.length === 0">
        <EmptyState 
          title="No Results Found" 
          description="We couldn't find any employees matching your filter settings. Please try adjusting your query."
        />
      </div>

      <!-- 1. Table View -->
      <div 
        v-else-if="store.boardViewMode.value === 'table'" 
        class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm overflow-hidden"
      >
        <div class="overflow-x-auto">
          <table class="w-full text-left border-collapse">
            <thead>
              <tr class="border-b border-slate-100 dark:border-slate-700/60 bg-slate-50/50 dark:bg-slate-800/40 text-[10px] font-black uppercase text-slate-450 tracking-wider">
                <th class="py-4 px-6">Employee</th>
                <th class="py-4 px-4">Department</th>
                <th class="py-4 px-4">Shift Schedule</th>
                <th class="py-4 px-4">Clock-In</th>
                <th class="py-4 px-4">Clock-Out</th>
                <th class="py-4 px-4">Status</th>
                <th class="py-4 px-4">Device & IP</th>
                <th class="py-4 px-6 text-right">Actions</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 dark:divide-slate-700/60 text-xs font-semibold text-slate-700 dark:text-slate-200">
              <tr v-for="emp in store.boardList.value" :key="emp.empid" class="hover:bg-slate-50/40 dark:hover:bg-slate-750/30 transition-colors">
                <!-- Employee Name & Info -->
                <td class="py-3.5 px-6">
                  <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-full bg-blue-500/10 text-blue-600 font-bold flex items-center justify-center shrink-0">
                      {{ getInitials(emp.fullname) }}
                    </div>
                    <div>
                      <p class="font-bold text-slate-800 dark:text-slate-100 leading-tight">{{ emp.fullname }}</p>
                      <p class="text-[10px] text-slate-450 font-medium tracking-wide mt-0.5">{{ emp.empid }}</p>
                    </div>
                  </div>
                </td>
                <!-- Department -->
                <td class="py-3.5 px-4 font-bold text-slate-500 dark:text-slate-400">{{ emp.unit }}</td>
                <!-- Shift -->
                <td class="py-3.5 px-4 font-medium text-slate-500 dark:text-slate-400">{{ emp.shift }}</td>
                <!-- Clock In -->
                <td class="py-3.5 px-4">
                  <span :class="emp.clock_in === '--:--' ? 'text-slate-300 dark:text-slate-600' : 'text-slate-800 dark:text-white font-mono font-bold'">
                    {{ emp.clock_in }}
                  </span>
                </td>
                <!-- Clock Out -->
                <td class="py-3.5 px-4">
                  <span :class="emp.clock_out === '--:--' ? 'text-slate-300 dark:text-slate-600' : 'text-slate-800 dark:text-white font-mono font-bold'">
                    {{ emp.clock_out }}
                  </span>
                </td>
                <!-- Status Badge -->
                <td class="py-3.5 px-4">
                  <StatusBadge :status="getBadgeStatus(emp.status)" :customLabel="emp.status" />
                  <span v-if="emp.warning" class="block text-[9px] font-bold text-rose-500 mt-0.5">{{ emp.warning }}</span>
                </td>
                <!-- Device & IP -->
                <td class="py-3.5 px-4">
                  <div class="flex items-center gap-1.5 text-slate-500 dark:text-slate-400 font-medium">
                    <i :class="getDeviceIcon(emp.device)" class="text-sm"></i>
                    <span class="font-mono text-[10px]">{{ emp.ip }}</span>
                  </div>
                </td>
                <!-- Actions -->
                <td class="py-3.5 px-6 text-right">
                  <div class="flex items-center justify-end gap-3">
                    <button 
                      type="button" 
                      class="text-xs font-black uppercase text-blue-600 hover:text-blue-700 dark:text-blue-400 dark:hover:text-blue-300 transition-colors cursor-pointer"
                      @click="viewEmployeeDtr(emp.empid)"
                      title="View DTR Details"
                    >
                      View DTR
                    </button>
                    <button 
                      type="button" 
                      class="text-xs font-black uppercase text-slate-500 hover:text-slate-700 dark:text-slate-400 dark:hover:text-slate-200 transition-colors cursor-pointer"
                      @click="store.openAdjustmentModal(emp.empid, '2026-07-01')"
                      title="Adjust logs"
                    >
                      Adjust
                    </button>
                  </div>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

      <!-- 2. Grid Cards View -->
      <div v-else-if="store.boardViewMode.value === 'grid'" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
        <div 
          v-for="emp in store.boardList.value" 
          :key="emp.empid" 
          class="p-5 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm flex flex-col justify-between transition-all duration-200 hover:-translate-y-0.5 hover:shadow-md"
        >
          <!-- Top Row (Initials & Status) -->
          <div class="flex items-start justify-between">
            <div class="w-10 h-10 rounded-2xl bg-blue-500/10 text-blue-600 font-black flex items-center justify-center">
              {{ getInitials(emp.fullname) }}
            </div>
            <div class="flex flex-col items-end">
              <StatusBadge :status="getBadgeStatus(emp.status)" :customLabel="emp.status" />
              <span v-if="emp.warning" class="text-[9px] font-bold text-rose-500 mt-1">{{ emp.warning }}</span>
            </div>
          </div>

          <!-- Employee Bio -->
          <div class="mt-4">
            <h3 class="text-sm font-bold text-slate-850 dark:text-white leading-snug">{{ emp.fullname }}</h3>
            <p class="text-[10px] text-slate-450 font-semibold tracking-wide uppercase mt-0.5">{{ emp.empid }} • {{ emp.unit }}</p>
          </div>

          <!-- Time Logs Grid -->
          <div class="grid grid-cols-2 gap-3 mt-4 py-3 border-t border-b border-slate-100 dark:border-slate-700/60">
            <div>
              <p class="text-[9px] uppercase font-bold text-slate-400 tracking-wider">Clock-In</p>
              <p class="text-xs font-mono font-bold text-slate-800 dark:text-slate-200 mt-0.5" :class="{'text-slate-350 dark:text-slate-600': emp.clock_in === '--:--'}">
                {{ emp.clock_in }}
              </p>
            </div>
            <div>
              <p class="text-[9px] uppercase font-bold text-slate-400 tracking-wider">Clock-Out</p>
              <p class="text-xs font-mono font-bold text-slate-800 dark:text-slate-200 mt-0.5" :class="{'text-slate-350 dark:text-slate-600': emp.clock_out === '--:--'}">
                {{ emp.clock_out }}
              </p>
            </div>
          </div>

          <!-- Bottom Meta & Actions -->
          <div class="flex items-center justify-between mt-4">
            <div class="flex items-center gap-1 text-[10px] text-slate-400 font-medium">
              <i :class="getDeviceIcon(emp.device)" class="text-xs"></i>
              <span class="font-mono">{{ emp.ip }}</span>
            </div>
            <div class="flex gap-3">
              <button 
                type="button" 
                class="text-[10px] font-black uppercase tracking-wider text-blue-600 hover:text-blue-700 dark:text-blue-400 dark:hover:text-blue-300 cursor-pointer"
                @click="viewEmployeeDtr(emp.empid)"
              >
                View DTR
              </button>
              <button 
                type="button" 
                class="text-[10px] font-black uppercase tracking-wider text-slate-400 hover:text-slate-700 dark:hover:text-slate-200 cursor-pointer"
                @click="store.openAdjustmentModal(emp.empid, '2026-07-01')"
              >
                Adjust
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import StatusBadge from "@/src/components/StatusBadge.vue";
import EmptyState from "@/src/components/EmptyState.vue";

const props = defineProps({
  store: {
    type: Object,
    required: true
  }
});

// Helper: Extract name initials
const getInitials = (name) => {
  if (!name) return "";
  const parts = name.split(" ");
  return parts.map(p => p[0]).slice(0, 2).join("").toUpperCase();
};

// Helper: Map screen statuses to StatusBadge configuration statuses
const getBadgeStatus = (status) => {
  const s = status.toLowerCase();
  if (s === "present") return "success";
  if (s === "late") return "warning";
  if (s === "absent") return "rejected";
  if (s === "leave") return "ongoing";
  if (s === "under review") return "processing";
  return "info";
};

// Helper: Map device text to class icons
const getDeviceIcon = (device) => {
  if (device === "Biometrics") return "mdi mdi-fingerprint";
  if (device === "Web App") return "mdi mdi-laptop";
  return "mdi mdi-help-circle-outline";
};

const viewEmployeeDtr = (empid) => {
  props.store.selectedEmpId.value = empid;
  props.store.activeTab.value = "dtr";
};
</script>
