<template>
  <div class="space-y-6">
    <!-- Filter Deck -->
    <div class="p-4 md:p-6 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm flex flex-col md:flex-row md:items-center justify-between gap-4">
      <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 w-full">
        <!-- Search Input -->
        <div class="relative min-w-0">
          <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
            <i class="mdi mdi-magnify text-lg"></i>
          </span>
          <input 
            type="text" 
            placeholder="Search employee, ID or dispute ID..." 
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

        <!-- Status Selector -->
        <div>
          <select 
            v-model="store.selectedStatus.value"
            class="w-full px-3 py-2 text-xs bg-slate-50 dark:bg-slate-900/60 border border-slate-250 dark:border-slate-700 rounded-xl focus:outline-hidden focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 text-slate-700 dark:text-slate-200 cursor-pointer transition-colors"
          >
            <option value="All">All Statuses</option>
            <option value="Pending">Pending</option>
            <option value="Approved">Approved</option>
            <option value="Rejected">Rejected</option>
            <option value="Info Requested">Info Requested</option>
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
      v-else-if="store.disputesList.value.length > 0" 
      class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 overflow-hidden shadow-sm"
    >
      <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
          <thead>
            <tr class="bg-slate-50/50 dark:bg-slate-900/20 border-b border-slate-100 dark:border-slate-700/60 text-[10px] font-black text-slate-450 uppercase tracking-widest">
              <th class="px-6 py-4">Employee</th>
              <th class="px-6 py-4">Disputed Claim</th>
              <th class="px-6 py-4">Filing Date</th>
              <th class="px-6 py-4">Attachments</th>
              <th class="px-6 py-4">Status</th>
              <th class="px-6 py-4 text-right">Action</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-100 dark:divide-slate-700/40 text-xs text-slate-700 dark:text-slate-350">
            <tr 
              v-for="item in store.disputesList.value" 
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

              <!-- Disputed Claim description -->
              <td class="px-6 py-4 max-w-sm">
                <p class="font-black text-slate-900 dark:text-white leading-tight flex items-center gap-1.5">
                  <i class="mdi mdi-alert-outline text-blue-500"></i>
                  <span>{{ item.issue_type }}</span>
                </p>
                <p class="text-[10px] text-slate-400 dark:text-slate-400 mt-1 leading-normal truncate">
                  {{ item.description }}
                </p>
                <p class="text-[9px] text-slate-450 uppercase font-bold tracking-widest mt-1.5 flex items-center gap-1">
                  <i class="mdi mdi-clock-outline"></i>
                  <span>Shift Date: {{ item.date }}</span>
                </p>
              </td>

              <!-- Submission Date -->
              <td class="px-6 py-4 whitespace-nowrap text-slate-900 dark:text-white font-medium">
                {{ item.submitted_at }}
              </td>

              <!-- Dispute Attachments -->
              <td class="px-6 py-4 whitespace-nowrap text-slate-500">
                <div v-if="item.attachments && item.attachments.length > 0" class="flex items-center gap-1">
                  <i class="mdi mdi-paperclip text-base text-blue-500"></i>
                  <span class="font-bold text-[10px] bg-blue-50 dark:bg-blue-950/30 text-blue-600 dark:text-blue-400 px-1.5 py-0.5 rounded-md border border-blue-100 dark:border-blue-900/40">
                    {{ item.attachments.length }} file(s)
                  </span>
                </div>
                <span v-else class="text-[10px] text-slate-400 italic">None</span>
              </td>

              <!-- Status Badge -->
              <td class="px-6 py-4 whitespace-nowrap">
                <StatusBadge :status="item.status" />
              </td>

              <!-- Review Dispute Action -->
              <td class="px-6 py-4 whitespace-nowrap text-right">
                <button 
                  type="button"
                  class="inline-flex items-center justify-center gap-1.5 px-3 py-1.5 rounded-lg text-[10px] font-black uppercase tracking-wider text-blue-600 hover:text-white bg-blue-500/10 hover:bg-blue-600 dark:text-blue-400 dark:hover:text-white border border-blue-500/20 hover:border-transparent transition-all cursor-pointer"
                  @click="store.openDisputeDetails(item)"
                >
                  <i class="mdi mdi-eye-outline text-sm"></i>
                  <span>Review</span>
                </button>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>

    <!-- Empty Results Layout -->
    <EmptyState 
      v-else 
      title="No Employee Disputes Found" 
      description="There are no active claims filed by employees in this filter selection."
    />
  </div>
</template>

<script setup>
import TableSkeleton from "@/src/components/TableSkeleton.vue";
import StatusBadge from "@/src/components/StatusBadge.vue";
import EmptyState from "@/src/components/EmptyState.vue";

const props = defineProps({
  store: {
    type: Object,
    required: true
  }
});
</script>
