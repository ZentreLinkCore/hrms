import { ref, computed, watch, onMounted } from 'vue';
import { useBirPeriodicTaxTableApi } from '../api/bir_periodic_tax_table.api';
import type {
  BirPeriodicTaxBracket,
  PayrollFrequency,
  BirPeriodicTaxSummaryStats,
  BirPeriodicTaxFormData,
  TaxLookupResult,
} from '../types/bir_periodic_tax_table.types';

export function useBirPeriodicTaxTable() {
  const api = useBirPeriodicTaxTableApi();

  const isLoading = ref(false);
  const bracketsList = ref<BirPeriodicTaxBracket[]>([]);
  const selectedFrequency = ref<PayrollFrequency>('SEMI_MONTHLY');
  const searchQuery = ref('');
  const statusFilter = ref('all');

  // Modals & Actions
  const isFormModalOpen = ref(false);
  const isCalculatorModalOpen = ref(false);
  const isConfirmDeleteOpen = ref(false);
  const selectedBracket = ref<BirPeriodicTaxBracket | null>(null);
  const pendingDeleteId = ref<number | null>(null);

  // Toast feedback
  const toastMessage = ref<{ type: 'success' | 'error' | 'info'; text: string } | null>(null);

  function showToast(text: string, type: 'success' | 'error' | 'info' = 'success') {
    toastMessage.value = { type, text };
    setTimeout(() => {
      if (toastMessage.value?.text === text) {
        toastMessage.value = null;
      }
    }, 4000);
  }

  // Summary statistics based on active frequency schedule
  const stats = computed<BirPeriodicTaxSummaryStats>(() => {
    const list = bracketsList.value;
    const total_brackets = list.length;

    // Lowest non-zero bracket's taxable_compensation_from or zero bracket ceiling
    const exemptionBracket = list.find((b) => b.fixed_tax_amount === 0 && b.tax_rate_percent === 0);
    const exemption_threshold = exemptionBracket ? Number(exemptionBracket.taxable_compensation_to || 0) : 0;

    // Highest tax rate in list
    const top_rate = list.reduce((max, b) => Math.max(max, Number(b.tax_rate_percent)), 0);

    const effective_date = list[0]?.effective_date || '2023-01-01';

    return {
      total_brackets,
      active_frequency: selectedFrequency.value,
      exemption_threshold,
      top_rate,
      effective_date,
    };
  });

  async function fetchBrackets() {
    isLoading.value = true;
    try {
      const res = await api.getBrackets({
        payroll_frequency: selectedFrequency.value,
        search: searchQuery.value,
        status: statusFilter.value,
      });
      bracketsList.value = res.data || [];
    } catch (err) {
      console.error(err);
      showToast('Failed to load BIR tax brackets.', 'error');
    } finally {
      isLoading.value = false;
    }
  }

  watch([selectedFrequency, statusFilter], () => {
    fetchBrackets();
  });

  watch(searchQuery, () => {
    fetchBrackets();
  });

  function openCreateModal() {
    selectedBracket.value = null;
    isFormModalOpen.value = true;
  }

  function openEditModal(bracket: BirPeriodicTaxBracket) {
    selectedBracket.value = { ...bracket };
    isFormModalOpen.value = true;
  }

  function openDeleteConfirm(id: number) {
    pendingDeleteId.value = id;
    isConfirmDeleteOpen.value = true;
  }

  async function confirmDelete() {
    if (!pendingDeleteId.value) return;
    try {
      const res = await api.deleteBracket(pendingDeleteId.value);
      showToast(res.message || 'Tax bracket removed successfully.', 'success');
      await fetchBrackets();
    } catch (err) {
      console.error(err);
      showToast('Failed to delete tax bracket.', 'error');
    } finally {
      isConfirmDeleteOpen.value = false;
      pendingDeleteId.value = null;
    }
  }

  async function handleSaveBracket(formData: BirPeriodicTaxFormData) {
    try {
      const res = await api.saveBracket(formData);
      showToast(res.message || 'Tax bracket saved successfully.', 'success');
      isFormModalOpen.value = false;
      await fetchBrackets();
    } catch (err) {
      console.error(err);
      showToast('Failed to save tax bracket.', 'error');
    }
  }

  function openCalculatorModal() {
    isCalculatorModalOpen.value = true;
  }

  function resetFilters() {
    searchQuery.value = '';
    statusFilter.value = 'all';
    fetchBrackets();
  }

  function formatCurrency(amount: number | null | undefined): string {
    if (amount === null || amount === undefined) return '₱0.00';
    return new Intl.NumberFormat('en-PH', {
      style: 'currency',
      currency: 'PHP',
      minimumFractionDigits: 2,
      maximumFractionDigits: 2,
    }).format(amount);
  }

  onMounted(() => {
    fetchBrackets();
  });

  return {
    isLoading,
    bracketsList,
    selectedFrequency,
    searchQuery,
    statusFilter,
    stats,
    isFormModalOpen,
    isCalculatorModalOpen,
    isConfirmDeleteOpen,
    selectedBracket,
    toastMessage,
    fetchBrackets,
    openCreateModal,
    openEditModal,
    openDeleteConfirm,
    confirmDelete,
    handleSaveBracket,
    openCalculatorModal,
    resetFilters,
    formatCurrency,
  };
}
