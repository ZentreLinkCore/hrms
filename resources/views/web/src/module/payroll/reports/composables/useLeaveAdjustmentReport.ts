import { ref, computed, watch, onMounted, onUnmounted } from 'vue';
import type {
  LeaveAdjustmentRecord,
  LeaveAdjustmentEmployeeSummary,
  LeaveAdjustmentDepartmentStat,
  LeaveAdjustmentReportStats,
  LeaveAdjustmentReportResponse
} from '@/src/types/types.leave_adjustment';
import { useLeaveAdjustmentApi } from '../api/leave_adjustment.api';
import { debounce } from '@/src/utils/debounce';
import * as XLSX from 'xlsx';

export interface PaginationState {
  current_page: number;
  last_page: number;
  from: number;
  to: number;
  total: number;
}

export function useLeaveAdjustmentReport() {
  const api = useLeaveAdjustmentApi();

  // ── State ──────────────────────────────────────────────────────────────
  const isLoading = ref(false);
  const activeTab = ref<'logs' | 'employee_summary' | 'dept_summary'>('logs');

  const records = ref<LeaveAdjustmentRecord[]>([]);
  const employeeSummaries = ref<LeaveAdjustmentEmployeeSummary[]>([]);
  const departmentStats = ref<LeaveAdjustmentDepartmentStat[]>([]);
  const stats = ref<LeaveAdjustmentReportStats>({
    total_requests: 0,
    total_approved: 0,
    total_pending: 0,
    total_disapproved: 0,
    total_approved_days: 0,
    unique_employees_count: 0,
    processed_payroll_count: 0
  });

  const departmentsList = ref<string[]>([]);
  const leaveTypesList = ref<string[]>([]);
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

  // ── Filters ────────────────────────────────────────────────────────────
  const searchQuery = ref('');
  const selectedDepartment = ref('');
  const selectedLeaveType = ref('');
  const selectedStatus = ref('');
  const selectedPayrollStatus = ref('');
  const selectedPayPeriod = ref<string | number>('');
  const dateFrom = ref('');
  const dateTo = ref('');
  const perPage = ref(15);

  // ── Modal State ────────────────────────────────────────────────────────
  const isDetailModalOpen = ref(false);
  const selectedRecord = ref<LeaveAdjustmentRecord | null>(null);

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

  // ── API Fetching ───────────────────────────────────────────────────────
  const fetchReportData = async () => {
    isLoading.value = true;
    try {
      const res: LeaveAdjustmentReportResponse = await api.getLeaveAdjustmentReport({
        search: searchQuery.value,
        department: selectedDepartment.value,
        leave_type: selectedLeaveType.value,
        status: selectedStatus.value,
        payroll_status: selectedPayrollStatus.value,
        pay_period: selectedPayPeriod.value,
        date_from: dateFrom.value,
        date_to: dateTo.value,
        page: pagination.value.current_page,
        per_page: perPage.value
      });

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
        total_requests: 0,
        total_approved: 0,
        total_pending: 0,
        total_disapproved: 0,
        total_approved_days: 0,
        unique_employees_count: 0,
        processed_payroll_count: 0
      };

      if (res.departments && res.departments.length > 0) {
        departmentsList.value = res.departments;
      }
      if (res.leave_types && res.leave_types.length > 0) {
        leaveTypesList.value = res.leave_types;
      }
      if (res.statuses && res.statuses.length > 0) {
        statusesList.value = res.statuses;
      }
      if (res.pay_periods && res.pay_periods.length > 0) {
        payPeriodsList.value = res.pay_periods;
      }
    } catch (err) {
      console.error('Error fetching Leave Application Adjustment report:', err);
    } finally {
      isLoading.value = false;
    }
  };

  // ── Debounced Search ───────────────────────────────────────────────────
  const debouncedFetch = debounce(() => {
    pagination.value.current_page = 1;
    fetchReportData();
  }, 300);

  watch(searchQuery, () => {
    debouncedFetch();
  });

  watch(
    [selectedDepartment, selectedLeaveType, selectedStatus, selectedPayrollStatus, selectedPayPeriod, dateFrom, dateTo, perPage],
    () => {
      pagination.value.current_page = 1;
      fetchReportData();
    }
  );

  // ── Client-side Filtered Records (for rapid design feedback) ──────────
  const filteredRecords = computed(() => {
    return records.value.filter((rec) => {
      const q = searchQuery.value.trim().toLowerCase();
      const matchesSearch =
        !q ||
        rec.fullname.toLowerCase().includes(q) ||
        rec.empid.toLowerCase().includes(q) ||
        rec.docnumber.toLowerCase().includes(q) ||
        rec.department.toLowerCase().includes(q) ||
        rec.leave_name.toLowerCase().includes(q) ||
        rec.remarks.toLowerCase().includes(q);

      const matchesDept = !selectedDepartment.value || rec.department === selectedDepartment.value;
      const matchesType = !selectedLeaveType.value || rec.leave_name === selectedLeaveType.value;
      const matchesStatus = !selectedStatus.value || rec.status_label === selectedStatus.value;
      const matchesPayroll = !selectedPayrollStatus.value || rec.payroll_status === selectedPayrollStatus.value;
      const matchesPeriod = !selectedPayPeriod.value || String(rec.idpayperiod) === String(selectedPayPeriod.value);

      let matchesDate = true;
      if (dateFrom.value && rec.date < dateFrom.value) matchesDate = false;
      if (dateTo.value && rec.date > dateTo.value) matchesDate = false;

      return matchesSearch && matchesDept && matchesType && matchesStatus && matchesPayroll && matchesPeriod && matchesDate;
    });
  });

  const filteredEmployeeSummaries = computed(() => {
    return employeeSummaries.value.filter((emp) => {
      const q = searchQuery.value.trim().toLowerCase();
      const matchesSearch =
        !q ||
        emp.fullname.toLowerCase().includes(q) ||
        emp.empid.toLowerCase().includes(q) ||
        emp.department.toLowerCase().includes(q);
      const matchesDept = !selectedDepartment.value || emp.department === selectedDepartment.value;

      return matchesSearch && matchesDept;
    });
  });

  const hasActiveFilters = computed(() => {
    return (
      !!searchQuery.value ||
      !!selectedDepartment.value ||
      !!selectedLeaveType.value ||
      !!selectedStatus.value ||
      !!selectedPayrollStatus.value ||
      !!selectedPayPeriod.value ||
      !!dateFrom.value ||
      !!dateTo.value
    );
  });

  const resetFilters = () => {
    searchQuery.value = '';
    selectedDepartment.value = '';
    selectedLeaveType.value = '';
    selectedStatus.value = '';
    selectedPayrollStatus.value = '';
    selectedPayPeriod.value = '';
    dateFrom.value = '';
    dateTo.value = '';
    pagination.value.current_page = 1;
    fetchReportData();
  };

  // ── Actions ────────────────────────────────────────────────────────────
  const openDetailModal = (rec: LeaveAdjustmentRecord) => {
    selectedRecord.value = rec;
    isDetailModalOpen.value = true;
  };

  const closeDetailModal = () => {
    isDetailModalOpen.value = false;
    selectedRecord.value = null;
  };

  const changePage = (page: number) => {
    pagination.value.current_page = page;
    fetchReportData();
  };

  const changeEmpPage = (page: number) => {
    empPagination.value.current_page = page;
    fetchReportData();
  };

  const exportToExcel = () => {
    const exportData = filteredRecords.value.map((r) => ({
      'Doc Number': r.docnumber,
      'Employee ID': r.empid,
      Employee: r.fullname,
      Department: r.department,
      Position: r.position,
      'Leave Date': r.date,
      'Leave Category': r.leave_name,
      Duration: r.duration_label,
      'Days Credited': r.days,
      'Hours Credited': r.hrs,
      'Pay Credit Status': r.with_pay ? 'With Pay' : 'Without Pay (LWOP)',
      'Reason / Remarks': r.remarks,
      'Approval Status': r.status_label,
      'Payroll Status': r.payroll_status,
      'Approved By': r.approved_by || 'N/A',
      'Approved Date': r.date_approve || 'N/A',
      'Filing Date': r.created_at
    }));

    const worksheet = XLSX.utils.json_to_sheet(exportData);
    const workbook = XLSX.utils.book_new();
    XLSX.utils.book_append_sheet(workbook, worksheet, 'Leave_Adjustment_Report');
    XLSX.writeFile(workbook, `Leave_Application_Report_${new Date().toISOString().slice(0, 10)}.xlsx`);
  };

  const printReport = () => {
    window.print();
  };

  onMounted(() => {
    fetchReportData();
  });

  onUnmounted(() => {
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
    leaveTypesList,
    statusesList,
    payPeriodsList,
    pagination,
    empPagination,
    empCurrentPage,
    searchQuery,
    selectedDepartment,
    selectedLeaveType,
    selectedStatus,
    selectedPayrollStatus,
    selectedPayPeriod,
    dateFrom,
    dateTo,
    perPage,
    isDetailModalOpen,
    selectedRecord,
    tableContainerRef,
    startDrag,
    filteredRecords,
    filteredEmployeeSummaries,
    hasActiveFilters,
    resetFilters,
    openDetailModal,
    closeDetailModal,
    changePage,
    changeEmpPage,
    exportToExcel,
    printReport,
    fetchReportData
  };
}
