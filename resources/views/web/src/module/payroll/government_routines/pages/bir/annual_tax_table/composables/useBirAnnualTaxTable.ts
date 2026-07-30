import { ref, computed, onMounted, onUnmounted, watch } from 'vue';
import { useBirAnnualTaxTableApi } from '../api/bir_annual_tax_table.api';
import type {
  BirAnnualTaxBracket,
  BirAnnualTaxFormData,
  BirAnnualTaxSummaryStats,
  AnnualTaxLookupPayload,
  AnnualTaxLookupResult,
} from '../types/bir_annual_tax_table.types';
import { debounce } from '@/src/utils/debounce';

export function useBirAnnualTaxTable() {
  const api = useBirAnnualTaxTableApi();

  const isLoading = ref(false);
  const brackets = ref<BirAnnualTaxBracket[]>([]);
  const searchQuery = ref('');
  const statusFilter = ref<'all' | 'active' | 'inactive'>('all');

  // Modals
  const isFormModalOpen = ref(false);
  const isCalcModalOpen = ref(false);
  const selectedBracket = ref<BirAnnualTaxBracket | null>(null);

  // Calculator State
  const calcLoading = ref(false);
  const calcResult = ref<AnnualTaxLookupResult | null>(null);

  // Debounced search
  const debouncedFetch = debounce(() => {
    fetchBrackets();
  }, 300);

  watch(searchQuery, () => {
    debouncedFetch();
  });

  watch(statusFilter, () => {
    fetchBrackets();
  });

  const filteredBrackets = computed(() => {
    return brackets.value.filter((item) => {
      // Status filter
      if (statusFilter.value === 'active' && !item.is_active) return false;
      if (statusFilter.value === 'inactive' && item.is_active) return false;

      // Search query
      if (searchQuery.value.trim()) {
        const q = searchQuery.value.toLowerCase().trim();
        const fromStr = item.taxable_income_from.toString();
        const toStr = item.taxable_income_to ? item.taxable_income_to.toString() : 'max top';
        const rateStr = item.tax_rate_percent.toString();
        const fixedStr = item.fixed_tax_amount.toString();
        return (
          fromStr.includes(q) ||
          toStr.includes(q) ||
          rateStr.includes(q) ||
          fixedStr.includes(q)
        );
      }

      return true;
    });
  });

  // Summary Metrics
  const summaryStats = computed<BirAnnualTaxSummaryStats>(() => {
    const activeList = brackets.value.filter((b) => b.is_active);
    const topRate = activeList.length ? Math.max(...activeList.map((b) => b.tax_rate_percent)) : 35;
    const lowestBracket = activeList.find((b) => b.tax_rate_percent === 0);
    const threshold = lowestBracket ? (lowestBracket.taxable_income_to || 250000) : 250000;
    const effectiveDate = activeList[0]?.effective_date || '2023-01-01';

    return {
      effective_date: effectiveDate,
      total_brackets: activeList.length,
      exemption_threshold: threshold,
      top_rate: topRate,
    };
  });

  async function fetchBrackets() {
    isLoading.value = true;
    try {
      const res = await api.getBrackets({
        search: searchQuery.value,
        status: statusFilter.value,
      });
      brackets.value = res.data;
    } catch (err) {
      console.error('Failed to fetch BIR annual tax brackets:', err);
    } finally {
      isLoading.value = false;
    }
  }

  function openCreateModal() {
    selectedBracket.value = null;
    isFormModalOpen.value = true;
  }

  function openEditModal(bracket: BirAnnualTaxBracket) {
    selectedBracket.value = { ...bracket };
    isFormModalOpen.value = true;
  }

  function closeFormModal() {
    isFormModalOpen.value = false;
    selectedBracket.value = null;
  }

  async function handleSaveBracket(formData: BirAnnualTaxFormData) {
    try {
      await api.saveBracket(formData);
      closeFormModal();
      await fetchBrackets();
    } catch (err) {
      console.error('Failed to save BIR annual tax bracket:', err);
    }
  }

  async function handleDeleteBracket(id: number) {
    if (!confirm('Are you sure you want to delete this annual tax bracket step?')) return;
    try {
      await api.deleteBracket(id);
      await fetchBrackets();
    } catch (err) {
      console.error('Failed to delete BIR annual tax bracket:', err);
    }
  }

  function openCalculatorModal() {
    calcResult.value = null;
    isCalcModalOpen.value = true;
  }

  function closeCalculatorModal() {
    isCalcModalOpen.value = false;
    calcResult.value = null;
  }

  async function handleRunLookup(payload: AnnualTaxLookupPayload) {
    calcLoading.value = true;
    try {
      const result = await api.lookupTax(payload);
      calcResult.value = result;
    } catch (err) {
      console.error('Tax calculator lookup failed:', err);
    } finally {
      calcLoading.value = false;
    }
  }

  function formatCurrency(val: number | null | undefined): string {
    if (val === null || val === undefined) return '₱0.00';
    return `₱${val.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}`;
  }

  onMounted(() => {
    fetchBrackets();
  });

  onUnmounted(() => {
    debouncedFetch.cancel();
  });

  return {
    isLoading,
    brackets,
    filteredBrackets,
    searchQuery,
    statusFilter,
    summaryStats,
    isFormModalOpen,
    isCalcModalOpen,
    selectedBracket,
    calcLoading,
    calcResult,
    fetchBrackets,
    openCreateModal,
    openEditModal,
    closeFormModal,
    handleSaveBracket,
    handleDeleteBracket,
    openCalculatorModal,
    closeCalculatorModal,
    handleRunLookup,
    formatCurrency,
  };
}
