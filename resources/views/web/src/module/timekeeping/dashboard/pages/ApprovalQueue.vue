<script setup>
import { ref, computed } from 'vue';

const props = defineProps({
  queue: { type: Array, default: () => [] },
  loading: { type: Boolean, default: false }
});

const emit = defineEmits(['approve', 'reject', 'update:search', 'update:filterType']);

const search = ref('');
const filterType = ref('all');
const expandedRows = ref([]);

const safeQueue = computed(() => (Array.isArray(props.queue) ? props.queue : []));

const filters = [
  { id: 'all', label: 'All' },
  { id: 'Shift Swap', label: 'Swaps' },
  { id: 'Missed Punch-In', label: 'Adjustments' },
  { id: 'Overtime Request', label: 'Overtime' }
];

const displayedQueue = computed(() => {
  let list = safeQueue.value;
  if (filterType.value !== 'all') {
    list = list.filter((item) => item.requestType === filterType.value || item.requestType === `${filterType.value} Approval`);
  }
  if (search.value.trim()) {
    const q = search.value.toLowerCase();
    list = list.filter(
      (item) =>
        item.employeeName?.toLowerCase().includes(q) ||
        item.employeeTitle?.toLowerCase().includes(q) ||
        item.details?.toLowerCase().includes(q)
    );
  }
  return list.slice(0, 8);
});

function toggleRow(id) {
  expandedRows.value = expandedRows.value.includes(id)
    ? expandedRows.value.filter((rid) => rid !== id)
    : [...expandedRows.value, id];
}

function getTypeClass(type) {
  if (type?.includes('Shift Swap')) return 'bg-purple-100 dark:bg-purple-900/40 text-purple-700 dark:text-purple-400';
  if (type === 'Missed Punch-In') return 'bg-blue-100 dark:bg-blue-900/40 text-blue-700 dark:text-blue-400';
  if (type === 'Overtime Request') return 'bg-teal-100 dark:bg-teal-900/40 text-teal-700 dark:text-teal-400';
  return 'bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-400';
}

function getIconBg(type) {
  if (type?.includes('Shift Swap')) return 'bg-purple-100 dark:bg-purple-900/50 text-purple-600 dark:text-purple-400';
  if (type === 'Missed Punch-In') return 'bg-blue-100 dark:bg-blue-900/50 text-blue-600 dark:text-blue-400';
  if (type === 'Overtime Request') return 'bg-teal-100 dark:bg-teal-900/50 text-teal-600 dark:text-teal-400';
  return 'bg-slate-100 dark:bg-slate-800 text-slate-600';
}
</script>

<template>
  <div class="card flex flex-col h-full overflow-hidden">
    <div class="p-5 md:p-6 border-b border-slate-100 dark:border-slate-700">
      <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
        <div>
          <h3 class="text-lg font-semibold text-slate-900 dark:text-white">Approval Queue</h3>
          <p class="text-sm text-slate-500 dark:text-slate-400 mt-0.5">Manager sign-offs for adjustments and rosters</p>
        </div>

        <div class="flex flex-col sm:flex-row sm:items-center gap-3">
          <div class="relative min-w-[200px]">
            <svg class="w-4 h-4 absolute left-3 top-1/2 -translate-y-1/2 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
            </svg>
            <input
              v-model="search"
              type="text"
              placeholder="Search request or name…"
              class="w-full pl-9 pr-3 py-2 text-xs rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-900 dark:text-white placeholder-slate-400 focus:outline-none focus:border-emerald-300 dark:focus:border-emerald-700"
            />
          </div>

          <div class="flex items-center gap-1 overflow-x-auto">
            <button
              v-for="filter in filters"
              :key="filter.id"
              @click="filterType = filter.id"
              :class="[
                'px-3 py-1.5 text-xs font-medium rounded-full whitespace-nowrap transition-all duration-200',
                filterType === filter.id
                  ? 'bg-emerald-50 dark:bg-emerald-900/50 text-emerald-700 dark:text-emerald-400'
                  : 'bg-slate-50 dark:bg-slate-800 text-slate-500 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-700'
              ]"
            >
              {{ filter.label }}
            </button>
          </div>
        </div>
      </div>
    </div>

    <div class="flex-1 overflow-x-auto min-h-[280px]">
      <div v-if="loading" class="p-6 space-y-4">
        <div v-for="i in 3" :key="i" class="animate-pulse flex items-center gap-4 py-3">
          <div class="w-10 h-10 bg-slate-200 dark:bg-slate-700 rounded-xl"></div>
          <div class="flex-1 space-y-2">
            <div class="h-3.5 w-32 bg-slate-200 dark:bg-slate-700 rounded"></div>
            <div class="h-3 w-20 bg-slate-200 dark:bg-slate-700 rounded"></div>
          </div>
        </div>
      </div>

      <div v-else-if="displayedQueue.length === 0" class="flex flex-col items-center justify-center py-16 text-center px-6">
        <div class="w-16 h-16 rounded-2xl bg-slate-50 dark:bg-slate-800 flex items-center justify-center border border-slate-200 dark:border-slate-700 mb-4">
          <svg class="w-8 h-8 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
          </svg>
        </div>
        <p class="text-sm font-semibold text-slate-700 dark:text-slate-300">All caught up!</p>
        <p class="text-xs text-slate-400 mt-1">No pending approvals in the queue</p>
      </div>

      <table v-else class="w-full text-left border-collapse hidden md:table">
        <thead>
          <tr class="bg-slate-50/50 dark:bg-slate-900/20 text-[10px] font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider border-b border-slate-100 dark:border-slate-800">
            <th class="px-5 py-3.5 w-8"></th>
            <th class="px-5 py-3.5">Employee</th>
            <th class="px-5 py-3.5">Type</th>
            <th class="px-5 py-3.5">Details</th>
            <th class="px-5 py-3.5">Date</th>
            <th class="px-5 py-3.5 text-right">Actions</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
          <template v-for="item in displayedQueue" :key="item.id">
            <tr class="hover:bg-slate-50/50 dark:hover:bg-slate-800/50 transition-colors group cursor-pointer" @click="toggleRow(item.id)">
              <td class="px-5 py-3.5 text-slate-400">
                <svg class="w-4 h-4 transition-transform" :class="{ 'rotate-90': expandedRows.includes(item.id) }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                </svg>
              </td>
              <td class="px-5 py-3.5">
                <div class="flex items-center gap-3">
                  <div class="w-9 h-9 rounded-xl bg-slate-100 dark:bg-slate-800 flex items-center justify-center text-xs font-bold text-slate-600 dark:text-slate-300 uppercase shrink-0">
                    {{ item.employeeName?.charAt(0) }}
                  </div>
                  <div class="min-w-0">
                    <p class="text-sm font-medium text-slate-900 dark:text-white truncate">{{ item.employeeName }}</p>
                    <p class="text-xs text-slate-400 mt-0.5">{{ item.employeeTitle }}</p>
                  </div>
                </div>
              </td>
              <td class="px-5 py-3.5">
                <span :class="['inline-flex items-center px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider', getTypeClass(item.requestType)]">
                  {{ item.requestType }}
                </span>
              </td>
              <td class="px-5 py-3.5 max-w-[200px]">
                <p class="text-sm text-slate-600 dark:text-slate-400 truncate">{{ item.details }}</p>
              </td>
              <td class="px-5 py-3.5 text-sm text-slate-500">{{ item.date }}</td>
              <td class="px-5 py-3.5 text-right" @click.stop>
                <div class="flex items-center justify-end gap-1.5 opacity-0 group-hover:opacity-100 transition-opacity">
                  <button
                    @click="emit('reject', item.id)"
                    class="px-2.5 py-1.5 rounded-lg text-[10px] font-bold text-rose-600 border border-rose-200 dark:border-rose-800 hover:bg-rose-50 dark:hover:bg-rose-900/20 transition-colors"
                  >
                    Reject
                  </button>
                  <button
                    @click="emit('approve', item.id)"
                    class="px-2.5 py-1.5 rounded-lg text-[10px] font-bold text-white bg-emerald-600 hover:bg-emerald-700 transition-colors"
                  >
                    Approve
                  </button>
                </div>
              </td>
            </tr>
            <tr v-if="expandedRows.includes(item.id)" class="bg-slate-50/30 dark:bg-slate-900/20">
              <td colspan="6" class="px-5 py-3 border-l-2 border-l-emerald-500">
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">Description</p>
                <p class="text-xs text-slate-600 dark:text-slate-300 leading-relaxed">{{ item.description }}</p>
              </td>
            </tr>
          </template>
        </tbody>
      </table>

      <div v-if="!loading && displayedQueue.length > 0" class="md:hidden divide-y divide-slate-100 dark:divide-slate-800">
        <article v-for="item in displayedQueue" :key="item.id" class="p-4">
          <div class="flex items-start gap-3">
            <div :class="['w-10 h-10 rounded-xl flex items-center justify-center shrink-0 text-sm font-bold', getIconBg(item.requestType)]">
              {{ item.employeeName?.charAt(0) }}
            </div>
            <div class="flex-1 min-w-0">
              <p class="text-sm font-medium text-slate-900 dark:text-white">{{ item.employeeName }}</p>
              <p class="text-xs text-slate-500">{{ item.requestType }} · {{ item.date }}</p>
              <div class="flex gap-2 mt-2">
                <button @click="emit('approve', item.id)" class="px-3 py-1 text-[10px] font-bold text-white bg-emerald-600 rounded-lg">Approve</button>
                <button @click="emit('reject', item.id)" class="px-3 py-1 text-[10px] font-bold text-rose-600 border border-rose-200 rounded-lg">Reject</button>
              </div>
            </div>
          </div>
        </article>
      </div>
    </div>
  </div>
</template>
