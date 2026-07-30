import { ref, onMounted, onUnmounted, watch } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import { useLoanRemittanceApi } from '../api/loan_remittance.api';
import { debounce } from '@/src/utils/debounce';
import type {
  LoanCategory,
  PeriodMode,
  LoanRemittanceParams,
  LoanRemittanceResponse,
} from '../types/types.loan_remittance';

export function useLoanRemittance(defaultCategory: LoanCategory = 'all', defaultLoanTypeId: number | null = null) {
  const route = useRoute();
  const router = useRouter();
  const api = useLoanRemittanceApi();

  const isLoading = ref(false);
  const isExporting = ref(false);
  const isExportModalOpen = ref(false);

  // Filter states
  const activeCategory = ref<LoanCategory>(defaultCategory);
  const selectedLoanTypeId = ref<number | null>(defaultLoanTypeId);
  const periodMode = ref<PeriodMode>('monthly');
  const selectedYear = ref<number>(new Date().getFullYear());
  const selectedMonth = ref<number>(new Date().getMonth() + 1);
  const selectedPeriodId = ref<number | null>(null);
  const selectedDepartment = ref<string>('');
  const searchQuery = ref<string>('');
  const currentPage = ref<number>(1);
  const perPage = ref<number>(15);

  // Result dataset
  const reportData = ref<LoanRemittanceResponse>({
    summary: {
      period_mode: 'monthly',
      year: new Date().getFullYear(),
      month: new Date().getMonth() + 1,
      total_headcount: 0,
      total_deductions: 0,
      by_category: { government: 0, company: 0, third_party: 0 },
      by_loan_type: [],
    },
    loans: [],
    loan_types: [],
    departments: [],
    total: 0,
    per_page: 15,
    page: 1,
  });

  const debouncedFetch = debounce((params: LoanRemittanceParams) => {
    fetchReport(params);
  }, 300);

  async function fetchReport(overrideParams: LoanRemittanceParams = {}) {
    isLoading.value = true;
    try {
      const params: LoanRemittanceParams = {
        category: activeCategory.value,
        loantype_id: selectedLoanTypeId.value,
        period_mode: periodMode.value,
        year: selectedYear.value,
        month: selectedMonth.value,
        period_id: selectedPeriodId.value,
        department: selectedDepartment.value,
        search: searchQuery.value,
        page: currentPage.value,
        per_page: perPage.value,
        ...overrideParams,
      };

      const res = await api.getReport(params);
      reportData.value = res;
    } catch (err) {
      console.error('Error fetching Loan Remittance report:', err);
    } finally {
      isLoading.value = false;
    }
  }

  // Watchers
  watch(searchQuery, (newVal) => {
    currentPage.value = 1;
    debouncedFetch({ search: newVal, page: 1 });
  });

  watch([activeCategory, selectedLoanTypeId, periodMode, selectedYear, selectedMonth, selectedPeriodId, selectedDepartment], () => {
    currentPage.value = 1;
    fetchReport({ page: 1 });
  });

  function handlePageChange(page: number) {
    currentPage.value = page;
    fetchReport({ page });
  }

  function setCategory(cat: LoanCategory) {
    activeCategory.value = cat;
    selectedLoanTypeId.value = null; // Reset sub-type when switching categories
  }

  async function handleExport(format: string) {
    isExporting.value = true;
    try {
      const params: LoanRemittanceParams & { format: string } = {
        category: activeCategory.value,
        loantype_id: selectedLoanTypeId.value,
        period_mode: periodMode.value,
        year: selectedYear.value,
        month: selectedMonth.value,
        period_id: selectedPeriodId.value,
        department: selectedDepartment.value,
        search: searchQuery.value,
        format,
      };

      const blob = await api.exportReport(params);
      const url = window.URL.createObjectURL(blob);
      const a = document.createElement('a');
      a.href = url;
      a.download = `Loan_Remittance_${activeCategory.value}_${selectedYear.value}_${selectedMonth.value}.${format === 'excel' ? 'xlsx' : format === 'txt' ? 'txt' : 'csv'}`;
      document.body.appendChild(a);
      a.click();
      window.URL.revokeObjectURL(url);
      document.body.removeChild(a);
      isExportModalOpen.value = false;
    } catch (err) {
      console.error('Export failed:', err);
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
    activeCategory,
    selectedLoanTypeId,
    periodMode,
    selectedYear,
    selectedMonth,
    selectedPeriodId,
    selectedDepartment,
    searchQuery,
    currentPage,
    perPage,
    reportData,
    fetchReport,
    setCategory,
    handlePageChange,
    handleExport,
  };
}
