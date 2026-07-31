import { ref, computed, watch, onMounted, onUnmounted } from 'vue';
import type {
  NightDiffReportResponse,
  NightDiffRecord,
  NightDiffEmployeeSummary,
  NightDiffDepartmentStat,
  NightDiffReportStats
} from '@/src/types/types.night_differential';
import { useNightDifferentialApi } from '../api/night_differential.api';
import * as XLSX from 'xlsx';

function debounce<T extends (...args: any[]) => any>(fn: T, delay: number) {
  let timer: ReturnType<typeof setTimeout> | null = null;
  const debounced = (...args: Parameters<T>) => {
    if (timer) clearTimeout(timer);
    timer = setTimeout(() => fn(...args), delay);
  };
  debounced.cancel = () => {
    if (timer) clearTimeout(timer);
  };
  return debounced;
}

export interface PaginationState {
  current_page: number;
  last_page: number;
  from: number;
  to: number;
  total: number;
}

export function useNightDifferential() {
  const api = useNightDifferentialApi();

  // ── State ──────────────────────────────────────────────────────────────
  const isLoading = ref(false);
  const activeTab = ref<'logs' | 'employee_summary' | 'department_summary'>('logs');

  const records = ref<NightDiffRecord[]>([]);
  const employeeSummaries = ref<NightDiffEmployeeSummary[]>([]);
  const departmentStats = ref<NightDiffDepartmentStat[]>([]);
  const stats = ref<NightDiffReportStats>({
    total_headcount: 0,
    total_nd_hours: 0,
    regular_nd_hours: 0,
    holiday_nd_hours: 0,
    avg_nd_per_employee: 0,
    processed_nd_hours: 0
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

  // Employee Summaries Pagination (Tab 2)
  const empCurrentPage = ref(1);
  const empPagination = ref<PaginationState>({
    current_page: 1,
    last_page: 1,
    from: 0,
    to: 0,
    total: 0
  });

  // ── Filters ────────────────────────────────────────────────────────────
  const searchQuery = ref('');
  const selectedDepartment = ref('');
  const selectedStatus = ref('');
  const selectedNdType = ref('');
  const selectedPayPeriod = ref<string | number>('');
  const dateFrom = ref('');
  const dateTo = ref('');
  const perPage = ref(15);

  // ── Modal State ────────────────────────────────────────────────────────
  const isDetailModalOpen = ref(false);
  const selectedRecord = ref<NightDiffRecord | null>(null);

  // ── Drag to scroll table state ──────────────────────────────────────────
  const tableContainerRef = ref<HTMLElement | null>(null);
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

  const hasActiveFilters = computed(() => {
    return (
      searchQuery.value !== '' ||
      selectedDepartment.value !== '' ||
      selectedStatus.value !== '' ||
      selectedNdType.value !== '' ||
      selectedPayPeriod.value !== '' ||
      dateFrom.value !== '' ||
      dateTo.value !== ''
    );
  });

  // ── Filtered Records Computation ──────────────────────────────────────
  const filteredRecords = computed(() => {
    return records.value;
  });

  // Filtered Employee Summaries computation
  const filteredEmployeeSummaries = computed(() => {
    return employeeSummaries.value;
  });

  // ── Fetch Report Data ──────────────────────────────────────────────────
  async function fetchReport(page = 1) {
    isLoading.value = true;
    try {
      const response: NightDiffReportResponse = await api.getNightDifferentialReport({
        page,
        per_page: Number(perPage.value) || 15,
        search: searchQuery.value,
        department: selectedDepartment.value,
        status: selectedStatus.value,
        nd_type: selectedNdType.value,
        pay_period: selectedPayPeriod.value,
        date_from: dateFrom.value,
        date_to: dateTo.value
      });

      records.value = response.records.data;
      pagination.value = {
        current_page: response.records.current_page,
        last_page: response.records.last_page,
        from: response.records.from,
        to: response.records.to,
        total: response.records.total
      };

      employeeSummaries.value = response.employee_summaries.data;
      empPagination.value = {
        current_page: response.employee_summaries.current_page,
        last_page: response.employee_summaries.last_page,
        from: response.employee_summaries.from,
        to: response.employee_summaries.to,
        total: response.employee_summaries.total
      };

      departmentStats.value = response.department_stats;
      stats.value = response.stats;
      departmentsList.value = response.departments;
      statusesList.value = response.statuses;
      payPeriodsList.value = response.pay_periods;
    } catch (error) {
      console.error('Failed to fetch Night Differential Report:', error);
    } finally {
      isLoading.value = false;
    }
  }

  const perPageOptions = [
    { value: 10, label: '10 rows per page' },
    { value: 15, label: '15 rows per page' },
    { value: 25, label: '25 rows per page' },
    { value: 50, label: '50 rows per page' },
    { value: 100, label: '100 rows per page' }
  ];

  // Debounced search watcher
  const debouncedFetch = debounce(() => {
    fetchReport(1);
  }, 300);

  watch(searchQuery, () => {
    debouncedFetch();
  });

  watch([selectedDepartment, selectedStatus, selectedNdType, selectedPayPeriod, dateFrom, dateTo, perPage], () => {
    fetchReport(1);
  });

  function resetFilters() {
    searchQuery.value = '';
    selectedDepartment.value = '';
    selectedStatus.value = '';
    selectedNdType.value = '';
    selectedPayPeriod.value = '';
    dateFrom.value = '';
    dateTo.value = '';
    fetchReport(1);
  }

  function changePage(page: number) {
    if (page >= 1 && page <= pagination.value.last_page) {
      fetchReport(page);
    }
  }

  function changeEmpPage(page: number) {
    if (page >= 1 && page <= empPagination.value.last_page) {
      empCurrentPage.value = page;
    }
  }

  // ── Modal Actions ──────────────────────────────────────────────────────
  function openDetailModal(record: NightDiffRecord) {
    selectedRecord.value = record;
    isDetailModalOpen.value = true;
  }

  function closeDetailModal() {
    isDetailModalOpen.value = false;
    selectedRecord.value = null;
  }

  // ── Export to Excel ────────────────────────────────────────────────────
  function exportToExcel() {
    const exportData = filteredRecords.value.map((rec, index) => ({
      '#': index + 1,
      'Employee ID': rec.empid,
      'Full Name': rec.fullname,
      'Department': rec.department,
      'Position': rec.position,
      'Date': rec.date,
      'Shift Schedule': rec.shift,
      'Clock In': rec.clock_in,
      'Clock Out': rec.clock_out,
      'ND Hours': rec.nd_hours,
      'ND Rate Factor': rec.nd_rate_factor,
      'ND Type': rec.nd_type,
      'Payroll Status': rec.payroll_status,
      'Pay Period': rec.pay_period
    }));

    const worksheet = XLSX.utils.json_to_sheet(exportData);
    const workbook = XLSX.utils.book_new();
    XLSX.utils.book_append_sheet(workbook, worksheet, 'Night Differential');

    XLSX.writeFile(
      workbook,
      `Night_Differential_Report_${new Date().toISOString().slice(0, 10)}.xlsx`
    );
  }

  // ── Print Report ───────────────────────────────────────────────────────
  function printReport() {
    window.print();
  }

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
    filteredRecords,
    employeeSummaries,
    filteredEmployeeSummaries,
    departmentStats,
    stats,
    departmentsList,
    statusesList,
    payPeriodsList,
    pagination,
    empPagination,
    searchQuery,
    selectedDepartment,
    selectedStatus,
    selectedNdType,
    selectedPayPeriod,
    dateFrom,
    dateTo,
    perPage,
    perPageOptions,
    hasActiveFilters,
    isDetailModalOpen,
    selectedRecord,
    tableContainerRef,
    startDrag,
    resetFilters,
    changePage,
    changeEmpPage,
    openDetailModal,
    closeDetailModal,
    exportToExcel,
    printReport,
    fetchReport
  };
}
