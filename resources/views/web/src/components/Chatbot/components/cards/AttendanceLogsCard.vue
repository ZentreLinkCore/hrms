<template>
  <div class="mt-3 flex flex-col gap-2.5 pt-3 border-t border-slate-150/80 dark:border-slate-800">
    <!-- Header with Cutoff Period Info & Per Page Selector -->
    <div class="flex flex-col gap-1.5 px-1">
      <div class="flex items-center justify-between gap-2 flex-wrap">
        <div class="flex items-center gap-1.5">
          <span class="w-2 h-2 rounded-full bg-cyan-500 animate-pulse"></span>
          <h4 class="text-xs font-bold text-slate-800 dark:text-slate-100 uppercase tracking-wider">
            Attendance Logs
          </h4>
          <span
            class="px-1.5 py-0.5 rounded-full text-[10px] font-bold bg-cyan-100 dark:bg-cyan-950/80 text-cyan-700 dark:text-cyan-300 border border-cyan-200/80 dark:border-cyan-800/60">
            {{ totalRecords }} records
          </span>
        </div>

        <!-- Right Side: Per Page Selector & Cutoff Period -->
        <div class="flex items-center gap-1.5">
          <!-- Per Page Selector -->
          <select
            v-model="itemsPerPage"
            @change="onPageSizeChange"
            class="px-2 py-0.5 text-[10px] font-semibold bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-md text-slate-700 dark:text-slate-300 focus:outline-hidden cursor-pointer shadow-2xs">
            <option :value="5">5</option>
            <option :value="10">10</option>
            <option :value="25">25</option>
            <option :value="50">50</option>
          </select>
        </div>
      </div>

      <!-- Quick Search & Filter Controls -->
      <div class="flex items-center gap-1.5 mt-0.5">
        <!-- Search Input -->
        <div class="relative flex-1">
          <input
            v-model="searchQuery"
            type="text"
            placeholder="Search employee or EMPID..."
            class="w-full pl-7 pr-2.5 py-1 text-[10.5px] rounded-lg bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 text-slate-800 dark:text-slate-200 placeholder-slate-400 focus:outline-hidden focus:ring-1 focus:ring-cyan-500" />
          <svg class="w-3.5 h-3.5 text-slate-400 absolute left-2 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
          </svg>
        </div>

        <!-- Status Filter -->
        <select
          v-model="statusFilter"
          @change="onFilterChange"
          class="px-2 py-1 text-[10px] font-semibold bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-lg text-slate-700 dark:text-slate-200 focus:outline-hidden cursor-pointer">
          <option value="all">All Status</option>
          <option value="Present">Present</option>
          <option value="Late">Late</option>
          <option value="Absent">Absent</option>
          <option value="Under Review">Under Review</option>
        </select>
      </div>
    </div>

    <!-- Loading Skeleton -->
    <div v-if="isLoading" class="p-4 flex flex-col gap-2 rounded-xl bg-slate-50 dark:bg-slate-950/60 border border-slate-200/80 dark:border-slate-800">
      <div class="flex items-center justify-center gap-2 py-3 text-slate-500 dark:text-slate-400 text-xs">
        <svg class="w-4 h-4 animate-spin text-cyan-500" fill="none" viewBox="0 0 24 24">
          <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
          <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
        </svg>
        <span>Loading attendance logs...</span>
      </div>
    </div>

    <!-- Empty State -->
    <div v-else-if="!records.length" class="p-4 rounded-xl bg-slate-50 dark:bg-slate-950/60 border border-slate-200/80 dark:border-slate-800 text-center">
      <p class="text-xs text-slate-500 dark:text-slate-400">No attendance logs match your query.</p>
    </div>

    <!-- Paginated Logs List -->
    <div v-else class="flex flex-col gap-2">
      <div
        v-for="item in records"
        :key="`${item.id}-${item.date}-${item.empid}`"
        class="p-2.5 rounded-xl bg-white dark:bg-slate-950/70 border border-slate-200/80 dark:border-slate-800/90 shadow-xs flex flex-col gap-1.5 transition-all">
        
        <!-- Header: Employee & Status Badge -->
        <div class="flex items-start justify-between gap-2">
          <div class="flex items-center gap-2">
            <!-- Initial / Custom Profile Avatar via useInitialProfile -->
            <div v-if="hasCustomProfile(item.profile)" class="w-6 h-6 rounded-lg overflow-hidden shrink-0 border border-slate-200/60 dark:border-slate-700 shadow-xs">
              <img class="w-full h-full object-cover" :src="getProfileImage(item.profile)" :alt="`${item.employee} profile`" />
            </div>
            <div
              v-else
              class="w-6 h-6 rounded-lg bg-linear-to-br from-cyan-500 to-blue-600 text-white flex items-center justify-center font-bold text-[10.5px] shrink-0 shadow-xs">
              {{ getInitials(item.employee) }}
            </div>

            <!-- Employee Info -->
            <div class="flex flex-col">
              <div class="flex items-center gap-1.5 flex-wrap">
                <span class="text-[11.5px] font-bold text-slate-800 dark:text-slate-100 leading-snug">
                  {{ item.employee }}
                </span>
                <span
                  class="px-1.5 py-0.2 rounded text-[9px] font-mono font-semibold bg-slate-100 dark:bg-slate-850 text-slate-600 dark:text-slate-300 border border-slate-200/80 dark:border-slate-750">
                  {{ item.empid }}
                </span>
              </div>
              <span v-if="item.unit && item.unit !== 'N/A'" class="text-[9.5px] text-slate-400 dark:text-slate-500">
                {{ item.unit }}
              </span>
            </div>
          </div>

          <!-- Status Badge -->
          <span
            :class="[
              'px-2 py-0.5 rounded-full text-[9px] font-bold shrink-0 border',
              getStatusBadgeClass(item.status)
            ]">
            {{ item.status }}
          </span>
        </div>

        <!-- Date & Biometrics In/Out Times -->
        <div class="grid grid-cols-2 gap-1.5 bg-slate-50 dark:bg-slate-900/60 p-2 rounded-lg text-[10px] border border-slate-100 dark:border-slate-850">
          <div class="flex items-center gap-1 text-slate-600 dark:text-slate-300">
            <svg class="w-3 h-3 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
            </svg>
            <span class="font-semibold">{{ formatDate(item.date) }}</span>
          </div>

          <div class="flex items-center gap-1.5 justify-end text-slate-700 dark:text-slate-200 font-mono font-semibold">
            <span class="text-emerald-600 dark:text-emerald-400">IN: {{ item.time_in || '--:--' }}</span>
            <span class="text-slate-300 dark:text-slate-600">•</span>
            <span class="text-blue-600 dark:text-blue-400">OUT: {{ item.time_out || '--:--' }}</span>
          </div>
        </div>

        <!-- Late & Shift Detail -->
        <div class="flex items-center justify-between text-[9.5px] text-slate-400 px-0.5">
          <span>Shift: {{ item.shift || 'Regular' }}</span>
          <span v-if="item.late_minutes > 0" class="text-amber-600 dark:text-amber-400 font-bold">
            Late: {{ item.late_minutes }} mins
          </span>
        </div>
      </div>

      <!-- In-Place Server-Side UI Pagination Bar -->
      <div v-if="totalRecords > 0" class="flex items-center justify-between gap-2 pt-2 px-1 border-t border-slate-100 dark:border-slate-800 text-[10.5px]">
        <span class="text-slate-500 dark:text-slate-400 font-medium">
          Showing {{ (currentPage - 1) * itemsPerPage + 1 }}-{{ Math.min(currentPage * itemsPerPage, totalRecords) }} of {{ totalRecords }}
        </span>

        <div v-if="totalPages > 1" class="flex items-center gap-1">
          <button
            @click="prevPage"
            :disabled="currentPage <= 1 || isLoading"
            class="px-2 py-0.5 rounded-md border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-600 dark:text-slate-300 disabled:opacity-40 disabled:cursor-not-allowed hover:bg-slate-50 dark:hover:bg-slate-800 transition-colors flex items-center gap-0.5">
            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
            </svg>
            <span>Prev</span>
          </button>
          
          <span class="px-1.5 font-bold text-slate-700 dark:text-slate-200">
            {{ currentPage }} / {{ totalPages }}
          </span>

          <button
            @click="nextPage"
            :disabled="currentPage >= totalPages || isLoading"
            class="px-2 py-0.5 rounded-md border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-600 dark:text-slate-300 disabled:opacity-40 disabled:cursor-not-allowed hover:bg-slate-50 dark:hover:bg-slate-800 transition-colors flex items-center gap-0.5">
            <span>Next</span>
            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
            </svg>
          </button>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, watch, onMounted } from 'vue';
import http from '@/app/axios/axiosInstance';
import { useInitialProfile } from '@/src/composables/useInitialProfile';

const { getInitials, getProfileImage, hasCustomProfile } = useInitialProfile();

const props = defineProps({
  data: { type: [Array, Object], default: () => ({}) }
});

const searchQuery = ref('');
const statusFilter = ref('all');
const currentPage = ref(1);
const itemsPerPage = ref(5);
const isLoading = ref(false);

const records = ref([]);
const totalRecords = ref(0);
const totalPages = ref(1);
const activePeriodLabel = ref('Current Cutoff Period');
const availablePeriods = ref([]);
const selectedPeriodId = ref(null);

let debounceTimer = null;

async function fetchLogs() {
  isLoading.value = true;
  try {
    const params = {
      page: currentPage.value,
      per_page: itemsPerPage.value,
      search: searchQuery.value.trim(),
      status: statusFilter.value,
    };
    if (selectedPeriodId.value) {
      params.idperiod = selectedPeriodId.value;
    }

    const res = await http.get('/api/ai/attendance-logs', { params });
    if (res && res.data) {
      const d = res.data;
      records.value = Array.isArray(d.data) ? d.data : [];
      totalRecords.value = d.total_records ?? records.value.length;
      totalPages.value = d.total_pages ?? Math.max(1, Math.ceil(totalRecords.value / itemsPerPage.value));
      activePeriodLabel.value = d.cutoff_period || activePeriodLabel.value;
      if (Array.isArray(d.periods) && d.periods.length) {
        availablePeriods.value = d.periods;
      }
      if (d.period && d.period.id && !selectedPeriodId.value) {
        selectedPeriodId.value = d.period.id;
      }
    }
  } catch (err) {
    console.error('Failed to fetch attendance logs:', err);
  } finally {
    isLoading.value = false;
  }
}

function onFilterChange() {
  currentPage.value = 1;
  fetchLogs();
}

function onPageSizeChange() {
  currentPage.value = 1;
  fetchLogs();
}

function onPeriodChange() {
  currentPage.value = 1;
  fetchLogs();
}

function prevPage() {
  if (currentPage.value > 1) {
    currentPage.value--;
    fetchLogs();
  }
}

function nextPage() {
  if (currentPage.value < totalPages.value) {
    currentPage.value++;
    fetchLogs();
  }
}

watch(searchQuery, () => {
  clearTimeout(debounceTimer);
  debounceTimer = setTimeout(() => {
    currentPage.value = 1;
    fetchLogs();
  }, 350);
});

onMounted(() => {
  // Initialize from props if available, otherwise fetch immediately
  if (props.data && typeof props.data === 'object') {
    if (props.data.cutoff_period) {
      activePeriodLabel.value = props.data.cutoff_period;
    }
    if (props.data.period_id) {
      selectedPeriodId.value = props.data.period_id;
    }
  }
  fetchLogs();
});

function formatDate(dateStr) {
  if (!dateStr || dateStr === 'N/A') return 'N/A';
  try {
    const d = new Date(dateStr);
    if (isNaN(d.getTime())) return dateStr;
    return d.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' });
  } catch (e) {
    return dateStr;
  }
}

function getStatusBadgeClass(status) {
  const s = (status || '').toLowerCase();
  if (s.includes('present')) {
    return 'bg-emerald-100 dark:bg-emerald-950/80 text-emerald-700 dark:text-emerald-300 border-emerald-200/80 dark:border-emerald-800/60';
  }
  if (s.includes('late')) {
    return 'bg-amber-100 dark:bg-amber-950/80 text-amber-700 dark:text-amber-300 border-amber-200/80 dark:border-amber-800/60';
  }
  if (s.includes('absent')) {
    return 'bg-rose-100 dark:bg-rose-950/80 text-rose-700 dark:text-rose-300 border-rose-200/80 dark:border-rose-800/60';
  }
  return 'bg-purple-100 dark:bg-purple-950/80 text-purple-700 dark:text-purple-300 border-purple-200/80 dark:border-purple-800/60';
}
</script>

