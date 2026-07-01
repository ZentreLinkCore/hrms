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
            placeholder="Search holiday name..." 
            v-model="store.searchQuery.value"
            class="w-full pl-10 pr-4 py-2 text-xs bg-slate-50 dark:bg-slate-900/60 border border-slate-250 dark:border-slate-700 rounded-xl focus:outline-hidden focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 text-slate-700 dark:text-slate-200 transition-colors"
          />
        </div>

        <!-- Type Selector -->
        <div>
          <select 
            v-model="store.selectedType.value"
            class="w-full px-3 py-2 text-xs bg-slate-50 dark:bg-slate-900/60 border border-slate-250 dark:border-slate-700 rounded-xl focus:outline-hidden focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 text-slate-700 dark:text-slate-200 cursor-pointer transition-colors"
          >
            <option value="All">All Types</option>
            <option value="Regular">Regular Holiday</option>
            <option value="Special Non-Working">Special Non-Working</option>
            <option value="Special Working">Special Working</option>
            <option value="Company Holiday">Company Holiday</option>
          </select>
        </div>

        <!-- Year Selector -->
        <div>
          <select 
            v-model="store.selectedYear.value"
            class="w-full px-3 py-2 text-xs bg-slate-50 dark:bg-slate-900/60 border border-slate-250 dark:border-slate-700 rounded-xl focus:outline-hidden focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 text-slate-700 dark:text-slate-200 cursor-pointer transition-colors"
          >
            <option :value="2025">Year 2025</option>
            <option :value="2026">Year 2026</option>
            <option :value="2027">Year 2027</option>
            <option :value="2028">Year 2028</option>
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
    <TableSkeleton v-if="store.isLoading.value" :columns="5" :rows="4" :hasAvatar="false" />

    <!-- Table content -->
    <div 
      v-else-if="store.holidaysList.value.length > 0" 
      class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 overflow-hidden shadow-sm"
    >
      <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
          <thead>
            <tr class="bg-slate-50/50 dark:bg-slate-900/20 border-b border-slate-100 dark:border-slate-700/60 text-[10px] font-black text-slate-450 uppercase tracking-widest">
              <th class="px-6 py-4">Holiday Date</th>
              <th class="px-6 py-4">Holiday Details</th>
              <th class="px-6 py-4">Holiday Type</th>
              <th class="px-6 py-4">Pay Premium Multiplier</th>
              <th class="px-6 py-4">Countdown</th>
              <th class="px-6 py-4 text-right">Actions</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-100 dark:divide-slate-700/40 text-xs text-slate-700 dark:text-slate-350">
            <tr 
              v-for="item in store.holidaysList.value" 
              :key="item.id"
              class="hover:bg-slate-50/40 dark:hover:bg-slate-850/20 transition-all duration-150"
            >
              <!-- Holiday Date -->
              <td class="px-6 py-4 whitespace-nowrap">
                <div class="flex items-center gap-3">
                  <div class="w-10 h-10 rounded-xl bg-blue-500/10 text-blue-600 dark:text-blue-400 font-bold flex flex-col items-center justify-center shrink-0 border border-blue-500/20 select-none">
                    <span class="text-[9px] uppercase tracking-widest font-black leading-none">{{ getMonthShort(item.date) }}</span>
                    <span class="text-base font-extrabold leading-none mt-0.5">{{ getDayNum(item.date) }}</span>
                  </div>
                  <div class="min-w-0">
                    <p class="font-bold text-slate-950 dark:text-white leading-tight">{{ item.date }}</p>
                    <p class="text-[10px] text-slate-400 mt-0.5">{{ getDayOfWeek(item.date) }}</p>
                  </div>
                </div>
              </td>

              <!-- Name & Description -->
              <td class="px-6 py-4 max-w-sm">
                <p class="font-extrabold text-slate-950 dark:text-white leading-tight">
                  {{ item.name }}
                </p>
                <p class="text-[10px] text-slate-400 dark:text-slate-400 mt-1 leading-normal">
                  {{ item.description || 'No description notes added.' }}
                </p>
              </td>

              <!-- Holiday Type Badge -->
              <td class="px-6 py-4 whitespace-nowrap">
                <span 
                  v-if="item.type === 'Regular'"
                  class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider bg-blue-50 text-blue-700 border border-blue-200/50 dark:bg-blue-950/20 dark:text-blue-400 dark:border-blue-900/30"
                >
                  <span class="w-1.5 h-1.5 rounded-full bg-blue-500"></span>
                  Regular
                </span>
                <span 
                  v-else-if="item.type === 'Special Non-Working'"
                  class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider bg-amber-50 text-amber-700 border border-amber-200/50 dark:bg-amber-950/25 dark:text-amber-400 dark:border-amber-900/30"
                >
                  <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                  Special Non-Working
                </span>
                <span 
                  v-else-if="item.type === 'Special Working'"
                  class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider bg-orange-50 text-orange-700 border border-orange-200/50 dark:bg-orange-950/20 dark:text-orange-400 dark:border-orange-900/30"
                >
                  <span class="w-1.5 h-1.5 rounded-full bg-orange-500"></span>
                  Special Working
                </span>
                <span 
                  v-else
                  class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider bg-indigo-50 text-indigo-700 border border-indigo-200/50 dark:bg-indigo-950/20 dark:text-indigo-400 dark:border-indigo-900/30"
                >
                  <span class="w-1.5 h-1.5 rounded-full bg-indigo-500"></span>
                  Company Holiday
                </span>
              </td>

              <!-- Multiplier rate -->
              <td class="px-6 py-4 whitespace-nowrap font-black text-slate-900 dark:text-white">
                {{ item.rate }}%
              </td>

              <!-- Countdown state tag -->
              <td class="px-6 py-4 whitespace-nowrap">
                <span 
                  class="inline-flex items-center px-2 py-0.5 rounded-lg text-[10px] font-bold"
                  :class="getCountdownClass(store.calculateCountdown(item.date))"
                >
                  {{ store.calculateCountdown(item.date) }}
                </span>
              </td>

              <!-- Actions block -->
              <td class="px-6 py-4 whitespace-nowrap text-right text-slate-400">
                <div class="flex items-center justify-end gap-1.5">
                  <button 
                    type="button"
                    class="p-1.5 hover:text-blue-600 dark:hover:text-blue-450 hover:bg-blue-500/10 rounded-lg transition-colors cursor-pointer"
                    @click="store.openEditModal(item)"
                  >
                    <i class="mdi mdi-pencil-outline text-base"></i>
                  </button>
                  <button 
                    type="button"
                    class="p-1.5 hover:text-rose-600 dark:hover:text-rose-400 hover:bg-rose-500/10 rounded-lg transition-colors cursor-pointer"
                    @click="store.deleteHolidayRecord(item.id)"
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
      title="No Holidays Configured" 
      description="There are no holidays defined for this year and type selection."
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

// Helpers to extract components of the date string
function getMonthShort(dateStr) {
  const d = new Date(dateStr);
  return d.toLocaleString("en-US", { month: "short" });
}

function getDayNum(dateStr) {
  const d = new Date(dateStr);
  return d.getDate();
}

function getDayOfWeek(dateStr) {
  const d = new Date(dateStr);
  return d.toLocaleString("en-US", { weekday: "long" });
}

function getCountdownClass(val) {
  if (val === "Passed") {
    return "bg-slate-100 text-slate-500 dark:bg-slate-900/60 dark:text-slate-550 border border-slate-200/50 dark:border-slate-800";
  } else if (val === "Today") {
    return "bg-emerald-500 text-white animate-pulse shadow-sm shadow-emerald-500/20";
  } else if (val === "Tomorrow") {
    return "bg-blue-500 text-white shadow-sm shadow-blue-500/20";
  } else {
    return "bg-blue-50 text-blue-700 border border-blue-200/50 dark:bg-blue-950/20 dark:text-blue-450 dark:border-blue-900/30";
  }
}
</script>
