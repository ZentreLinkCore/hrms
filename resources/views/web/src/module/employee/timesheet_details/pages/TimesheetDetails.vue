<template>
  <!-- Mobile View -->
  <TimesheetDetailsMobile v-if="isMobile" />

  <!-- Desktop View -->
  <div v-else class="relative flex-1 flex flex-col p-4 md:p-6 lg:p-8 space-y-6 print-container">
    <!-- 1. Header Area (Breadcrumb + Hero Title Banner) -->
    <timesheet-details-header class="no-print" />

    <!-- 2. Integrated Control Toolbar (Period Selector & Actions) -->
    <div
      class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm p-4 no-print">
      <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div class="flex flex-wrap items-center gap-3">
          <period-component
            :change_period_flag="timesheetStore.timesheet.value.period?.check_period_flag"
            :data="{
              period: timesheetStore.timesheet.value.period,
              selectedCutoffPeriod: timesheetStore.selectedCutoffPeriod.value
            }"
            @periodChanged="onPeriodChanged"
          />
        </div>

        <div class="flex items-center gap-2">
          <button
            v-if="timesheetStore.timesheet.value.timesheets?.timesheet_records?.length"
            type="button"
            class="px-4 py-2 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-800 text-slate-600 dark:text-slate-350 rounded-xl text-xs font-bold transition-all flex items-center gap-1.5 shadow-sm cursor-pointer"
            @click="exportTimesheet"
            title="Export to Excel"
          >
            <i class="mdi mdi-export-variant text-base text-amber-600 dark:text-amber-400"></i>
            <span>Export</span>
          </button>

          <button
            v-if="timesheetStore.timesheet.value.timesheets?.timesheet_records?.length"
            type="button"
            class="px-4 py-2 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-800 text-slate-600 dark:text-slate-350 rounded-xl text-xs font-bold transition-all flex items-center gap-1.5 shadow-sm cursor-pointer"
            @click="printTimesheet"
            title="Print Timesheet"
          >
            <i class="mdi mdi-printer text-base text-amber-600 dark:text-amber-400"></i>
            <span>Print</span>
          </button>
        </div>
      </div>
    </div>

    <!-- 3. Metrics Summary Dashboard (Grand Totals) -->
    <div
      class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-4 no-print"
      v-if="timesheetStore.timesheet.value.timesheets?.timesheet_records?.length"
    >
      <!-- Regular Scheduled Hours -->
      <div
        class="flex items-center gap-3.5 p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm transition-all duration-200 hover:shadow-md">
        <div
          class="w-10 h-10 rounded-xl bg-blue-500/10 dark:bg-blue-500/20 text-blue-600 dark:text-blue-400 flex items-center justify-center shrink-0">
          <i class="mdi mdi-clock-outline text-xl"></i>
        </div>
        <div class="min-w-0">
          <p class="text-lg font-black text-slate-900 dark:text-white leading-tight">
            {{ timesheetStore.timesheet.value.timesheets?.grandtotal?.reghrs ?? 0 }}
          </p>
          <p class="text-[10px] font-bold text-slate-450 uppercase tracking-wider truncate mt-0.5">Regular Hrs</p>
        </div>
      </div>

      <!-- Actual Worked Hours -->
      <div
        class="flex items-center gap-3.5 p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm transition-all duration-200 hover:shadow-md">
        <div
          class="w-10 h-10 rounded-xl bg-amber-500/10 dark:bg-amber-500/20 text-amber-600 dark:text-amber-400 flex items-center justify-center shrink-0">
          <i class="mdi mdi-briefcase-check-outline text-xl"></i>
        </div>
        <div class="min-w-0">
          <p class="text-lg font-black text-slate-900 dark:text-white leading-tight">
            {{ timesheetStore.timesheet.value.timesheets?.grandtotal?.acthrs ?? 0 }}
          </p>
          <p class="text-[10px] font-bold text-slate-450 uppercase tracking-wider truncate mt-0.5">Actual Worked</p>
        </div>
      </div>

      <!-- Overtime Hours -->
      <div
        class="flex items-center gap-3.5 p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm transition-all duration-200 hover:shadow-md">
        <div
          class="w-10 h-10 rounded-xl bg-purple-500/10 dark:bg-purple-500/20 text-purple-650 dark:text-purple-400 flex items-center justify-center shrink-0">
          <i class="mdi mdi-clock-fast text-xl"></i>
        </div>
        <div class="min-w-0">
          <p class="text-lg font-black text-slate-900 dark:text-white leading-tight">
            {{ timesheetStore.timesheet.value.timesheets?.grandtotal?.ot ?? 0 }}
          </p>
          <p class="text-[10px] font-bold text-slate-450 uppercase tracking-wider truncate mt-0.5">Overtime Hrs</p>
        </div>
      </div>

      <!-- Late and Undertime Hours -->
      <div
        class="flex items-center gap-3.5 p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm transition-all duration-200 hover:shadow-md">
        <div
          class="w-10 h-10 rounded-xl bg-rose-500/10 dark:bg-rose-500/20 text-rose-600 dark:text-rose-400 flex items-center justify-center shrink-0">
          <i class="mdi mdi-alert-circle-outline text-xl"></i>
        </div>
        <div class="min-w-0">
          <p class="text-lg font-black text-slate-900 dark:text-white leading-tight">
            {{ timesheetStore.timesheet.value.timesheets?.grandtotal?.late ?? 0 }} / {{
              timesheetStore.timesheet.value.timesheets?.grandtotal?.ut ?? 0 }}
          </p>
          <p class="text-[10px] font-bold text-slate-450 uppercase tracking-wider truncate mt-0.5">Late / UT Hrs</p>
        </div>
      </div>

      <!-- Absent Days -->
      <div
        class="flex items-center gap-3.5 p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm transition-all duration-200 hover:shadow-md col-span-2 lg:col-span-1">
        <div
          class="w-10 h-10 rounded-xl bg-red-500/10 dark:bg-red-500/20 text-red-600 dark:text-red-450 flex items-center justify-center shrink-0">
          <i class="mdi mdi-account-off-outline text-xl"></i>
        </div>
        <div class="min-w-0">
          <p class="text-lg font-black text-slate-900 dark:text-white leading-tight">
            {{ timesheetStore.timesheet.value.timesheets?.grandtotal?.absent ?? 0 }}
          </p>
          <p class="text-[10px] font-bold text-slate-450 uppercase tracking-wider truncate mt-0.5">Absent Days</p>
        </div>
      </div>
    </div>

    <!-- 4. Main Content Sheet (Timesheet Records Table) -->
    <div
      class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm overflow-hidden relative flex flex-col min-h-[600px] print-table-wrapper">
      <!-- Glassmorphic Loading Overlay -->
      <div
        v-if="timesheetStore.isLoading.value"
        class="absolute inset-0 z-50 flex flex-col items-center justify-center bg-white/60 dark:bg-slate-900/60 backdrop-blur-[2px] rounded-2xl transition-all duration-300 no-print"
      >
        <div class="flex flex-col items-center gap-3">
          <div
            class="w-10 h-10 rounded-full border-4 border-amber-500/20 border-t-amber-500 border-r-amber-500 animate-spin">
          </div>
          <span
            class="text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-widest animate-pulse">Loading...</span>
        </div>
      </div>

      <!-- Profile Header & Navigation Tab Row (Responsive grid layout) -->
      <div
        class="p-5 border-b border-slate-100 dark:border-slate-700/80 bg-slate-50/50 dark:bg-slate-900/10 grid grid-cols-1 md:grid-cols-2 items-center justify-between gap-4">
        <!-- Left: Employee detail summary banner -->
        <div class="flex items-center gap-3.5" v-if="user">
          <div class="relative shrink-0 no-print">
            <div
              class="w-11 h-11 rounded-xl bg-slate-200 dark:bg-slate-700 border border-slate-250 dark:border-slate-650 flex items-center justify-center text-sm font-black text-slate-700 dark:text-slate-200 overflow-hidden">
              <img v-if="user.profile" class="w-full h-full object-cover" :src="profileImage" alt="" />
              <span v-else>
                {{ user.fullname?.charAt(0) }}{{ user.fullname?.split(' ')[1]?.charAt(0) || '' }}
              </span>
            </div>
            <span
              class="absolute bottom-0 right-0 w-2.5 h-2.5 rounded-full bg-emerald-500 border border-white dark:border-slate-800"></span>
          </div>

          <div>
            <h5 class="text-xs font-black text-slate-900 dark:text-white mb-0.5">
              {{ user.fullname }}
            </h5>
            <div
              class="flex flex-wrap items-center gap-1.5 text-[11px] text-slate-400 dark:text-slate-500 font-semibold uppercase">
              <span class="tracking-wider text-amber-600 dark:text-amber-400">{{ user.empid }}</span>
              <span>•</span>
              <span>{{ user.position }}</span>
              <span v-if="user.unit">•</span>
              <span v-if="user.unit" class="text-slate-500 dark:text-slate-450">{{ user.unit }}</span>
            </div>
          </div>
        </div>

        <!-- Right: Segmented Tab Navigation aligned to the right -->
        <div class="flex md:justify-end w-full no-print">
          <div
            class="flex items-center bg-slate-200/60 dark:bg-slate-900 border border-slate-200/50 dark:border-slate-700/60 rounded-xl p-0.5">
            <button
              type="button"
              class="px-4 py-1.5 rounded-lg text-xs font-black transition-all duration-200 flex items-center gap-1.5 cursor-pointer"
              :class="activeTab === 1 ? 'bg-white dark:bg-slate-800 text-amber-600 dark:text-amber-400 shadow-sm' : 'text-slate-500 hover:text-slate-800 dark:hover:text-slate-200'"
              @click="activeTab = 1"
            >
              <i class="mdi mdi-calendar-text text-sm"></i>
              <span>Work Hours & Punches</span>
            </button>
            <button
              type="button"
              class="px-4 py-1.5 rounded-lg text-xs font-black transition-all duration-200 flex items-center gap-1.5 cursor-pointer"
              :class="activeTab === 2 ? 'bg-white dark:bg-slate-800 text-amber-600 dark:text-amber-400 shadow-sm' : 'text-slate-500 hover:text-slate-800 dark:hover:text-slate-200'"
              @click="activeTab = 2"
            >
              <i class="mdi mdi-clipboard-text-clock-outline text-sm"></i>
              <span>Filed Requests</span>
            </button>
          </div>
        </div>
      </div>

      <!-- Records Table Section -->
      <div class="grow flex flex-col">
        <div v-if="timesheetStore.timesheet.value.timesheets?.timesheet_records?.length" class="grow flex flex-col">
          <simplebar style="max-height: 800px; overflow-y: auto;" class="grow">
            <timesheet-details-table
              :timesheet="timesheetStore.timesheet.value"
              :show-columns="activeTab"
            />
          </simplebar>
        </div>

        <!-- Empty State View -->
        <div v-else class="grow flex flex-col items-center justify-center py-10 p-6 text-center" style="min-height: 400px;">
          <div
            class="w-14 h-14 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-400 dark:text-slate-500 rounded-2xl flex items-center justify-center text-2xl mb-4 shadow-sm">
            <i class="mdi mdi-calendar-blank-outline"></i>
          </div>
          <h5 class="text-sm font-black text-slate-800 dark:text-white mb-1.5">No Timesheet Data</h5>
          <p class="text-xs text-slate-500 dark:text-slate-400 max-w-sm">
            There are no timesheet records available for this period.
          </p>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, inject, computed, onMounted } from 'vue';
import { useToast } from 'primevue/usetoast';
import { useRoute, useRouter } from 'vue-router';
import simplebar from 'simplebar-vue';

import { useEmployeeTimesheet } from '../composables/useEmployeeTimesheet';
import PeriodComponent from '@/src/components/custom/PeriodComponent.vue';
import TimesheetDetailsHeader from '../components/TimesheetDetailsHeader.vue';
import TimesheetDetailsTable from '../components/TimesheetDetailsTable.vue';
import TimesheetDetailsMobile from '@mobile/src/module/employee/timesheet_details/pages/TimesheetDetailsMobile.vue';

// Store & Router
const timesheetStore = useEmployeeTimesheet();
const router = useRouter();
const route = useRoute();

// Injections
const isMobileRef = inject('isMobile', null);
const isMobile = computed(() => isMobileRef?.value ?? false);
const user = inject('user');

// State
const toast = useToast();
const activeTab = ref(1);
const periodChanged = ref({});

const profileImage = computed(() => {
  const profile = user?.value?.profile;
  if (!profile || profile.trim() === '') {
    return '/assets/images/profile/default.webp';
  }
  if (profile.startsWith('http://') || profile.startsWith('https://') || profile.startsWith('/') || profile.startsWith('data:')) {
    return profile;
  }
  return `/assets/images/profile/${profile}`;
});

// Methods
const onPeriodChanged = async (params) => {
  periodChanged.value = params;

  const routeParams = {
    from: timesheetStore.timesheet.value.period?.period_start,
    to: timesheetStore.timesheet.value.period?.period_end,
  };

  handleOnPeriodChange(routeParams, params);
};

const handleOnPeriodChange = async (routeParams, params) => {
  timesheetStore.isLoading.value = true;
  await timesheetStore.fetchTimesheetDetails({ ...routeParams, ...params });
  const updateRouteParams = {
    from: timesheetStore.timesheet.value.period?.period_start,
    to: timesheetStore.timesheet.value.period?.period_end,
  };

  router.push({
    path: '/employee/timesheet-details',
    query: updateRouteParams,
  });
};

// Export and Print handlers
const exportTimesheet = () => {
  try {
    const userName = user?.value?.fullname || 'Employee';
    timesheetStore.exportToExcel(activeTab.value, userName);
    toast.add({
      severity: 'success',
      summary: 'Export Successful',
      detail: 'Timesheet details exported to Excel',
      life: 3000,
    });
  } catch (error) {
    console.error('Export error:', error);
    toast.add({
      severity: 'error',
      summary: 'Export Failed',
      detail: 'Unable to export timesheet to Excel',
      life: 3000,
    });
  }
};

const printTimesheet = () => {
  window.print();
};

onMounted(() => {
  if (route.query.from && route.query.to) {
    timesheetStore.fetchTimesheetDetails({
      from: route.query.from,
      to: route.query.to,
    });
  }
});
</script>

<style scoped>
@media print {
  :deep(.no-print),
  .no-print {
    display: none !important;
  }
  .print-container {
    padding: 0 !important;
    margin: 0 !important;
    background: transparent !important;
  }
  .print-table-wrapper {
    border: none !important;
    box-shadow: none !important;
    min-height: auto !important;
  }
}
</style>