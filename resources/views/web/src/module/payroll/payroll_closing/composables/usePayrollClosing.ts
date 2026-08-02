import type { PayrollClosingItem, PayrollException } from '../types/types.payroll_closing';
import { onMounted, ref, computed, watch } from "vue";
import { useRoute, useRouter } from "vue-router";
import { usePayrollClosingApi } from '../api/payroll_closing.api';

export function usePayrollClosing() {
  const apiRequest = usePayrollClosingApi();
  const route = useRoute();
  const router = useRouter();

  const activeTab = ref<'regular' | '13th' | 'year_end'>('regular');
  const selectedCutoffPeriod = ref<Date[]>([]);
  const period = ref<{
    id: number | null;
    period_start: string;
    period_end: string;
    check_period_flag: boolean;
  }>({
    id: null,
    period_start: "",
    period_end: "",
    check_period_flag: true
  });

  const statusData = ref({
    status: "Open",
    tk_status: "Closed",
    totalEmployees: 0,
    processedCount: 0,
    pendingCount: 0,
    pendingRetroCount: 0,
    exceptionsCount: 0,
    totalGross: 0,
    totalNet: 0
  });

  const exceptions = ref<PayrollException[]>([]);
  const exceptionsPage = ref(1);
  const exceptionsPerPage = ref(5);
  const exceptionsTotalCount = ref(0);
  const exceptionsTotalPages = computed(() => {
    return Math.ceil(exceptionsTotalCount.value / exceptionsPerPage.value) || 1;
  });
  const exceptionsPaginationData = computed(() => {
    const total = exceptionsTotalCount.value;
    const from = total ? (exceptionsPage.value - 1) * exceptionsPerPage.value + 1 : 0;
    const to = Math.min(exceptionsPage.value * exceptionsPerPage.value, total);
    return { from, to, total };
  });
  const history = ref<PayrollClosingItem[]>([]);
  const periodsList = ref<any[]>([]);
  const selectedPeriodId = ref<number | null>(null);
  const availableYears = ref<string[]>([]);
  const activeYear = ref<string>('');
  const isLoading = ref<boolean>(true);

  const periodsOptions = computed(() =>
    periodsList.value.map(p => ({
      value: p.id,
      label: `${p.period_start} to ${p.period_end}`
    }))
  );

  watch(() => period.value.id, (newId) => {
    if (newId) {
      selectedPeriodId.value = newId;
    }
  }, { immediate: true });

  const onPeriodSelect = async (val: any) => {
    const pId = val && typeof val === 'object' ? val.value : val;
    if (!pId) return;
    const found = periodsList.value.find(p => String(p.id) === String(pId));
    if (found) {
      period.value.id = found.id;
      period.value.period_start = found.period_start;
      period.value.period_end = found.period_end;
      selectedPeriodId.value = found.id;
      await loadPeriodData({ idperiod: found.id, from: found.period_start, to: found.period_end });
    }
  };

  // Simulation settings toggles for design review
  const simulateTkOpen = ref(false);

  // Modal refs
  const isLockModalActive = ref<boolean>(false);
  const isUnlockModalActive = ref<boolean>(false);
  const commentsText = ref("");

  const periodKey = computed(() => {
    return `${period.value.period_start}_${period.value.period_end}`;
  });

  async function loadPeriodData(params: Record<string, any> = {}) {
    if (!period.value.id && !params.idperiod && !period.value.period_start) {
      return;
    }
    // Reset exceptions page when loading a new period
    exceptionsPage.value = 1;
    isLoading.value = true;
    try {
      const query: Record<string, any> = {
        ...(period.value.period_start && period.value.period_end
          ? { from: period.value.period_start, to: period.value.period_end }
          : {}),
        ...(period.value.id ? { idperiod: period.value.id } : {}),
        tk_open: simulateTkOpen.value,
        cycle: activeTab.value,
        ...params
      };

      const statusRes = await apiRequest.getPeriodLockStatus(query);
      statusData.value = statusRes;

      if (statusRes.period) {
        period.value = {
          ...period.value,
          id: statusRes.period.id,
          period_start: statusRes.period.period_start,
          period_end: statusRes.period.period_end
        };
        const sdate = statusRes.period.period_start;
        const edate = statusRes.period.period_end;
        selectedCutoffPeriod.value = [
          new Date(`${sdate}T00:00:00+08:00`),
          new Date(`${edate}T00:00:00+08:00`)
        ];

        // Keep URL in sync with resolved period
        if (route.query.from !== sdate || route.query.to !== edate) {
          router.push({ query: { from: sdate, to: edate } });
        }
      }

      // Exceptions
      await fetchExceptionsList();

      await fetchHistoryLogs();
      await fetchPeriodsList(activeYear.value);
    } catch (err) {
      console.error("Failed to load payroll closing period details", err);
    } finally {
      isLoading.value = false;
    }
  }

  const activeCutoff = ref<any>(null);

  async function fetchActiveCutoff() {
    try {
      const res = await apiRequest.getPeriodsList(undefined, { for_closing: 1, cycle: activeTab.value });
      if (res.periods && res.periods.length > 0) {
        activeCutoff.value = res.periods[0];
      } else {
        activeCutoff.value = null;
      }
    } catch (err) {
      console.error("Failed to fetch active cutoff", err);
    }
  }

  onMounted(async () => {
    isLoading.value = true;
    await fetchPeriodsList(activeYear.value);
    await fetchActiveCutoff();
    await fetchHistoryLogs();
    if (route.query.from && route.query.to) {
      const sdate = route.query.from as string;
      const edate = route.query.to as string;
      const match = periodsList.value.find(p => p.period_start === sdate && p.period_end === edate);
      if (match) {
        period.value.period_start = sdate;
        period.value.period_end = edate;
        period.value.id = match.id;
        selectedCutoffPeriod.value = [
          new Date(`${sdate}T00:00:00+08:00`),
          new Date(`${edate}T00:00:00+08:00`)
        ];
        await loadPeriodData();
      } else if (activeCutoff.value) {
        period.value.id = activeCutoff.value.id;
        period.value.period_start = activeCutoff.value.period_start;
        period.value.period_end = activeCutoff.value.period_end;
        selectedCutoffPeriod.value = [
          new Date(`${activeCutoff.value.period_start}T00:00:00+08:00`),
          new Date(`${activeCutoff.value.period_end}T00:00:00+08:00`)
        ];
        router.push({ query: { from: activeCutoff.value.period_start, to: activeCutoff.value.period_end } });
        await loadPeriodData();
      } else {
        isLoading.value = false;
      }
    } else {
      if (activeCutoff.value) {
        period.value.id = activeCutoff.value.id;
        period.value.period_start = activeCutoff.value.period_start;
        period.value.period_end = activeCutoff.value.period_end;
        selectedCutoffPeriod.value = [
          new Date(`${activeCutoff.value.period_start}T00:00:00+08:00`),
          new Date(`${activeCutoff.value.period_end}T00:00:00+08:00`)
        ];
        router.push({ query: { from: activeCutoff.value.period_start, to: activeCutoff.value.period_end } });
        await loadPeriodData();
      } else {
        isLoading.value = false;
      }
    }
  });

  watch(
    () => route.query,
    async (newQuery) => {
      const routeFrom = newQuery.from as string || "";
      const routeTo = newQuery.to as string || "";
      if (routeFrom !== period.value.period_start || routeTo !== period.value.period_end) {
        period.value.period_start = routeFrom;
        period.value.period_end = routeTo;
        period.value.id = null; // re-resolve ID
        const match = periodsList.value.find(p => p.period_start === routeFrom && p.period_end === routeTo);
        if (match) {
          period.value.id = match.id;
        }
        if (routeFrom && routeTo) {
          selectedCutoffPeriod.value = [
            new Date(`${routeFrom}T00:00:00+08:00`),
            new Date(`${routeTo}T00:00:00+08:00`)
          ];
        } else {
          selectedCutoffPeriod.value = [];
        }
        await loadPeriodData();
      }
    },
    { deep: true }
  );

  async function fetchPeriodsList(year?: string) {
    try {
      const targetYear = (activeTab.value === '13th' || activeTab.value === 'year_end') ? undefined : year;
      const res = await apiRequest.getPeriodsList(targetYear, { cycle: activeTab.value });
      periodsList.value = res.periods || [];
      availableYears.value = res.years || [];
      activeYear.value = res.year || res.selected_year || year || '';
    } catch (err) {
      console.error("Failed to fetch periods list", err);
    }
  }

  async function fetchHistoryLogs() {
    try {
      const historyRes = await apiRequest.getLockHistory();
      history.value = historyRes;
    } catch (err) {
      console.error("Failed to fetch history logs", err);
    }
  }

  async function handleLockPeriod() {
    isLoading.value = true;
    try {
      await apiRequest.lockPeriod(periodKey.value, commentsText.value, activeTab.value);
      commentsText.value = "";
      isLockModalActive.value = false;
      await loadPeriodData();
      await fetchHistoryLogs();
    } catch (err) {
      console.error("Lock payroll period submit error", err);
    } finally {
      isLoading.value = false;
    }
  }

  async function handleUnlockPeriod() {
    isLoading.value = true;
    try {
      await apiRequest.unlockPeriod(periodKey.value, commentsText.value, activeTab.value);
      commentsText.value = "";
      isUnlockModalActive.value = false;
      await loadPeriodData();
      await fetchHistoryLogs();
    } catch (err) {
      console.error("Unlock payroll period submit error", err);
    } finally {
      isLoading.value = false;
    }
  }

  async function fetchExceptionsList() {
    if (!period.value.period_start) return;
    try {
      const res = await apiRequest.getExceptions({
        from: period.value.period_start,
        to: period.value.period_end,
        // Pass idperiod so the exceptions query resolves the exact same period as the status query.
        // Without it, HandlePayPeriodQuery falls back to the first OPEN period when from/to don't
        // match a PayPeriod row exactly, computing exceptions for the wrong period (empty list).
        ...(period.value.id ? { idperiod: period.value.id } : {}),
        tk_open: simulateTkOpen.value,
        cycle: activeTab.value,
        page: exceptionsPage.value,
        per_page: exceptionsPerPage.value
      });
      if (res && typeof res === 'object' && 'data' in res) {
        exceptions.value = res.data ?? [];
        exceptionsTotalCount.value = res.total ?? 0;
      } else {
        exceptions.value = res ?? [];
        exceptionsTotalCount.value = res ? res.length : 0;
      }
    } catch (err) {
      console.error("Failed to fetch paginated exceptions", err);
    }
  }

  // Watch exceptions page/limit to refetch exceptions
  watch([exceptionsPage, exceptionsPerPage], async () => {
    await fetchExceptionsList();
  });

  // Trigger reload when simulation setting changes
  watch(simulateTkOpen, () => {
    loadPeriodData();
  });

  // Watch activeTab to reload all periods list and reset period context
  watch(activeTab, async () => {
    isLoading.value = true;
    period.value = {
      id: null,
      period_start: "",
      period_end: "",
      check_period_flag: true
    };
    selectedCutoffPeriod.value = [];
    statusData.value = {
      status: "Open",
      tk_status: "Closed",
      totalEmployees: 0,
      processedCount: 0,
      pendingCount: 0,
      pendingRetroCount: 0,
      exceptionsCount: 0,
      totalGross: 0,
      totalNet: 0
    };
    exceptions.value = [];

    await fetchPeriodsList();
    await fetchActiveCutoff();
    if (activeCutoff.value) {
      period.value.id = activeCutoff.value.id;
      period.value.period_start = activeCutoff.value.period_start;
      period.value.period_end = activeCutoff.value.period_end;
      selectedCutoffPeriod.value = [
        new Date(`${activeCutoff.value.period_start}T00:00:00+08:00`),
        new Date(`${activeCutoff.value.period_end}T00:00:00+08:00`)
      ];
      router.push({ query: { from: activeCutoff.value.period_start, to: activeCutoff.value.period_end } });
      await loadPeriodData();
    } else {
      isLoading.value = false;
      router.push({ query: {} });
    }
  });

  return {
    activeTab,
    selectedCutoffPeriod,
    period,
    statusData,
    exceptions,
    exceptionsPage,
    exceptionsPerPage,
    exceptionsTotalCount,
    exceptionsTotalPages,
    exceptionsPaginationData,
    history,
    periodsList,
    selectedPeriodId,
    periodsOptions,
    onPeriodSelect,
    availableYears,
    activeYear,
    fetchPeriodsList,
    isLoading,
    isLockModalActive,
    isUnlockModalActive,
    commentsText,
    simulateTkOpen,
    loadPeriodData,
    handleLockPeriod,
    handleUnlockPeriod
  };
}
