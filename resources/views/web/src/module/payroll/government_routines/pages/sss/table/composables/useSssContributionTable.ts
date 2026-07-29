import { ref, watch, onMounted, onUnmounted } from 'vue';
import { useSssContributionTableApi } from '../api/sss_contribution_table.api';
import type {
  SssContributionBracket,
  SssContributionTableFilter,
  SssContributionSummaryStats,
  SssBracketLookupResult,
  SssBracketFormData,
} from '../types/types.sss_contribution_table';
import { debounce } from '@/src/utils/debounce';
import { formatCurrency } from '@/src/utils/currency';

export function useSssContributionTable() {
  const api = useSssContributionTableApi();

  const isLoading = ref(false);
  const bracketsList = ref<SssContributionBracket[]>([]);
  const totalItems = ref(0);
  const currentPage = ref(1);
  const itemsPerPage = ref(10);

  const stats = ref<SssContributionSummaryStats>({
    effective_year: 2026,
    active_brackets_count: 0,
    min_msc: 4000.00,
    max_msc: 35000.00,
    regular_rate_label: '14.0% (9.5% ER / 4.5% EE)',
    wisp_threshold_label: 'MSC > ₱20,000.00 Cap',
    last_updated: '2026-01-01',
  });

  // Filters
  const searchQuery = ref('');
  const effectiveYear = ref<string | number>('2026');
  const effectiveDateFilter = ref<string>('');
  const statusFilter = ref<string>('all');

  // Modals state
  const isFormModalOpen = ref(false);
  const isImportModalOpen = ref(false);
  const isLookupModalOpen = ref(false);
  const isConfirmDeleteOpen = ref(false);
  const selectedBracket = ref<SssContributionBracket | null>(null);
  const deletingBracketId = ref<number | null>(null);

  // Lookup calculator state
  const lookupSalaryInput = ref<number>(25000);
  const lookupResult = ref<SssBracketLookupResult | null>(null);
  const isLookupLoading = ref(false);

  // Toast / Alert feedback
  const toastMessage = ref<{ type: 'success' | 'error' | 'info'; text: string } | null>(null);

  function showToast(text: string, type: 'success' | 'error' | 'info' = 'success') {
    toastMessage.value = { text, type };
    setTimeout(() => {
      if (toastMessage.value?.text === text) {
        toastMessage.value = null;
      }
    }, 4000);
  }

  const debouncedFetch = debounce(() => {
    fetchBrackets(1);
  }, 300);

  watch(searchQuery, () => {
    debouncedFetch();
  });

  watch([effectiveYear, effectiveDateFilter, statusFilter, itemsPerPage], () => {
    fetchBrackets(1);
  });

  async function fetchBrackets(page: number = 1) {
    isLoading.value = true;
    currentPage.value = page;
    try {
      const filters: SssContributionTableFilter = {
        search: searchQuery.value,
        effective_year: effectiveYear.value,
        is_active: statusFilter.value,
        page,
        per_page: itemsPerPage.value,
      };

      const res = await api.getBrackets(filters);
      bracketsList.value = res.data;
      totalItems.value = res.total;
      stats.value = res.stats;
    } catch (err: any) {
      console.error('Error fetching SSS brackets:', err);
      showToast(err.message || 'Failed to fetch contribution table schedule.', 'error');
    } finally {
      isLoading.value = false;
    }
  }

  function openCreateModal() {
    selectedBracket.value = null;
    isFormModalOpen.value = true;
  }

  function openEditModal(bracket: SssContributionBracket) {
    selectedBracket.value = { ...bracket };
    isFormModalOpen.value = true;
  }

  function openDeleteConfirm(id: number) {
    deletingBracketId.value = id;
    isConfirmDeleteOpen.value = true;
  }

  async function confirmDelete() {
    if (!deletingBracketId.value) return;
    try {
      const res = await api.deleteBracket(deletingBracketId.value);
      showToast(res.message, 'success');
      fetchBrackets(currentPage.value);
    } catch (err: any) {
      showToast(err.message || 'Failed to delete bracket record.', 'error');
    } finally {
      isConfirmDeleteOpen.value = false;
      deletingBracketId.value = null;
    }
  }

  async function handleSaveBracket(formData: SssBracketFormData) {
    isLoading.value = true;
    try {
      if (formData.id) {
        const res = await api.updateBracket(formData.id, formData);
        showToast(res.message, 'success');
      } else {
        const res = await api.createBracket(formData);
        showToast(res.message, 'success');
      }
      isFormModalOpen.value = false;
      fetchBrackets(currentPage.value);
    } catch (err: any) {
      showToast(err.message || 'Failed to save contribution bracket.', 'error');
    } finally {
      isLoading.value = false;
    }
  }

  async function runSalaryLookup(salary: number, year: number = 2026) {
    if (!salary || salary < 0) return;
    isLookupLoading.value = true;
    try {
      const res = await api.lookupBracket(salary, year);
      lookupResult.value = res;
    } catch (err: any) {
      showToast(err.message || 'Lookup calculation failed.', 'error');
    } finally {
      isLookupLoading.value = false;
    }
  }

  function openLookupModal() {
    isLookupModalOpen.value = true;
    runSalaryLookup(lookupSalaryInput.value || 25000, Number(effectiveYear.value) || 2026);
  }

  function exportCsv() {
    if (bracketsList.value.length === 0) {
      showToast('No brackets available to export.', 'info');
      return;
    }

    const headers = [
      'ID',
      'Year',
      'Min Salary',
      'Max Salary',
      'MSC',
      'EE Regular',
      'ER Regular',
      'EC Share',
      'WISP EE',
      'WISP ER',
      'Total EE',
      'Total ER',
      'Total Contribution',
      'Status',
    ];

    const rows = bracketsList.value.map((b) => [
      b.id,
      b.effective_year,
      b.salary_min,
      b.salary_max !== null ? b.salary_max : 'Top Bracket',
      b.msc,
      b.ee_regular,
      b.er_regular,
      b.ec_share,
      b.wisp_ee,
      b.wisp_er,
      b.total_ee,
      b.total_er,
      b.total_contribution,
      b.is_active ? 'Active' : 'Inactive',
    ]);

    const csvContent =
      'data:text/csv;charset=utf-8,' +
      [headers.join(','), ...rows.map((e) => e.join(','))].join('\n');

    const encodedUri = encodeURI(csvContent);
    const link = document.createElement('a');
    link.setAttribute('href', encodedUri);
    link.setAttribute('download', `SSS_Contribution_Table_${effectiveYear.value}.csv`);
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);

    showToast('SSS Contribution Schedule exported as CSV.', 'success');
  }

  function resetFilters() {
    searchQuery.value = '';
    effectiveYear.value = '2026';
    effectiveDateFilter.value = '';
    statusFilter.value = 'all';
    currentPage.value = 1;
    fetchBrackets(1);
  }

  onMounted(() => {
    fetchBrackets(1);
  });

  onUnmounted(() => {
    debouncedFetch.cancel();
  });

  return {
    isLoading,
    bracketsList,
    totalItems,
    currentPage,
    itemsPerPage,
    stats,
    searchQuery,
    effectiveYear,
    effectiveDateFilter,
    statusFilter,
    isFormModalOpen,
    isImportModalOpen,
    isLookupModalOpen,
    isConfirmDeleteOpen,
    selectedBracket,
    deletingBracketId,
    lookupSalaryInput,
    lookupResult,
    isLookupLoading,
    toastMessage,
    fetchBrackets,
    openCreateModal,
    openEditModal,
    openDeleteConfirm,
    confirmDelete,
    handleSaveBracket,
    runSalaryLookup,
    openLookupModal,
    exportCsv,
    resetFilters,
    formatCurrency,
  };
}
