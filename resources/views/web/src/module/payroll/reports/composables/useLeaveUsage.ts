import { ref, computed, watch, onMounted, onUnmounted } from 'vue';
import type {
  LeaveUsageResponse,
  LeaveUsageRecord,
  LeaveUsageSummaryByEmployee,
  LeaveTypeUsageStat,
  LeaveUsageStats
} from '@/src/types/types.leave_usage';
import { useLeaveUsageApi } from '../api/leave_usage.api';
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

export function useLeaveUsage() {
  const api = useLeaveUsageApi();

  // ── State ──────────────────────────────────────────────────────────────
  const isLoading = ref(false);
  const activeTab = ref<'logs' | 'employee_summary' | 'type_summary'>('logs');

  const records = ref<LeaveUsageRecord[]>([]);
  const employeeSummaries = ref<LeaveUsageSummaryByEmployee[]>([]);
  const typeStats = ref<LeaveTypeUsageStat[]>([]);
  const stats = ref<LeaveUsageStats>({
    total_applications: 0,
    total_days_used: 0,
    total_paid_days: 0,
    total_unpaid_days: 0,
    avg_remaining_balance: 0,
    active_employees_on_leave: 0
  });

  const departmentsList = ref<string[]>([]);
  const leaveTypesList = ref<string[]>([]);
  const payPeriodsList = ref<{ id: number; period_label: string }[]>([]);

  // Logs Pagination (Tab 1)
  const pagination = ref<PaginationState>({
    current_page: 1,
    last_page: 1,
    from: 0,
    to: 0,
    total: 0
  });

  // Employee Balances Backend Pagination (Tab 2)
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
  const selectedLeaveType = ref('');
  const selectedStatus = ref('');
  const selectedPayPeriod = ref<string | number>('');
  const dateFrom = ref('');
  const dateTo = ref('');
  const perPage = ref(15);

  // ── Modal State ────────────────────────────────────────────────────────
  const isDetailModalOpen = ref(false);
  const selectedRecord = ref<LeaveUsageRecord | null>(null);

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
      selectedLeaveType.value !== '' ||
      selectedStatus.value !== '' ||
      selectedPayPeriod.value !== '' ||
      dateFrom.value !== '' ||
      dateTo.value !== ''
    );
  });

  const resetFilters = () => {
    searchQuery.value = '';
    selectedDepartment.value = '';
    selectedLeaveType.value = '';
    selectedStatus.value = '';
    selectedPayPeriod.value = '';
    dateFrom.value = '';
    dateTo.value = '';
  };

  // ── Breadcrumbs ────────────────────────────────────────────────────────
  const breadcrumbs = computed(() => [
    { label: 'Payroll', name: 'Payroll', link: '/payroll/dashboard' },
    { label: 'Timekeeping Reports', name: 'Timekeeping Reports', link: '/payroll/timekeeping-reports' },
    { label: 'Leave Usage', name: 'Leave Usage', link: '/payroll/timekeeping-reports/leave-usage' }
  ]);

  // Client-side Filtered Records (Fallback / Local Reactive Filter)
  const filteredRecords = computed(() => {
    return records.value;
  });

  const filteredEmployeeSummaries = computed(() => {
    return employeeSummaries.value;
  });

  // ── Data Fetching ──────────────────────────────────────────────────────
  const fetchReportData = async () => {
    isLoading.value = true;
    try {
      const selectedPeriodObj = payPeriodsList.value.find(p => p.period_label === selectedPayPeriod.value);
      const params: Record<string, any> = {
        search: searchQuery.value || undefined,
        department: selectedDepartment.value || undefined,
        leave_type: selectedLeaveType.value || undefined,
        status: selectedStatus.value || undefined,
        pay_period: selectedPeriodObj ? selectedPeriodObj.id : (typeof selectedPayPeriod.value === 'number' ? selectedPayPeriod.value : undefined),
        date_from: dateFrom.value || undefined,
        date_to: dateTo.value || undefined,
        page: pagination.value.current_page,
        emp_page: empCurrentPage.value,
        per_page: perPage.value
      };

      const res: LeaveUsageResponse = await api.getLeaveUsage(params);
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

        typeStats.value = res.type_stats || [];
        stats.value = res.stats || {
          total_applications: 0,
          total_days_used: 0,
          total_paid_days: 0,
          total_unpaid_days: 0,
          avg_remaining_balance: 0,
          active_employees_on_leave: 0
        };

        if (res.departments && res.departments.length > 0) {
          departmentsList.value = res.departments;
        }
        if (res.leave_types && res.leave_types.length > 0) {
          leaveTypesList.value = res.leave_types;
        }
        if (res.pay_periods && res.pay_periods.length > 0) {
          payPeriodsList.value = res.pay_periods;
        }
      }
    } catch (err) {
      console.error('Failed to load Leave Usage Report Data:', err);
    } finally {
      isLoading.value = false;
    }
  };

  const debouncedFetch = debounce(() => {
    pagination.value.current_page = 1;
    empCurrentPage.value = 1;
    fetchReportData();
  }, 300);

  watch([searchQuery, selectedDepartment, selectedLeaveType, selectedStatus, selectedPayPeriod, dateFrom, dateTo, perPage], () => {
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
  const openDetailModal = (record: LeaveUsageRecord) => {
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
      'Doc Number': row.docnumber,
      'Employee ID': row.empid,
      'Employee Name': row.fullname,
      'Department': row.department,
      'Position': row.position,
      'Leave Type': row.leavetype_name,
      'Alias': row.leavetype_alias,
      'Date From': row.date_from,
      'Date To': row.date_to,
      'Days Used': row.days,
      'Is Paid': row.is_paid ? 'Paid' : 'Unpaid',
      'Payroll Status': row.payroll_status,
      'Pay Period': row.pay_period,
      'Reason': row.reason
    }));

    const worksheet = XLSX.utils.json_to_sheet(dataToExport);
    const workbook = XLSX.utils.book_new();
    XLSX.utils.book_append_sheet(workbook, worksheet, 'Leave Usage');
    XLSX.writeFile(workbook, `Leave_Usage_Report_${new Date().toISOString().slice(0, 10)}.xlsx`);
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
    filteredRecords,
    employeeSummaries,
    filteredEmployeeSummaries,
    typeStats,
    stats,
    departmentsList,
    leaveTypesList,
    payPeriodsList,
    pagination,
    empPagination,
    searchQuery,
    selectedDepartment,
    selectedLeaveType,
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
    resetFilters,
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
