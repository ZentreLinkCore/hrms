import { ref, reactive, computed, onMounted, onUnmounted, watch } from 'vue';
import { useToast } from 'primevue/usetoast';
import { useRecurringEntriesApi } from '../api/recurring_entries.api';
import type {
  PayrollRecurringEntry,
  TransactionTypeOption,
  EmployeeOption,
  PayPeriodOption,
  GenerateResult,
  RecurringEntryFrequency,
  RecurringEntryKind,
} from '../types/types.recurring_entries';
import { debounce } from '@/src/utils/debounce';

export function useRecurringEntries() {
  const api = useRecurringEntriesApi();
  const toast = useToast();

  // Loading States
  const isLoading = ref(false);
  const isSaving = ref(false);
  const isGenerating = ref(false);

  // Data Collections
  const entries = ref<PayrollRecurringEntry[]>([]);
  const totalItems = ref(0);
  const transactionTypes = ref<TransactionTypeOption[]>([]);
  const employees = ref<EmployeeOption[]>([]);
  const periods = ref<PayPeriodOption[]>([]);

  // Filter States
  const searchQuery = ref('');
  const selectedTransType = ref<string | number>('');
  const selectedKind = ref<string>('');
  const selectedFrequency = ref<string>('');
  const selectedActive = ref<string>('');
  const currentPage = ref(1);
  const perPage = ref(10);

  // Form Modal State
  const isFormModalOpen = ref(false);
  const editingEntry = ref<PayrollRecurringEntry | null>(null);

  const initialFormState = {
    id: undefined as number | undefined,
    idacct: '' as number | string,
    idaccts: [] as number[],
    idtranstype: '' as number | string,
    kind: 'earning' as RecurringEntryKind,
    amount: 0,
    frequency: 'every' as RecurringEntryFrequency,
    start_period: null as number | null,
    end_period: null as number | null,
    active: 1,
    remarks: '',
  };

  const formState = reactive({ ...initialFormState });

  const formErrors = reactive({
    idacct: '',
    idtranstype: '',
    amount: '',
    periods: '',
  });

  function validateForm(): boolean {
    formErrors.idacct = '';
    formErrors.idtranstype = '';
    formErrors.amount = '';
    formErrors.periods = '';

    let isValid = true;

    const hasEmployee = formState.idaccts.length > 0 || !!formState.idacct;
    if (!hasEmployee) {
      formErrors.idacct = 'At least 1 target employee must be selected.';
      isValid = false;
    }

    if (!formState.idtranstype) {
      formErrors.idtranstype = 'Please select a transaction item.';
      isValid = false;
    }

    if (!formState.amount || Number(formState.amount) <= 0) {
      formErrors.amount = 'Fixed amount must be greater than ₱0.00.';
      isValid = false;
    }

    if (
      formState.start_period &&
      formState.end_period &&
      Number(formState.end_period) < Number(formState.start_period)
    ) {
      formErrors.periods = 'End pay period cannot be earlier than start pay period.';
      isValid = false;
    }

    if (!isValid) {
      toast.add({
        severity: 'warn',
        summary: 'Validation Warning',
        detail: 'Please complete all required fields before saving.',
        life: 4000,
      });
    }

    return isValid;
  }

  // Generate Modal State
  const isGenerateModalOpen = ref(false);
  const selectedPeriodId = ref<number | null>(null);
  const generateResult = ref<GenerateResult | null>(null);

  // Debounced Search Handler
  const debouncedFetch = debounce(() => {
    fetchEntries();
  }, 300);

  watch(searchQuery, () => {
    currentPage.value = 1;
    debouncedFetch();
  });

  watch([selectedTransType, selectedKind, selectedFrequency, selectedActive, selectedPeriodId], () => {
    currentPage.value = 1;
    fetchEntries();
  });

  watch(currentPage, () => {
    fetchEntries();
  });

  // Server Metrics State
  const serverMetrics = ref({
    totalTemplatesCount: 0,
    activeEarningsCount: 0,
    activeDeductionsCount: 0,
    totalActiveMonthlyAmount: 0,
  });

  // Summary Metrics
  const totalTemplatesCount = computed(() => serverMetrics.value.totalTemplatesCount || totalItems.value);
  const activeEarningsCount = computed(() => serverMetrics.value.activeEarningsCount);
  const activeDeductionsCount = computed(() => serverMetrics.value.activeDeductionsCount);
  const totalActiveMonthlyAmount = computed(() => serverMetrics.value.totalActiveMonthlyAmount);

  const paginationData = computed(() => {
    const total = totalItems.value;
    const from = total > 0 ? (currentPage.value - 1) * perPage.value + 1 : 0;
    const to = Math.min(currentPage.value * perPage.value, total);
    const lastPage = Math.ceil(total / perPage.value) || 1;
    return {
      from,
      to,
      total,
      currentPage: currentPage.value,
      lastPage,
    };
  });

  // Fetch Core Data
  async function fetchEntries() {
    isLoading.value = true;
    try {
      const res = await api.getRecurringEntries({
        search: searchQuery.value,
        idpayperiod: selectedPeriodId.value || undefined,
        idtranstype: selectedTransType.value,
        kind: selectedKind.value,
        frequency: selectedFrequency.value,
        active: selectedActive.value,
        page: currentPage.value,
        per_page: perPage.value,
      });
      entries.value = res.data;
      totalItems.value = res.total;
      if (res.metrics) {
        serverMetrics.value = res.metrics;
      }
    } catch (err) {
      console.error('Failed to fetch recurring entries:', err);
    } finally {
      isLoading.value = false;
    }
  }

  async function loadSelectOptions() {
    try {
      const [ttList, empList, periodList] = await Promise.all([
        api.getTransactionTypes(),
        api.getEmployees(),
        api.getPeriods(),
      ]);
      transactionTypes.value = ttList;
      employees.value = empList;
      periods.value = periodList;

      // Default select the first open period for generation modal
      const openPeriod = periodList.find((p) => p.pay_process_status === 0);
      if (openPeriod) {
        selectedPeriodId.value = openPeriod.id;
      }
    } catch (err) {
      console.error('Failed to load select options:', err);
    }
  }

  // Modal Actions
  function openCreateModal() {
    editingEntry.value = null;
    Object.assign(formState, {
      ...initialFormState,
      idacct: employees.value.length > 0 ? employees.value[0].id : '',
      idaccts: [],
      idtranstype: transactionTypes.value.length > 0 ? transactionTypes.value[0].id : '',
      kind: transactionTypes.value.length > 0 ? transactionTypes.value[0].kind : 'earning',
    });
    isFormModalOpen.value = true;
  }

  function openEditModal(entry: PayrollRecurringEntry) {
    editingEntry.value = entry;
    const targetAccts = entry.idaccts && Array.isArray(entry.idaccts) && entry.idaccts.length > 0
      ? entry.idaccts.map(Number)
      : (entry.idacct ? [Number(entry.idacct)] : []);

    Object.assign(formErrors, { idacct: '', idtranstype: '', amount: '', periods: '' });
    Object.assign(formState, {
      id: entry.id,
      idacct: targetAccts.length > 0 ? targetAccts[0] : '',
      idaccts: targetAccts,
      idtranstype: entry.idtranstype,
      kind: entry.kind,
      amount: entry.amount,
      frequency: entry.frequency,
      start_period: entry.start_period,
      end_period: entry.end_period,
      active: entry.active,
      remarks: entry.remarks || '',
    });
    isFormModalOpen.value = true;
  }

  function closeFormModal() {
    isFormModalOpen.value = false;
    editingEntry.value = null;
    Object.assign(formErrors, { idacct: '', idtranstype: '', amount: '', periods: '' });
  }

  // Delete Modal State
  const isDeleteModalOpen = ref(false);
  const entryToDelete = ref<PayrollRecurringEntry | null>(null);
  const isDeleting = ref(false);

  function promptDeleteEntry(entry: PayrollRecurringEntry) {
    entryToDelete.value = entry;
    isDeleteModalOpen.value = true;
  }

  function closeDeleteModal() {
    isDeleteModalOpen.value = false;
    entryToDelete.value = null;
  }

  async function executeDeleteEntry() {
    if (!entryToDelete.value) return;
    isDeleting.value = true;
    try {
      await api.deleteRecurringEntry(entryToDelete.value.id);
      toast.add({
        severity: 'success',
        summary: 'Deleted',
        detail: `Recurring entry template for ${entryToDelete.value.employee_name} deleted.`,
        life: 3500,
      });
      closeDeleteModal();
      await fetchEntries();
    } catch (err: any) {
      console.error('Failed to delete recurring entry:', err);
      toast.add({
        severity: 'error',
        summary: 'Error',
        detail: err?.response?.data?.message || 'Failed to delete recurring entry template.',
        life: 4000,
      });
    } finally {
      isDeleting.value = false;
    }
  }

  async function handleSaveEntry() {
    if (!validateForm()) {
      return;
    }

    isSaving.value = true;
    try {
      const targetEmpIds = formState.idaccts.length > 0
        ? formState.idaccts.map(Number)
        : (formState.idacct ? [Number(formState.idacct)] : []);

      const payload: any = {
        ...formState,
        idacct: targetEmpIds.length > 0 ? targetEmpIds[0] : null,
        idaccts: targetEmpIds,
        idtranstype: Number(formState.idtranstype),
        start_period: formState.start_period ? Number(formState.start_period) : null,
        end_period: formState.end_period ? Number(formState.end_period) : null,
      };

      await api.saveRecurringEntry(payload);

      toast.add({
        severity: 'success',
        summary: 'Success',
        detail: editingEntry.value ? 'Recurring entry updated successfully.' : 'Recurring entry template(s) created.',
        life: 3000,
      });

      closeFormModal();
      await fetchEntries();
    } catch (err: any) {
      console.error('Failed to save recurring entry:', err);
      toast.add({
        severity: 'error',
        summary: 'Error',
        detail: err?.response?.data?.message || 'Failed to save recurring entry template.',
        life: 4000,
      });
    } finally {
      isSaving.value = false;
    }
  }

  async function handleToggleActive(entry: PayrollRecurringEntry) {
    const newStatus = entry.active === 1 ? 0 : 1;
    try {
      await api.toggleActiveStatus(entry.id, newStatus);
      entry.active = newStatus;
      toast.add({
        severity: 'info',
        summary: 'Status Updated',
        detail: `Recurring template is now ${newStatus === 1 ? 'Active' : 'Inactive'}.`,
        life: 2500,
      });
    } catch (err: any) {
      console.error('Failed to toggle active status:', err);
      toast.add({
        severity: 'error',
        summary: 'Error',
        detail: 'Failed to update template active status.',
        life: 4000,
      });
    }
  }

  // Generation Modal Actions
  function openGenerateModal() {
    generateResult.value = null;
    isGenerateModalOpen.value = true;
  }

  function closeGenerateModal() {
    isGenerateModalOpen.value = false;
    generateResult.value = null;
  }

  async function handleGenerateEntries() {
    if (!selectedPeriodId.value) return;

    isGenerating.value = true;
    try {
      const res = await api.generateRecurringEntries(selectedPeriodId.value);
      generateResult.value = res;
      await fetchEntries();

      toast.add({
        severity: 'success',
        summary: 'Entries Materialized',
        detail: `Generated +${res.generated_count} line items for ${res.period_name} (${res.skipped_count} skipped).`,
        life: 3000,
      });
    } catch (err: any) {
      console.error('Failed to generate recurring entries:', err);
      toast.add({
        severity: 'error',
        summary: 'Generation Failed',
        detail: err?.response?.data?.message || 'Failed to materialize recurring entries.',
        life: 4000,
      });
    } finally {
      isGenerating.value = false;
    }
  }

  function resetFilters() {
    searchQuery.value = '';
    selectedTransType.value = '';
    selectedKind.value = '';
    selectedFrequency.value = '';
    selectedActive.value = '';
    currentPage.value = 1;
    fetchEntries();
  }

  onMounted(() => {
    loadSelectOptions();
    fetchEntries();
  });

  onUnmounted(() => {
    debouncedFetch.cancel();
  });

  return {
    isLoading,
    isSaving,
    isGenerating,
    entries,
    totalItems,
    transactionTypes,
    employees,
    periods,

    // Filter states
    searchQuery,
    selectedTransType,
    selectedKind,
    selectedFrequency,
    selectedActive,
    currentPage,
    perPage,

    // Form Modal
    isFormModalOpen,
    editingEntry,
    formState,
    formErrors,

    // Generate Modal
    isGenerateModalOpen,
    selectedPeriodId,
    generateResult,

    // Delete Modal
    isDeleteModalOpen,
    entryToDelete,
    isDeleting,
    promptDeleteEntry,
    closeDeleteModal,
    executeDeleteEntry,
    handleDeleteEntry: promptDeleteEntry,

    // Metrics
    totalTemplatesCount,
    activeEarningsCount,
    activeDeductionsCount,
    totalActiveMonthlyAmount,
    paginationData,

    // Handlers
    fetchEntries,
    openCreateModal,
    openEditModal,
    closeFormModal,
    handleSaveEntry,
    handleToggleActive,
    openGenerateModal,
    closeGenerateModal,
    handleGenerateEntries,
    resetFilters,
  };
}
