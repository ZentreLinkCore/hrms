import { ref, watch, onMounted, onUnmounted } from 'vue';
import { useMonthlyContributionApi } from '../api/monthly_contribution.api';
import { debounce } from '@/src/utils/debounce';
import { formatCurrency } from '@/src/utils/currency';
import type {
  GovernmentAgencyType,
  PeriodFilterMode,
  MonthlyContributionResponse,
  MonthlyContributionParams,
} from '../types/types.monthly_contribution';

export function useMonthlyContribution(initialAgency: GovernmentAgencyType = 'all') {
  const api = useMonthlyContributionApi();

  const isLoading = ref(false);
  const activeAgency = ref<GovernmentAgencyType>(initialAgency);
  const periodMode = ref<PeriodFilterMode>('monthly');

  // Date / Period Filters
  const selectedYear = ref<number>(2026);
  const selectedMonth = ref<number>(7); // July
  const selectedPeriodId = ref<number | null>(null);
  const selectedDepartment = ref<string>('');
  const searchQuery = ref<string>('');
  const includeDraft = ref<boolean>(false);

  // Pagination
  const currentPage = ref<number>(1);
  const itemsPerPage = ref<number>(15);

  // Modals & Feedback
  const isExportModalOpen = ref(false);
  const toastMessage = ref<{ type: 'success' | 'error' | 'info'; text: string } | null>(null);

  // Response Data State
  const reportData = ref<MonthlyContributionResponse | null>(null);

  function showToast(text: string, type: 'success' | 'error' | 'info' = 'success') {
    toastMessage.value = { text, type };
    setTimeout(() => {
      if (toastMessage.value?.text === text) {
        toastMessage.value = null;
      }
    }, 4000);
  }

  const debouncedFetch = debounce(() => {
    fetchReport(1);
  }, 300);

  watch(searchQuery, () => {
    debouncedFetch();
  });

  watch(
    [
      activeAgency,
      periodMode,
      selectedYear,
      selectedMonth,
      selectedPeriodId,
      selectedDepartment,
      includeDraft,
      itemsPerPage,
    ],
    () => {
      fetchReport(1);
    }
  );

  async function fetchReport(page: number = 1) {
    isLoading.value = true;
    currentPage.value = page;

    const params: MonthlyContributionParams = {
      agency: activeAgency.value,
      period_mode: periodMode.value,
      year: selectedYear.value,
      month: selectedMonth.value,
      period_id: selectedPeriodId.value,
      department: selectedDepartment.value || undefined,
      search: searchQuery.value || undefined,
      include_draft: includeDraft.value,
      page: currentPage.value,
      per_page: itemsPerPage.value,
    };

    try {
      const res = await api.getReport(params);
      reportData.value = res;
    } catch (err: any) {
      showToast(err.message || 'Failed to load Monthly Contribution Report.', 'error');
    } finally {
      isLoading.value = false;
    }
  }

  async function handleExport(format: string) {
    isLoading.value = true;
    try {
      const params: MonthlyContributionParams & { format: string } = {
        agency: activeAgency.value,
        period_mode: periodMode.value,
        year: selectedYear.value,
        month: selectedMonth.value,
        period_id: selectedPeriodId.value,
        department: selectedDepartment.value || undefined,
        format,
      };

      const blob = await api.exportReport(params);
      const url = window.URL.createObjectURL(blob);
      const a = document.createElement('a');
      a.href = url;

      const filename = `Monthly_Contribution_${activeAgency.value.toUpperCase()}_${selectedYear.value}_${selectedMonth.value}.${format === 'excel' ? 'xlsx' : format}`;
      a.download = filename;
      document.body.appendChild(a);
      a.click();
      document.body.removeChild(a);
      window.URL.revokeObjectURL(url);

      isExportModalOpen.value = false;
      showToast(`Exported ${filename} successfully.`, 'success');
    } catch (err: any) {
      showToast(err.message || 'Export failed.', 'error');
    } finally {
      isLoading.value = false;
    }
  }

  function resetFilters() {
    activeAgency.value = initialAgency;
    periodMode.value = 'monthly';
    selectedYear.value = 2026;
    selectedMonth.value = 7;
    selectedPeriodId.value = null;
    selectedDepartment.value = '';
    searchQuery.value = '';
    includeDraft.value = false;
    currentPage.value = 1;
    fetchReport(1);
  }

  onMounted(() => {
    fetchReport(1);
  });

  onUnmounted(() => {
    debouncedFetch.cancel();
  });

  return {
    isLoading,
    activeAgency,
    periodMode,
    selectedYear,
    selectedMonth,
    selectedPeriodId,
    selectedDepartment,
    searchQuery,
    includeDraft,
    currentPage,
    itemsPerPage,
    isExportModalOpen,
    toastMessage,
    reportData,
    fetchReport,
    handleExport,
    resetFilters,
    formatCurrency,
  };
}
