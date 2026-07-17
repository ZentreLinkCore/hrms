import type { YearEndEmployee, YearEndGates, YearEndPeriod } from '../types/types.year_end';
import { onMounted, ref, watch, computed } from 'vue';
import { useYearEndApi } from '../api/year_end.api';
import { useDebounce } from '@vueuse/core';

export function useYearEnd() {
  const apiRequest = useYearEndApi();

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

  // Processing modal refs
  const isProcessingActive = ref<boolean>(false);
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

  // Batch process Year End annualization in chunks of 10
  async function processYearEndPayroll(empIds: (string | number)[]) {
    if (!empIds || empIds.length === 0 || !selectedYear.value) return;

    isProcessingActive.value = true;
    processingProgress.value = 0;
    processingLogs.value = [];
    processingSuccess.value = false;

    const totalToProcess = empIds.length;
    const chunkSize = 10;

    processingLogs.value.push(`[SYSTEM] Starting annual tax annualization for ${totalToProcess} employee(s).`);
    processingLogs.value.push(`[SYSTEM] Source: YTD taxable income & YTD tax withheld (BIR Annual Table).`);
    processingLogs.value.push(`[SYSTEM] Chunk size: ${chunkSize} records per batch.`);

    for (let offset = 0; offset < totalToProcess; offset += chunkSize) {
      const chunk = empIds.slice(offset, offset + chunkSize);
      const batchNum = Math.floor(offset / chunkSize) + 1;
      const totalBatches = Math.ceil(totalToProcess / chunkSize);

      processingLogs.value.push(`[SYSTEM] Dispatching Batch ${batchNum} of ${totalBatches} (${chunk.length} employee(s))...`);

      for (const empId of chunk) {
        const empObj = employees.value.find((e) => e.empid === empId);
        const name = empObj ? empObj.fullname : empId;
        processingLogs.value.push(`[RUNNING] Batch ${batchNum} → Reconciling annual tax due vs YTD withheld for ${name}...`);
      }

      await apiRequest.processYearEnd(chunk, selectedYear.value);

      // Mutate local state to match what was just persisted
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

      processingProgress.value = Math.round(((offset + chunk.length) / totalToProcess) * 100);

      if (offset + chunk.length < totalToProcess) {
        processingLogs.value.push(`[SYSTEM] Batch ${batchNum} complete.`);
      }
    }

    processingLogs.value.push(`[SYSTEM] All batches complete. Writing to payroll_run (cycle='year_end').`);
    processingSuccess.value = true;
    selectedEmpIds.value = [];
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
  };
}
