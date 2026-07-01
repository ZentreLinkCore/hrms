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
            placeholder="Search code or policy name..." 
            v-model="store.searchQuery.value"
            class="w-full pl-10 pr-4 py-2 text-xs bg-slate-50 dark:bg-slate-900/60 border border-slate-250 dark:border-slate-700 rounded-xl focus:outline-hidden focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 text-slate-700 dark:text-slate-200 transition-colors"
          />
        </div>

        <!-- Paid Filter Selector -->
        <div>
          <select 
            v-model="store.selectedPaidFilter.value"
            class="w-full px-3 py-2 text-xs bg-slate-50 dark:bg-slate-900/60 border border-slate-250 dark:border-slate-700 rounded-xl focus:outline-hidden focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 text-slate-700 dark:text-slate-200 cursor-pointer transition-colors"
          >
            <option value="All">All Paid/Unpaid Status</option>
            <option value="Paid">Paid Leaves Only</option>
            <option value="Unpaid">Unpaid Leaves Only</option>
          </select>
        </div>

        <!-- Active Status Selector -->
        <div>
          <select 
            v-model="store.selectedStatusFilter.value"
            class="w-full px-3 py-2 text-xs bg-slate-50 dark:bg-slate-900/60 border border-slate-250 dark:border-slate-700 rounded-xl focus:outline-hidden focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 text-slate-700 dark:text-slate-200 cursor-pointer transition-colors"
          >
            <option value="All">All Policy Status</option>
            <option value="Active">Active Policies Only</option>
            <option value="Inactive">Inactive Policies Only</option>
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
    <TableSkeleton v-if="store.isLoading.value" :columns="6" :rows="4" :hasAvatar="false" />

    <!-- Table content -->
    <div 
      v-else-if="store.policiesList.value.length > 0" 
      class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 overflow-hidden shadow-sm"
    >
      <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
          <thead>
            <tr class="bg-slate-50/50 dark:bg-slate-900/20 border-b border-slate-100 dark:border-slate-700/60 text-[10px] font-black text-slate-450 uppercase tracking-widest">
              <th class="px-6 py-4">Policy Code & Name</th>
              <th class="px-6 py-4">Annual Credits</th>
              <th class="px-6 py-4">Accrual Scheme</th>
              <th class="px-6 py-4">Rule Parameters</th>
              <th class="px-6 py-4">Status</th>
              <th class="px-6 py-4 text-right">Actions</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-100 dark:divide-slate-700/40 text-xs text-slate-700 dark:text-slate-350">
            <tr 
              v-for="item in store.policiesList.value" 
              :key="item.id"
              class="hover:bg-slate-50/40 dark:hover:bg-slate-850/20 transition-all duration-150"
            >
              <!-- Code & Name -->
              <td class="px-6 py-4">
                <div class="flex items-center gap-3">
                  <div class="w-10 h-10 rounded-xl bg-blue-500/10 text-blue-600 dark:text-blue-400 font-extrabold flex items-center justify-center shrink-0 border border-blue-500/20 select-none">
                    {{ item.code }}
                  </div>
                  <div class="min-w-0">
                    <p class="font-extrabold text-slate-950 dark:text-white leading-tight">{{ item.name }}</p>
                    <p class="text-[10px] text-slate-400 mt-0.5 truncate max-w-[240px]">{{ item.description || 'No description notes added.' }}</p>
                  </div>
                </div>
              </td>

              <!-- Annual credits -->
              <td class="px-6 py-4 whitespace-nowrap">
                <p class="font-black text-slate-950 dark:text-white leading-tight">
                  {{ item.credits.toFixed(1) }} <span class="text-[10px] text-slate-400 font-normal">days</span>
                </p>
              </td>

              <!-- Accrual Type -->
              <td class="px-6 py-4 whitespace-nowrap">
                <span 
                  class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider"
                  :class="item.accrual === 'Monthly'
                    ? 'bg-indigo-50 text-indigo-700 border border-indigo-200/50 dark:bg-indigo-950/20 dark:text-indigo-400 dark:border-indigo-900/30'
                    : 'bg-teal-50 text-teal-700 border border-teal-200/50 dark:bg-teal-950/20 dark:text-teal-400 dark:border-teal-900/30'"
                >
                  {{ item.accrual }}
                </span>
              </td>

              <!-- Rule Parameters -->
              <td class="px-6 py-4">
                <div class="flex flex-wrap gap-2">
                  <!-- Paid vs Unpaid tag -->
                  <span 
                    class="inline-flex items-center text-[9px] font-bold tracking-wider uppercase px-2 py-0.5 rounded-md"
                    :class="item.paid
                      ? 'bg-emerald-500/10 text-emerald-600 dark:bg-emerald-500/20 dark:text-emerald-400 border border-emerald-500/20'
                      : 'bg-rose-500/10 text-rose-600 dark:bg-rose-500/20 dark:text-rose-450 border border-rose-500/20'"
                  >
                    {{ item.paid ? 'Paid' : 'Unpaid' }}
                  </span>

                  <!-- Gender restriction eligibility tag -->
                  <span class="inline-flex items-center text-[9px] font-bold tracking-wider uppercase px-2 py-0.5 rounded-md bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-750 text-slate-500 dark:text-slate-400">
                    Eligible: {{ item.eligibility }}
                  </span>

                  <!-- Attachment Threshold tag -->
                  <span 
                    v-if="item.attachment_threshold > 0"
                    class="inline-flex items-center text-[9px] font-bold tracking-wider uppercase px-2 py-0.5 rounded-md bg-amber-500/10 text-amber-600 dark:bg-amber-500/20 dark:text-amber-400 border border-amber-500/20"
                  >
                    Req Certificate if > {{ item.attachment_threshold }} days
                  </span>
                </div>
              </td>

              <!-- Policy Status -->
              <td class="px-6 py-4 whitespace-nowrap">
                <StatusBadge :status="item.status === 'Active' ? 'active' : 'inactive'" />
              </td>

              <!-- Actions block -->
              <td class="px-6 py-4 whitespace-nowrap text-right text-slate-400">
                <div class="flex items-center justify-end gap-1">
                  <!-- Toggle active/inactive status button -->
                  <button 
                    type="button"
                    class="p-1.5 hover:text-blue-600 dark:hover:text-blue-450 hover:bg-blue-500/10 rounded-lg transition-colors cursor-pointer"
                    :title="item.status === 'Active' ? 'Deactivate Policy' : 'Activate Policy'"
                    @click="store.togglePolicyActive(item.id)"
                  >
                    <i class="mdi text-base" :class="item.status === 'Active' ? 'mdi-toggle-switch text-blue-600' : 'mdi-toggle-switch-off text-slate-400'"></i>
                  </button>

                  <!-- Edit button -->
                  <button 
                    type="button"
                    class="p-1.5 hover:text-blue-600 dark:hover:text-blue-450 hover:bg-blue-500/10 rounded-lg transition-colors cursor-pointer"
                    title="Edit Policy"
                    @click="store.openEditModal(item)"
                  >
                    <i class="mdi mdi-pencil-outline text-base"></i>
                  </button>

                  <!-- Delete button -->
                  <button 
                    type="button"
                    class="p-1.5 hover:text-rose-600 dark:hover:text-rose-450 hover:bg-rose-500/10 rounded-lg transition-colors cursor-pointer"
                    title="Delete Policy"
                    @click="store.deletePolicyRecord(item.id)"
                  >
                    <i class="mdi mdi-trash-can-outline text-base"></i>
                  </button>
                </div>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>

    <!-- Empty state list layout -->
    <EmptyState 
      v-else 
      title="No Leave Policies Configured" 
      description="There are no active policies registered for this criteria."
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
