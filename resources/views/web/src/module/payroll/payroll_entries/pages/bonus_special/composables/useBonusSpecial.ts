import { ref, reactive, computed, watch, onMounted, onUnmounted } from 'vue';
import { useBonusSpecialApi } from '../api/bonus_special.api';
import type {
  BonusRun,
  BonusRunEntry,
  PayPeriodOption,
  TransactionTypeOption,
  BonusCandidate,
  BonusRunFilterParams,
  BonusRunKind,
  BonusRunMode,
} from '../types/types.bonus_special';
import { debounce } from '@/src/utils/debounce';
import { confirmAlert } from '@/src/utils/confirmAlert';

export function useBonusSpecial() {
  const api = useBonusSpecialApi();

  // Loading States
  const isLoading = ref(false);
  const isSaving = ref(false);
  const isPosting = ref(false);
  const isFetchingCandidates = ref(false);

  // Data Arrays
  const runs = ref<BonusRun[]>([]);
  const totalRuns = ref(0);
  const payPeriodOptions = ref<PayPeriodOption[]>([]);
  const transactionTypeOptions = ref<TransactionTypeOption[]>([]);
  const candidateEmployees = ref<BonusCandidate[]>([]);

  // Filter States
  const filters = reactive<BonusRunFilterParams>({
    search: '',
    idpayperiod: '',
    idtranstype: '',
    status: '',
    page: 1,
    per_page: 10,
  });

  // Modal States
  const isFormModalOpen = ref(false);
  const isDetailModalOpen = ref(false);
  const selectedRun = ref<BonusRun | null>(null);
  const selectedRunEntries = ref<BonusRunEntry[]>([]);

  // Form State
  const formId = ref<number | undefined>(undefined);
  const formIdPayPeriod = ref<number | undefined>(undefined);
  const formIdTransType = ref<number | undefined>(undefined);
  const formName = ref('');
  const formKind = ref<BonusRunKind>('earning');
  const formMode = ref<BonusRunMode>('fixed');
  const formDefaultFixedAmount = ref<number>(5000);

  // Form Employee Selection State
  const formCandidateSearch = ref('');
  const formSelectedDepartment = ref('');
  const formCandidates = ref<BonusCandidate[]>([]);

  // Watch transaction type changes to auto-set default kind
  watch(formIdTransType, (newVal) => {
    if (newVal) {
      const tt = transactionTypeOptions.value.find((t) => t.id === newVal);
      if (tt) {
        formKind.value = tt.kind;
      }
    }
  });

  // Summary Metrics
  const totalDraftAmount = computed(() =>
    runs.value.filter((r) => r.status === 0).reduce((acc, r) => acc + Number(r.total_amount || 0), 0)
  );

  const totalDraftCount = computed(() => runs.value.filter((r) => r.status === 0).length);

  const totalPostedAmount = computed(() =>
    runs.value.filter((r) => r.status === 1).reduce((acc, r) => acc + Number(r.total_amount || 0), 0)
  );

  const totalPostedCount = computed(() => runs.value.filter((r) => r.status === 1).length);

  const selectedCandidateCount = computed(() =>
    formCandidates.value.filter((c) => c.selected).length
  );

  const calculatedFormTotalAmount = computed(() =>
    formCandidates.value
      .filter((c) => c.selected)
      .reduce((sum, c) => sum + (Number(c.amount) || 0), 0)
  );

  const apiPaginationMeta = ref<{ from: number; to: number; lastPage: number }>({
    from: 0,
    to: 0,
    lastPage: 1,
  });

  const paginationData = computed(() => {
    const page = Number(filters.page) || 1;
    const perPage = Number(filters.per_page) || 10;
    const total = totalRuns.value || 0;
    const from = apiPaginationMeta.value.from || (total === 0 ? 0 : (page - 1) * perPage + 1);
    const to = apiPaginationMeta.value.to || Math.min(page * perPage, total);
    const lastPage = apiPaginationMeta.value.lastPage || Math.max(1, Math.ceil(total / perPage));

    return {
      from,
      to,
      total,
      currentPage: page,
      lastPage,
    };
  });

  // Debounced filter search
  const debouncedFetchRuns = debounce(() => {
    filters.page = 1;
    fetchRuns();
  }, 300);

  watch(
    () => filters.search,
    () => {
      debouncedFetchRuns();
    }
  );

  watch(
    [() => filters.idpayperiod, () => filters.idtranstype, () => filters.status],
    () => {
      filters.page = 1;
      fetchRuns();
    }
  );

  async function fetchRuns() {
    isLoading.value = true;
    try {
      const res: any = await api.getRuns(filters);
      runs.value = res.data ?? [];
      totalRuns.value = res.total ?? 0;
      apiPaginationMeta.value = {
        from: res.from ?? 0,
        to: res.to ?? 0,
        lastPage: res.last_page ?? 1,
      };
    } catch (err) {
      console.error('Failed to fetch bonus runs:', err);
    } finally {
      isLoading.value = false;
    }
  }

  async function fetchInitData() {
    try {
      const [periods, transtypes] = await Promise.all([
        api.getPayPeriods(),
        api.getTransactionTypes(),
      ]);
      payPeriodOptions.value = periods;
      transactionTypeOptions.value = transtypes;
    } catch (err) {
      console.error('Failed to fetch initial options:', err);
    }
  }

  async function fetchCandidates() {
    isFetchingCandidates.value = true;
    try {
      const candidates = await api.getCandidates();
      // Initialize with default amount if fixed mode
      formCandidates.value = candidates.map((c) => ({
        ...c,
        amount: formMode.value === 'fixed' ? formDefaultFixedAmount.value : (c.amount || 0),
        selected: false,
      }));
    } catch (err) {
      console.error('Failed to fetch candidates:', err);
    } finally {
      isFetchingCandidates.value = false;
    }
  }

  // Filter candidates visible in employee picker
  const filteredCandidates = computed(() => {
    let list = formCandidates.value;

    if (formCandidateSearch.value) {
      const q = formCandidateSearch.value.toLowerCase();
      list = list.filter(
        (c) => c.fullname.toLowerCase().includes(q) || c.empid.toLowerCase().includes(q)
      );
    }

    if (formSelectedDepartment.value) {
      list = list.filter((c) => c.department === formSelectedDepartment.value);
    }

    return list;
  });

  const availableDepartments = computed(() => {
    const set = new Set<string>();
    formCandidates.value.forEach((c) => {
      if (c.department) set.add(c.department);
    });
    return Array.from(set);
  });

  function openCreateModal() {
    formId.value = undefined;
    formName.value = '';
    formIdPayPeriod.value = payPeriodOptions.value.find((p) => !p.is_closed)?.id || payPeriodOptions.value[0]?.id;
    formIdTransType.value = transactionTypeOptions.value[0]?.id;
    formKind.value = transactionTypeOptions.value[0]?.kind || 'earning';
    formMode.value = 'fixed';
    formDefaultFixedAmount.value = 5000;
    formCandidateSearch.value = '';
    formSelectedDepartment.value = '';

    fetchCandidates();
    isFormModalOpen.value = true;
  }

  async function openEditModal(run: BonusRun) {

    formId.value = run.id;
    formName.value = run.name;
    formIdPayPeriod.value = run.idpayperiod;
    formIdTransType.value = run.idtranstype;
    formKind.value = run.kind;
    formMode.value = run.mode;
    formDefaultFixedAmount.value = run.mode === 'fixed' ? (run.total_amount / (run.headcount || 1)) : 5000;
    formCandidateSearch.value = '';
    formSelectedDepartment.value = '';

    isFetchingCandidates.value = true;
    isFormModalOpen.value = true;

    try {
      const { entries } = await api.getRunDetails(run.id);
      const allCandidates = await api.getCandidates();

      const entryMap = new Map<string, number>();
      if (Array.isArray(entries)) {
        for (const e of entries) {
          if (e.empid) entryMap.set(String(e.empid).trim().toLowerCase(), Number(e.amount) || 0);
          if ((e as any).idacct) entryMap.set(`id:${(e as any).idacct}`, Number(e.amount) || 0);
        }
      }

      formCandidates.value = allCandidates.map((c) => {
        const keyEmpid = c.empid ? String(c.empid).trim().toLowerCase() : '';
        const keyIdacct = (c as any).idacct ? `id:${(c as any).idacct}` : ((c as any).id ? `id:${(c as any).id}` : '');

        const isSelected = (Boolean(keyEmpid) && entryMap.has(keyEmpid)) || (Boolean(keyIdacct) && entryMap.has(keyIdacct));
        const matchedAmount = (keyEmpid && entryMap.get(keyEmpid)) ?? (keyIdacct && entryMap.get(keyIdacct)) ?? 0;

        return {
          ...c,
          selected: isSelected,
          amount: isSelected ? matchedAmount : (run.mode === 'fixed' ? formDefaultFixedAmount.value : 0),
        };
      });
    } catch (err) {
      console.error('Failed to load run details for edit:', err);
    } finally {
      isFetchingCandidates.value = false;
    }
  }

  async function openDetailModal(run: BonusRun) {
    selectedRun.value = run;
    selectedRunEntries.value = [];
    isDetailModalOpen.value = true;

    try {
      const { entries } = await api.getRunDetails(run.id);
      selectedRunEntries.value = entries;
    } catch (err) {
      console.error('Failed to fetch run details:', err);
    }
  }

  function closeFormModal() {
    isFormModalOpen.value = false;
  }

  function closeDetailModal() {
    isDetailModalOpen.value = false;
    selectedRun.value = null;
    selectedRunEntries.value = [];
  }

  function toggleSelectAllCandidates(select: boolean) {
    filteredCandidates.value.forEach((c) => {
      c.selected = select;
      if (select && formMode.value === 'fixed' && !c.amount) {
        c.amount = formDefaultFixedAmount.value;
      }
    });
  }

  function applyFixedAmountToAll(amount: number) {
    formDefaultFixedAmount.value = amount;
    formCandidates.value.forEach((c) => {
      c.amount = amount;
    });
  }

  watch(formMode, (newMode) => {
    if (newMode === 'fixed') {
      applyFixedAmountToAll(formDefaultFixedAmount.value);
    }
  });

  async function saveRun(postImmediately = false) {
    if (!formName.value.trim()) {
      await confirmAlert({
        type: 'warning',
        title: 'Validation Error',
        message: 'Please enter a name for the bonus run.',
      });
      return;
    }

    if (!formIdPayPeriod.value) {
      await confirmAlert({
        type: 'warning',
        title: 'Validation Error',
        message: 'Please select a target pay period.',
      });
      return;
    }

    if (!formIdTransType.value && transactionTypeOptions.value.length > 0) {
      await confirmAlert({
        type: 'warning',
        title: 'Validation Error',
        message: 'Please select a transaction type.',
      });
      return;
    }

    const selectedEntries = formCandidates.value
      .filter((c) => c.selected)
      .map((c) => ({ empid: c.empid, amount: Number(c.amount) || 0 }));

    if (selectedEntries.length === 0) {
      await confirmAlert({
        type: 'warning',
        title: 'Validation Error',
        message: 'Please select at least one employee to receive this bonus.',
      });
      return;
    }

    isSaving.value = true;
    try {
      const payload = {
        id: formId.value,
        idpayperiod: formIdPayPeriod.value,
        idtranstype: formIdTransType.value,
        name: formName.value.trim(),
        kind: formKind.value,
        mode: formMode.value,
        default_fixed_amount: formDefaultFixedAmount.value,
        entries: selectedEntries,
        status: (postImmediately ? 1 : 0) as 0 | 1,
      };

      await api.saveRun(payload);
      isFormModalOpen.value = false;
      await fetchRuns();

      await confirmAlert({
        type: 'success',
        title: postImmediately ? 'Bonus Run Posted' : 'Bonus Run Saved',
        message: postImmediately
          ? 'The bonus run has been successfully created and posted into payroll entries.'
          : 'The draft bonus run has been saved successfully.',
        confirmText: 'OK',
      });
    } catch (err: any) {
      console.error('Failed to save bonus run:', err);
      // Surface the real backend message (e.g. closed pay period, missing table)
      // instead of a generic string, so save failures are diagnosable.
      const serverMessage = err?.response?.data?.message;
      await confirmAlert({
        type: 'danger',
        title: 'Save Failed',
        message:
          typeof serverMessage === 'string' && serverMessage
            ? serverMessage
            : 'An error occurred while saving the bonus run. Please try again.',
      });
    } finally {
      isSaving.value = false;
    }
  }

  async function postRun(run: BonusRun) {
    if (run.status === 1) return;

    const confirmed = await confirmAlert({
      type: 'update',
      title: 'Post Bonus Run',
      message: `Are you sure you want to post "${run.name}"? This will create payroll entries for ${run.headcount} employee(s) totaling ₱${Number(run.total_amount).toLocaleString('en-US', { minimumFractionDigits: 2 })}.`,
      confirmText: 'Post Run',
      cancelText: 'Cancel',
    });

    if (!confirmed) return;

    isPosting.value = true;
    try {
      await api.postRun(run.id);
      await fetchRuns();
      await confirmAlert({
        type: 'success',
        title: 'Run Posted Successfully',
        message: `Bonus run "${run.name}" is now posted and locked into the pay period.`,
      });
    } catch (err) {
      console.error('Failed to post run:', err);
    } finally {
      isPosting.value = false;
    }
  }

  async function deleteRun(run: BonusRun) {
    if (run.status === 1) {
      await confirmAlert({
        type: 'warning',
        title: 'Cannot Delete',
        message: 'Posted bonus runs cannot be deleted directly. Unpost or reverse the payroll period first.',
      });
      return;
    }

    const confirmed = await confirmAlert({
      type: 'danger',
      title: 'Delete Bonus Run',
      message: `Are you sure you want to delete draft run "${run.name}"? All associated per-employee entries will be permanently deleted.`,
      confirmText: 'Delete',
      cancelText: 'Cancel',
    });

    if (!confirmed) return;

    try {
      await api.deleteRun(run.id);
      await fetchRuns();
      await confirmAlert({
        type: 'success',
        title: 'Run Deleted',
        message: `Bonus run "${run.name}" has been deleted.`,
      });
    } catch (err) {
      console.error('Failed to delete run:', err);
    }
  }

  function handlePageChange(newPage: number) {
    filters.page = newPage;
    fetchRuns();
  }

  function resetFilters() {
    filters.search = '';
    filters.idpayperiod = '';
    filters.idtranstype = '';
    filters.status = '';
    filters.page = 1;
    fetchRuns();
  }

  onMounted(async () => {
    await fetchInitData();
    await fetchRuns();
  });

  onUnmounted(() => {
    debouncedFetchRuns.cancel();
  });

  return {
    // State
    isLoading,
    isSaving,
    isPosting,
    isFetchingCandidates,
    runs,
    totalRuns,
    payPeriodOptions,
    transactionTypeOptions,
    filters,

    // Modal
    isFormModalOpen,
    isDetailModalOpen,
    selectedRun,
    selectedRunEntries,

    // Form
    formId,
    formIdPayPeriod,
    formIdTransType,
    formName,
    formKind,
    formMode,
    formDefaultFixedAmount,
    formCandidateSearch,
    formSelectedDepartment,
    formCandidates,
    filteredCandidates,
    availableDepartments,

    // Computeds
    totalDraftAmount,
    totalDraftCount,
    totalPostedAmount,
    totalPostedCount,
    selectedCandidateCount,
    calculatedFormTotalAmount,
    paginationData,

    // Actions
    fetchRuns,
    openCreateModal,
    openEditModal,
    openDetailModal,
    closeFormModal,
    closeDetailModal,
    toggleSelectAllCandidates,
    applyFixedAmountToAll,
    saveRun,
    postRun,
    deleteRun,
    handlePageChange,
    resetFilters,
  };
}
