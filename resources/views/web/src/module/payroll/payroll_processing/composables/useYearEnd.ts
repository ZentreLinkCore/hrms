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
  const payGroups = ref<{ id: number | string; text: string }[]>([]);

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
  const selectedPayGroup = ref('');
  const selectedDepartment = ref('');
  const selectedStatus = ref('');

  // Pay group selected status
  const isPayGroupSelected = computed(() => Boolean(selectedPayGroup.value));

  // Pagination
  const currentPage = ref(1);
  const perPage = ref(10);

  // Processing state
  const isProcessingActive = ref<boolean>(false);
  const isProgressModalOpen = ref<boolean>(false);
  const processingProgress = ref(0);
  const processingLogs = ref<string[]>([]);
  const processingSuccess = ref<boolean>(false);

  // Reset pagination on filter change
  watch([debouncedQuery, selectedPayGroup, selectedDepartment, selectedStatus, perPage], () => {
    currentPage.value = 1;
  });

  // Trigger loading feedback when pay group selection changes
  watch(selectedPayGroup, (newPayGroup) => {
    if (newPayGroup) {
      isLoading.value = true;
      setTimeout(() => {
        isLoading.value = false;
      }, 300);
    }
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
      if (res.pay_groups) {
        payGroups.value = res.pay_groups;
      }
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

  // Unique filter source helpers — sourced from payGroups master list first, or fallback to scanning roster
  const uniquePayGroups = computed(() => {
    if (payGroups.value && payGroups.value.length > 0) {
      return payGroups.value
        .map((g) => g.text)
        .filter(Boolean)
        .sort((a, b) => a.localeCompare(b));
    }
    const set = new Set(
      employees.value
        .map((e: any) => e.pay_group_name || e.paygroup?.group || e.paygroup || e.group || e.pay_group)
        .filter(Boolean)
    );
    return Array.from(set).sort();
  });

  const uniqueDepartments = computed(() => {
    const set = new Set(employees.value.map((e) => e.unit).filter(Boolean));
    return Array.from(set).sort();
  });

  // Filtered employees — only display after a pay group is selected
  const filteredEmployees = computed(() => {
    if (!isPayGroupSelected.value) {
      return [];
    }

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
    if (selectedPayGroup.value) {
      result = result.filter(
        (e: any) =>
          (e.pay_group_name || e.paygroup?.group || e.paygroup || e.group || e.pay_group) === selectedPayGroup.value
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

  // Stats
  const stats = computed(() => {
    const source = isPayGroupSelected.value ? filteredEmployees.value : employees.value;
    const total = source.length;
    const pending = source.filter((e) => e.payroll_status === 'Pending').length;
    const processed = source.filter((e) => e.payroll_status === 'Processed').length;
    const closed = source.filter((e) => e.payroll_status === 'Closed').length;

    const totalRefunds = source.reduce(
      (s, e) => s + (e.adjustment < 0 ? Math.abs(e.adjustment) : 0),
      0
    );
    const totalCollectibles = source.reduce(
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

  // Batch process Year End annualization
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

      await checkpointStore.recordChunkSuccess(chunk, chunk[chunk.length - 1]);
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
    selectedPayGroup,
    selectedDepartment,
    selectedStatus,
    isPayGroupSelected,
    isProcessingActive,
    isProgressModalOpen,
    processingProgress,
    processingLogs,
    processingSuccess,
    uniquePayGroups,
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
