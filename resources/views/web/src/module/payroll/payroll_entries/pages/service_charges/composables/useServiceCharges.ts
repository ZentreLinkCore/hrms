import { ref, reactive, computed, watch, onMounted, onUnmounted } from 'vue';
import { useServiceChargesApi } from '../api/service_charges.api';
import type {
  ServiceChargePool,
  ServiceChargePoolDetail,
  EligibleShare,
  PayPeriodOption,
  TransactionTypeOption,
  ServiceChargeFilterParams,
  ServiceChargeMethod,
} from '../types/types.service_charges';
import { debounce } from '@/src/utils/debounce';
import { confirmAlert } from '@/src/utils/confirmAlert';

export function useServiceCharges() {
  const api = useServiceChargesApi();

  // Loading States
  const isLoading = ref(false);          // pools list
  const isPreviewing = ref(false);       // eligible/share preview
  const isDistributing = ref(false);
  const isLoadingDetail = ref(false);    // transaction-detail modal

  // Transaction-detail modal state
  const isDetailModalOpen = ref(false);
  const selectedPoolDetail = ref<ServiceChargePoolDetail | null>(null);

  // Reference data
  const pools = ref<ServiceChargePool[]>([]);
  const totalPools = ref(0);
  const payPeriodOptions = ref<PayPeriodOption[]>([]);
  const transactionTypeOptions = ref<TransactionTypeOption[]>([]);

  // Raw eligible employees (weight resolved reactively per method).
  const eligibleRaw = ref<Omit<EligibleShare, 'weight' | 'share'>[]>([]);

  // Pool form state (drives the preview)
  const form = reactive<{
    idpayperiod: number | undefined;
    idtranstype: number | null;
    pool_amount: number;
    method: ServiceChargeMethod;
  }>({
    idpayperiod: undefined,
    idtranstype: null,
    pool_amount: 0,
    method: 'hours',
  });

  // List filters
  const filters = reactive<ServiceChargeFilterParams>({
    search: '',
    idpayperiod: '',
    status: '',
    page: 1,
    per_page: 10,
  });

  // Preview pagination + search (client-side over the eligible list)
  const previewSearch = ref('');
  const previewPage = ref(1);
  const previewPerPage = ref(10);

  const selectedPeriod = computed(() =>
    payPeriodOptions.value.find((p) => p.id === form.idpayperiod)
  );

  const isPeriodClosed = computed(() => Boolean(selectedPeriod.value?.is_closed));

  const isPeriodAlreadyDistributed = computed(() => {
    if (!form.idpayperiod) return false;
    return pools.value.some((p) => Number(p.idpayperiod) === Number(form.idpayperiod) && Number(p.status) === 1);
  });

  // Resolve the weight for each employee based on the active method.
  function weightFor(emp: Omit<EligibleShare, 'weight' | 'share'>): number {
    if (form.method === 'hours') return Number(emp.hours) || 0;
    return 1; // equal → every eligible employee weighs 1 (headcount share)
  }

  const totalWeight = computed(() =>
    eligibleRaw.value.reduce((sum, e) => sum + weightFor(e), 0)
  );

  const headcount = computed(() => eligibleRaw.value.length);

  // Σ worked hours of the eligible set (informational + hours-method denominator).
  const totalWorkhours = computed(() =>
    eligibleRaw.value.reduce((sum, e) => sum + (Number(e.hours) || 0), 0)
  );

  // SC hourly rate (hours method) = pool ÷ total worked hours.
  const scHourlyRate = computed(() => {
    const pool = Number(form.pool_amount) || 0;
    if (form.method !== 'hours' || totalWorkhours.value <= 0 || pool <= 0) return 0;
    return pool / totalWorkhours.value;
  });

  // Per-employee amount (equal method) = pool ÷ headcount.
  const perHeadAmount = computed(() => {
    const pool = Number(form.pool_amount) || 0;
    if (form.method !== 'equal' || headcount.value <= 0 || pool <= 0) return 0;
    return pool / headcount.value;
  });

  /**
   * Computed per-employee shares with centavo-remainder reconciliation so
   * `Σ shares === pool_amount` exactly (spec §6 rounding rule). The leftover
   * centavos are added to the largest share.
   */
  const eligibleShares = computed<EligibleShare[]>(() => {
    const pool = Number(form.pool_amount) || 0;
    const tw = totalWeight.value;

    if (headcount.value === 0 || pool <= 0 || tw <= 0) {
      return eligibleRaw.value.map((e) => ({ ...e, weight: weightFor(e), share: 0 }));
    }

    const rows = eligibleRaw.value.map((e) => {
      const weight = weightFor(e);
      const share = Math.round(((pool * weight) / tw) * 100) / 100;
      return { ...e, weight, share };
    });

    // Reconcile rounding remainder onto the largest share.
    const distributed = rows.reduce((sum, r) => sum + r.share, 0);
    const remainder = Math.round((pool - distributed) * 100) / 100;
    if (remainder !== 0 && rows.length > 0) {
      let largestIdx = 0;
      rows.forEach((r, i) => {
        if (r.share > rows[largestIdx].share) largestIdx = i;
      });
      rows[largestIdx].share = Math.round((rows[largestIdx].share + remainder) * 100) / 100;
    }

    return rows;
  });

  const distributedTotal = computed(() =>
    eligibleShares.value.reduce((sum, r) => sum + (Number(r.share) || 0), 0)
  );

  const canDistribute = computed(() =>
    Boolean(form.idpayperiod) &&
    !isPeriodClosed.value &&
    !isPeriodAlreadyDistributed.value &&
    Number(form.pool_amount) > 0 &&
    headcount.value > 0 &&
    totalWeight.value > 0
  );

  // Client-side search filter over computed shares (does not affect totals/reconciliation).
  const filteredEligibleShares = computed<EligibleShare[]>(() => {
    const q = previewSearch.value.trim().toLowerCase();
    if (!q) return eligibleShares.value;
    return eligibleShares.value.filter(
      (e) =>
        e.fullname.toLowerCase().includes(q) ||
        (e.empid ?? '').toLowerCase().includes(q)
    );
  });

  // Paginated preview rows
  const previewRows = computed<EligibleShare[]>(() => {
    const start = (previewPage.value - 1) * previewPerPage.value;
    return filteredEligibleShares.value.slice(start, start + previewPerPage.value);
  });

  const previewPagination = computed(() => {
    const total = filteredEligibleShares.value.length;
    const perPage = previewPerPage.value;
    const page = previewPage.value;
    return {
      from: total === 0 ? 0 : (page - 1) * perPage + 1,
      to: Math.min(page * perPage, total),
      total,
      currentPage: page,
      lastPage: Math.max(1, Math.ceil(total / perPage)),
    };
  });

  // Pools list pagination
  const apiPaginationMeta = ref({ from: 0, to: 0, lastPage: 1 });
  const poolPagination = computed(() => {
    const page = Number(filters.page) || 1;
    const perPage = Number(filters.per_page) || 10;
    const total = totalPools.value || 0;
    return {
      from: apiPaginationMeta.value.from || (total === 0 ? 0 : (page - 1) * perPage + 1),
      to: apiPaginationMeta.value.to || Math.min(page * perPage, total),
      total,
      currentPage: page,
      lastPage: apiPaginationMeta.value.lastPage || Math.max(1, Math.ceil(total / perPage)),
    };
  });

  // Summary metrics
  const totalDistributedAmount = computed(() =>
    pools.value.filter((p) => p.status === 1).reduce((s, p) => s + Number(p.pool_amount || 0), 0)
  );
  const draftCount = computed(() => pools.value.filter((p) => p.status === 0).length);
  const distributedCount = computed(() => pools.value.filter((p) => p.status === 1).length);

  async function fetchPools() {
    isLoading.value = true;
    try {
      const res = await api.getPools(filters);
      pools.value = res.data ?? [];
      totalPools.value = res.total ?? 0;
      apiPaginationMeta.value = {
        from: (res as any).from ?? 0,
        to: (res as any).to ?? 0,
        lastPage: res.last_page ?? 1,
      };
    } catch (err) {
      console.error('Failed to fetch service-charge pools:', err);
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
      form.idpayperiod = periods.find((p) => !p.is_closed)?.id ?? periods[0]?.id;
      // Default "Post Under" to the SERVICE CHARGE earning type; fall back to the
      // first earning type if it hasn't been added to transactiontype yet.
      form.idtranstype = transtypes.find((t) => t.code === 'SVC-CHG')?.id ?? transtypes[0]?.id ?? null;
    } catch (err) {
      console.error('Failed to fetch service-charge init data:', err);
    }
  }

  // Fetch the eligible set for the selected period (scPreview).
  async function fetchEligible() {
    if (!form.idpayperiod) {
      eligibleRaw.value = [];
      return;
    }
    isPreviewing.value = true;
    try {
      eligibleRaw.value = await api.getEligible({
        idpayperiod: form.idpayperiod,
        method: form.method,
      });
      previewPage.value = 1;
    } catch (err) {
      console.error('Failed to fetch eligible employees:', err);
      eligibleRaw.value = [];
    } finally {
      isPreviewing.value = false;
    }
  }

  // Refetch eligible set when the period changes (eligibility is period-scoped).
  watch(() => form.idpayperiod, () => {
    fetchEligible();
  });

  // Method change only re-weights (no refetch); reset preview page.
  watch(() => form.method, () => {
    previewPage.value = 1;
  });

  // Reset preview page when the search query changes.
  watch(previewSearch, () => {
    previewPage.value = 1;
  });

  const debouncedFetchPools = debounce(() => {
    filters.page = 1;
    fetchPools();
  }, 300);

  watch(() => filters.search, () => debouncedFetchPools());
  watch([() => filters.idpayperiod, () => filters.status], () => {
    filters.page = 1;
    fetchPools();
  });

  async function distribute() {
    if (!canDistribute.value) {
      await confirmAlert({
        type: 'warning',
        title: 'Cannot Distribute',
        message: isPeriodClosed.value
          ? 'The selected pay period is closed. Choose an open period to distribute.'
          : 'Enter a pool amount and make sure there are eligible employees with a valid weight.',
      });
      return;
    }

    const confirmed = await confirmAlert({
      type: 'update',
      title: 'Distribute Service Charge',
      message: `Distribute ₱${Number(form.pool_amount).toLocaleString('en-US', { minimumFractionDigits: 2 })} across ${headcount.value} eligible employee(s) for ${selectedPeriod.value?.period_name}? This creates one earning payroll entry per employee.`,
      confirmText: 'Distribute',
      cancelText: 'Cancel',
    });
    if (!confirmed) return;

    isDistributing.value = true;
    try {
      await api.distribute({
        idpayperiod: form.idpayperiod!,
        idtranstype: form.idtranstype,
        pool_amount: Number(form.pool_amount),
        method: form.method,
      });
      filters.page = 1;
      await fetchPools();
      form.pool_amount = 0;
      await confirmAlert({
        type: 'success',
        title: 'Service Charge Distributed',
        message: 'Per-employee shares have been posted as payroll entries.',
      });
    } catch (err: any) {
      console.error('Failed to distribute service charge:', err);
      const serverMessage = err?.response?.data?.message;
      await confirmAlert({
        type: 'danger',
        title: 'Distribution Failed',
        message: typeof serverMessage === 'string' && serverMessage
          ? serverMessage
          : 'An error occurred while distributing the service charge. Please try again.',
      });
    } finally {
      isDistributing.value = false;
    }
  }

  async function deletePool(pool: ServiceChargePool) {
    if (pool.status === 1) {
      const proceed = await confirmAlert({
        type: 'danger',
        title: 'Delete Distributed Pool',
        message: `"${pool.payperiod_name}" is already distributed. Deleting it will remove its ${pool.headcount} payroll entry row(s). Continue?`,
        confirmText: 'Delete',
        cancelText: 'Cancel',
      });
      if (!proceed) return;
    } else {
      const proceed = await confirmAlert({
        type: 'danger',
        title: 'Delete Pool',
        message: `Delete the draft service-charge pool for "${pool.payperiod_name}"?`,
        confirmText: 'Delete',
        cancelText: 'Cancel',
      });
      if (!proceed) return;
    }

    try {
      await api.deletePool(pool.id);
      await fetchPools();
      await confirmAlert({
        type: 'success',
        title: 'Pool Deleted',
        message: 'The service-charge pool has been removed.',
      });
    } catch (err) {
      console.error('Failed to delete pool:', err);
    }
  }

  async function openDetailModal(pool: ServiceChargePool) {
    selectedPoolDetail.value = null;
    isDetailModalOpen.value = true;
    isLoadingDetail.value = true;
    try {
      selectedPoolDetail.value = await api.getPoolDetail(pool.id);
    } catch (err) {
      console.error('Failed to load service-charge detail:', err);
    } finally {
      isLoadingDetail.value = false;
    }
  }

  function closeDetailModal() {
    isDetailModalOpen.value = false;
    selectedPoolDetail.value = null;
  }

  function handlePreviewPageChange(page: number) {
    previewPage.value = page;
  }

  function handlePoolPageChange(page: number) {
    filters.page = page;
    fetchPools();
  }

  function resetFilters() {
    filters.search = '';
    filters.idpayperiod = '';
    filters.status = '';
    filters.page = 1;
    fetchPools();
  }

  onMounted(async () => {
    await fetchInitData();
    await Promise.all([fetchPools(), fetchEligible()]);
  });

  onUnmounted(() => {
    debouncedFetchPools.cancel();
  });

  return {
    // loading
    isLoading,
    isPreviewing,
    isDistributing,
    isLoadingDetail,

    // detail modal
    isDetailModalOpen,
    selectedPoolDetail,

    // data
    pools,
    totalPools,
    payPeriodOptions,
    transactionTypeOptions,
    form,
    filters,

    // preview
    previewSearch,
    previewRows,
    previewPagination,
    eligibleShares,
    filteredEligibleShares,
    totalWeight,
    totalWorkhours,
    scHourlyRate,
    perHeadAmount,
    headcount,
    distributedTotal,
    selectedPeriod,
    isPeriodClosed,
    isPeriodAlreadyDistributed,
    canDistribute,

    // pool list
    poolPagination,
    totalDistributedAmount,
    draftCount,
    distributedCount,

    // actions
    fetchPools,
    distribute,
    deletePool,
    openDetailModal,
    closeDetailModal,
    handlePreviewPageChange,
    handlePoolPageChange,
    resetFilters,
  };
}
