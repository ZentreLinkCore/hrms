import { ref, computed, watch, onMounted, onUnmounted } from 'vue';
import { useDeductionDetailsApi } from '../api/deduction_details.api';
import { debounce } from '@/src/utils/debounce';
import * as XLSX from 'xlsx';
import type {
  DeductionDetailRow,
  DeductionSummary,
  DeductionPeriod,
} from '../types/types.deduction_details';

export function useDeductionDetails() {
  const api = useDeductionDetailsApi();

  const isLoading = ref(false);
  const isExporting = ref(false);

  // Data states
  const employees = ref<DeductionDetailRow[]>([]);
  const summary = ref<DeductionSummary>({
    total_employees: 0,
    total_gross_pay: 0,
    total_statutory: 0,
    total_timekeeping: 0,
    total_loans: 0,
    total_other_deductions: 0,
    total_deductions: 0,
    total_net_pay: 0,
  });
  const periodInfo = ref<DeductionPeriod>({
    id: 102,
    code: '2026-07-A',
    description: 'July 1 - July 15, 2026 Regular Semi-Monthly Payroll',
    start_date: '2026-07-01',
    end_date: '2026-07-15',
    payout_date: '2026-07-20',
    pay_process_status: 1,
  });

  const periodsList = ref<Array<{ label: string; value: string | number }>>([]);
  const selectedPeriodId = ref<string | number>('');

  // Filter states
  const searchQuery = ref('');
  const selectedDepartment = ref('');
  const selectedCategory = ref('ALL');
  const selectedEmploymentType = ref('');

  // Pagination states
  const currentPage = ref(1);
  const perPage = ref(20);

  // Modal inspection & export modal states
  const isModalOpen = ref(false);
  const isExportModalOpen = ref(false);
  const activeEmployee = ref<DeductionDetailRow | null>(null);

  // Static options
  const departmentsOptions = [
    { label: 'All Departments', value: '' },
    { label: 'Engineering & Technology', value: 'Engineering & Technology' },
    { label: 'Human Resources', value: 'Human Resources' },
    { label: 'Finance & Accounting', value: 'Finance & Accounting' },
    { label: 'Operations', value: 'Operations' },
    { label: 'Sales & Marketing', value: 'Sales & Marketing' },
  ];

  const categoryTabs = [
    { id: 'ALL', label: 'All Deductions', icon: 'mdi-format-list-checks' },
    { id: 'STATUTORY', label: 'Statutory (SSS/PH/PagIBIG/Tax)', icon: 'mdi-bank-outline' },
    { id: 'TIMEKEEPING', label: 'Tardiness & Absences', icon: 'mdi-clock-alert-outline' },
    { id: 'LOANS', label: 'Loans & Amortizations', icon: 'mdi-cash-refund' },
    { id: 'OTHER', label: 'Other Voluntary Deductions', icon: 'mdi-tag-text-outline' },
  ];

  const employmentTypeOptions = [
    { label: 'All Employment Types', value: '' },
    { label: 'Regular', value: 'Regular' },
    { label: 'Probationary', value: 'Probationary' },
    { label: 'Contractual', value: 'Contractual' },
  ];

  // Debounced search trigger
  const debouncedFetch = debounce(() => {
    fetchDeductionDetails();
  }, 300);

  watch(searchQuery, () => {
    currentPage.value = 1;
    debouncedFetch();
  });

  watch([selectedPeriodId, selectedDepartment, selectedCategory, selectedEmploymentType], () => {
    currentPage.value = 1;
    fetchDeductionDetails();
  });

  const hasActiveFilters = computed(() => {
    return (
      searchQuery.value !== '' ||
      selectedDepartment.value !== '' ||
      selectedCategory.value !== 'ALL' ||
      selectedEmploymentType.value !== ''
    );
  });

  // Client-side pagination slicing
  const paginatedEmployees = computed(() => {
    const start = (currentPage.value - 1) * perPage.value;
    return employees.value.slice(start, start + perPage.value);
  });

  const totalPages = computed(() => {
    return Math.ceil(employees.value.length / perPage.value) || 1;
  });

  const paginationData = computed(() => ({
    from: employees.value.length === 0 ? 0 : (currentPage.value - 1) * perPage.value + 1,
    to: Math.min(currentPage.value * perPage.value, employees.value.length),
    total: employees.value.length,
  }));

  async function fetchPeriods() {
    try {
      const res = await api.getPeriodsList();
      const rawList = Array.isArray(res) ? res : (res.periods || res.data || []);
      const mapped = rawList.map((p: any) => {
        const start = p.period_start || p.start_date || '';
        const end = p.period_end || p.end_date || '';
        const label = (start && end) ? `${start} to ${end}` : (p.description || 'Pay Period');
        return {
          label,
          value: p.id,
        };
      });
      periodsList.value = [
        { label: 'All Pay Periods', value: '' },
        ...mapped
      ];
    } catch (err) {
      console.error('Failed to load periods list', err);
      periodsList.value = [
        { label: 'All Pay Periods', value: '' },
      ];
    }
  }

  async function fetchDeductionDetails() {
    isLoading.value = true;
    try {
      const res = await api.getDeductionDetails({
        period_id: selectedPeriodId.value,
        search: searchQuery.value,
        department: selectedDepartment.value,
        category: selectedCategory.value,
        employment_type: selectedEmploymentType.value,
      });

      periodInfo.value = res.period;
      summary.value = res.summary;
      employees.value = res.employees;
    } catch (err) {
      console.error('Failed to fetch deduction details', err);
    } finally {
      isLoading.value = false;
    }
  }

  function resetFilters() {
    searchQuery.value = '';
    selectedDepartment.value = '';
    selectedCategory.value = 'ALL';
    selectedEmploymentType.value = '';
    currentPage.value = 1;
    fetchDeductionDetails();
  }

  function openDetailModal(emp: DeductionDetailRow) {
    activeEmployee.value = emp;
    isModalOpen.value = true;
  }

  function closeDetailModal() {
    isModalOpen.value = false;
    activeEmployee.value = null;
  }

  function openExportModal() {
    isExportModalOpen.value = true;
  }

  function closeExportModal() {
    isExportModalOpen.value = false;
  }

  function goToPage(page: number) {
    if (page >= 1 && page <= totalPages.value) {
      currentPage.value = page;
    }
  }

  function exportDeductionDetails(payload: { category: string; format: string }) {
    if (employees.value.length === 0) return;
    isExporting.value = true;

    try {
      const pCode = periodInfo.value.code || '2026-07-A';
      const catName = payload.category;
      const fmt = payload.format;

      if (fmt === 'text') {
        // Generate Text Audit File (.txt)
        let fileContent = `# DEDUCTION DETAILS PROOFLIST AUDIT FILE - ${catName}\n`;
        fileContent += `# PAYROLL PERIOD: ${pCode}\n`;
        fileContent += `# GENERATED AT: ${new Date().toISOString()}\n`;
        fileContent += `# TOTAL EMPLOYEES: ${employees.value.length}\n\n`;

        employees.value.forEach((emp, i) => {
          fileContent += `${i + 1}. [${emp.empid}] ${emp.fullname} (${emp.department})\n`;
          fileContent += `   Gross Pay: P${emp.gross_pay.toFixed(2)} | Statutory: P${emp.total_statutory.toFixed(2)} | TK: P${emp.total_timekeeping.toFixed(2)} | Loans: P${emp.loans_total.toFixed(2)} | Other: P${emp.other_deductions_total.toFixed(2)}\n`;
          fileContent += `   Total Deductions: P${emp.total_deductions.toFixed(2)} | Net Pay: P${emp.net_pay.toFixed(2)}\n\n`;
        });

        const blob = new Blob([fileContent], { type: 'text/plain;charset=utf-8;' });
        const link = document.createElement('a');
        link.href = URL.createObjectURL(blob);
        link.download = `Deduction_Details_${catName}_${pCode}.txt`;
        link.click();
        URL.revokeObjectURL(link.href);
      } else {
        // Excel or CSV Export
        const exportRows = employees.value.map((emp, idx) => ({
          '#': idx + 1,
          'Employee ID': emp.empid,
          'Full Name': emp.fullname,
          'Department': emp.department,
          'Position': emp.position,
          'Basic Pay': emp.basic_pay,
          'Gross Pay': emp.gross_pay,

          // Statutory ID numbers & Contributions
          'SSS No.': emp.statutory.sss_no || 'N/A',
          'SSS EE': emp.statutory.sss_ee,
          'SSS ER': emp.statutory.sss_er,
          'SSS EC': emp.statutory.sss_ec,
          'SSS WISP': emp.statutory.sss_wisp,

          'PhilHealth No.': emp.statutory.philhealth_no || 'N/A',
          'PhilHealth EE': emp.statutory.philhealth_ee,
          'PhilHealth ER': emp.statutory.philhealth_er,

          'Pag-IBIG No.': emp.statutory.pagibig_no || 'N/A',
          'PagIBIG EE': emp.statutory.pagibig_ee,
          'PagIBIG ER': emp.statutory.pagibig_er,
          'PagIBIG MP2': emp.statutory.pagibig_mp2,

          'TIN No.': emp.statutory.tin_no || 'N/A',
          'BIR Tax': emp.statutory.withholding_tax,
          'Total Statutory': emp.total_statutory,

          // Timekeeping & Loans
          'Late Deduction': emp.timekeeping.late_deduction,
          'Undertime Deduction': emp.timekeeping.undertime_deduction,
          'Absent Deduction': emp.timekeeping.absent_deduction,
          'Total Timekeeping': emp.total_timekeeping,
          'Total Loans': emp.loans_total,
          'Other Deductions': emp.other_deductions_total,

          // Totals
          'Total Deductions': emp.total_deductions,
          'Net Pay': emp.net_pay,
        }));

        const worksheet = XLSX.utils.json_to_sheet(exportRows);
        const workbook = XLSX.utils.book_new();
        XLSX.utils.book_append_sheet(workbook, worksheet, 'Deduction Details');

        const fileExt = fmt === 'csv' ? 'csv' : 'xlsx';
        const fileName = `Deduction_Details_${catName}_${pCode}.${fileExt}`;
        XLSX.writeFile(workbook, fileName);
      }

      closeExportModal();
    } catch (err) {
      console.error('Export Deduction Details Error', err);
    } finally {
      isExporting.value = false;
    }
  }

  onMounted(async () => {
    await fetchPeriods();
    await fetchDeductionDetails();
  });

  onUnmounted(() => {
    debouncedFetch.cancel();
  });

  return {
    isLoading,
    isExporting,
    employees,
    paginatedEmployees,
    summary,
    periodInfo,
    periodsList,
    selectedPeriodId,
    searchQuery,
    selectedDepartment,
    selectedCategory,
    selectedEmploymentType,
    hasActiveFilters,
    currentPage,
    perPage,
    totalPages,
    paginationData,
    departmentsOptions,
    categoryTabs,
    employmentTypeOptions,
    isModalOpen,
    isExportModalOpen,
    activeEmployee,
    openDetailModal,
    closeDetailModal,
    openExportModal,
    closeExportModal,
    resetFilters,
    goToPage,
    exportDeductionDetails,
    fetchDeductionDetails,
  };
}
