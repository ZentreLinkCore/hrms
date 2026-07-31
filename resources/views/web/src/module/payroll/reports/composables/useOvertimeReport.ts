import { ref, computed, watch, onMounted, onUnmounted } from 'vue';
import type {
  OvertimeReportResponse,
  OvertimeRecord,
  OvertimeEmployeeSummary,
  OvertimeDepartmentStat,
  OvertimeReportStats
} from '@/src/types/types.overtime_report';
import { useOvertimeReportApi } from '../api/overtime_report.api';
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

export function useOvertimeReport() {
  const api = useOvertimeReportApi();

  // ── State ──────────────────────────────────────────────────────────────
  const isLoading = ref(false);
  const activeTab = ref<'logs' | 'employee_summary' | 'department_summary'>('logs');

  const records = ref<OvertimeRecord[]>([]);
  const employeeSummaries = ref<OvertimeEmployeeSummary[]>([]);
  const departmentStats = ref<OvertimeDepartmentStat[]>([]);
  const stats = ref<OvertimeReportStats>({
    total_applications: 0,
    total_ot_hours: 0,
    approved_ot_hours: 0,
    pending_ot_hours: 0,
    avg_ot_per_employee: 0,
    active_employees_on_ot: 0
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

  // Employee Balances Pagination (Tab 2)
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
  const selectedPayPeriod = ref<string | number>('');
  const dateFrom = ref('');
  const dateTo = ref('');
  const perPage = ref(15);

  // ── Modal State ────────────────────────────────────────────────────────
  const isDetailModalOpen = ref(false);
  const selectedRecord = ref<OvertimeRecord | null>(null);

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
      selectedPayPeriod.value !== '' ||
      dateFrom.value !== '' ||
      dateTo.value !== ''
    );
  });

  // ── Client-side Filtered Records ───────────────────────────────────────
  const filteredRecords = computed(() => {
    return records.value.filter(rec => {
      const q = searchQuery.value.trim().toLowerCase();
      const matchesSearch =
        !q ||
        rec.empid.toLowerCase().includes(q) ||
        rec.fullname.toLowerCase().includes(q) ||
        rec.docnumber.toLowerCase().includes(q) ||
        rec.department.toLowerCase().includes(q) ||
        rec.remarks.toLowerCase().includes(q);

      const matchesDept =
        !selectedDepartment.value ||
        selectedDepartment.value === 'All Departments' ||
        rec.department === selectedDepartment.value;

      const matchesStatus =
        !selectedStatus.value ||
        selectedStatus.value === 'All Statuses' ||
        rec.approval_status === selectedStatus.value;

      return matchesSearch && matchesDept && matchesStatus;
    });
  });

  const filteredEmployeeSummaries = computed(() => {
    return employeeSummaries.value;
  });

  // ── Data Fetching ──────────────────────────────────────────────────────
  async function fetchReport(page = 1) {
    isLoading.value = true;
    try {
      const res: OvertimeReportResponse = await api.getOvertimeReport({
        search: searchQuery.value || undefined,
        department: selectedDepartment.value || undefined,
        status: selectedStatus.value || undefined,
        pay_period: selectedPayPeriod.value || undefined,
        date_from: dateFrom.value || undefined,
        date_to: dateTo.value || undefined,
        page,
        emp_page: empCurrentPage.value,
        per_page: perPage.value
      });

      records.value = res.records.data;
      employeeSummaries.value = res.employee_summaries.data;
      departmentStats.value = res.department_stats;
      stats.value = res.stats;
      departmentsList.value = res.departments;
      statusesList.value = res.statuses;
      payPeriodsList.value = res.pay_periods;

      pagination.value = {
        current_page: res.records.current_page,
        last_page: res.records.last_page,
        from: res.records.from,
        to: res.records.to,
        total: res.records.total
      };

      empPagination.value = {
        current_page: res.employee_summaries.current_page,
        last_page: res.employee_summaries.last_page,
        from: res.employee_summaries.from,
        to: res.employee_summaries.to,
        total: res.employee_summaries.total
      };
    } catch (err) {
      console.error('[useOvertimeReport] fetchReport error:', err);
    } finally {
      isLoading.value = false;
    }
  }

  // ── Debounced Search ───────────────────────────────────────────────────
  const debouncedSearch = debounce(() => {
    empCurrentPage.value = 1;
    fetchReport(1);
  }, 300);

  watch(searchQuery, () => debouncedSearch());
  watch([selectedDepartment, selectedStatus, selectedPayPeriod, dateFrom, dateTo, perPage], () => {
    empCurrentPage.value = 1;
    fetchReport(1);
  });

  // ── Methods ────────────────────────────────────────────────────────────
  function resetFilters() {
    searchQuery.value = '';
    selectedDepartment.value = '';
    selectedStatus.value = '';
    selectedPayPeriod.value = '';
    dateFrom.value = '';
    dateTo.value = '';
    empCurrentPage.value = 1;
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
      fetchReport(pagination.value.current_page);
    }
  }

  function openDetailModal(record: OvertimeRecord) {
    selectedRecord.value = record;
    isDetailModalOpen.value = true;
  }

  function closeDetailModal() {
    isDetailModalOpen.value = false;
    selectedRecord.value = null;
  }

  // ── Export & Print ─────────────────────────────────────────────────────
  function exportToExcel() {
    const exportRows = filteredRecords.value.map(rec => ({
      'Doc Number': rec.docnumber,
      'Employee ID': rec.empid,
      'Employee Name': rec.fullname,
      Department: rec.department,
      Position: rec.position,
      Date: rec.date,
      Shift: rec.shift,
      'Start Time': rec.stime,
      'End Time': rec.etime,
      'Planned Hrs': rec.planhrs,
      'Approved OT Hrs': rec.hrs,
      Status: rec.approval_status,
      'Pay Period': rec.pay_period,
      Remarks: rec.remarks
    }));

    const ws = XLSX.utils.json_to_sheet(exportRows);
    const wb = XLSX.utils.book_new();
    XLSX.utils.book_append_sheet(wb, ws, 'Overtime Report');
    XLSX.writeFile(wb, `Overtime_Report_${new Date().toISOString().slice(0, 10)}.xlsx`);
  }

  function printReport() {
    window.print();
  }

  // ── Lifecycle ─────────────────────────────────────────────────────────
  onMounted(() => {
    fetchReport(1);
  });

  onUnmounted(() => {
    debouncedSearch.cancel();
    stopDrag();
  });

  return {
    isLoading,
    activeTab,
    records,
    filteredRecords,
    employeeSummaries,
    filteredEmployeeSummaries,
    empPagination,
    changeEmpPage,
    departmentStats,
    stats,
    departmentsList,
    statusesList,
    payPeriodsList,
    pagination,
    searchQuery,
    selectedDepartment,
    selectedStatus,
    selectedPayPeriod,
    dateFrom,
    dateTo,
    perPage,
    hasActiveFilters,
    isDetailModalOpen,
    selectedRecord,
    tableContainerRef,
    startDrag,
    fetchReport,
    resetFilters,
    changePage,
    openDetailModal,
    closeDetailModal,
    exportToExcel,
    printReport
  };
}
