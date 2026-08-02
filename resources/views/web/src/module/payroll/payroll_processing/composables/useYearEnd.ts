import type { YearEndEmployee, YearEndGates, YearEndPeriod } from '../types/types.year_end';
import { onMounted, ref, watch, computed } from 'vue';
import { useYearEndApi } from '../api/year_end.api';
import { useProcessingCheckpoint } from './useProcessingCheckpoint';
import { useDebounce } from '@vueuse/core';

export function useYearEnd() {
  const apiRequest = useYearEndApi();
  const checkpointStore = useProcessingCheckpoint();

  const employees = ref<YearEndEmployee[]>([]);
  const isLoading = ref<boolean>(false);
  const selectedYear = ref<number | null>(null);
  const yearsList = ref<number[]>([]);

  const period = ref<YearEndPeriod | null>(null);

  const gates = ref<YearEndGates>({
    tk_closed: false,
    pay_processed: false,
  });

  // Selection
  const selectedEmpIds = ref<(string | number)[]>([]);

  // Filter refs
  const searchQuery = ref('');
  const debouncedQuery = useDebounce(searchQuery, 300);
  const selectedDepartment = ref('');
  const selectedStatus = ref('');

  // Pagination
  const currentPage = ref(1);
  const perPage = ref(10);

  // Processing state. `isProcessingActive` tracks the actual batch run in flight —
  // it drives the background progress pill and is NOT tied to whether the modal is
  // on screen. `isProgressModalOpen` is the modal's own visibility, toggled
  // independently so closing it early never interrupts the run underneath.
  const isProcessingActive = ref<boolean>(false);
  const isProgressModalOpen = ref<boolean>(false);
  const processingProgress = ref(0);
  const processingLogs = ref<string[]>([]);
  const processingSuccess = ref<boolean>(false);

  // Reset pagination on filter change
  watch([debouncedQuery, selectedDepartment, selectedStatus, perPage], () => {
    currentPage.value = 1;
  });

  // Fetch roster when year changes
  watch(selectedYear, async (newYear) => {
    if (newYear) {
      await fetchRoster({ year: newYear });
    } else {
      employees.value = [];
      gates.value.tk_closed = false;
      gates.value.pay_processed = false;
    }
  });

  async function fetchRoster(params: Record<string, any> = {}) {
    const yearToFetch = params.year ?? selectedYear.value;
    if (!yearToFetch) {
      employees.value = [];
      return;
    }
    isLoading.value = true;
    currentPage.value = 1;
    selectedEmpIds.value = [];
    try {
      const res = await apiRequest.getRoster({ year: yearToFetch, ...params });
      employees.value = res.employees ?? [];
      if (res.period) {
        period.value = res.period;
      }
      if (res.gates) {
        gates.value = res.gates;
      }
    } catch (err) {
      console.error('Failed to load year end roster', err);
    } finally {
      isLoading.value = false;
    }
  }

  async function fetchYears() {
    try {
      const res = await apiRequest.getYearsList();
      yearsList.value = res.years ?? [2026, 2025, 2024];
      // Automatically select the first available year if years exist
      if (yearsList.value.length > 0) {
        selectedYear.value = yearsList.value[0];
      }
    } catch (err) {
      console.error('Failed to fetch years list', err);
    }
  }

  onMounted(async () => {
    await fetchYears();
  });

  // Unique filter source helpers
  const uniqueDepartments = computed(() => {
    const set = new Set(employees.value.map((e) => e.unit).filter(Boolean));
    return Array.from(set).sort();
  });

  // Filtered employees
  const filteredEmployees = computed(() => {
    let result = employees.value;

    if (debouncedQuery.value) {
      const s = debouncedQuery.value.toLowerCase();
      result = result.filter(
        (e) =>
          e.fullname.toLowerCase().includes(s) ||
          e.empid.toLowerCase().includes(s) ||
          e.position.toLowerCase().includes(s)
      );
    }
    if (selectedDepartment.value) {
      result = result.filter((e) => e.unit === selectedDepartment.value);
    }
    if (selectedStatus.value) {
      result = result.filter((e) => e.payroll_status === selectedStatus.value);
    }

    return result;
  });

  // Pagination
  const paginatedEmployees = computed(() => {
    const start = (currentPage.value - 1) * perPage.value;
    return filteredEmployees.value.slice(start, start + perPage.value);
  });

  const totalPages = computed(() =>
    Math.ceil(filteredEmployees.value.length / perPage.value) || 1
  );

  const paginationData = computed(() => {
    const total = filteredEmployees.value.length;
    const from = total ? (currentPage.value - 1) * perPage.value + 1 : 0;
    const to = Math.min(currentPage.value * perPage.value, total);
    return { from, to, total };
  });

  // Stats — Headcount / Total Refunds / Total Collectibles (per spec §4)
  const stats = computed(() => {
    const total = employees.value.length;
    const pending = employees.value.filter((e) => e.payroll_status === 'Pending').length;
    const processed = employees.value.filter((e) => e.payroll_status === 'Processed').length;
    const closed = employees.value.filter((e) => e.payroll_status === 'Closed').length;

    const totalRefunds = employees.value.reduce(
      (s, e) => s + (e.adjustment < 0 ? Math.abs(e.adjustment) : 0),
      0
    );
    const totalCollectibles = employees.value.reduce(
      (s, e) => s + (e.adjustment > 0 ? e.adjustment : 0),
      0
    );

    return {
      total,
      pending,
      processed,
      closed,
      totalRefunds,
      totalCollectibles,
    };
  });

  function resetFilters() {
    searchQuery.value = '';
    selectedDepartment.value = '';
    selectedStatus.value = '';
    selectedEmpIds.value = [];
  }

  const currentScopeKey = computed(() => {
    if (!selectedYear.value) return "";
    return `year:${selectedYear.value}_cycle:year_end`;
  });

  watch(currentScopeKey, async (scopeKey) => {
    if (scopeKey) {
      await checkpointStore.checkActiveCheckpoint('payroll_year_end', scopeKey);
    }
  });

  // Batch process Year End annualization in chunks of 10 with Checkpoint Resume support
  async function processYearEndPayroll(empIds: (string | number)[], isResume: boolean = false) {
    if (!empIds || empIds.length === 0 || !selectedYear.value) return;

    let targetIds = [...empIds];
    const scopeKey = currentScopeKey.value;

    if (isResume && checkpointStore.activeCheckpoint.value) {
      const chk = checkpointStore.activeCheckpoint.value;
      if (chk.pending_ids && chk.pending_ids.length > 0) {
        targetIds = [...chk.pending_ids];
      }
      processingProgress.value = chk.progress_pct || 0;
    } else {
      if (scopeKey) {
        await checkpointStore.startCheckpoint('payroll_year_end', scopeKey, targetIds, { year: selectedYear.value });
      }
      processingProgress.value = 0;
    }

    isProcessingActive.value = true;
    isProgressModalOpen.value = true;
    processingLogs.value = [];
    processingSuccess.value = false;

    const totalToProcess = empIds.length;
    const chunkSize = 10;

    if (isResume) {
      processingLogs.value.push(`[CHECKPOINT] Resuming annual tax annualization from last saved checkpoint.`);
      processingLogs.value.push(`[CHECKPOINT] Skipped ${checkpointStore.completedCount.value} previously computed records.`);
    }

    processingLogs.value.push(`[SYSTEM] Starting annual tax annualization for ${targetIds.length} remaining employee(s).`);
    processingLogs.value.push(`[SYSTEM] Source: YTD taxable income & YTD tax withheld (BIR Annual Table).`);
    processingLogs.value.push(`[SYSTEM] Chunk size: ${chunkSize} records per batch.`);

    for (let offset = 0; offset < targetIds.length; offset += chunkSize) {
      const chunk = targetIds.slice(offset, offset + chunkSize);
      const batchNum = Math.floor(offset / chunkSize) + 1;
      const totalBatches = Math.ceil(targetIds.length / chunkSize);

      processingLogs.value.push(`[SYSTEM] Dispatching Batch ${batchNum} of ${totalBatches} (${chunk.length} employee(s))...`);

      for (const empId of chunk) {
        const empObj = employees.value.find((e) => e.empid === empId);
        const name = empObj ? empObj.fullname : empId;
        processingLogs.value.push(`[RUNNING] Batch ${batchNum} → Reconciling annual tax due vs YTD withheld for ${name}...`);
      }

      await apiRequest.processYearEnd(chunk, selectedYear.value);

      chunk.forEach((id) => {
        const emp = employees.value.find((e) => e.empid === id);
        if (!emp || emp.payroll_status === 'Closed') return;

        emp.payroll_status = 'Processed';
        emp.last_processed = new Date().toISOString().replace('T', ' ').substring(0, 19);
        emp.breakdown_json = {
          ytd_gross: emp.ytd_gross,
          ytd_sss: emp.ytd_sss,
          ytd_philhealth: emp.ytd_philhealth,
          ytd_pagibig: emp.ytd_pagibig,
          ytd_taxable: emp.ytd_taxable,
          annual_tax_due: emp.annual_tax_due,
          ytd_tax_withheld: emp.ytd_tax_withheld,
          adjustment: emp.adjustment,
          resulting_net: emp.resulting_net,
        };
      });

      for (const id of chunk) {
        const empObj = employees.value.find((e) => e.empid === id);
        const name = empObj ? empObj.fullname : id;
        const label = (empObj?.adjustment ?? 0) < 0 ? 'Refund' : (empObj?.adjustment ?? 0) > 0 ? 'Collectible' : 'Exempt';
        processingLogs.value.push(
          `[SUCCESS] Batch ${batchNum} → Annual Tax Due: PHP ${(empObj?.annual_tax_due ?? 0).toFixed(2)} | ${label}: PHP ${Math.abs(empObj?.adjustment ?? 0).toFixed(2)} for ${name}`
        );
      }

      // Record chunk success to checkpoint
      const lastProcessedId = chunk[chunk.length - 1];
      await checkpointStore.recordChunkSuccess(chunk, lastProcessedId);

      const processedSoFar = checkpointStore.completedCount.value || (offset + chunk.length);
      processingProgress.value = Math.round((processedSoFar / totalToProcess) * 100);

      if (offset + chunk.length < targetIds.length) {
        processingLogs.value.push(`[SYSTEM] Batch ${batchNum} complete. Checkpoint saved.`);
      }
    }

    processingLogs.value.push(`[SYSTEM] All batches complete. Writing to payroll_run (cycle='year_end').`);
    processingSuccess.value = true;
    selectedEmpIds.value = [];

    await fetchRoster();
    isProcessingActive.value = false;
  }

  async function handleResumeCheckpoint() {
    if (!checkpointStore.activeCheckpoint.value) return;
    const eligible = employees.value.filter((e) => e.payroll_status === 'Pending').map(e => e.empid);
    if (eligible.length === 0) return;
    await processYearEndPayroll(eligible, true);
  }

  async function handleDiscardCheckpoint() {
    await checkpointStore.discardCheckpoint();
  }

  return {
    employees,
    isLoading,
    selectedYear,
    yearsList,
    period,
    gates,
    selectedEmpIds,
    searchQuery,
    selectedDepartment,
    selectedStatus,
    isProcessingActive,
    isProgressModalOpen,
    processingProgress,
    processingLogs,
    processingSuccess,
    uniqueDepartments,
    filteredEmployees,
    stats,
    fetchRoster,
    resetFilters,
    processYearEndPayroll,
    currentPage,
    perPage,
    paginatedEmployees,
    totalPages,
    paginationData,
    activeCheckpoint: checkpointStore.activeCheckpoint,
    hasActiveCheckpoint: checkpointStore.hasActiveCheckpoint,
    handleResumeCheckpoint,
    handleDiscardCheckpoint
  };
}
