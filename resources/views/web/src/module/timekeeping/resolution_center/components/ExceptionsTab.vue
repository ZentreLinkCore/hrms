<template>
  <div class="space-y-6">
    <!-- Filter Deck -->
    <div class="p-4 md:p-6 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm flex flex-col md:flex-row md:items-center justify-between gap-4">
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3 w-full">
        <!-- Search Input -->
        <div class="relative min-w-0">
          <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
            <i class="mdi mdi-magnify text-lg"></i>
          </span>
          <input 
            type="text" 
            placeholder="Search employee or ID..." 
            v-model="store.searchQuery.value"
            class="w-full pl-10 pr-4 py-2 text-xs bg-slate-50 dark:bg-slate-900/60 border border-slate-250 dark:border-slate-700 rounded-xl focus:outline-hidden focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 text-slate-700 dark:text-slate-200 transition-colors"
          />
        </div>

        <!-- Unit Selector -->
        <div>
          <select 
            v-model="store.selectedUnit.value"
            class="w-full px-3 py-2 text-xs bg-slate-50 dark:bg-slate-900/60 border border-slate-250 dark:border-slate-700 rounded-xl focus:outline-hidden focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 text-slate-700 dark:text-slate-200 cursor-pointer transition-colors"
          >
            <option value="All">All Departments</option>
            <option value="Engineering">Engineering</option>
            <option value="HR">HR</option>
            <option value="Product">Product</option>
            <option value="Operations">Operations</option>
            <option value="Marketing">Marketing</option>
            <option value="Finance">Finance</option>
          </select>
        </div>

        <!-- Severity Selector -->
        <div>
          <select 
            v-model="store.selectedSeverity.value"
            class="w-full px-3 py-2 text-xs bg-slate-50 dark:bg-slate-900/60 border border-slate-250 dark:border-slate-700 rounded-xl focus:outline-hidden focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 text-slate-700 dark:text-slate-200 cursor-pointer transition-colors"
          >
            <option value="All">All Severities</option>
            <option value="High">High Severity</option>
            <option value="Medium">Medium Severity</option>
            <option value="Low">Low Severity</option>
          </select>
        </div>

        <!-- Type Selector -->
        <div>
          <select 
            v-model="store.selectedType.value"
            class="w-full px-3 py-2 text-xs bg-slate-50 dark:bg-slate-900/60 border border-slate-250 dark:border-slate-700 rounded-xl focus:outline-hidden focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 text-slate-700 dark:text-slate-200 cursor-pointer transition-colors"
          >
            <option value="All">All Issues</option>
            <option value="Missing Punch-Out">Missing Punch-Out</option>
            <option value="Overtime Variance">Overtime Variance</option>
            <option value="Schedule Deviation">Schedule Deviation</option>
            <option value="Double Punch-In">Double Punch-In</option>
            <option value="Grace Period Violation">Grace Period Violation</option>
          </select>
        </div>

        <!-- Status Selector -->
        <div>
          <select 
            v-model="store.selectedStatus.value"
            class="w-full px-3 py-2 text-xs bg-slate-50 dark:bg-slate-900/60 border border-slate-250 dark:border-slate-700 rounded-xl focus:outline-hidden focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 text-slate-700 dark:text-slate-200 cursor-pointer transition-colors"
          >
            <option value="All">All Statuses</option>
            <option value="Unresolved">Unresolved</option>
            <option value="Resolved">Resolved</option>
          </select>
        </div>
      </div>

      <!-- Reset button -->
      <button 
        type="button" 
        class="shrink-0 flex items-center justify-center gap-1.5 px-4 py-2 rounded-xl text-xs font-bold uppercase tracking-wider text-slate-500 hover:text-blue-600 dark:text-slate-400 dark:hover:text-blue-450 bg-slate-100 hover:bg-blue-50 dark:bg-slate-900/50 dark:hover:bg-blue-950/20 border border-slate-250/50 dark:border-slate-800 transition-all cursor-pointer"
        @click="store.resetFilters"
      >
        <i class="mdi mdi-refresh text-sm"></i>
        <span>Reset</span>
      </button>
    </div>

    <!-- Skeletons Loader -->
    <TableSkeleton v-if="store.isLoading.value" :columns="6" :rows="4" :hasAvatar="true" />

    <!-- Table content -->
    <div 
      v-else-if="store.exceptionsList.value.length > 0" 
      class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 overflow-hidden shadow-sm"
    >
      <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
          <thead>
            <tr class="bg-slate-50/50 dark:bg-slate-900/20 border-b border-slate-100 dark:border-slate-700/60 text-[10px] font-black text-slate-450 uppercase tracking-widest">
              <th class="px-6 py-4">Employee</th>
              <th class="px-6 py-4">Exception Detail</th>
              <th class="px-6 py-4">Date</th>
              <th class="px-6 py-4">Severity</th>
              <th class="px-6 py-4">Status</th>
              <th class="px-6 py-4 text-right">Action</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-100 dark:divide-slate-700/40 text-xs text-slate-700 dark:text-slate-350">
            <tr 
              v-for="item in store.exceptionsList.value" 
              :key="item.id"
              class="hover:bg-slate-50/40 dark:hover:bg-slate-850/20 transition-all duration-150"
            >
              <!-- Employee Profile Block -->
              <td class="px-6 py-4">
                <div class="flex items-center gap-3">
                  <div class="w-9 h-9 rounded-full bg-blue-500/10 text-blue-600 dark:text-blue-400 font-bold flex items-center justify-center border border-blue-500/20 shadow-xs shrink-0 select-none">
                    {{ item.fullname.charAt(0) }}
                  </div>
                  <div class="min-w-0">
                    <p class="font-bold text-slate-900 dark:text-white leading-tight truncate">{{ item.fullname }}</p>
                    <p class="text-[10px] text-slate-400 mt-0.5 truncate">{{ item.empid }} • {{ item.position }}</p>
                  </div>
                </div>
              </td>

              <!-- Exception Detail description -->
              <td class="px-6 py-4 max-w-sm">
                <p class="font-black text-slate-900 dark:text-white leading-tight flex items-center gap-1.5">
                  <i class="mdi mdi-alert-circle-outline text-amber-500"></i>
                  <span>{{ item.issue_type }}</span>
                </p>
                <p class="text-[10px] text-slate-400 dark:text-slate-400 mt-1 leading-normal">
                  {{ item.description }}
                </p>
                <div v-if="item.status === 'Resolved'" class="mt-1.5 p-1.5 bg-slate-50 dark:bg-slate-900/60 rounded border border-slate-100 dark:border-slate-850 text-[10px] text-slate-500 dark:text-slate-400 leading-normal">
                  <span class="font-bold">Resolution:</span> {{ item.resolution_details }}
                  <span class="block mt-0.5 text-slate-400 dark:text-slate-500">By {{ item.resolved_by }} at {{ item.resolved_at }}</span>
                </div>
              </td>

              <!-- Exception Date -->
              <td class="px-6 py-4 whitespace-nowrap font-medium text-slate-900 dark:text-white">
                {{ item.date }}
              </td>

              <!-- Exception Severity -->
              <td class="px-6 py-4 whitespace-nowrap">
                <span 
                  v-if="item.severity === 'High'" 
                  class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider bg-rose-50 text-rose-700 border border-rose-200/50 dark:bg-rose-950/20 dark:text-rose-400 dark:border-rose-900/30"
                >
                  <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                  High
                </span>
                <span 
                  v-else-if="item.severity === 'Medium'" 
                  class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider bg-amber-50 text-amber-700 border border-amber-200/50 dark:bg-amber-950/25 dark:text-amber-400 dark:border-amber-900/30"
                >
                  <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                  Medium
                </span>
                <span 
                  v-else 
                  class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider bg-slate-50 text-slate-600 border border-slate-200/50 dark:bg-slate-800/40 dark:text-slate-450 dark:border-slate-700/30"
                >
                  <span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span>
                  Low
                </span>
              </td>

              <!-- Exception Status -->
              <td class="px-6 py-4 whitespace-nowrap">
                <span 
                  v-if="item.status === 'Resolved'"
                  class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider bg-emerald-50 text-emerald-700 border border-emerald-200/50 dark:bg-emerald-950/20 dark:text-emerald-400 dark:border-emerald-900/30"
                >
                  <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                  Resolved
                </span>
                <span 
                  v-else
                  class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider bg-amber-50 text-amber-700 border border-amber-200/50 dark:bg-amber-950/25 dark:text-amber-400 dark:border-amber-900/30"
                >
                  <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                  Unresolved
                </span>
              </td>

              <!-- Quick action resolver button -->
              <td class="px-6 py-4 whitespace-nowrap text-right">
                <button 
                  v-if="item.status !== 'Resolved'"
                  type="button"
                  class="inline-flex items-center justify-center gap-1.5 px-3 py-1.5 rounded-lg text-[10px] font-black uppercase tracking-wider text-blue-600 hover:text-white bg-blue-500/10 hover:bg-blue-600 dark:text-blue-400 dark:hover:text-white border border-blue-500/20 hover:border-transparent transition-all cursor-pointer"
                  @click="store.openResolveModal(item)"
                >
                  <i class="mdi mdi-auto-fix"></i>
                  <span>Resolve</span>
                </button>
                <span v-else class="text-[10px] text-slate-400 dark:text-slate-500 italic">
                  Complete
                </span>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>

    <!-- Empty Results layout -->
    <EmptyState 
      v-else 
      title="No Attendance Exceptions Found" 
      description="All employees have clean biometric swipes and schedules in this filter selection."
    />
  </div>
</template>

<script setup>
import TableSkeleton from "@/src/components/TableSkeleton.vue";
import EmptyState from "@/src/components/EmptyState.vue";

const props = defineProps({
  store: {
    type: Object,
    required: true
  }
});
</script>
