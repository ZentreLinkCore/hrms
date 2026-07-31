import { ref, computed, watch, onMounted, onUnmounted } from 'vue';
import type {
  AbsencesReportResponse,
  AbsenceRecord,
  AbsenceEmployeeSummary,
  AbsenceDepartmentStat,
  AbsenceReportStats
} from '@/src/types/types.absences';
import { useAbsencesApi } from '../api/absences.api';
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

export function useAbsencesReport() {
  const api = useAbsencesApi();

  // ── State ──────────────────────────────────────────────────────────────
  const isLoading = ref(false);
  const activeTab = ref<'logs' | 'employee_summary' | 'department_summary'>('logs');

  const records = ref<AbsenceRecord[]>([]);
  const employeeSummaries = ref<AbsenceEmployeeSummary[]>([]);
  const departmentStats = ref<AbsenceDepartmentStat[]>([]);
  const stats = ref<AbsenceReportStats>({
    total_absences_count: 0,
    total_employees_absent: 0,
    unexcused_absences_count: 0,
    total_deducted_hours: 0,
    processed_absences_count: 0
  });

  const departmentsList = ref<string[]>([]);
  const absenceTypesList = ref<string[]>([]);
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
  const selectedAbsenceType = ref('');
  const selectedStatus = ref('');
  const selectedPayPeriod = ref<string | number>('');
  const dateFrom = ref('');
  const dateTo = ref('');
  const perPage = ref(15);

  // ── Modal State ────────────────────────────────────────────────────────
  const isDetailModalOpen = ref(false);
  const selectedRecord = ref<AbsenceRecord | null>(null);

  // ── Drag to scroll table state ──────────────────────────────────────────
  const tableContainerRef = ref<HTMLElement | null>(null);
  let isDragging = false;
  let startX = 0;
  let scrollLeft = 0;

  function startDrag(e: MouseEvent) {
    if (!tableContainerRef.value) return;
    isDragging = true;
    startX = e.pageX - tableContainerRef.value.offsetLeft;
    scrollLeft = tableContainerRef.value.scrollLeft;

    window.addEventListener('mousemove', onDrag);
    window.addEventListener('mouseup', stopDrag);
  }

  function onDrag(e: MouseEvent) {
    if (!isDragging || !tableContainerRef.value) return;
    e.preventDefault();
    const x = e.pageX - tableContainerRef.value.offsetLeft;
    const walk = (x - startX) * 1.5;
    tableContainerRef.value.scrollLeft = scrollLeft - walk;
  }

  function stopDrag() {
    isDragging = false;
    window.removeEventListener('mousemove', onDrag);
    window.removeEventListener('mouseup', stopDrag);
  }

  // ── Active Filters Checker ─────────────────────────────────────────────
  const hasActiveFilters = computed(() => {
    return (
      searchQuery.value.trim() !== '' ||
      selectedDepartment.value !== '' ||
      selectedAbsenceType.value !== '' ||
      selectedStatus.value !== '' ||
      selectedPayPeriod.value !== '' ||
      dateFrom.value !== '' ||
      dateTo.value !== ''
    );
  });

  // ── Client-side Records Returns ────────────────────────────────────────
  const filteredRecords = computed(() => {
    return records.value;
  });

  const filteredEmployeeSummaries = computed(() => {
    return employeeSummaries.value;
  });

  // ── Data Fetching ──────────────────────────────────────────────────────
  async function fetchReport(page = 1) {
    isLoading.value = true;
    try {
      const res: AbsencesReportResponse = await api.getAbsencesReport({
        search: searchQuery.value || undefined,
        department: selectedDepartment.value || undefined,
        absence_type: selectedAbsenceType.value || undefined,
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
      absenceTypesList.value = res.absence_types;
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
      console.error('[useAbsencesReport] fetchReport error:', err);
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

  watch(
    [selectedDepartment, selectedAbsenceType, selectedStatus, selectedPayPeriod, dateFrom, dateTo, perPage],
    () => {
      empCurrentPage.value = 1;
      fetchReport(1);
    }
  );

  // ── Methods ────────────────────────────────────────────────────────────
  function resetFilters() {
    searchQuery.value = '';
    selectedDepartment.value = '';
    selectedAbsenceType.value = '';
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

  function openDetailModal(rec: AbsenceRecord) {
    selectedRecord.value = rec;
    isDetailModalOpen.value = true;
  }

  function closeDetailModal() {
    isDetailModalOpen.value = false;
    selectedRecord.value = null;
  }

  function exportToExcel() {
    const exportData = records.value.map((rec) => ({
      'Employee ID': rec.empid,
      'Full Name': rec.fullname,
      'Department': rec.department,
      'Position': rec.position,
      'Attendance Date': rec.date,
      'Absence Type': rec.absence_type,
      'Shift Schedule': rec.shift,
      'Deduction (Hrs)': rec.deduction_hrs,
      'Payroll Status': rec.payroll_status,
      'Pay Period': rec.pay_period,
      'Remarks': rec.remarks
    }));

    const worksheet = XLSX.utils.json_to_sheet(exportData);
    const workbook = XLSX.utils.book_new();
    XLSX.utils.book_append_sheet(workbook, worksheet, 'Absence Logs');
    XLSX.writeFile(workbook, `Absences_Report_${new Date().toISOString().slice(0, 10)}.xlsx`);
  }

  function printReport() {
    window.print();
  }

  onMounted(() => {
    fetchReport(1);
  });

  onUnmounted(() => {
    debouncedSearch.cancel();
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
    absenceTypesList,
    statusesList,
    payPeriodsList,
    pagination,
    searchQuery,
    selectedDepartment,
    selectedAbsenceType,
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
