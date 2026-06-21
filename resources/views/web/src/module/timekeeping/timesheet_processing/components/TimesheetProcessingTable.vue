<template>
  <div class="overflow-x-auto w-full scrollbar-thin">
    <table class="w-full text-left border-collapse select-none">
      <!-- Table Head -->
      <thead class="sticky top-0 z-10 border-b border-slate-200 dark:border-slate-700">
        <tr>
          <!-- Bulk Checkbox Column -->
          <th class="p-3.5 text-center bg-slate-100 dark:bg-slate-900 w-12">
            <input 
              type="checkbox" 
              v-model="isAllSelected"
              class="rounded border-slate-300 dark:border-slate-750 text-teal-600 focus:ring-teal-500/20 w-4 h-4 cursor-pointer"
              :disabled="unlockedEmployees.length === 0"
              title="Select All Unlocked Employees"
            />
          </th>
          <th class="p-3.5 text-left text-xs font-black uppercase text-slate-500 dark:text-slate-400 tracking-wider bg-slate-100 dark:bg-slate-900 min-w-[200px]">Employee</th>
          <th class="p-3.5 text-left text-xs font-black uppercase text-slate-500 dark:text-slate-400 tracking-wider bg-slate-100 dark:bg-slate-900 min-w-[120px]">Department</th>
          <th class="p-3.5 text-center text-xs font-black uppercase text-slate-500 dark:text-slate-400 tracking-wider bg-slate-100 dark:bg-slate-900 w-20">Reg Hrs</th>
          <th class="p-3.5 text-center text-xs font-black uppercase text-slate-500 dark:text-slate-400 tracking-wider bg-slate-100 dark:bg-slate-900 w-20">Worked</th>
          <th class="p-3.5 text-center text-xs font-black uppercase text-slate-500 dark:text-slate-400 tracking-wider bg-slate-100 dark:bg-slate-900 w-20">OT Hrs</th>
          <th class="p-3.5 text-center text-xs font-black uppercase text-slate-500 dark:text-slate-400 tracking-wider bg-slate-100 dark:bg-slate-900 w-20">Late</th>
          <th class="p-3.5 text-center text-xs font-black uppercase text-slate-500 dark:text-slate-400 tracking-wider bg-slate-100 dark:bg-slate-900 w-20">UT Hrs</th>
          <th class="p-3.5 text-center text-xs font-black uppercase text-slate-500 dark:text-slate-400 tracking-wider bg-slate-100 dark:bg-slate-900 w-20">Leaves</th>
          <th class="p-3.5 text-center text-xs font-black uppercase text-slate-500 dark:text-slate-400 tracking-wider bg-slate-100 dark:bg-slate-900 w-20">Absent</th>
          <th class="p-3.5 text-center text-xs font-black uppercase text-slate-500 dark:text-slate-400 tracking-wider bg-slate-100 dark:bg-slate-900 min-w-[110px]">Status</th>
          <th class="p-3.5 text-center text-xs font-black uppercase text-slate-500 dark:text-slate-400 tracking-wider bg-slate-100 dark:bg-slate-900 min-w-[150px]">Last Processed</th>
          <th class="p-3.5 text-center text-xs font-black uppercase text-slate-500 dark:text-slate-400 tracking-wider bg-slate-100 dark:bg-slate-900 min-w-[140px]">Actions</th>
        </tr>
      </thead>

      <!-- Table Body -->
      <tbody class="divide-y divide-slate-100 dark:divide-slate-700 bg-white dark:bg-slate-800">
        <tr 
          v-for="emp in employees" 
          :key="emp.empid"
          class="hover:bg-slate-50/50 dark:hover:bg-slate-700/30 transition-colors"
          :class="{ 'opacity-60 bg-slate-50/30 dark:bg-slate-900/10': emp.processing_status === 'Locked' }"
        >
          <!-- Checkbox Column -->
          <td class="p-3 text-center">
            <input 
              type="checkbox" 
              :value="emp.empid"
              v-model="localSelectedEmpIds"
              class="rounded border-slate-300 dark:border-slate-750 text-teal-600 focus:ring-teal-500/20 w-4 h-4 cursor-pointer"
              :disabled="emp.processing_status === 'Locked'"
            />
          </td>

          <!-- Employee Profile Details -->
          <td class="p-3">
            <div class="flex items-center gap-3">
              <!-- Initials Avatar -->
              <div class="relative shrink-0">
                <div class="w-9 h-9 rounded-xl bg-slate-100 dark:bg-slate-750 border border-slate-200 dark:border-slate-700 flex items-center justify-center text-xs font-black text-slate-750 dark:text-slate-200 overflow-hidden">
                  <img 
                    v-if="emp.profile"
                    class="w-full h-full object-cover" 
                    :src="emp.profile" 
                    alt=""
                  />
                  <span v-else>
                    {{ emp.fullname.charAt(0) }}{{ emp.fullname.split(' ')[1]?.charAt(0) || '' }}
                  </span>
                </div>
                <span 
                  class="absolute bottom-0 right-0 w-2.5 h-2.5 rounded-full border border-white dark:border-slate-800"
                  :class="emp.status === 1 ? 'bg-emerald-550' : 'bg-slate-400'"
                ></span>
              </div>
              <div class="min-w-0">
                <h5 class="text-xs font-black text-slate-900 dark:text-white mb-0.5 truncate leading-tight">
                  {{ emp.fullname }}
                </h5>
                <div class="flex items-center gap-1.5 text-[10px] text-slate-400 dark:text-slate-500 font-semibold uppercase tracking-wider">
                  <span class="text-teal-600 dark:text-teal-400 font-bold">{{ emp.empid }}</span>
                  <span>•</span>
                  <span class="truncate max-w-[120px]">{{ emp.position }}</span>
                </div>
              </div>
            </div>
          </td>

          <!-- Department -->
          <td class="p-3 text-xs font-semibold text-slate-650 dark:text-slate-350">
            {{ emp.unit }}
          </td>

          <!-- Reg Hrs -->
          <td class="p-3 text-center text-xs font-bold text-slate-500 dark:text-slate-400">
            {{ emp.reg_hrs.toFixed(1) }}
          </td>

          <!-- Worked Hrs -->
          <td class="p-3 text-center text-xs font-bold" :class="emp.worked_hrs >= emp.reg_hrs ? 'text-teal-600 dark:text-teal-400' : 'text-amber-600 dark:text-amber-500'">
            {{ emp.worked_hrs.toFixed(1) }}
          </td>

          <!-- OT Hrs -->
          <td class="p-3 text-center text-xs">
            <span v-if="emp.ot_hrs > 0" class="text-purple-650 dark:text-purple-400 font-black bg-purple-500/10 dark:bg-purple-500/15 px-1.5 py-0.5 rounded-md">
              {{ emp.ot_hrs.toFixed(1) }}
            </span>
            <span v-else class="text-slate-400 dark:text-slate-600">-</span>
          </td>

          <!-- Late Hrs -->
          <td class="p-3 text-center text-xs">
            <span v-if="emp.late_hrs > 0" class="text-rose-600 dark:text-rose-400 bg-rose-500/10 dark:bg-rose-500/15 px-1.5 py-0.5 rounded-md font-bold">
              {{ emp.late_hrs.toFixed(1) }}
            </span>
            <span v-else class="text-slate-400 dark:text-slate-600">-</span>
          </td>

          <!-- UT Hrs -->
          <td class="p-3 text-center text-xs">
            <span v-if="emp.ut_hrs > 0" class="text-amber-600 dark:text-amber-450 bg-amber-500/10 dark:bg-amber-500/15 px-1.5 py-0.5 rounded-md font-bold">
              {{ emp.ut_hrs.toFixed(1) }}
            </span>
            <span v-else class="text-slate-400 dark:text-slate-600">-</span>
          </td>

          <!-- Leaves -->
          <td class="p-3 text-center text-xs">
            <span v-if="emp.leaves > 0" class="text-blue-600 dark:text-blue-400 bg-blue-500/10 dark:bg-blue-500/15 px-1.5 py-0.5 rounded-md font-bold">
              {{ emp.leaves.toFixed(1) }}
            </span>
            <span v-else class="text-slate-400 dark:text-slate-600">-</span>
          </td>

          <!-- Absent -->
          <td class="p-3 text-center text-xs">
            <span v-if="emp.absents > 0" class="text-red-650 dark:text-red-400 font-extrabold bg-red-500/10 dark:bg-red-500/15 px-1.5 py-0.5 rounded-md">
              {{ emp.absents }}
            </span>
            <span v-else class="text-slate-400 dark:text-slate-600">-</span>
          </td>

          <!-- Processing Status Badge -->
          <td class="p-3 text-center">
            <span :class="getStatusBadgeClass(emp.processing_status)">
              <i v-if="emp.processing_status === 'Locked'" class="mdi mdi-lock text-sm mr-1 leading-none"></i>
              <span>{{ emp.processing_status }}</span>
            </span>
          </td>

          <!-- Last Processed -->
          <td class="p-3 text-center text-[11px] font-semibold text-slate-450 dark:text-slate-500 font-mono">
            {{ emp.last_processed || 'Not Processed Yet' }}
          </td>

          <!-- Row Actions -->
          <td class="p-3 text-center">
            <div class="inline-flex items-center bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700/80 rounded-xl p-1 gap-1">
              <!-- Recalculate button -->
              <button 
                type="button"
                class="w-7 h-7 flex items-center justify-center text-slate-500 dark:text-slate-400 hover:text-teal-600 dark:hover:text-teal-400 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors disabled:opacity-40 disabled:hover:text-slate-500 cursor-pointer"
                :disabled="emp.processing_status === 'Locked'"
                @click="$emit('singleProcess', emp.empid)"
                title="Recalculate Timesheet"
              >
                <i class="mdi mdi-cog-play-outline text-base"></i>
              </button>

              <!-- Lock toggle button -->
              <button 
                type="button"
                class="w-7 h-7 flex items-center justify-center rounded-lg hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors cursor-pointer"
                :class="emp.processing_status === 'Locked' 
                  ? 'text-rose-500 dark:text-rose-450 hover:text-rose-600 dark:hover:text-rose-400' 
                  : 'text-slate-500 dark:text-slate-400 hover:text-blue-500 dark:hover:text-blue-400'"
                :disabled="emp.processing_status === 'Pending'"
                @click="$emit('singleLock', { empid: emp.empid, lock: emp.processing_status !== 'Locked' })"
                :title="emp.processing_status === 'Locked' ? 'Unlock Timesheet' : 'Lock Timesheet'"
              >
                <i class="mdi text-base" :class="emp.processing_status === 'Locked' ? 'mdi-lock-open-outline' : 'mdi-lock-outline'"></i>
              </button>

              <!-- View Details button -->
              <button 
                type="button"
                class="w-7 h-7 flex items-center justify-center text-slate-500 dark:text-slate-400 hover:text-teal-600 dark:hover:text-teal-400 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors cursor-pointer"
                @click="viewDetails(emp.empid)"
                title="View Detailed Timesheet"
              >
                <i class="mdi mdi-open-in-new text-base"></i>
              </button>
            </div>
          </td>
        </tr>

        <!-- Empty State -->
        <tr v-if="employees.length === 0">
          <td colspan="13" class="p-8 text-center text-slate-400 dark:text-slate-500 text-xs font-semibold py-12 select-none">
            <i class="mdi mdi-account-search-outline text-2xl block mb-2 opacity-50"></i>
            No employees found matching the current search filters.
          </td>
        </tr>
      </tbody>
    </table>
  </div>
</template>

<script setup>
import { computed } from "vue";
import { useRouter } from "vue-router";

const props = defineProps({
  employees: {
    type: Array,
    required: true,
    default: () => []
  },
  selectedEmpIds: {
    type: Array,
    required: true,
    default: () => []
  },
  period: {
    type: Object,
    required: true
  }
});

const emit = defineEmits(["singleProcess", "singleLock", "update:selectedEmpIds"]);
const router = useRouter();

// Filter list to get employees that are NOT locked, since locked ones cannot be selected
const unlockedEmployees = computed(() => {
  return props.employees.filter(e => e.processing_status !== "Locked");
});

// Manage standard checkbox toggles
const localSelectedEmpIds = computed({
  get() {
    return props.selectedEmpIds;
  },
  set(val) {
    emit("update:selectedEmpIds", val);
  }
});

// Header checkbox state check and trigger
const isAllSelected = computed({
  get() {
    const list = unlockedEmployees.value;
    return list.length > 0 && props.selectedEmpIds.length === list.length;
  },
  set(checked) {
    if (checked) {
      const ids = unlockedEmployees.value.map(e => e.empid);
      emit("update:selectedEmpIds", ids);
    } else {
      emit("update:selectedEmpIds", []);
    }
  }
});

function getStatusBadgeClass(status) {
  const base = "inline-flex items-center justify-center text-[10px] font-black uppercase px-2.5 py-0.5 rounded-full select-none shadow-sm border ";
  switch (status) {
    case 'Processed':
      return base + "bg-emerald-50 text-emerald-700 border-emerald-200 dark:bg-emerald-500/10 dark:text-emerald-400 dark:border-emerald-500/30";
    case 'Locked':
      return base + "bg-blue-50 text-blue-700 border-blue-200 dark:bg-blue-500/10 dark:text-blue-400 dark:border-blue-500/30";
    case 'Pending':
    default:
      return base + "bg-amber-50 text-amber-700 border-amber-200 dark:bg-amber-500/10 dark:text-amber-400 dark:border-amber-500/30";
  }
}

function viewDetails(empid) {
  router.push({
    path: "/timekeeping/timesheet-reports/timesheet-details",
    query: {
      empid: empid,
      from: props.period.period_start,
      to: props.period.period_end
    }
  });
}
</script>
