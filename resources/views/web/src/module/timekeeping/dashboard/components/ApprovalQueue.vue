<template>
  <div class="card p-6 flex flex-col">
    <!-- Header with Filters & Search -->
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 border-b border-slate-200 dark:border-slate-800 pb-4 mb-4">
      <div>
        <h3 class="text-sm font-bold tracking-tight text-slate-900 dark:text-white uppercase">Approval Queue</h3>
        <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">Manager sign-offs for adjustments and rosters</p>
      </div>

      <div class="flex flex-col sm:flex-row sm:items-center gap-3">
        <!-- Search bar -->
        <div class="relative min-w-[200px]">
          <i class="mdi mdi-magnify absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 dark:text-slate-500 text-base"></i>
          <input 
            type="text" 
            v-model="search"
            placeholder="Search request or name..."
            class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-lg pl-9 pr-3 py-1.5 text-xs text-slate-800 dark:text-white placeholder-slate-400 dark:placeholder-slate-500 focus:outline-none focus:border-slate-400 dark:focus:border-slate-700 transition-colors"
          />
        </div>

        <!-- Filter tabs -->
        <div class="flex items-center bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded p-0.5">
          <button 
            type="button" 
            class="px-2.5 py-1 rounded text-[11px] font-bold transition-colors"
            :class="filterType === 'all' ? 'bg-white dark:bg-slate-800 text-slate-900 dark:text-white shadow-sm border border-slate-200/20 dark:border-transparent' : 'text-slate-500 dark:text-slate-400 hover:text-slate-800 dark:hover:text-slate-200'"
            @click="filterType = 'all'"
          >
            All
          </button>
          <button 
            type="button" 
            class="px-2.5 py-1 rounded text-[11px] font-bold transition-colors"
            :class="filterType === 'Shift Swap' ? 'bg-white dark:bg-slate-800 text-slate-900 dark:text-white shadow-sm border border-slate-200/20 dark:border-transparent' : 'text-slate-500 dark:text-slate-400 hover:text-slate-800 dark:hover:text-slate-200'"
            @click="filterType = 'Shift Swap'"
          >
            Swaps
          </button>
          <button 
            type="button" 
            class="px-2.5 py-1 rounded text-[11px] font-bold transition-colors"
            :class="filterType === 'Missed Punch-In' ? 'bg-white dark:bg-slate-800 text-slate-900 dark:text-white shadow-sm border border-slate-200/20 dark:border-transparent' : 'text-slate-500 dark:text-slate-400 hover:text-slate-800 dark:hover:text-slate-200'"
            @click="filterType = 'Missed Punch-In'"
          >
            Adjustments
          </button>
        </div>
      </div>
    </div>

    <!-- Table Container -->
    <div class="overflow-x-auto">
      <table class="w-full border-collapse min-w-[800px] text-xs text-left">
        <thead>
          <tr class="border-b border-slate-200 dark:border-slate-800/80 text-[10px] font-black text-slate-400 dark:text-slate-500 uppercase tracking-wider">
            <th class="pb-3 w-6 text-center"></th>
            <th class="pb-3 pl-2">Employee</th>
            <th class="pb-3">Type</th>
            <th class="pb-3">Details</th>
            <th class="pb-3">Date Submitted</th>
            <th class="pb-3">Status</th>
            <th class="pb-3 text-right">Actions</th>
          </tr>
        </thead>
        
        <tbody class="divide-y divide-slate-200 dark:divide-slate-800/50">
          <template v-for="item in queue" :key="item.id">
            <!-- Normal Row -->
            <tr 
              class="group hover:bg-slate-50/80 dark:hover:bg-slate-900/20 transition-colors cursor-pointer"
              @click="toggleRow(item.id)"
            >
              <!-- Expand icon -->
              <td class="py-3.5 text-center text-slate-400 dark:text-slate-500">
                <i 
                  class="mdi text-sm transition-transform duration-200 block"
                  :class="expandedRows.includes(item.id) ? 'mdi-chevron-down rotate-180 text-emerald-500 dark:text-emerald-400' : 'mdi-chevron-right'"
                ></i>
              </td>
              
              <!-- Employee Column -->
              <td class="py-3.5 pl-2">
                <div class="flex items-center gap-3">
                  <img :src="item.avatar" alt="" class="w-8 h-8 rounded object-cover shrink-0 border border-slate-200 dark:border-slate-800" />
                  <div>
                    <div class="font-bold text-slate-900 dark:text-white tracking-tight">{{ item.employeeName }}</div>
                    <div class="text-[10px] text-slate-500 dark:text-slate-400 mt-0.5">{{ item.employeeTitle }}</div>
                  </div>
                </div>
              </td>

              <!-- Request Type -->
              <td class="py-3.5">
                <span 
                  class="inline-flex px-2 py-0.5 rounded text-[10px] font-bold border"
                  :class="getTypeClass(item.requestType)"
                >
                  {{ item.requestType }}
                </span>
              </td>

              <!-- Short Details -->
              <td class="py-3.5 text-slate-800 dark:text-slate-300 font-bold">
                {{ item.details }}
              </td>

              <!-- Date -->
              <td class="py-3.5 text-slate-500 dark:text-slate-400">
                {{ item.date }}
              </td>

              <!-- Status Badge -->
              <td class="py-3.5">
                <span class="inline-flex px-2 py-0.5 rounded text-[10px] font-bold bg-amber-500/10 text-amber-600 dark:text-amber-400 border border-amber-500/25">
                  {{ item.status }}
                </span>
              </td>

              <!-- Actions -->
              <td class="py-3.5 text-right" @click.stop>
                <div class="inline-flex items-center gap-2">
                  <button 
                    type="button"
                    class="px-2.5 py-1 rounded text-[10px] font-bold text-slate-600 dark:text-slate-400 bg-slate-100 dark:bg-slate-800/40 border border-slate-200 dark:border-slate-700 hover:bg-slate-200 dark:hover:bg-slate-700 hover:text-slate-900 dark:hover:text-white transition-all shadow-sm"
                    @click="emit('reject', item.id)"
                  >
                    Reject
                  </button>
                  <button 
                    type="button"
                    class="px-2.5 py-1 rounded text-[10px] font-bold text-emerald-600 dark:text-emerald-400 bg-emerald-50 dark:bg-emerald-500/10 border border-emerald-200 dark:border-emerald-500/20 hover:bg-emerald-500 hover:text-white transition-all shadow-sm"
                    @click="emit('approve', item.id)"
                  >
                    Approve
                  </button>
                </div>
              </td>
            </tr>

            <!-- Expanded Info Row -->
            <tr v-if="expandedRows.includes(item.id)" class="bg-slate-50/50 dark:bg-[#070A12]/40">
              <td colspan="7" class="px-6 py-3 border-l-2 border-l-emerald-500/60">
                <div class="text-[11px]">
                  <span class="font-black text-slate-500 dark:text-slate-300 uppercase tracking-wider block mb-1">Request Description</span>
                  <p class="leading-relaxed text-slate-600 dark:text-slate-300 font-medium">{{ item.description }}</p>
                </div>
              </td>
            </tr>
          </template>

          <tr v-if="queue.length === 0">
            <td colspan="7" class="py-16 text-center text-slate-400 dark:text-slate-500">
              <i class="mdi mdi-check-circle-outline text-3xl text-slate-300 dark:text-slate-700 mb-2 block"></i>
              <span class="text-xs font-bold">All caught up! No pending approvals found.</span>
            </td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</template>

<script setup>
import { ref, watch } from "vue";

const props = defineProps({
  queue: {
    type: Array,
    required: true,
    default: () => []
  }
});

const emit = defineEmits(["approve", "reject", "update:search", "update:filterType"]);

// Bidirectional binds
const search = ref("");
const filterType = ref("all");

watch(search, (val) => {
  emit("update:search", val);
});

watch(filterType, (val) => {
  emit("update:filterType", val);
});

// Row expansion tracking
const expandedRows = ref([]);

function toggleRow(id) {
  if (expandedRows.value.includes(id)) {
    expandedRows.value = expandedRows.value.filter((rid) => rid !== id);
  } else {
    expandedRows.value.push(id);
  }
}

function getTypeClass(type) {
  switch (type) {
    case "Shift Swap":
    case "Shift Swap Approval":
      return "bg-purple-500/10 text-purple-400 border-purple-500/20";
    case "Missed Punch-In":
      return "bg-orange-500/10 text-orange-400 border-orange-500/20";
    case "Overtime Request":
      return "bg-teal-500/10 text-teal-400 border-teal-500/20";
    default:
      return "bg-slate-500/10 text-slate-400 border-slate-500/20";
  }
}
</script>
