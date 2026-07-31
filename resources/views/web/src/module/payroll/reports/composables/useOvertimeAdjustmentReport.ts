import { ref, computed, watch, onMounted, onUnmounted } from 'vue';
import type {
  OvertimeAdjustmentRecord,
  OvertimeAdjustmentEmployeeSummary,
  OvertimeAdjustmentDepartmentStat,
  OvertimeAdjustmentReportStats,
  OvertimeAdjustmentReportResponse
} from '@/src/types/types.overtime_adjustment';
import { useOvertimeAdjustmentApi } from '../api/overtime_adjustment.api';
import { debounce } from '@/src/utils/debounce';
import * as XLSX from 'xlsx';

export interface PaginationState {
  current_page: number;
  last_page: number;
  from: number;
  to: number;
  total: number;
}

export function useOvertimeAdjustmentReport() {
  const api = useOvertimeAdjustmentApi();

  // ── State ──────────────────────────────────────────────────────────────
  const isLoading = ref(false);
  const activeTab = ref<'logs' | 'employee_summary' | 'dept_summary'>('logs');

  const records = ref<OvertimeAdjustmentRecord[]>([]);
  const employeeSummaries = ref<OvertimeAdjustmentEmployeeSummary[]>([]);
  const departmentStats = ref<OvertimeAdjustmentDepartmentStat[]>([]);
  const stats = ref<OvertimeAdjustmentReportStats>({
    total_requests: 0,
    total_approved: 0,
    total_pending: 0,
    total_disapproved: 0,
    total_approved_hrs: 0,
    unique_employees_count: 0,
    processed_payroll_count: 0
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

  // ── Filters ────────────────────────────────────────────────────────────
  const searchQuery = ref('');
  const selectedDepartment = ref('');
  const selectedStatus = ref('');
  const selectedPayrollStatus = ref('');
  const selectedPayPeriod = ref<string | number>('');
  const dateFrom = ref('');
  const dateTo = ref('');
  const perPage = ref(15);

  // ── Modal State ────────────────────────────────────────────────────────
  const isDetailModalOpen = ref(false);
  const selectedRecord = ref<OvertimeAdjustmentRecord | null>(null);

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
      const res: OvertimeAdjustmentReportResponse = await api.getOvertimeAdjustmentReport({
        search: searchQuery.value,
        department: selectedDepartment.value,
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
        total_approved_hrs: 0,
        unique_employees_count: 0,
        processed_payroll_count: 0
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
    } catch (err) {
      console.error('Error fetching Overtime Adjustment report:', err);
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
    [selectedDepartment, selectedStatus, selectedPayrollStatus, selectedPayPeriod, dateFrom, dateTo, perPage],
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
        rec.remarks.toLowerCase().includes(q);

      const matchesDept = !selectedDepartment.value || rec.department === selectedDepartment.value;
      const matchesStatus = !selectedStatus.value || rec.status_label === selectedStatus.value;
      const matchesPayroll = !selectedPayrollStatus.value || rec.payroll_status === selectedPayrollStatus.value;
      const matchesPeriod = !selectedPayPeriod.value || String(rec.idpayperiod) === String(selectedPayPeriod.value);

      let matchesDate = true;
      if (dateFrom.value && rec.date < dateFrom.value) matchesDate = false;
      if (dateTo.value && rec.date > dateTo.value) matchesDate = false;

      return matchesSearch && matchesDept && matchesStatus && matchesPayroll && matchesPeriod && matchesDate;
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
    selectedStatus.value = '';
    selectedPayrollStatus.value = '';
    selectedPayPeriod.value = '';
    dateFrom.value = '';
    dateTo.value = '';
    pagination.value.current_page = 1;
    fetchReportData();
  };

  // ── Actions ────────────────────────────────────────────────────────────
  const openDetailModal = (rec: OvertimeAdjustmentRecord) => {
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
      'Overtime Date': r.date,
      Shift: r.shift_name,
      'OT Start Time': r.stime,
      'OT End Time': r.etime,
      'Planned OT Hours': r.planhrs,
      'Approved OT Hours': r.hrs,
      'OT Type': r.eto_stat === 1 ? 'Earned Time Off (CTO)' : 'Cash Overtime',
      Remarks: r.remarks,
      'Approval Status': r.status_label,
      'Payroll Status': r.payroll_status,
      'Approved By': r.approved_by || 'N/A',
      'Approved Date': r.date_approve || 'N/A',
      'Filing Date': r.created_at
    }));

    const worksheet = XLSX.utils.json_to_sheet(exportData);
    const workbook = XLSX.utils.book_new();
    XLSX.utils.book_append_sheet(workbook, worksheet, 'Overtime_Adjustment_Report');
    XLSX.writeFile(workbook, `Overtime_Adjustment_Report_${new Date().toISOString().slice(0, 10)}.xlsx`);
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
    statusesList,
    payPeriodsList,
    pagination,
    empPagination,
    empCurrentPage,
    searchQuery,
    selectedDepartment,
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
