<template>
  <div class="mt-3 flex flex-col gap-2.5 pt-3 border-t border-slate-150/80 dark:border-slate-800">
    <!-- Card Header with Title & Cutoff Period Selector -->
    <div class="flex flex-col gap-2 px-1">
      <div class="flex items-center justify-between gap-2 flex-wrap">
        <div class="flex items-center gap-1.5">
          <span class="w-2 h-2 rounded-full bg-amber-500 animate-pulse"></span>
          <h4 class="text-xs font-bold text-slate-800 dark:text-slate-100 uppercase tracking-wider">
            Pending Approvals
          </h4>
          <span
            class="px-1.5 py-0.5 rounded-full text-[10px] font-bold bg-amber-100 dark:bg-amber-950/80 text-amber-700 dark:text-amber-300 border border-amber-200/80 dark:border-amber-800/60">
            {{ pendingCount }} pending
          </span>
        </div>

        <!-- Quick Bulk Action -->
        <button
          v-if="pendingCount > 1"
          @click="approveAll"
          :disabled="isProcessingAll || isFetchingPeriod || Object.keys(processingIds).length > 0"
          class="px-2.5 py-1 text-[10.5px] font-semibold rounded-lg bg-emerald-600 hover:bg-emerald-500 text-white transition-all shadow-xs disabled:opacity-50 disabled:cursor-not-allowed flex items-center gap-1">
          <svg v-if="isProcessingAll" class="w-3 h-3 animate-spin" fill="none" viewBox="0 0 24 24">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
          </svg>
          <svg v-else class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
          </svg>
          <span>Approve All</span>
        </button>
      </div>

      <!-- Cutoff Period Filter Bar -->
      <div class="flex items-center justify-between gap-1.5 bg-slate-100/90 dark:bg-slate-900/90 p-1.5 rounded-xl border border-slate-200/80 dark:border-slate-800 text-[10.5px]">
        <div class="flex items-center gap-1.5 text-slate-700 dark:text-slate-200 font-medium truncate">
          <svg class="w-3.5 h-3.5 text-cyan-600 dark:text-cyan-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
          </svg>
          <span class="text-slate-500 dark:text-slate-400 text-[10px]">Cutoff:</span>
          <span class="font-semibold text-slate-800 dark:text-slate-100 truncate">{{ activePeriodLabel }}</span>
        </div>

        <!-- Period Switch Dropdown -->
        <div v-if="periodOptions.length" class="relative shrink-0">
          <select
            v-model="selectedPeriodId"
            @change="onPeriodChange"
            :disabled="isFetchingPeriod"
            class="px-2 py-0.5 text-[10px] font-semibold bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-md text-slate-700 dark:text-slate-200 focus:outline-hidden focus:ring-1 focus:ring-cyan-500 cursor-pointer disabled:opacity-50">
            <option v-for="p in periodOptions" :key="p.value" :value="p.value">
              {{ p.label }}
            </option>
          </select>
        </div>
      </div>
    </div>

    <!-- Filter Pills if multiple items -->
    <div v-if="uniqueTypes.length > 1" class="flex items-center gap-1 overflow-x-auto scrollbar-none py-0.5">
      <button
        v-for="t in ['all', ...uniqueTypes]"
        :key="t"
        @click="activeFilter = t"
        :class="[
          'px-2 py-0.5 rounded-md text-[10px] font-medium transition-colors whitespace-nowrap',
          activeFilter === t
            ? 'bg-slate-800 text-white dark:bg-slate-200 dark:text-slate-900 shadow-xs font-semibold'
            : 'bg-slate-100 dark:bg-slate-900 text-slate-600 dark:text-slate-400 hover:bg-slate-200 dark:hover:bg-slate-800'
        ]">
        {{ t === 'all' ? 'All Requests' : t }}
      </button>
    </div>

    <!-- Loading State for Period Switch -->
    <div v-if="isFetchingPeriod" class="p-5 rounded-xl bg-slate-50 dark:bg-slate-950/60 border border-slate-200/80 dark:border-slate-800 text-center flex flex-col items-center justify-center gap-2">
      <svg class="w-5 h-5 animate-spin text-cyan-500" fill="none" viewBox="0 0 24 24">
        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
      </svg>
      <span class="text-[11px] text-slate-500 dark:text-slate-400">Loading cutoff period requests...</span>
    </div>

    <!-- Empty State -->
    <div v-else-if="!items.length" class="p-4 rounded-xl bg-slate-50 dark:bg-slate-950/60 border border-slate-200/80 dark:border-slate-800 text-center">
      <p class="text-xs text-slate-500 dark:text-slate-400">No pending approval requests found for this cutoff period.</p>
    </div>

    <!-- List of Pending Items with In-Place Pagination -->
    <div v-else class="flex flex-col gap-2">
      <div
        v-for="item in paginatedItems"
        :key="`${item.alias}-${item.id}`"
        class="p-3 rounded-xl bg-white dark:bg-slate-950/70 border border-slate-200/80 dark:border-slate-800/90 shadow-xs flex flex-col gap-2 transition-all">
        
        <!-- Employee & Request Type Header -->
        <div class="flex items-start justify-between gap-2">
          <div class="flex items-center gap-2">
            <!-- Initial Avatar -->
            <div
              class="w-7 h-7 rounded-lg bg-linear-to-br from-cyan-500 to-blue-600 text-white flex items-center justify-center font-bold text-xs shrink-0 shadow-xs">
              {{ getInitials(item.employee) }}
            </div>

            <!-- Employee Info -->
            <div class="flex flex-col">
              <div class="flex items-center gap-1.5 flex-wrap">
                <span class="text-xs font-bold text-slate-800 dark:text-slate-100">
                  {{ item.employee }}
                </span>
                <span
                  class="px-1.5 py-0.2 rounded text-[9.5px] font-mono font-semibold bg-slate-100 dark:bg-slate-850 text-slate-600 dark:text-slate-300 border border-slate-200/80 dark:border-slate-750">
                  {{ item.empid }}
                </span>
              </div>
              <span v-if="item.unit && item.unit !== 'N/A'" class="text-[10px] text-slate-500 dark:text-slate-400">
                {{ item.unit }}
              </span>
            </div>
          </div>

          <!-- Type Badge -->
          <span
            :class="[
              'px-2 py-0.5 rounded-full text-[9.5px] font-bold shrink-0 border',
              getTypeBadgeClass(item.type)
            ]">
            {{ item.type }}
          </span>
        </div>

        <!-- Details & Date Grid -->
        <div class="grid grid-cols-2 gap-1.5 bg-slate-50 dark:bg-slate-900/60 p-2 rounded-lg text-[10.5px] border border-slate-100 dark:border-slate-855">
          <div class="flex items-center gap-1 text-slate-600 dark:text-slate-300">
            <svg class="w-3.5 h-3.5 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
            </svg>
            <span class="font-medium truncate">{{ item.date }}</span>
          </div>

          <div class="flex items-center gap-1 text-slate-600 dark:text-slate-300">
            <svg class="w-3.5 h-3.5 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <span class="font-medium truncate">{{ item.time || item.details }}</span>
          </div>
        </div>

        <!-- Reason / Remarks -->
        <div v-if="item.reason" class="text-[10px] text-slate-500 dark:text-slate-400 italic px-1 line-clamp-2">
          "{{ item.reason }}"
        </div>

        <!-- Bottom Action Bar / Result State -->
        <div class="pt-1.5 border-t border-slate-100 dark:border-slate-850/80 flex items-center justify-between gap-2">
          <span class="text-[9.5px] text-slate-400 font-mono">
            #{{ item.docnumber && item.docnumber !== 'N/A' ? item.docnumber : item.id }}
          </span>

          <!-- If already processed in-place -->
          <div v-if="itemStatusMap[`${item.alias}-${item.id}`]" class="flex items-center gap-1 text-[11px] font-bold">
            <span
              v-if="itemStatusMap[`${item.alias}-${item.id}`] === 'approved'"
              class="px-2 py-0.5 rounded-full bg-emerald-100 dark:bg-emerald-950/80 text-emerald-700 dark:text-emerald-300 border border-emerald-200/80 dark:border-emerald-800/60 flex items-center gap-1">
              <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
              </svg>
              Approved
            </span>
            <span
              v-else-if="itemStatusMap[`${item.alias}-${item.id}`] === 'declined'"
              class="px-2 py-0.5 rounded-full bg-rose-100 dark:bg-rose-950/80 text-rose-700 dark:text-rose-300 border border-rose-200/80 dark:border-rose-800/60 flex items-center gap-1">
              <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
              </svg>
              Declined
            </span>
          </div>

          <!-- Action Buttons -->
          <div v-else class="flex items-center gap-1.5">
            <!-- Decline Button -->
            <button
              @click="processItem(item, 2)"
              :disabled="processingIds[`${item.alias}-${item.id}`] || isProcessingAll"
              class="px-2.5 py-1 text-[10.5px] font-semibold rounded-lg border border-slate-200 dark:border-slate-700 hover:border-rose-300 dark:hover:border-rose-800/80 text-slate-600 dark:text-slate-300 hover:text-rose-600 dark:hover:text-rose-400 bg-slate-50 dark:bg-slate-900 transition-all disabled:opacity-50 disabled:cursor-not-allowed flex items-center gap-1">
              <svg
                v-if="processingIds[`${item.alias}-${item.id}`] === 2"
                class="w-3 h-3 animate-spin"
                fill="none"
                viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
              </svg>
              <svg v-else class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
              </svg>
              <span>Decline</span>
            </button>

            <!-- Approve Button -->
            <button
              @click="processItem(item, 1)"
              :disabled="processingIds[`${item.alias}-${item.id}`] || isProcessingAll"
              class="px-2.5 py-1 text-[10.5px] font-semibold rounded-lg bg-emerald-600 hover:bg-emerald-500 text-white transition-all shadow-xs disabled:opacity-50 disabled:cursor-not-allowed flex items-center gap-1">
              <svg
                v-if="processingIds[`${item.alias}-${item.id}`] === 1"
                class="w-3 h-3 animate-spin"
                fill="none"
                viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
              </svg>
              <svg v-else class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
              </svg>
              <span>Approve</span>
            </button>
          </div>
        </div>
      </div>

      <!-- Pagination Navigation Bar -->
      <div v-if="filteredItems.length > itemsPerPage" class="flex items-center justify-between gap-2 pt-2 px-1 border-t border-slate-100 dark:border-slate-800 text-[10.5px]">
        <span class="text-slate-500 dark:text-slate-400 font-medium">
          Showing {{ (currentPage - 1) * itemsPerPage + 1 }}-{{ Math.min(currentPage * itemsPerPage, filteredItems.length) }} of {{ filteredItems.length }}
        </span>

        <div class="flex items-center gap-1">
          <button
            @click="prevPage"
            :disabled="currentPage <= 1"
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
            :disabled="currentPage >= totalPages"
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
import { ref, computed, watch, onMounted } from 'vue';
import http from '@/app/axios/axiosInstance';
import { useToast } from 'vue-toastification';

const props = defineProps({
  data: { type: [Array, Object], default: () => [] }
});

const toast = useToast();
const activeFilter = ref('all');
const processingIds = ref({});
const itemStatusMap = ref({});
const isProcessingAll = ref(false);
const isFetchingPeriod = ref(false);

const localItems = ref(null);
const localPeriod = ref(null);
const localPeriods = ref([]);
const selectedPeriodId = ref('');
const currentPage = ref(1);
const itemsPerPage = ref(5);

function initializeFromProps() {
  if (props.data && typeof props.data === 'object' && !Array.isArray(props.data)) {
    if (props.data.period) {
      localPeriod.value = props.data.period;
      selectedPeriodId.value = String(props.data.period.id || '');
    }
    if (Array.isArray(props.data.periods)) {
      localPeriods.value = props.data.periods;
    }
    if (Array.isArray(props.data.data)) {
      localItems.value = props.data.data;
    }
  } else if (Array.isArray(props.data)) {
    localItems.value = props.data;
  }
}

watch(() => props.data, () => {
  initializeFromProps();
}, { immediate: true });

onMounted(async () => {
  if (!localPeriods.value.length) {
    try {
      const res = await http.get('api/timesheet_periods');
      if (res?.data && Array.isArray(res.data)) {
        localPeriods.value = res.data;
      }
    } catch (e) {
      // Non-blocking fallback
    }
  }
});

const periodOptions = computed(() => {
  return localPeriods.value || [];
});

const activePeriodLabel = computed(() => {
  if (localPeriod.value?.label) return localPeriod.value.label;
  if (localPeriod.value?.period_start && localPeriod.value?.period_end) {
    return `${localPeriod.value.period_start} - ${localPeriod.value.period_end}`;
  }
  const match = periodOptions.value.find(p => String(p.value) === String(selectedPeriodId.value));
  return match?.label || 'Current Cutoff Period';
});

const items = computed(() => {
  if (localItems.value !== null) return localItems.value;
  if (Array.isArray(props.data)) return props.data;
  if (props.data && Array.isArray(props.data.data)) return props.data.data;
  if (props.data && Array.isArray(props.data.result)) return props.data.result;
  if (props.data && typeof props.data === 'object') {
    return Object.values(props.data).filter(v => v && typeof v === 'object' && 'id' in v);
  }
  return [];
});

const uniqueTypes = computed(() => {
  const types = new Set();
  items.value.forEach(i => {
    if (i.type) types.add(i.type);
  });
  return Array.from(types);
});

const filteredItems = computed(() => {
  if (activeFilter.value === 'all') return items.value;
  return items.value.filter(i => i.type === activeFilter.value);
});

const totalPages = computed(() => {
  return Math.ceil(filteredItems.value.length / itemsPerPage.value) || 1;
});

const paginatedItems = computed(() => {
  const start = (currentPage.value - 1) * itemsPerPage.value;
  return filteredItems.value.slice(start, start + itemsPerPage.value);
});

watch(activeFilter, () => {
  currentPage.value = 1;
});

function prevPage() {
  if (currentPage.value > 1) {
    currentPage.value--;
  }
}

function nextPage() {
  if (currentPage.value < totalPages.value) {
    currentPage.value++;
  }
}

const pendingCount = computed(() => {
  return items.value.filter(i => !itemStatusMap.value[`${i.alias}-${i.id}`]).length;
});

function getInitials(name) {
  if (!name || name === 'N/A') return 'EM';
  const parts = name.split(/[\s,]+/);
  if (parts.length >= 2) {
    return `${parts[0].charAt(0)}${parts[1].charAt(0)}`.toUpperCase();
  }
  return name.slice(0, 2).toUpperCase();
}

function getTypeBadgeClass(type) {
  const t = (type || '').toLowerCase();
  if (t.includes('leave')) {
    return 'bg-cyan-50 dark:bg-cyan-950/70 text-cyan-700 dark:text-cyan-300 border-cyan-200/80 dark:border-cyan-800/60';
  }
  if (t.includes('overtime') || t.includes('ot')) {
    return 'bg-amber-50 dark:bg-amber-950/70 text-amber-700 dark:text-amber-300 border-amber-200/80 dark:border-amber-800/60';
  }
  if (t.includes('shift')) {
    return 'bg-indigo-50 dark:bg-indigo-950/70 text-indigo-700 dark:text-indigo-300 border-indigo-200/80 dark:border-indigo-800/60';
  }
  if (t.includes('trip') || t.includes('business') || t.includes('obt')) {
    return 'bg-purple-50 dark:bg-purple-950/70 text-purple-700 dark:text-purple-300 border-purple-200/80 dark:border-purple-800/60';
  }
  return 'bg-blue-50 dark:bg-blue-950/70 text-blue-700 dark:text-blue-300 border-blue-200/80 dark:border-blue-800/60';
}

async function onPeriodChange() {
  if (!selectedPeriodId.value) return;
  isFetchingPeriod.value = true;
  try {
    const res = await http.get('api/manager/getApprovalRequest', {
      params: { idperiod: selectedPeriodId.value }
    });

    if (res?.data) {
      if (res.data.period) {
        localPeriod.value = {
          id: res.data.period.id,
          period_start: res.data.period.period_start,
          period_end: res.data.period.period_end,
          label: `${res.data.period.period_start} - ${res.data.period.period_end}`
        };
      }
      if (Array.isArray(res.data.data)) {
        localItems.value = res.data.data.map(raw => {
          const alias = raw.alias || raw.filter || 'leave';
          const rawName = raw.name || 'N/A';
          let empid = raw.empid || 'N/A';
          let employee = rawName;
          if (empid === 'N/A' && pregMatchEmpid(rawName)) {
            const parsed = pregMatchEmpid(rawName);
            empid = parsed.empid;
            employee = parsed.employee;
          }

          let timeStr = '';
          if (raw.stime && raw.etime) {
            timeStr = `${raw.stime} - ${raw.etime}`;
          }

          let details = '';
          if (raw.days) details = `${raw.days} day(s)`;
          else if (raw.hrs || raw.planhrs) details = `${raw.hrs || raw.planhrs} hrs`;
          else if (raw.shift) details = `Shift: ${raw.shift}`;

          return {
            id: raw.id,
            alias,
            type: raw.type || (alias === 'ot' ? 'Overtime' : (alias === 'cs' ? 'Change Shift' : (alias === 'obt' ? 'Business Trip' : (alias === 'aa' ? 'Attendance Adjustment' : 'Leave')))),
            docnumber: raw.docnumber || 'N/A',
            employee,
            empid,
            unit: raw.unit || '',
            date: raw.date || 'N/A',
            time: timeStr,
            details,
            reason: raw.remarks || '',
            pending: raw.pending ?? 1
          };
        });
      }
    }
  } catch (err) {
    console.error('Error switching cutoff period:', err);
    toast.error('Failed to load pending requests for selected cutoff period.');
  } finally {
    isFetchingPeriod.value = false;
  }
}

function pregMatchEmpid(str) {
  const match = str.match(/^([A-Z0-9\-]+)\s+(.+)$/i);
  if (match) {
    return { empid: match[1], employee: match[2] };
  }
  return null;
}

async function processItem(item, status) {
  const key = `${item.alias}-${item.id}`;
  processingIds.value[key] = status;

  try {
    const payload = {
      status,
      data: [{
        id: item.id,
        alias: item.alias || 'leave'
      }]
    };

    await http.post('api/manager/approveRequest', payload);

    if (status === 1) {
      itemStatusMap.value[key] = 'approved';
      toast.success(`${item.employee}'s ${item.type} request approved.`);
    } else {
      itemStatusMap.value[key] = 'declined';
      toast.warning(`${item.employee}'s ${item.type} request declined.`);
    }
  } catch (error) {
    console.error('Error processing approval request:', error);
    const msg = error.response?.data?.message || 'Failed to process request.';
    toast.error(msg);
  } finally {
    delete processingIds.value[key];
  }
}

async function approveAll() {
  const unprocessed = items.value.filter(i => !itemStatusMap.value[`${i.alias}-${i.id}`]);
  if (!unprocessed.length) return;

  isProcessingAll.value = true;
  try {
    const payload = {
      status: 1,
      data: unprocessed.map(i => ({
        id: i.id,
        alias: i.alias || 'leave'
      }))
    };

    await http.post('api/manager/approveRequest', payload);

    unprocessed.forEach(i => {
      itemStatusMap.value[`${i.alias}-${i.id}`] = 'approved';
    });

    toast.success(`Successfully approved ${unprocessed.length} pending request(s).`);
  } catch (error) {
    console.error('Error in bulk approval:', error);
    const msg = error.response?.data?.message || 'Failed to approve requests.';
    toast.error(msg);
  } finally {
    isProcessingAll.value = false;
  }
}
</script>
