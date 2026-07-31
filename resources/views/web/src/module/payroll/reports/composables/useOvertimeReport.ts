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
    total_ot_count: 0,
    total_employees_ot: 0,
    total_ot_hours: 0,
    avg_ot_hours_per_employee: 0,
    processed_ot_count: 0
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

  // ── Breadcrumbs ────────────────────────────────────────────────────────
  const breadcrumbs = computed(() => [
    { label: 'Payroll', name: 'Payroll', link: '/payroll/dashboard' },
    { label: 'Timekeeping Reports', name: 'Timekeeping Reports', link: '/payroll/timekeeping-reports' },
    { label: 'Overtime Report', name: 'Overtime Report', link: '/payroll/timekeeping-reports/overtime' }
  ]);

  // ── Data Fetching ──────────────────────────────────────────────────────
  const fetchReportData = async () => {
    isLoading.value = true;
    try {
      const selectedPeriodObj = payPeriodsList.value.find(p => p.period_label === selectedPayPeriod.value);
      const params: Record<string, any> = {
        search: searchQuery.value || undefined,
        department: selectedDepartment.value || undefined,
        status: selectedStatus.value || undefined,
        pay_period: selectedPeriodObj ? selectedPeriodObj.id : (typeof selectedPayPeriod.value === 'number' ? selectedPayPeriod.value : undefined),
        date_from: dateFrom.value || undefined,
        date_to: dateTo.value || undefined,
        page: pagination.value.current_page,
        emp_page: empCurrentPage.value,
        per_page: perPage.value
      };

      const res: OvertimeReportResponse = await api.getOvertimeReport(params);
      if (res) {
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
          total_ot_count: 0,
          total_employees_ot: 0,
          total_ot_hours: 0,
          avg_ot_hours_per_employee: 0,
          processed_ot_count: 0
        };

        if (res.departments && res.departments.length > 0) {
          departmentsList.value = res.departments;
        }
        if (res.statuses && res.statuses.length > 0) {
          statusesList.value = res.statuses;
        }
        if (res.pay_periods && res.pay_periods.length > 0) {
          payPeriodsList.value = res.pay_periods;
        }
      }
    } catch (err) {
      console.error('Failed to load Overtime Report Data:', err);
    } finally {
      isLoading.value = false;
    }
  };

  const debouncedFetch = debounce(() => {
    pagination.value.current_page = 1;
    empCurrentPage.value = 1;
    fetchReportData();
  }, 300);

  watch([searchQuery, selectedDepartment, selectedStatus, selectedPayPeriod, dateFrom, dateTo, perPage], () => {
    debouncedFetch();
  });

  const changePage = (newPage: number) => {
    if (newPage >= 1 && newPage <= pagination.value.last_page) {
      pagination.value.current_page = newPage;
      fetchReportData();
    }
  };

  const changeEmpPage = (newPage: number) => {
    if (newPage >= 1 && newPage <= empPagination.value.last_page) {
      empCurrentPage.value = newPage;
      fetchReportData();
    }
  };

  // ── Modal Actions ──────────────────────────────────────────────────────
  const openDetailModal = (record: OvertimeRecord) => {
    selectedRecord.value = record;
    isDetailModalOpen.value = true;
  };

  const closeDetailModal = () => {
    isDetailModalOpen.value = false;
    selectedRecord.value = null;
  };

  // ── Export to Excel ────────────────────────────────────────────────────
  const exportToExcel = () => {
    if (records.value.length === 0) return;

    const dataToExport = records.value.map(row => ({
      'Employee ID': row.empid,
      'Employee Name': row.fullname,
      'Department': row.department,
      'Position': row.position,
      'Date': row.date,
      'Time Range': row.time_range,
      'OT Hours': row.ot_hours,
      'Shift': row.shift,
      'Payroll Status': row.payroll_status,
      'Pay Period': row.pay_period,
      'Remarks': row.remarks
    }));

    const worksheet = XLSX.utils.json_to_sheet(dataToExport);
    const workbook = XLSX.utils.book_new();
    XLSX.utils.book_append_sheet(workbook, worksheet, 'Overtime Report');
    XLSX.writeFile(workbook, `Overtime_Report_${new Date().toISOString().slice(0, 10)}.xlsx`);
  };

  // ── Print Report ───────────────────────────────────────────────────────
  const printReport = () => {
    window.print();
  };

  onMounted(() => {
    fetchReportData();
  });

  onUnmounted(() => {
    stopDrag();
    debouncedFetch.cancel();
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
    fetchReportData,
    changePage,
    changeEmpPage,
    openDetailModal,
    closeDetailModal,
    exportToExcel,
    printReport
  };
}
