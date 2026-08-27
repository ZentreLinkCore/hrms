<template>
  <div class="mt-3 flex flex-col gap-2.5 pt-3 border-t border-slate-150/80 dark:border-slate-800">
    <!-- Header with Cutoff Period Info & Per Page Selector -->
    <div class="flex flex-col gap-1.5 px-1">
      <div class="flex items-center justify-between gap-2 flex-wrap">
        <div class="flex items-center gap-1.5">
          <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
          <h4 class="text-xs font-bold text-slate-800 dark:text-slate-100 uppercase tracking-wider">
            Timesheet Summary
          </h4>
          <span
            class="px-1.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 dark:bg-emerald-950/80 text-emerald-700 dark:text-emerald-300 border border-emerald-200/80 dark:border-emerald-800/60">
            {{ totalRecords }} records
          </span>
        </div>

        <!-- Right Side: Per Page Selector -->
        <div class="flex items-center gap-1.5">
          <select
            v-model="itemsPerPage"
            @change="onPageSizeChange"
            class="px-2 py-0.5 text-[10px] font-semibold bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-md text-slate-700 dark:text-slate-300 focus:outline-hidden cursor-pointer shadow-2xs">
            <option :value="5">5</option>
            <option :value="10">10</option>
            <option :value="25">25</option>
            <option :value="50">50</option>
          </select>

          <!-- Cutoff Period Badge / Dropdown -->
          <span
            class="text-[10px] font-medium text-slate-500 dark:text-slate-400 bg-slate-100 dark:bg-slate-900 px-2 py-0.5 rounded-md border border-slate-200/60 dark:border-slate-800">
            {{ activePeriodLabel }}
          </span>
        </div>
      </div>

      <!-- Quick Search -->
      <div class="flex items-center gap-1.5 mt-0.5">
        <div class="relative flex-1">
          <input
            v-model="searchQuery"
            type="text"
            placeholder="Search employee, ID, position or department..."
            class="w-full pl-7 pr-2.5 py-1 text-[10.5px] rounded-lg bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 text-slate-800 dark:text-slate-200 placeholder-slate-400 focus:outline-hidden focus:ring-1 focus:ring-emerald-500" />
          <svg class="w-3.5 h-3.5 text-slate-400 absolute left-2 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
          </svg>
        </div>
      </div>
    </div>

    <!-- Loading Skeleton -->
    <div v-if="isLoading" class="p-4 flex flex-col gap-2 rounded-xl bg-slate-50 dark:bg-slate-950/60 border border-slate-200/80 dark:border-slate-800">
      <div class="flex items-center justify-center gap-2 py-3 text-slate-500 dark:text-slate-400 text-xs">
        <svg class="w-4 h-4 animate-spin text-emerald-500" fill="none" viewBox="0 0 24 24">
          <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
          <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
        </svg>
        <span>Loading timesheet summary...</span>
      </div>
    </div>

    <!-- Empty State -->
    <div v-else-if="!records.length" class="p-4 rounded-xl bg-slate-50 dark:bg-slate-950/60 border border-slate-200/80 dark:border-slate-800 text-center">
      <p class="text-xs text-slate-500 dark:text-slate-400">No timesheet summary found.</p>
    </div>

    <!-- Paginated Summary Cards -->
    <div v-else class="flex flex-col gap-2">
      <div
        v-for="item in records"
        :key="item.id || item.idacct || item.empid"
        class="p-3 rounded-xl bg-white dark:bg-slate-950/70 border border-slate-200/80 dark:border-slate-800/90 shadow-xs flex flex-col gap-2 transition-all">
        
        <!-- Employee Header -->
        <div class="flex items-center justify-between gap-2">
          <div class="flex items-center gap-2 min-w-0">
            <!-- Profile Avatar / Initials via useInitialProfile -->
            <div v-if="hasCustomProfile(item.profile)" class="w-7 h-7 rounded-lg overflow-hidden shrink-0 border border-slate-200/60 dark:border-slate-700 shadow-xs">
              <img class="w-full h-full object-cover" :src="getProfileImage(item.profile)" :alt="`${item.fullname || item.employee} profile`" />
            </div>
            <div
              v-else
              class="w-7 h-7 rounded-lg bg-linear-to-br from-emerald-500 to-teal-600 text-white flex items-center justify-center font-bold text-[10.5px] shrink-0 shadow-xs">
              {{ getInitials(item.fullname || item.employee) }}
            </div>

            <div class="flex flex-col min-w-0">
              <div class="flex items-center gap-1.5 flex-wrap">
                <span class="text-[11.5px] font-bold text-slate-800 dark:text-slate-100 leading-snug truncate">
                  {{ item.fullname || item.employee || 'N/A' }}
                </span>
                <span
                  class="px-1.5 py-0.2 rounded text-[9px] font-mono font-semibold bg-slate-100 dark:bg-slate-850 text-slate-600 dark:text-slate-300 border border-slate-200/80 dark:border-slate-750">
                  {{ item.empid || 'N/A' }}
                </span>
              </div>
              <div class="flex items-center gap-1.5 text-[9.5px] text-slate-400 dark:text-slate-500 flex-wrap">
                <span v-if="item.position && item.position !== 'N/A'">{{ item.position }}</span>
                <span v-if="item.position && item.unit">•</span>
                <span v-if="item.unit && item.unit !== 'N/A'">{{ item.unit }}</span>
              </div>
            </div>
          </div>

          <!-- Status / Days Present Badge -->
          <div class="flex items-center gap-1 shrink-0">
            <span
              v-if="item.processing_status"
              :class="[
                'px-2 py-0.5 rounded-full text-[9px] font-bold border',
                item.processing_status === 'Locked' ? 'bg-indigo-50 dark:bg-indigo-950/60 text-indigo-600 dark:text-indigo-400 border-indigo-200/60 dark:border-indigo-800/40' :
                item.processing_status === 'Processed' ? 'bg-emerald-50 dark:bg-emerald-950/60 text-emerald-600 dark:text-emerald-400 border-emerald-200/60 dark:border-emerald-800/40' :
                'bg-amber-50 dark:bg-amber-950/60 text-amber-600 dark:text-amber-400 border-amber-200/60 dark:border-amber-800/40'
              ]">
              {{ item.processing_status }}
            </span>
            <span
              v-if="item.days_present !== undefined"
              class="px-2 py-0.5 rounded-full text-[9px] font-bold bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 border border-slate-200/60 dark:border-slate-700">
              {{ item.days_present }}d
            </span>
          </div>
        </div>

        <!-- Primary Summary Hours Grid: 2-Row Balanced Layout -->
        <div class="flex flex-col gap-1.5 text-[10px]">
          <!-- Row 1: Primary Working Hours (Worked & Overtime) -->
          <div class="grid grid-cols-2 gap-1.5">
            <!-- Reg / Worked Hours -->
            <div class="bg-slate-50 dark:bg-slate-900/70 p-2 rounded-lg border border-slate-100 dark:border-slate-850 flex items-center justify-between px-2.5">
              <span class="text-[9px] font-semibold text-slate-400 uppercase tracking-wide">Worked / Reg</span>
              <span class="font-bold text-slate-700 dark:text-slate-200 font-mono text-[11.5px]">
                {{ formatHours(item.worked_hrs ?? item.reg_hrs) }} <span class="text-[8.5px] font-normal text-slate-400">hrs</span>
              </span>
            </div>

            <!-- Overtime Hours -->
            <div class="bg-slate-50 dark:bg-slate-900/70 p-2 rounded-lg border border-slate-100 dark:border-slate-850 flex items-center justify-between px-2.5">
              <span class="text-[9px] font-semibold text-slate-400 uppercase tracking-wide">Overtime</span>
              <span :class="['font-bold font-mono text-[11.5px]', Number(item.ot_hrs || 0) > 0 ? 'text-purple-600 dark:text-purple-400' : 'text-slate-500 dark:text-slate-400']">
                {{ formatHours(item.ot_hrs) }} <span class="text-[8.5px] font-normal text-slate-400">hrs</span>
              </span>
            </div>
          </div>

          <!-- Row 2: Exceptions & Absences (Late, UT, Leaves, Absents) -->
          <div class="grid grid-cols-4 gap-1.5">
            <!-- Late -->
            <div class="bg-slate-50 dark:bg-slate-900/70 py-1.5 px-1 rounded-lg border border-slate-100 dark:border-slate-850 flex flex-col items-center justify-center text-center">
              <span class="text-[8px] font-semibold text-slate-400 uppercase tracking-tight">Late</span>
              <span :class="['font-bold font-mono text-[11px] whitespace-nowrap', Number(item.late_hrs || 0) > 0 ? 'text-amber-500 dark:text-amber-400' : 'text-slate-500 dark:text-slate-400']">
                {{ formatHours(item.late_hrs) }}<span class="text-[8px] font-normal opacity-75">h</span>
              </span>
            </div>

            <!-- UT (Undertime) -->
            <div class="bg-slate-50 dark:bg-slate-900/70 py-1.5 px-1 rounded-lg border border-slate-100 dark:border-slate-850 flex flex-col items-center justify-center text-center">
              <span class="text-[8px] font-semibold text-slate-400 uppercase tracking-tight">UT</span>
              <span :class="['font-bold font-mono text-[11px] whitespace-nowrap', Number(item.ut_hrs || 0) > 0 ? 'text-amber-500 dark:text-amber-400' : 'text-slate-500 dark:text-slate-400']">
                {{ formatHours(item.ut_hrs) }}<span class="text-[8px] font-normal opacity-75">h</span>
              </span>
            </div>

            <!-- Leaves -->
            <div class="bg-slate-50 dark:bg-slate-900/70 py-1.5 px-1 rounded-lg border border-slate-100 dark:border-slate-850 flex flex-col items-center justify-center text-center">
              <span class="text-[8px] font-semibold text-slate-400 uppercase tracking-tight">Leave</span>
              <span :class="['font-bold font-mono text-[11px] whitespace-nowrap', Number(item.leaves || 0) > 0 ? 'text-blue-500 dark:text-blue-400' : 'text-slate-600 dark:text-slate-300']">
                {{ item.leaves }}<span class="text-[8px] font-normal opacity-75">d</span>
              </span>
            </div>

            <!-- Absents -->
            <div class="bg-slate-50 dark:bg-slate-900/70 py-1.5 px-1 rounded-lg border border-slate-100 dark:border-slate-850 flex flex-col items-center justify-center text-center">
              <span class="text-[8px] font-semibold text-slate-400 uppercase tracking-tight">Absent</span>
              <span :class="['font-bold font-mono text-[11px] whitespace-nowrap', Number(item.absents || 0) > 0 ? 'text-rose-500 dark:text-rose-400' : 'text-slate-500 dark:text-slate-400']">
                {{ item.absents }}<span class="text-[8px] font-normal opacity-75">d</span>
              </span>
            </div>
          </div>
        </div>

        <!-- Leave Breakdown Badges (if any leaves present) -->
        <div
          v-if="item.leave_breakdown && item.leave_breakdown.length"
          class="flex items-center gap-1.5 flex-wrap px-0.5">
          <span class="text-[9px] font-semibold text-slate-400">Leaves:</span>
          <span
            v-for="lb in item.leave_breakdown"
            :key="lb.idleave || lb.leave_alias"
            class="px-1.5 py-0.2 rounded text-[9px] font-bold bg-blue-50 dark:bg-blue-950/60 text-blue-600 dark:text-blue-400 border border-blue-200/60 dark:border-blue-800/40">
            {{ lb.leave_alias || lb.leave_type }}: {{ lb.days }}d
          </span>
        </div>

        <!-- Collapsible Detailed Breakdown Button -->
        <div class="flex items-center justify-between text-[9.5px] text-slate-400 px-0.5 border-t border-slate-100 dark:border-slate-850 pt-1.5">
          <span class="flex items-center gap-1.5">
            <span v-if="item.employee_type">{{ item.employee_type }}</span>
            <span v-if="item.paygroup">• {{ item.paygroup }}</span>
          </span>

          <button
            @click="toggleBreakdown(item.empid || item.idacct)"
            class="text-[9.5px] font-bold text-emerald-600 dark:text-emerald-400 hover:text-emerald-700 flex items-center gap-0.5 cursor-pointer">
            <span>{{ expandedEmpIds.includes(item.empid || item.idacct) ? 'Hide Details' : 'View Breakdown' }}</span>
            <svg
              :class="['w-3 h-3 transition-transform', expandedEmpIds.includes(item.empid || item.idacct) ? 'rotate-180' : '']"
              fill="none"
              stroke="currentColor"
              viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
            </svg>
          </button>
        </div>

        <!-- Expanded Full Details Grid -->
        <div
          v-if="expandedEmpIds.includes(item.empid || item.idacct)"
          class="p-2.5 rounded-lg bg-slate-50 dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 flex flex-col gap-2 text-[9.5px]">
          
          <!-- Holiday & OT Detailed Rows -->
          <div class="grid grid-cols-2 gap-2">
            <!-- Overtime Breakdown -->
            <div class="flex flex-col gap-1 bg-white dark:bg-slate-950 p-2 rounded border border-slate-100 dark:border-slate-850">
              <span class="font-bold text-purple-700 dark:text-purple-300 text-[10px]">Overtime Hours</span>
              <div class="flex justify-between"><span>Regular OT:</span> <strong class="font-mono">{{ formatHours(item.ot_reg) }}h</strong></div>
              <div class="flex justify-between"><span>Rest Day OT:</span> <strong class="font-mono">{{ formatHours(item.ot_rd) }}h</strong></div>
              <div class="flex justify-between"><span>Special Holiday OT:</span> <strong class="font-mono">{{ formatHours(item.ot_sh) }}h</strong></div>
              <div class="flex justify-between"><span>Legal Holiday OT:</span> <strong class="font-mono">{{ formatHours(item.ot_lh) }}h</strong></div>
            </div>

            <!-- Holiday & Night Premium Breakdown -->
            <div class="flex flex-col gap-1 bg-white dark:bg-slate-950 p-2 rounded border border-slate-100 dark:border-slate-850">
              <span class="font-bold text-amber-700 dark:text-amber-300 text-[10px]">Holiday & Night Diff</span>
              <div class="flex justify-between"><span>Special Holiday (SH):</span> <strong class="font-mono">{{ formatHours(item.h_sh) }}h</strong></div>
              <div class="flex justify-between"><span>Legal Holiday (LH):</span> <strong class="font-mono">{{ formatHours(item.h_lh) }}h</strong></div>
              <div class="flex justify-between"><span>Night Premium (Reg):</span> <strong class="font-mono">{{ formatHours(item.np_npreg) }}h</strong></div>
              <div class="flex justify-between"><span>Night Premium OT:</span> <strong class="font-mono">{{ formatHours(item.npot_npot) }}h</strong></div>
            </div>
          </div>

          <!-- Adjustments / Last Processed -->
          <div class="flex items-center justify-between text-[9px] text-slate-400 pt-1 border-t border-slate-100 dark:border-slate-850">
            <span v-if="Number(item.adj_ot_reg || item.adj_aa_reg || 0) > 0">
              Adjustments: OT {{ formatHours(item.adj_ot_reg) }}h, AA {{ formatHours(item.adj_aa_reg) }}h
            </span>
            <span v-else>No pending adjustments</span>
            <span v-if="item.last_processed">Last Processed: {{ item.last_processed }}</span>
          </div>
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
  data: { type: [Array, Object], default: () => ({}) },
  attendance: { type: Object, default: null }
});

const searchQuery = ref('');
const currentPage = ref(1);
const itemsPerPage = ref(5);
const isLoading = ref(false);

const records = ref([]);
const totalRecords = ref(0);
const totalPages = ref(1);
const activePeriodLabel = ref('Current Cutoff Period');
const selectedPeriodId = ref(null);
const expandedEmpIds = ref([]);

let debounceTimer = null;

function toggleBreakdown(id) {
  if (!id) return;
  const index = expandedEmpIds.value.indexOf(id);
  if (index > -1) {
    expandedEmpIds.value.splice(index, 1);
  } else {
    expandedEmpIds.value.push(id);
  }
}

async function fetchSummary() {
  isLoading.value = true;
  try {
    const params = {
      page: currentPage.value,
      per_page: itemsPerPage.value,
      search: searchQuery.value.trim(),
    };
    if (selectedPeriodId.value) {
      params.idperiod = selectedPeriodId.value;
    }
    if (props.data && typeof props.data === 'object') {
      if (props.data.from) params.from = props.data.from;
      if (props.data.to) params.to = props.data.to;
      if (props.data.empid) params.empid = props.data.empid;
    }

    const res = await http.get('/api/ai/timesheet-summary', { params });
    if (res && res.data) {
      const d = res.data;
      records.value = Array.isArray(d.data) ? d.data : [];
      totalRecords.value = d.total_records ?? records.value.length;
      totalPages.value = d.total_pages ?? Math.max(1, Math.ceil(totalRecords.value / itemsPerPage.value));
      activePeriodLabel.value = d.cutoff_period || activePeriodLabel.value;
      if (d.period && d.period.id && !selectedPeriodId.value) {
        selectedPeriodId.value = d.period.id;
      }
    }
  } catch (err) {
    console.error('Failed to fetch timesheet summary:', err);
  } finally {
    isLoading.value = false;
  }
}

function onPageSizeChange() {
  currentPage.value = 1;
  fetchSummary();
}

function prevPage() {
  if (currentPage.value > 1) {
    currentPage.value--;
    fetchSummary();
  }
}

function nextPage() {
  if (currentPage.value < totalPages.value) {
    currentPage.value++;
    fetchSummary();
  }
}

watch(searchQuery, () => {
  clearTimeout(debounceTimer);
  debounceTimer = setTimeout(() => {
    currentPage.value = 1;
    fetchSummary();
  }, 350);
});

onMounted(() => {
  if (props.data && typeof props.data === 'object') {
    if (props.data.cutoff_period) {
      activePeriodLabel.value = props.data.cutoff_period;
    }
    if (props.data.period_id) {
      selectedPeriodId.value = props.data.period_id;
    }
  }
  fetchSummary();
});

function formatHours(val) {
  if (val === null || val === undefined || isNaN(val)) return '0.00';
  return Number(val).toFixed(2);
}
</script>


