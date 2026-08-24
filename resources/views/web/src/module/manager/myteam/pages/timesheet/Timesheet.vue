<template>
  <div class="page-content p-4 md:p-6 lg:p-8 space-y-6">
    <!-- Header Area (Breadcrumb + Manager Red Hero Banner) -->
    <HeaderBanner
      portal="manager"
      :breadcrumbs="breadcrumbs"
      title="My Team Timesheet"
      description="Review team member working hours, cutoff period breakdown, and filing applications."
      icon-class="mdi-calendar-clock-outline"
    >
      <template #actions>
        <!-- Refresh Button -->
        <button
          type="button"
          :disabled="isLoading"
          class="inline-flex items-center gap-1.5 px-3.5 py-2 text-xs font-bold rounded-xl bg-white/15 hover:bg-white/25 border border-white/20 text-white shadow-xs transition-all active:scale-95 cursor-pointer backdrop-blur-md disabled:opacity-50"
          title="Refresh timesheet data"
          @click="refresh"
        >
          <i :class="['mdi mdi-refresh text-base', { 'animate-spin': isLoading }]"></i>
          <span>Refresh</span>
        </button>

        <!-- Print Button -->
        <button
          type="button"
          :disabled="isLoading || !hasTimesheetRecords"
          class="inline-flex items-center gap-1.5 px-3.5 py-2 text-xs font-bold rounded-xl bg-white/15 hover:bg-white/25 border border-white/20 text-white shadow-xs transition-all active:scale-95 cursor-pointer backdrop-blur-md disabled:opacity-50 disabled:cursor-not-allowed"
          title="Print timesheet report"
          @click="printTimesheet"
        >
          <i class="mdi mdi-printer text-base"></i>
          <span>Print</span>
        </button>

        <div class="h-5 w-px bg-white/20 hidden sm:block"></div>

        <!-- Export Excel -->
        <button
          type="button"
          :disabled="isLoading || !hasTimesheetRecords"
          class="inline-flex items-center gap-1.5 px-3.5 py-2 text-xs font-bold rounded-xl bg-white/15 hover:bg-white/25 border border-white/20 text-white shadow-xs transition-all active:scale-95 cursor-pointer backdrop-blur-md disabled:opacity-50 disabled:cursor-not-allowed"
          title="Export to Excel Spreadsheet"
          @click="exportToExcel"
        >
          <i class="mdi mdi-file-excel-outline text-base"></i>
          <span class="hidden sm:inline">Export</span> Excel
        </button>

        <!-- Export PDF -->
        <button
          type="button"
          :disabled="isLoading || !hasTimesheetRecords"
          class="inline-flex items-center gap-1.5 px-3.5 py-2 text-xs font-bold rounded-xl bg-white/15 hover:bg-white/25 border border-white/20 text-white shadow-xs transition-all active:scale-95 cursor-pointer backdrop-blur-md disabled:opacity-50 disabled:cursor-not-allowed"
          title="Export to PDF Document"
          @click="exportToPDF"
        >
          <i class="mdi mdi-file-pdf-box text-base"></i>
          <span class="hidden sm:inline">Export</span> PDF
        </button>
      </template>
    </HeaderBanner>

    <!-- KPI Statistics Cards (Totals) -->
    <TimesheetMetrics
      v-if="hasTimesheetRecords"
      :grandtotal="timesheet?.timesheets?.grandtotal"
    />

    <!-- Integrated Control Toolbar (Member Selector, Period Picker, View Switcher & Filters) -->
    <TimesheetToolbar
      :employees="filteredEmployees"
      :selected-employee="selectedEmployee"
      v-model:search-query="searchQuery"
      v-model:selected-department="selectedDepartment"
      v-model:selected-status="selectedStatus"
      v-model:selected-employee-type="selectedEmployeeType"
      :unique-departments="uniqueDepartments"
      :unique-employee-types="uniqueEmployeeTypes"
      :period="timesheet?.period"
      :selected-cutoff-period="selectedCutoffPeriod"
      v-model:active-tab="activeTab"
      :has-active-filters="hasActiveFilters"
      @select-employee="handleSelectEmployee"
      @period-changed="onPeriodChanged"
      @reset-filters="resetFilters"
    />

    <!-- Main Timesheet Data Table Card -->
    <TimesheetTable
      :records="timesheet?.timesheets?.timesheet_records"
      :grandtotal="timesheet?.timesheets?.grandtotal"
      :selected-employee="selectedEmployee"
      :period="timesheet?.period"
      :show-columns="activeTab"
      :is-loading="isLoading"
    />

    <!-- Hidden Static Printable Table for Export and Printing -->
    <div
      id="printTable"
      class="print-only"
      v-if="selectedEmployee && hasTimesheetRecords"
    >
      <div style="font-family: Arial, Helvetica, sans-serif; border-bottom: 2px solid #000; padding-bottom: 8px;">
        <p style="text-align: center; font-size: 18px; font-weight: bold; margin: 0;">
          Start Up Builder Software Solutions Inc.
        </p>
        <p style="text-align: center; font-size: 13px; margin: 4px 0 8px 0; color: #555;">
          Mandaue City, Cebu
        </p>
        <p style="font-weight: bold; font-size: 15px; margin: 12px 0 0 0;">
          Timekeeping — Timesheet Details Report ({{ activeTab === 1 ? 'Work Hours' : 'Applications' }})
        </p>
      </div>
      <br />

      <div style="font-family: Arial, Helvetica, sans-serif; margin-bottom: 14px;">
        <table style="width: 100%; border: none; font-size: 11px; line-height: 1.6;">
          <tr>
            <td style="font-weight: bold; width: 120px; border: none; padding: 2px 0;">Employee Name:</td>
            <td style="border: none; padding: 2px 0;">{{ selectedEmployee?.fullname }}</td>
            <td style="font-weight: bold; width: 120px; border: none; padding: 2px 0;">Period Range:</td>
            <td style="border: none; padding: 2px 0;">
              {{ timesheet?.period?.period_start }} ~ {{ timesheet?.period?.period_end }}
            </td>
          </tr>
          <tr>
            <td style="font-weight: bold; border: none; padding: 2px 0;">Employee ID:</td>
            <td style="border: none; padding: 2px 0;">{{ selectedEmployee?.empid }}</td>
            <td style="font-weight: bold; border: none; padding: 2px 0;">Position:</td>
            <td style="border: none; padding: 2px 0;">{{ selectedEmployee?.position }}</td>
          </tr>
          <tr>
            <td style="font-weight: bold; border: none; padding: 2px 0;">Unit / Department:</td>
            <td colspan="3" style="border: none; padding: 2px 0;">
              {{ selectedEmployee?.unit || '—' }}
            </td>
          </tr>
        </table>
      </div>

      <!-- Printable Table Grid -->
      <table
        style="border-collapse: collapse; font-family: Arial, Helvetica, sans-serif; font-size: 10px; width: 100%; border: 1px solid #000;"
      >
        <thead>
          <tr style="background-color: #f1f5f9;">
            <th style="padding: 6px 4px; text-align: center; border: 1px solid #000; font-weight: bold;">Date</th>
            <th style="padding: 6px 4px; text-align: center; border: 1px solid #000; font-weight: bold;">Status</th>
            <th style="padding: 6px 4px; text-align: left; border: 1px solid #000; font-weight: bold;">Shift Schedule</th>

            <template v-if="activeTab === 1">
              <th style="padding: 6px 4px; text-align: center; border: 1px solid #000; font-weight: bold;">Shift Hrs</th>
              <th style="padding: 6px 4px; text-align: center; border: 1px solid #000; font-weight: bold;">Time In</th>
              <th style="padding: 6px 4px; text-align: center; border: 1px solid #000; font-weight: bold;">Time Out</th>
              <th style="padding: 6px 4px; text-align: center; border: 1px solid #000; font-weight: bold;">Actual</th>
              <th style="padding: 6px 4px; text-align: center; border: 1px solid #000; font-weight: bold;">Excess</th>
              <th style="padding: 6px 4px; text-align: center; border: 1px solid #000; font-weight: bold;">Late</th>
              <th style="padding: 6px 4px; text-align: center; border: 1px solid #000; font-weight: bold;">Undertime</th>
              <th style="padding: 6px 4px; text-align: center; border: 1px solid #000; font-weight: bold;">NP</th>
              <th style="padding: 6px 4px; text-align: center; border: 1px solid #000; font-weight: bold;">NPOT</th>
              <th style="padding: 6px 4px; text-align: center; border: 1px solid #000; font-weight: bold;">OT</th>
              <th style="padding: 6px 4px; text-align: center; border: 1px solid #000; font-weight: bold;">Absent</th>
            </template>

            <template v-if="activeTab === 2">
              <th style="padding: 6px 4px; text-align: center; border: 1px solid #000; font-weight: bold;">Leaves</th>
              <th style="padding: 6px 4px; text-align: center; border: 1px solid #000; font-weight: bold;">Change Shift</th>
              <th style="padding: 6px 4px; text-align: center; border: 1px solid #000; font-weight: bold;">Attendance Adj.</th>
              <th style="padding: 6px 4px; text-align: center; border: 1px solid #000; font-weight: bold;">Overtime</th>
              <th style="padding: 6px 4px; text-align: center; border: 1px solid #000; font-weight: bold;">Official Business</th>
            </template>
          </tr>
        </thead>
        <tbody>
          <tr v-for="(entry, index) in timesheet?.timesheets?.timesheet_records" :key="index">
            <td style="padding: 5px 4px; text-align: center; border: 1px solid #000;">
              {{ entry.monthstr }} {{ entry.daynum }}
            </td>
            <td style="padding: 5px 4px; text-align: center; border: 1px solid #000;">{{ entry.status }}</td>
            <td style="padding: 5px 4px; text-align: left; border: 1px solid #000;">
              <span v-if="entry.application?.cs?.status === 1">
                <s>{{ entry.shift }}</s> &rarr; {{ entry.application?.cs?.newshift_str }}
              </span>
              <span v-else>{{ entry.shift }}</span>
            </td>

            <template v-if="activeTab === 1">
              <td style="padding: 5px 4px; text-align: center; border: 1px solid #000;">{{ entry.whrs?.hrs ?? '—' }}</td>
              <td style="padding: 5px 4px; text-align: center; border: 1px solid #000;">{{ entry.timein ?? '—' }}</td>
              <td style="padding: 5px 4px; text-align: center; border: 1px solid #000;">{{ entry.timeout ?? '—' }}</td>
              <td style="padding: 5px 4px; text-align: center; border: 1px solid #000;">{{ entry.acthrs?.hrs ?? '—' }}</td>
              <td style="padding: 5px 4px; text-align: center; border: 1px solid #000;">{{ entry.excess?.hrs ?? '—' }}</td>
              <td style="padding: 5px 4px; text-align: center; border: 1px solid #000;">{{ entry.late?.hrs ?? '—' }}</td>
              <td style="padding: 5px 4px; text-align: center; border: 1px solid #000;">{{ entry.ut?.hrs ?? '—' }}</td>
              <td style="padding: 5px 4px; text-align: center; border: 1px solid #000;">{{ entry.np?.hrs ?? '—' }}</td>
              <td style="padding: 5px 4px; text-align: center; border: 1px solid #000;">{{ entry.npot?.hrs ?? '—' }}</td>
              <td style="padding: 5px 4px; text-align: center; border: 1px solid #000;">{{ entry.ot?.hrs ?? '—' }}</td>
              <td style="padding: 5px 4px; text-align: center; border: 1px solid #000;">{{ entry.absent ?? '—' }}</td>
            </template>

            <template v-if="activeTab === 2">
              <td style="padding: 5px 4px; text-align: center; border: 1px solid #000;">
                <span v-if="entry.application?.leave">
                  {{ entry.application.leave.statusStr }} ({{ entry.application.leave.type }})
                </span>
                <span v-else>—</span>
              </td>
              <td style="padding: 5px 4px; text-align: center; border: 1px solid #000;">
                <span v-if="entry.application?.cs">
                  {{ entry.application.cs.statusStr }} ({{ entry.application.cs.newshift_str }})
                </span>
                <span v-else>—</span>
              </td>
              <td style="padding: 5px 4px; text-align: center; border: 1px solid #000;">
                <span v-if="entry.application?.aa">
                  {{ entry.application.aa.statusStr }} (IN: {{ entry.application.aa.stime }} - OUT: {{ entry.application.aa.etime }})
                </span>
                <span v-else>—</span>
              </td>
              <td style="padding: 5px 4px; text-align: center; border: 1px solid #000;">
                <span v-if="entry.application?.ot">
                  {{ entry.application.ot.statusStr }} ({{ entry.application.ot.planhrs }} hrs)
                </span>
                <span v-else>—</span>
              </td>
              <td style="padding: 5px 4px; text-align: center; border: 1px solid #000;">
                <span v-if="entry.application?.obt">
                  {{ entry.application.obt.statusStr }} ({{ entry.application.obt.obt_type }})
                </span>
                <span v-else>—</span>
              </td>
            </template>
          </tr>

          <!-- Printable Totals Summary Row -->
          <tr v-if="activeTab === 1" style="font-weight: bold; background-color: #f8fafc;">
            <td colspan="3" style="padding: 6px 4px; text-align: right; border: 1px solid #000; font-weight: bold;">
              Total Summary:
            </td>
            <td style="padding: 6px 4px; text-align: center; border: 1px solid #000; font-weight: bold;">
              {{ timesheet?.timesheets?.grandtotal?.reghrs ?? 0 }}
            </td>
            <td style="padding: 6px 4px; text-align: center; border: 1px solid #000;">—</td>
            <td style="padding: 6px 4px; text-align: center; border: 1px solid #000;">—</td>
            <td style="padding: 6px 4px; text-align: center; border: 1px solid #000; font-weight: bold;">
              {{ timesheet?.timesheets?.grandtotal?.acthrs ?? 0 }}
            </td>
            <td style="padding: 6px 4px; text-align: center; border: 1px solid #000; font-weight: bold;">
              {{ timesheet?.timesheets?.grandtotal?.excess ?? 0 }}
            </td>
            <td style="padding: 6px 4px; text-align: center; border: 1px solid #000; font-weight: bold;">
              {{ timesheet?.timesheets?.grandtotal?.late ?? 0 }}
            </td>
            <td style="padding: 6px 4px; text-align: center; border: 1px solid #000; font-weight: bold;">
              {{ timesheet?.timesheets?.grandtotal?.ut ?? 0 }}
            </td>
            <td style="padding: 6px 4px; text-align: center; border: 1px solid #000; font-weight: bold;">
              {{ timesheet?.timesheets?.grandtotal?.np ?? 0 }}
            </td>
            <td style="padding: 6px 4px; text-align: center; border: 1px solid #000; font-weight: bold;">
              {{ timesheet?.timesheets?.grandtotal?.npot ?? 0 }}
            </td>
            <td style="padding: 6px 4px; text-align: center; border: 1px solid #000; font-weight: bold;">
              {{ timesheet?.timesheets?.grandtotal?.ot ?? 0 }}
            </td>
            <td style="padding: 6px 4px; text-align: center; border: 1px solid #000; font-weight: bold;">
              {{ timesheet?.timesheets?.grandtotal?.absent ?? 0 }}
            </td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, computed, watch, inject } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import * as XLSX from 'xlsx';
import jsPDF from 'jspdf';
import html2canvas from 'html2canvas';

import HeaderBanner from '@/src/components/HeaderBanner.vue';
import TimesheetMetrics from './components/TimesheetMetrics.vue';
import TimesheetToolbar from './components/TimesheetToolbar.vue';
import TimesheetTable from './components/TimesheetTable.vue';
import { useMyTeamTimesheet } from '../../composables/useMyTeamTimesheet';
import type { EmployeeListItem } from '../../types/types.myteam';

const breadcrumbs = [
  { label: 'Manager Access', to: '/manager/dashboard' },
  { label: 'My Team' },
  { label: 'Timesheet' },
];

const route = useRoute();
const router = useRouter();
const printContent = inject<(id: string) => void>('printContent', null);

const {
  isLoading,
  timesheet,
  selectedCutoffPeriod,
  employees,
  selectedEmployee,
  filteredEmployees,
  searchQuery,
  selectedDepartment,
  selectedStatus,
  selectedEmployeeType,
  uniqueDepartments,
  uniqueEmployeeTypes,
  fetchEmployeesList,
  fetchTimesheetDetails,
} = useMyTeamTimesheet();

const activeTab = ref(1);
const activePeriodParams = ref<Record<string, unknown>>({});

const hasTimesheetRecords = computed(() => {
  return (timesheet.value?.timesheets?.timesheet_records?.length ?? 0) > 0;
});

const hasActiveFilters = computed(() => {
  return (
    selectedDepartment.value !== '' ||
    selectedStatus.value !== '' ||
    selectedEmployeeType.value !== ''
  );
});

function resetFilters() {
  selectedDepartment.value = '';
  selectedStatus.value = '';
  selectedEmployeeType.value = '';
}

async function refresh() {
  await fetchTimesheetDetails({
    empid: selectedEmployee.value?.empid || route.query.empid || null,
    from: timesheet.value?.period?.period_start || route.query.from || null,
    to: timesheet.value?.period?.period_end || route.query.to || null,
    ...activePeriodParams.value,
  });
}

async function handleSelectEmployee(employee: EmployeeListItem) {
  selectedEmployee.value = employee;
  const currentEmpId = employee.empid;

  const routeParams = {
    empid: currentEmpId,
    from: route.query.from || timesheet.value?.period?.period_start || null,
    to: route.query.to || timesheet.value?.period?.period_end || null,
  };

  await fetchTimesheetDetails({ ...routeParams, ...activePeriodParams.value });

  router.push({
    path: '/manager/myteam/timesheet',
    query: {
      empid: currentEmpId,
      from: (timesheet.value?.period?.period_start as string) || (routeParams.from as string) || undefined,
      to: (timesheet.value?.period?.period_end as string) || (routeParams.to as string) || undefined,
    },
  });
}

async function onPeriodChanged(params: Record<string, unknown>) {
  activePeriodParams.value = params;

  const currentEmpId = selectedEmployee.value?.empid || (route.query.empid as string) || null;
  const routeParams = {
    empid: currentEmpId,
    from: timesheet.value?.period?.period_start || null,
    to: timesheet.value?.period?.period_end || null,
  };

  await fetchTimesheetDetails({ ...routeParams, ...params });

  if (timesheet.value?.period) {
    router.push({
      path: '/manager/myteam/timesheet',
      query: {
        empid: currentEmpId || undefined,
        from: timesheet.value.period.period_start,
        to: timesheet.value.period.period_end,
      },
    });
  }
}

function exportToExcel() {
  const employeeName = selectedEmployee.value?.fullname || 'Employee';
  const fromDate = timesheet.value?.period?.period_start || '';
  const toDate = timesheet.value?.period?.period_end || '';
  const tabName = activeTab.value === 1 ? 'Timesheet' : 'Applications';

  const filename = `${employeeName} - Timesheet Details (${tabName}) ${fromDate}_${toDate}.xlsx`.replace(
    /[\s/\\?%*:|"<>]/g,
    '_'
  );

  const table = document.getElementById('printTable');
  if (table) {
    const workbook = XLSX.utils.table_to_book(table, { sheet: 'Timesheet' });
    XLSX.writeFile(workbook, filename);
  }
}

async function exportToPDF() {
  const table = document.getElementById('printTable');
  if (!table) return;

  isLoading.value = true;
  try {
    const employeeName = selectedEmployee.value?.fullname || 'Employee';
    const fromDate = timesheet.value?.period?.period_start || '';
    const toDate = timesheet.value?.period?.period_end || '';
    const tabName = activeTab.value === 1 ? 'Work_Hours' : 'Applications';
    const filename = `${employeeName} - Timesheet Details (${tabName}) ${fromDate}_${toDate}.pdf`.replace(
      /[\s/\\?%*:|"<>]/g,
      '_'
    );

    const canvas = await html2canvas(table, { scale: 2, useCORS: true });
    const imgData = canvas.toDataURL('image/png');
    const pdf = new jsPDF('l', 'pt', 'a4');
    const pageWidth = pdf.internal.pageSize.getWidth();
    const padding = 20;
    const imgWidth = pageWidth - padding * 2;
    const imgHeight = (canvas.height * imgWidth) / canvas.width;

    pdf.addImage(imgData, 'PNG', padding, 20, imgWidth, imgHeight);
    pdf.save(filename);
  } catch (err) {
    console.error('Failed to export PDF:', err);
  } finally {
    isLoading.value = false;
  }
}

function printTimesheet() {
  if (printContent) {
    printContent('printTable');
  } else {
    window.print();
  }
}

// Auto-select first employee if no empid was passed in URL query
watch(
  () => employees.value,
  (newEmployees) => {
    if (!route.query.empid && newEmployees && newEmployees.length > 0 && !selectedEmployee.value) {
      handleSelectEmployee(newEmployees[0]);
    }
  },
  { immediate: true }
);
</script>

<style scoped>
.print-only {
  display: none !important;
}

@media print {
  .page-content {
    padding: 0 !important;
  }
  :deep(nav),
  :deep(.no-print),
  :deep(button),
  :deep(input),
  :deep(select) {
    display: none !important;
  }
  .print-only,
  .print-only * {
    visibility: visible !important;
    display: block !important;
  }
  .print-only {
    position: absolute;
    left: 0;
    top: 0;
    width: 100%;
  }
}
</style>