import { ref, computed, watch, onMounted, onUnmounted } from 'vue';
import type {
  TardinessReportResponse,
  TardinessRecord,
  TardinessEmployeeSummary,
  TardinessDepartmentStat,
  TardinessReportStats
} from '@/src/types/types.tardiness';
import { useTardinessApi } from '../api/tardiness.api';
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

export function useTardinessReport() {
  const api = useTardinessApi();

  // ── State ──────────────────────────────────────────────────────────────
  const isLoading = ref(false);
  const activeTab = ref<'logs' | 'employee_summary' | 'department_summary'>('logs');

  const records = ref<TardinessRecord[]>([]);
  const employeeSummaries = ref<TardinessEmployeeSummary[]>([]);
  const departmentStats = ref<TardinessDepartmentStat[]>([]);
  const stats = ref<TardinessReportStats>({
    total_tardiness_count: 0,
    total_employees_tardy: 0,
    total_late_minutes: 0,
    total_deduction_hours: 0,
    avg_late_minutes_per_employee: 0,
    processed_tardiness_count: 0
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
  const selectedPayPeriod = ref<string | number>('');
  const dateFrom = ref('');
  const dateTo = ref('');
  const perPage = ref(15);

  // ── Modal State ────────────────────────────────────────────────────────
  const isDetailModalOpen = ref(false);
  const selectedRecord = ref<TardinessRecord | null>(null);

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
    window.addEventListener('mousemove', onDrag);
    window.addEventListener('mouseup', stopDrag);
  };

  const onDrag = (e: MouseEvent) => {
    if (!isDragging || !tableContainerRef.value) return;
    e.preventDefault();
    const x = e.pageX - tableContainerRef.value.offsetLeft;
    const walk = (x - startX) * 1.5;
    tableContainerRef.value.scrollLeft = scrollLeft - walk;
  };

  const stopDrag = () => {
    isDragging = false;
    window.removeEventListener('mousemove', onDrag);
    window.removeEventListener('mouseup', stopDrag);
  };

  // ── Breadcrumbs ────────────────────────────────────────────────────────
  const breadcrumbs = [
    { label: 'Payroll', link: '/payroll/dashboard' },
    { label: 'Timekeeping Reports', link: '/payroll/timekeeping-reports' },
    { label: 'Tardiness Report' }
  ];

  // ── Fetch Data ──────────────────────────────────────────────────────────
  const fetchReport = async (page: number = 1) => {
    isLoading.value = true;
    try {
      const params: Record<string, any> = {
        page,
        emp_page: empCurrentPage.value,
        per_page: perPage.value
      };

      if (searchQuery.value) params.search = searchQuery.value;
      if (selectedDepartment.value && selectedDepartment.value !== 'All Departments') {
        params.department = selectedDepartment.value;
      }
      if (selectedStatus.value && selectedStatus.value !== 'All Statuses') {
        params.status = selectedStatus.value;
      }
      if (selectedPayPeriod.value) params.pay_period = selectedPayPeriod.value;
      if (dateFrom.value) params.date_from = dateFrom.value;
      if (dateTo.value) params.date_to = dateTo.value;

      const res: TardinessReportResponse = await api.getTardinessReport(params);

      records.value = res.records?.data || [];
      pagination.value = {
        current_page: res.records?.current_page || 1,
        last_page: res.records?.last_page || 1,
        from: res.records?.from || 0,
        to: res.records?.to || 0,
        total: res.records?.total || 0
      };

      employeeSummaries.value = res.employee_summaries?.data || [];
      empPagination.value = {
        current_page: res.employee_summaries?.current_page || 1,
        last_page: res.employee_summaries?.last_page || 1,
        from: res.employee_summaries?.from || 0,
        to: res.employee_summaries?.to || 0,
        total: res.employee_summaries?.total || 0
      };

      departmentStats.value = res.department_stats || [];
      stats.value = res.stats || {
        total_tardiness_count: 0,
        total_employees_tardy: 0,
        total_late_minutes: 0,
        total_deduction_hours: 0,
        avg_late_minutes_per_employee: 0,
        processed_tardiness_count: 0
      };

      if (res.departments) departmentsList.value = res.departments;
      if (res.statuses) statusesList.value = res.statuses;
      if (res.pay_periods) payPeriodsList.value = res.pay_periods;
    } catch (err) {
      console.error('Error fetching Tardiness Report:', err);
    } finally {
      isLoading.value = false;
    }
  };

  const debouncedFetch = debounce(() => {
    fetchReport(1);
  }, 350);

  // Watchers
  watch(searchQuery, () => debouncedFetch());
  watch([selectedDepartment, selectedStatus, selectedPayPeriod, dateFrom, dateTo, perPage], () => {
    fetchReport(1);
  });

  const changePage = (newPage: number) => {
    if (newPage >= 1 && newPage <= pagination.value.last_page) {
      fetchReport(newPage);
    }
  };

  const changeEmpPage = (newPage: number) => {
    if (newPage >= 1 && newPage <= empPagination.value.last_page) {
      empCurrentPage.value = newPage;
      fetchReport(pagination.value.current_page);
    }
  };

  const openDetailModal = (record: TardinessRecord) => {
    selectedRecord.value = record;
    isDetailModalOpen.value = true;
  };

  const closeDetailModal = () => {
    isDetailModalOpen.value = false;
    selectedRecord.value = null;
  };

  const exportToExcel = () => {
    const dataToExport = records.value.map((rec) => ({
      'Employee ID': rec.empid,
      'Employee Name': rec.fullname,
      Department: rec.department,
      Position: rec.position,
      Date: rec.date,
      'Clock In': rec.clock_in,
      'Shift Start': rec.shift_start,
      'Late (Mins)': rec.late_minutes,
      'Deduction (Hrs)': rec.late_deduction_hrs,
      Shift: rec.shift,
      'Payroll Status': rec.payroll_status,
      'Pay Period': rec.pay_period,
      Remarks: rec.remarks || ''
    }));

    const worksheet = XLSX.utils.json_to_sheet(dataToExport);
    const workbook = XLSX.utils.book_new();
    XLSX.utils.book_append_sheet(workbook, worksheet, 'Tardiness Report');
    XLSX.writeFile(workbook, `Tardiness_Report_${new Date().toISOString().slice(0, 10)}.xlsx`);
  };

  const printReport = () => {
    window.print();
  };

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
