<template>
  <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm overflow-hidden flex flex-col">
    <!-- Filters Header -->
    <div class="p-5 border-b border-slate-100 dark:border-slate-700 flex flex-col md:flex-row md:items-center justify-between gap-4">
      <!-- Left side: Search input -->
      <div class="relative flex-1 max-w-md w-full">
        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400 dark:text-slate-500">
          <i class="mdi mdi-magnify text-lg"></i>
        </span>
        <input
          v-model="filters.search"
          type="text"
          placeholder="Search by ID, name, or Employee ID..."
          class="w-full pl-10 pr-4 py-2.5 bg-slate-50 hover:bg-slate-100/50 focus:bg-white dark:bg-slate-950/40 dark:hover:bg-slate-950/60 dark:focus:bg-slate-950/80 border border-slate-200/80 dark:border-slate-700 text-slate-700 dark:text-slate-350 placeholder-slate-400 dark:placeholder-slate-550 rounded-xl text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-500 transition-all duration-200"
        />
      </div>

      <!-- Right side: Filters select and actions -->
      <div class="flex flex-wrap items-center gap-3">
        <!-- Type Filter -->
        <div class="flex items-center gap-1.5">
          <span class="text-[10px] font-black uppercase tracking-wider text-slate-400 dark:text-slate-500">Type:</span>
          <select
            v-model="filters.adjustment_type"
            class="px-3 py-2 bg-slate-50 hover:bg-slate-100/50 dark:bg-slate-950/40 dark:hover:bg-slate-950/60 border border-slate-200/80 dark:border-slate-700 text-slate-655 dark:text-slate-350 rounded-xl text-xs font-bold focus:outline-none focus:ring-2 focus:ring-blue-500/20 transition-all duration-150 cursor-pointer"
          >
            <option value="All">All Types</option>
            <option value="Change Shift">Change Shift</option>
            <option value="Logsheet">Logsheet</option>
            <option value="Overtime">Overtime</option>
            <option value="Official Business Trip">Official Business</option>
            <option value="Leaves">Leaves</option>
          </select>
        </div>

        <!-- Status Filter -->
        <div class="flex items-center gap-1.5">
          <span class="text-[10px] font-black uppercase tracking-wider text-slate-400 dark:text-slate-500">Status:</span>
          <select
            v-model="filters.status"
            class="px-3 py-2 bg-slate-50 hover:bg-slate-100/50 dark:bg-slate-800 dark:hover:bg-slate-700 border border-slate-200/80 dark:border-slate-700 text-slate-650 dark:text-slate-350 rounded-xl text-xs font-bold focus:outline-none focus:ring-2 focus:ring-blue-500/20 transition-all duration-150 cursor-pointer"
          >
            <option value="All">All Status</option>
            <option value="Pending">Pending</option>
            <option value="Approved">Approved</option>
            <option value="Rejected">Rejected</option>
          </select>
        </div>

        <!-- Add Request Button (mobile floating action is handled in page component) -->
        <button
          @click="$emit('open-create')"
          class="hidden sm:inline-flex items-center gap-1.5 py-2.5 px-4 bg-blue-600 hover:bg-blue-700 text-white rounded-xl text-xs font-bold transition-all duration-150 shadow-md shadow-blue-500/10 cursor-pointer active:scale-[0.97]"
        >
          <i class="mdi mdi-plus-box-outline text-sm"></i>
          <span>File Adjustment</span>
        </button>
      </div>
    </div>

    <!-- Loading Skeleton State -->
    <div v-if="isLoading" class="p-6">
      <TableSkeleton :columns="7" :rows="5" :hasAvatar="true" />
    </div>

    <!-- Empty Results State -->
    <div v-else-if="adjustments.length === 0" class="p-12">
      <EmptyState
        title="No Adjustment Requests Found"
        description="Try adjusting your filter criteria or search query, or file a new correction request."
      />
    </div>

    <!-- Table Content -->
    <div v-else class="overflow-x-auto flex-1">
      <table class="w-full text-left border-collapse">
        <thead>
          <tr class="bg-slate-50/50 dark:bg-slate-950/15 border-b border-slate-150 dark:border-slate-700/80">
            <th class="px-6 py-4 text-xs font-black uppercase tracking-wider text-slate-450 dark:text-slate-500">Request ID</th>
            <th class="px-6 py-4 text-xs font-black uppercase tracking-wider text-slate-450 dark:text-slate-500">Employee Details</th>
            <th class="px-6 py-4 text-xs font-black uppercase tracking-wider text-slate-450 dark:text-slate-500">Adjustment Type</th>
            <th class="px-6 py-4 text-xs font-black uppercase tracking-wider text-slate-450 dark:text-slate-500">Target Date</th>
            <th class="px-6 py-4 text-xs font-black uppercase tracking-wider text-slate-450 dark:text-slate-500">Details Summary</th>
            <th class="px-6 py-4 text-xs font-black uppercase tracking-wider text-slate-450 dark:text-slate-500">Status</th>
            <th class="px-6 py-4 text-xs font-black uppercase tracking-wider text-slate-450 dark:text-slate-500">Date Filed</th>
            <th class="px-6 py-4 text-xs font-black uppercase tracking-wider text-slate-450 dark:text-slate-500 text-right">Actions</th>
          </tr>
        </thead>
        <tbody>
          <tr
            v-for="item in adjustments"
            :key="item.id"
            class="border-b border-slate-100 dark:border-slate-700/60 hover:bg-slate-50/40 dark:hover:bg-slate-700/30 transition-colors duration-150 cursor-pointer"
            @click="$emit('select-row', item)"
          >
            <!-- Request ID -->
            <td class="px-6 py-4">
              <span class="text-xs font-black text-slate-800 dark:text-white tracking-wider font-mono">
                {{ item.id }}
              </span>
            </td>

            <!-- Employee Info -->
            <td class="px-6 py-4">
              <div class="flex items-center gap-3" @click.stop>
                <div class="w-8 h-8 rounded-full bg-blue-500/10 border border-blue-500/20 flex items-center justify-center text-xs font-black text-blue-600 dark:text-blue-400 uppercase">
                  {{ item.fullname.charAt(0) }}
                </div>
                <div class="flex flex-col">
                  <span class="text-xs font-extrabold text-slate-750 dark:text-slate-200 hover:text-blue-600 dark:hover:text-blue-400 transition-colors cursor-pointer">
                    {{ item.fullname }}
                  </span>
                  <span class="text-[10px] text-slate-400 dark:text-slate-500 font-mono mt-0.5">
                    {{ item.empid }} • {{ item.unit }}
                  </span>
                </div>
              </div>
            </td>

            <!-- Adjustment Type -->
            <td class="px-6 py-4">
              <span
                class="px-2.5 py-1 rounded-lg text-[9px] font-black uppercase tracking-wider border shadow-xs"
                :class="getTypeStyles(item.adjustment_type)"
              >
                {{ item.adjustment_type }}
              </span>
            </td>

            <!-- Target Date -->
            <td class="px-6 py-4">
              <span class="text-xs font-bold text-slate-650 dark:text-slate-400">
                {{ item.date }}
              </span>
            </td>

            <!-- Details Summary -->
            <td class="px-6 py-4 max-w-xs truncate">
              <span class="text-xs text-slate-500 dark:text-slate-400 font-medium">
                {{ item.details }}
              </span>
            </td>

            <!-- Status -->
            <td class="px-6 py-4">
              <StatusBadge :status="item.status" />
            </td>

            <!-- Submitted At -->
            <td class="px-6 py-4">
              <span class="text-[10px] text-slate-400 dark:text-slate-550 font-semibold">
                {{ item.submitted_at.substring(0, 10) }}
              </span>
            </td>

            <!-- Actions -->
            <td class="px-6 py-4 text-right" @click.stop>
              <div class="flex items-center justify-end gap-1.5">
                <button
                  @click="$emit('select-row', item)"
                  v-tooltip="'View request details'"
                  class="p-1.5 rounded-lg border border-slate-200 dark:border-slate-700 text-slate-500 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-700 transition-colors cursor-pointer"
                >
                  <i class="mdi mdi-eye-outline text-base"></i>
                </button>
                <template v-if="item.status === 'Pending'">
                  <button
                    @click="$emit('approve', item)"
                    v-tooltip="'Approve Adjustment'"
                    class="p-1.5 rounded-lg border border-emerald-200/50 dark:border-emerald-900/30 text-emerald-600 dark:text-emerald-400 hover:bg-emerald-50 dark:hover:bg-emerald-950/20 transition-colors cursor-pointer"
                  >
                    <i class="mdi mdi-check text-base"></i>
                  </button>
                  <button
                    @click="$emit('reject', item)"
                    v-tooltip="'Reject Adjustment'"
                    class="p-1.5 rounded-lg border border-rose-200/50 dark:border-rose-900/30 text-rose-600 dark:text-rose-455 hover:bg-rose-50 dark:hover:bg-rose-950/20 transition-colors cursor-pointer"
                  >
                    <i class="mdi mdi-close text-base"></i>
                  </button>
                </template>
              </div>
            </td>
          </tr>
        </tbody>
      </table>
    </div>

    <!-- Table Footer / Pagination -->
    <div class="px-6 py-4 border-t border-slate-100 dark:border-slate-700/80 bg-slate-50/20 dark:bg-slate-950/20 flex items-center justify-between">
      <div class="text-[10px] font-black uppercase tracking-wider text-slate-400 dark:text-slate-500">
        Showing {{ adjustments.length }} adjustments
      </div>
      <div class="flex items-center gap-1.5">
        <button
          disabled
          class="w-7 h-7 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-950/50 text-slate-400 dark:text-slate-600 flex items-center justify-center transition-colors cursor-not-allowed text-xs"
        >
          <i class="mdi mdi-chevron-left"></i>
        </button>
        <button
          disabled
          class="w-7 h-7 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-950/50 text-slate-400 dark:text-slate-600 flex items-center justify-center transition-colors cursor-not-allowed text-xs font-bold"
        >
          1
        </button>
        <button
          disabled
          class="w-7 h-7 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-950/50 text-slate-400 dark:text-slate-600 flex items-center justify-center transition-colors cursor-not-allowed text-xs"
        >
          <i class="mdi mdi-chevron-right"></i>
        </button>
      </div>
    </div>
  </div>
</template>

<script setup>
import { computed } from "vue";
import StatusBadge from "@/src/components/StatusBadge.vue";
import EmptyState from "@/src/components/EmptyState.vue";
import TableSkeleton from "@/src/components/TableSkeleton.vue";

const props = defineProps({
  adjustments: {
    type: Array,
    required: true
  },
  filters: {
    type: Object,
    required: true
  },
  isLoading: {
    type: Boolean,
    default: false
  }
});

defineEmits(["select-row", "open-create", "approve", "reject"]);

function getTypeStyles(type) {
  const map = {
    "Overtime": "bg-purple-50 text-purple-700 border-purple-200/50 dark:bg-purple-950/20 dark:text-purple-400 dark:border-purple-900/30",
    "Change Shift": "bg-amber-50 text-amber-700 border-amber-200/50 dark:bg-amber-950/20 dark:text-amber-400 dark:border-amber-900/30",
    "Logsheet": "bg-teal-50 text-teal-700 border-teal-200/50 dark:bg-teal-950/20 dark:text-teal-400 dark:border-teal-900/30",
    "Official Business Trip": "bg-blue-50 text-blue-700 border-blue-200/50 dark:bg-blue-950/20 dark:text-blue-400 dark:border-blue-900/30",
    "Leaves": "bg-rose-50 text-rose-700 border-rose-200/50 dark:bg-rose-950/20 dark:text-rose-455 dark:border-rose-900/30"
  };
  return map[type] || "bg-slate-50 text-slate-700 border-slate-200/50 dark:bg-slate-850 dark:text-slate-400 dark:border-slate-700";
}
</script>
