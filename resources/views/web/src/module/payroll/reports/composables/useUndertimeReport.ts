import { ref, computed, watch, onMounted, onUnmounted } from 'vue';
import type {
  UndertimeRecord,
  UndertimeEmployeeSummary,
  UndertimeDepartmentStat,
  UndertimeReportStats,
  UndertimeReportResponse
} from '@/src/types/types.undertime';
import { useUndertimeApi } from '../api/undertime.api';
import { debounce } from '@/src/utils/debounce';
import * as XLSX from 'xlsx';

export interface PaginationState {
  current_page: number;
  last_page: number;
  from: number;
  to: number;
  total: number;
}

export function useUndertimeReport() {
  const api = useUndertimeApi();

  // ── State ──────────────────────────────────────────────────────────────
  const isLoading = ref(false);
  const activeTab = ref<'logs' | 'employee_summary' | 'department_summary'>('logs');

  const records = ref<UndertimeRecord[]>([]);
  const employeeSummaries = ref<UndertimeEmployeeSummary[]>([]);
  const departmentStats = ref<UndertimeDepartmentStat[]>([]);
  const stats = ref<UndertimeReportStats>({
    total_undertime_count: 0,
    total_employees_undertime: 0,
    total_undertime_minutes: 0,
    total_deduction_hours: 0,
    avg_undertime_minutes_per_employee: 0,
    processed_undertime_count: 0
  });

  const departmentsList = ref<string[]>([]);
  const statusesList = ref<string[]>([]);
  const payPeriodsList = ref<{ id: number; period_label: string }[]>([]);

  // Logs Pagination (Tab 1)
  const pagination = ref<PaginationState>({
    current_page: 1,
    last_page: 1,
    from: 0,
    to: 0,
    total: 0
  });

  // Employee Summary Pagination (Tab 2)
  const empCurrentPage = ref(1);
  const empPagination = ref<PaginationState>({
    current_page: 1,
    last_page: 1,
    from: 0,
    to: 0,
    total: 0
  });

  // Filter Models
  const searchQuery = ref('');
  const selectedDepartment = ref('');
  const selectedStatus = ref('');
  const selectedPayPeriod = ref('');
  const dateFrom = ref('');
  const dateTo = ref('');
  const perPage = ref(15);

  // Modal State
  const isDetailModalOpen = ref(false);
  const selectedRecord = ref<UndertimeRecord | null>(null);

  // Table Container Ref for Drag-to-Scroll
  const tableContainerRef = ref<HTMLElement | null>(null);

  // ── Mouse Drag-to-Scroll Handlers ─────────────────────────────────────
  let isDragging = false;
  let startX = 0;
  let scrollLeft = 0;

  const startDrag = (e: MouseEvent) => {
    if (!tableContainerRef.value) return;
    isDragging = true;
    startX = e.pageX - tableContainerRef.value.offsetLeft;
    scrollLeft = tableContainerRef.value.scrollLeft;

    window.addEventListener('mousemove', onDragging);
    window.addEventListener('mouseup', stopDrag);
  };

  const onDragging = (e: MouseEvent) => {
    if (!isDragging || !tableContainerRef.value) return;
    e.preventDefault();
    const x = e.pageX - tableContainerRef.value.offsetLeft;
    const walk = (x - startX) * 1.5;
    tableContainerRef.value.scrollLeft = scrollLeft - walk;
  };

  const stopDrag = () => {
    isDragging = false;
    window.removeEventListener('mousemove', onDragging);
    window.removeEventListener('mouseup', stopDrag);
  };

  // ── Breadcrumbs ────────────────────────────────────────────────────────
  const breadcrumbs = [
    { label: 'Payroll', link: '/payroll/dashboard' },
    { label: 'Timekeeping Reports', link: '/payroll/timekeeping-reports' },
    { label: 'Undertime Report' }
  ];

  // ── Fetch Data ──────────────────────────────────────────────────────────
  const fetchReport = async (page: number = 1) => {
    isLoading.value = true;
    try {
      const response: UndertimeReportResponse = await api.getUndertimeReport({
        page,
        emp_page: empCurrentPage.value,
        per_page: Number(perPage.value) || 15,
        search: searchQuery.value,
        department: selectedDepartment.value,
        status: selectedStatus.value,
        pay_period: selectedPayPeriod.value,
        date_from: dateFrom.value,
        date_to: dateTo.value
      });

      if (response) {
        records.value = response.records?.data || [];
        pagination.value = {
          current_page: response.records?.current_page || 1,
          last_page: response.records?.last_page || 1,
          from: response.records?.from || 0,
          to: response.records?.to || 0,
          total: response.records?.total || 0
        };

        employeeSummaries.value = response.employee_summaries?.data || [];
        empPagination.value = {
          current_page: response.employee_summaries?.current_page || 1,
          last_page: response.employee_summaries?.last_page || 1,
          from: response.employee_summaries?.from || 0,
          to: response.employee_summaries?.to || 0,
          total: response.employee_summaries?.total || 0
        };

        departmentStats.value = response.department_stats || [];
        stats.value = response.stats || {
          total_undertime_count: 0,
          total_employees_undertime: 0,
          total_undertime_minutes: 0,
          total_deduction_hours: 0,
          avg_undertime_minutes_per_employee: 0,
          processed_undertime_count: 0
        };

        departmentsList.value = response.departments || [];
        statusesList.value = response.statuses || [];
        payPeriodsList.value = response.pay_periods || [];
      }
    } catch (error) {
      console.error('Failed to fetch undertime report:', error);
    } finally {
      isLoading.value = false;
    }
  };

  // ── Debounced Search & Watchers ─────────────────────────────────────────
  const debouncedFetch = debounce(() => {
    fetchReport(1);
  }, 300);

  watch(searchQuery, () => {
    debouncedFetch();
  });

  watch(
    [selectedDepartment, selectedStatus, selectedPayPeriod, dateFrom, dateTo, perPage],
    () => {
      fetchReport(1);
    }
  );

  // ── Pagination Change Handlers ──────────────────────────────────────────
  const changePage = (page: number) => {
    if (page >= 1 && page <= pagination.value.last_page) {
      fetchReport(page);
    }
  };

  const changeEmpPage = (page: number) => {
    if (page >= 1 && page <= empPagination.value.last_page) {
      empCurrentPage.value = page;
      fetchReport(pagination.value.current_page);
    }
  };

  // ── Modal Actions ───────────────────────────────────────────────────────
  const openDetailModal = (record: UndertimeRecord) => {
    selectedRecord.value = record;
    isDetailModalOpen.value = true;
  };

  const closeDetailModal = () => {
    isDetailModalOpen.value = false;
    selectedRecord.value = null;
  };

  // ── Export to Excel ─────────────────────────────────────────────────────
  const exportToExcel = () => {
    let exportData: any[] = [];
    let filename = 'Undertime_Report.xlsx';

    if (activeTab.value === 'logs') {
      filename = 'Undertime_Logs.xlsx';
      exportData = records.value.map((rec) => ({
        'Employee ID': rec.empid,
        'Employee Name': rec.fullname,
        Department: rec.department,
        Position: rec.position,
        Date: rec.date,
        'Clock Out': rec.clock_out,
        'Shift End': rec.shift_end,
        'Undertime Mins': rec.undertime_minutes,
        'Deduction Hrs': rec.undertime_deduction_hrs,
        Shift: rec.shift,
        'Payroll Status': rec.payroll_status,
        'Pay Period': rec.pay_period,
        Remarks: rec.remarks || ''
      }));
    } else if (activeTab.value === 'employee_summary') {
      filename = 'Undertime_Employee_Summaries.xlsx';
      exportData = employeeSummaries.value.map((emp) => ({
        'Employee ID': emp.empid,
        'Employee Name': emp.fullname,
        Department: emp.department,
        Position: emp.position,
        'Undertime Incidents': emp.total_undertime_count,
        'Total Undertime Mins': emp.total_undertime_minutes,
        'Total Deduction Hrs': emp.total_deduction_hrs
      }));
    } else if (activeTab.value === 'department_summary') {
      filename = 'Undertime_Department_Stats.xlsx';
      exportData = departmentStats.value.map((dept) => ({
        Department: dept.department,
        'Affected Staff': dept.total_employees,
        'Total Incidents': dept.total_undertime_count,
        'Total Undertime Mins': dept.total_undertime_minutes,
        'Total Deduction Hrs': dept.total_deduction_hrs
      }));
    }

    const worksheet = XLSX.utils.json_to_sheet(exportData);
    const workbook = XLSX.utils.book_new();
    XLSX.utils.book_append_sheet(workbook, worksheet, 'Report');
    XLSX.writeFile(workbook, filename);
  };

  // ── Print Support ───────────────────────────────────────────────────────
  const printReport = () => {
    window.print();
  };

  // ── Lifecycle Hooks ─────────────────────────────────────────────────────
  onMounted(() => {
    fetchReport();
  });

  onUnmounted(() => {
    debouncedFetch.cancel();
    stopDrag();
  });

  return {
    isLoading,
    activeTab,
    records,
    employeeSummaries,
    departmentStats,
    stats,
    departmentsList,
    statusesList,
    payPeriodsList,
    pagination,
    empCurrentPage,
    empPagination,
    searchQuery,
    selectedDepartment,
    selectedStatus,
    selectedPayPeriod,
    dateFrom,
    dateTo,
    perPage,
    isDetailModalOpen,
    selectedRecord,
    tableContainerRef,
    startDrag,
    breadcrumbs,
    fetchReport,
    changePage,
    changeEmpPage,
    openDetailModal,
    closeDetailModal,
    exportToExcel,
    printReport
  };
}
