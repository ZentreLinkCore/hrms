import { ref, onMounted, onUnmounted, watch } from 'vue';
import { useRoute } from 'vue-router';
import { useBirMonthlyItwApi } from '../api/bir_monthly_itw.api';
import { debounce } from '@/src/utils/debounce';
import type {
  BirMonthlyItwParams,
  BirMonthlyItwResponse,
  BirMonthlyItwEmployeeRow,
} from '../types/bir_monthly_itw.types';

export function useBirMonthlyItw() {
  const route = useRoute();
  const api = useBirMonthlyItwApi();

  const isLoading = ref(false);
  const isExporting = ref(false);
  const toastMessage = ref<{ type: 'success' | 'error' | 'info'; text: string } | null>(null);

  // Filters
  const now = new Date();
  const selectedYear = ref<number>(now.getFullYear());
  const selectedMonth = ref<number>(now.getMonth() + 1);
  const selectedCompany = ref<number | null>(null);
  const selectedPayGroup = ref<number | null>(null);
  const selectedDepartment = ref<number | null>(null);
  const searchQuery = ref<string>('');
  const includeDraft = ref<boolean>(false);

  // Pagination
  const itemsPerPage = ref<number>(15);
  const currentPage = ref<number>(1);

  // Response Data
  const reportData = ref<BirMonthlyItwResponse | null>(null);

  // Detail Modal
  const selectedEmployeeForDetail = ref<BirMonthlyItwEmployeeRow | null>(null);
  const isDetailModalOpen = ref<boolean>(false);

  function showToast(text: string, type: 'success' | 'error' | 'info' = 'success') {
    toastMessage.value = { text, type };
    setTimeout(() => {
      if (toastMessage.value?.text === text) {
        toastMessage.value = null;
      }
    }, 4000);
  }

  async function fetchReport(overridePage?: number) {
    if (overridePage) {
      currentPage.value = overridePage;
    }
    isLoading.value = true;
    try {
      const params: BirMonthlyItwParams = {
        year: selectedYear.value,
        month: selectedMonth.value,
        company_id: selectedCompany.value,
        paygroup_id: selectedPayGroup.value,
        department_id: selectedDepartment.value,
        search: searchQuery.value,
        include_draft: includeDraft.value,
        page: currentPage.value,
        per_page: itemsPerPage.value,
      };

      const res = await api.getReport(params);
      reportData.value = res;
    } catch (err: any) {
      showToast(err?.message || 'Failed to load BIR Monthly ITW Summary Report.', 'error');
    } finally {
      isLoading.value = false;
    }
  }

  const debouncedSearch = debounce(() => {
    currentPage.value = 1;
    fetchReport();
  }, 300);

  watch(searchQuery, () => {
    debouncedSearch();
  });

  watch(
    [selectedYear, selectedMonth, selectedCompany, selectedPayGroup, selectedDepartment, includeDraft, itemsPerPage],
    () => {
      currentPage.value = 1;
      fetchReport();
    }
  );

  function resetFilters() {
    selectedYear.value = now.getFullYear();
    selectedMonth.value = now.getMonth() + 1;
    selectedCompany.value = null;
    selectedPayGroup.value = null;
    selectedDepartment.value = null;
    searchQuery.value = '';
    includeDraft.value = false;
    currentPage.value = 1;
    fetchReport();
  }

  function openDetailModal(employee: BirMonthlyItwEmployeeRow) {
    selectedEmployeeForDetail.value = employee;
    isDetailModalOpen.value = true;
  }

  function closeDetailModal() {
    isDetailModalOpen.value = false;
    selectedEmployeeForDetail.value = null;
  }

  async function handleExport(format: 'excel' | 'pdf' | 'csv') {
    isExporting.value = true;
    try {
      const params = {
        year: selectedYear.value,
        month: selectedMonth.value,
        company_id: selectedCompany.value,
        paygroup_id: selectedPayGroup.value,
        department_id: selectedDepartment.value,
        search: searchQuery.value,
        include_draft: includeDraft.value,
        format,
      };

      const blob = await api.exportReport(params);
      const url = window.URL.createObjectURL(blob);
      const link = document.createElement('a');
      link.href = url;
      const ext = format === 'pdf' ? 'pdf' : (format === 'csv' ? 'csv' : 'xlsx');
      link.setAttribute(
        'download',
        `BIR_Monthly_ITW_Summary_${selectedYear.value}_M${String(selectedMonth.value).padStart(2, '0')}.${ext}`
      );
      document.body.appendChild(link);
      link.click();
      document.body.removeChild(link);
      window.URL.revokeObjectURL(url);

      showToast(
        `BIR Monthly ITW Summary exported successfully in ${format.toUpperCase()} format.`,
        'success'
      );
    } catch (err: any) {
      showToast(err?.message || 'Export failed. Please try again.', 'error');
    } finally {
      isExporting.value = false;
    }
  }

  onMounted(() => {
    fetchReport();
  });

  onUnmounted(() => {
    debouncedSearch.cancel();
  });

  return {
    isLoading,
    isExporting,
    toastMessage,
    selectedYear,
    selectedMonth,
    selectedCompany,
    selectedPayGroup,
    selectedDepartment,
    searchQuery,
    includeDraft,
    itemsPerPage,
    currentPage,
    reportData,
    selectedEmployeeForDetail,
    isDetailModalOpen,
    fetchReport,
    resetFilters,
    openDetailModal,
    closeDetailModal,
    handleExport,
    showToast,
  };
}
