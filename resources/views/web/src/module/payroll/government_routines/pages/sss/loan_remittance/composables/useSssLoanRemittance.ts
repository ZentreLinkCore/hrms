import { ref, onMounted, onUnmounted, watch } from 'vue';
import { useLoanRemittanceApi } from '../../../../api/loan_remittance.api';
import { debounce } from '@/src/utils/debounce';
import type { LoanRemittanceItem, LoanRemittanceParams } from '../../../../types/types.loan_remittance';

export function useSssLoanRemittance() {
  const api = useLoanRemittanceApi();

  const isLoading = ref<boolean>(false);
  const isExporting = ref<boolean>(false);
  const isExportModalOpen = ref<boolean>(false);
  const toastMessage = ref<{ text: string; type: string } | null>(null);

  // SSS Filter states
  const selectedSssLoanType = ref<string>('all'); // 'all' | 'SSS-SAL' | 'SSS-CAL'
  const periodMode = ref<'monthly' | 'single'>('monthly');
  const selectedYear = ref<number>(2026);
  const selectedMonth = ref<number>(7);
  const selectedDepartment = ref<string>('');
  const searchQuery = ref<string>('');
  const currentPage = ref<number>(1);
  const itemsPerPage = ref<number>(15);

  const reportData = ref<{
    summary: {
      total_headcount: number;
      sss_salary_total: number;
      sss_calamity_total: number;
      grand_total_sss_loan: number;
    };
    loans: LoanRemittanceItem[];
    departments: string[];
    total: number;
  }>({
    summary: {
      total_headcount: 0,
      sss_salary_total: 0,
      sss_calamity_total: 0,
      grand_total_sss_loan: 0,
    },
    loans: [],
    departments: [],
    total: 0,
  });

  const debouncedFetch = debounce((params: LoanRemittanceParams = {}) => {
    fetchReport(params);
  }, 300);

  function showToast(text: string, type: string = 'success') {
    toastMessage.value = { text, type };
    setTimeout(() => {
      toastMessage.value = null;
    }, 3500);
  }

  async function fetchReport(overrideParams: LoanRemittanceParams = {}) {
    isLoading.value = true;
    try {
      const res = await api.getReport({
        category: 'government',
        period_mode: periodMode.value,
        year: selectedYear.value,
        month: selectedMonth.value,
        department: selectedDepartment.value,
        search: searchQuery.value,
        page: currentPage.value,
        per_page: itemsPerPage.value,
        ...overrideParams,
      });

      // Filter specifically for SSS loans only (SSS-SAL, SSS-CAL)
      let sssLoans = (res.loans || []).filter((item: LoanRemittanceItem) =>
        item.loan_type.code.startsWith('SSS')
      );

      if (selectedSssLoanType.value !== 'all') {
        sssLoans = sssLoans.filter((item: LoanRemittanceItem) => item.loan_type.code === selectedSssLoanType.value);
      }

      const sssSalaryTotal = sssLoans
        .filter((i: LoanRemittanceItem) => i.loan_type.code === 'SSS-SAL')
        .reduce((sum: number, i: LoanRemittanceItem) => sum + i.deduction_amount, 0);

      const sssCalamityTotal = sssLoans
        .filter((i: LoanRemittanceItem) => i.loan_type.code === 'SSS-CAL')
        .reduce((sum: number, i: LoanRemittanceItem) => sum + i.deduction_amount, 0);

      const grandTotal = sssLoans.reduce((sum: number, i: LoanRemittanceItem) => sum + i.deduction_amount, 0);

      reportData.value = {
        summary: {
          total_headcount: sssLoans.length,
          sss_salary_total: sssSalaryTotal,
          sss_calamity_total: sssCalamityTotal,
          grand_total_sss_loan: grandTotal,
        },
        loans: sssLoans,
        departments: res.departments || [],
        total: sssLoans.length,
      };
    } catch (err) {
      console.error('Error fetching SSS Loan Remittance:', err);
    } finally {
      isLoading.value = false;
    }
  }

  watch(searchQuery, (newVal) => {
    currentPage.value = 1;
    debouncedFetch({ search: newVal, page: 1 });
  });

  watch([selectedSssLoanType, periodMode, selectedYear, selectedMonth, selectedDepartment, itemsPerPage], () => {
    currentPage.value = 1;
    fetchReport({ page: 1 });
  });

  function handlePageChange(page: number) {
    currentPage.value = page;
    fetchReport({ page });
  }

  function resetFilters() {
    selectedSssLoanType.value = 'all';
    periodMode.value = 'monthly';
    selectedYear.value = 2026;
    selectedMonth.value = 7;
    selectedDepartment.value = '';
    searchQuery.value = '';
    currentPage.value = 1;
    fetchReport({ page: 1 });
    showToast('SSS filters reset to default values', 'info');
  }

  async function handleExport(format: string) {
    isExporting.value = true;
    try {
      const blob = await api.exportReport({ category: 'government', format });
      const url = window.URL.createObjectURL(blob);
      const a = document.createElement('a');
      a.href = url;
      a.download = `SSS_Loan_Remittance_${selectedYear.value}_${selectedMonth.value}.${format === 'excel' ? 'xlsx' : 'txt'}`;
      document.body.appendChild(a);
      a.click();
      window.URL.revokeObjectURL(url);
      document.body.removeChild(a);
      isExportModalOpen.value = false;
      showToast(`SSS Loan Remittance downloaded (${format.toUpperCase()})`, 'success');
    } catch (err) {
      console.error('Export failed:', err);
      showToast('Export failed', 'error');
    } finally {
      isExporting.value = false;
    }
  }

  onMounted(() => {
    fetchReport();
  });

  onUnmounted(() => {
    debouncedFetch.cancel();
  });

  return {
    isLoading,
    isExporting,
    isExportModalOpen,
    toastMessage,
    selectedSssLoanType,
    periodMode,
    selectedYear,
    selectedMonth,
    selectedDepartment,
    searchQuery,
    currentPage,
    itemsPerPage,
    reportData,
    fetchReport,
    handlePageChange,
    resetFilters,
    handleExport,
  };
}
