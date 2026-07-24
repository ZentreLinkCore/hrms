import type { SpecialPayEmployee, SpecialPayGates, SpecialPayPeriod } from '../types/types.special_pay';
import { computed, onMounted, ref, watch } from 'vue';
import { useSpecialPayApi } from '../api/special_pay.api';
import { useDebounce } from '@vueuse/core';

export function useSpecialPay() {
  const api = useSpecialPayApi();

  const employees = ref<SpecialPayEmployee[]>([]);
  const isLoading = ref<boolean>(false);

  const period = ref<SpecialPayPeriod>({
    id: 15,
    period_start: '2026-07-01',
    period_end: '2026-07-15',
  });

  const gates = ref<SpecialPayGates>({
    tk_closed: true,
    pay_processed: false,
    statutory_enabled: false,
  });

  const periodsList = ref<SpecialPayPeriod[]>([]);

  // Contribution toggle (default false for pure incentive/bonus runs)
  const contributionBearing = ref<boolean>(false);

  // Selection
  const selectedEmpIds = ref<(string | number)[]>([]);

  // Filter refs
  const searchQuery = ref('');
  const debouncedQuery = useDebounce(searchQuery, 300);
  const selectedDepartment = ref('');
  const selectedStatus = ref('');
  const selectedEntrySource = ref('');

  // Pagination
  const currentPage = ref(1);
  const perPage = ref(10);

  // Processing modal refs
  const isProcessingActive = ref<boolean>(false);
  const processingProgress = ref(0);
  const processingLogs = ref<string[]>([]);
  const processingSuccess = ref<boolean>(false);

  // Reset pagination on filter change
  watch([debouncedQuery, selectedDepartment, selectedStatus, selectedEntrySource, perPage], () => {
    currentPage.value = 1;
  });

  async function fetchRoster(params: Record<string, any> = {}) {
    isLoading.value = true;
    currentPage.value = 1;
    try {
      const queryParams = {
        idperiod: period.value.id,
        from: period.value.period_start,
        to: period.value.period_end,
        search: searchQuery.value,
        department: selectedDepartment.value,
        status: selectedStatus.value,
        entry_source: selectedEntrySource.value,
        statutory_enabled: contributionBearing.value,
        ...params,
      };

      const res = await api.getRoster(queryParams);
      employees.value = res.employees ?? [];
      if (res.gates) {
        gates.value = res.gates;
      }
      if (res.period) {
        period.value = res.period;
      }
    } catch (err) {
      console.error('Failed to load special pay roster', err);
    } finally {
      isLoading.value = false;
    }
  }

  async function fetchPeriods() {
    try {
      const res = await api.getPeriodsList();
      periodsList.value = res.periods ?? res ?? [];
    } catch (err) {
      console.error('Failed to load periods list', err);
    }
  }

  onMounted(async () => {
    await fetchPeriods();
    if (periodsList.value.length > 0) {
      const activePeriod = periodsList.value[0];
      period.value.id = activePeriod.id;
      period.value.period_start = activePeriod.period_start;
      period.value.period_end = activePeriod.period_end;
    }
    await fetchRoster();
  });

  // Unique filter source helpers
  const uniqueDepartments = computed(() => {
    const set = new Set(employees.value.map((e) => e.unit).filter(Boolean));
    return Array.from(set).sort();
  });

  const uniqueEntrySources = computed(() => {
    const set = new Set(employees.value.map((e) => e.entry_source).filter(Boolean));
    return Array.from(set).sort();
  });

  // Filtered employees list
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
    if (selectedEntrySource.value) {
      result = result.filter((e) => e.entry_source === selectedEntrySource.value);
    }

    return result;
  });

  // Pagination calculations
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

  // Stats summaries
  const stats = computed(() => {
    const total = employees.value.length;
    const pending = employees.value.filter((e) => e.payroll_status === 'Pending').length;
    const processed = employees.value.filter((e) => e.payroll_status === 'Processed').length;
    const closed = employees.value.filter((e) => e.payroll_status === 'Closed').length;

    const totalGross = employees.value.reduce((s, e) => s + (e.gross_pay ?? 0), 0);
    const totalDeductions = employees.value.reduce((s, e) => s + (e.total_deductions ?? 0), 0);
    const totalNet = employees.value.reduce((s, e) => s + (e.net_pay ?? 0), 0);

    return {
      total,
      pending,
      processed,
      closed,
      totalGross,
      totalDeductions,
      totalNet,
    };
  });

  // Select all checkbox state for Pending employees
  const isAllSelected = computed({
    get() {
      const eligible = filteredEmployees.value.filter((e) => e.payroll_status === 'Pending');
      return eligible.length > 0 && selectedEmpIds.value.length === eligible.length;
    },
    set(value: boolean) {
      if (value) {
        selectedEmpIds.value = filteredEmployees.value
          .filter((e) => e.payroll_status === 'Pending')
          .map((e) => e.empid);
      } else {
        selectedEmpIds.value = [];
      }
    },
  });

  function resetFilters() {
    searchQuery.value = '';
    selectedDepartment.value = '';
    selectedStatus.value = '';
    selectedEntrySource.value = '';
    selectedEmpIds.value = [];
  }

  // Batch process special pay via API
  async function processSpecialPayroll(empIds: (string | number)[]) {
    if (!empIds || empIds.length === 0) return;

    isProcessingActive.value = true;
    processingProgress.value = 0;
    processingLogs.value = [];
    processingSuccess.value = false;

    const totalToProcess = empIds.length;
    const chunkSize = 10;

    processingLogs.value.push(`[SYSTEM] Starting special pay calculations (cycle='special') for ${totalToProcess} employee(s).`);
    processingLogs.value.push(`[SYSTEM] Fetching special payroll entries (bonus/incentive/allowance/manual)...`);

    for (let offset = 0; offset < totalToProcess; offset += chunkSize) {
      const chunk = empIds.slice(offset, offset + chunkSize);
      const batchNum = Math.floor(offset / chunkSize) + 1;
      const totalBatches = Math.ceil(totalToProcess / chunkSize);

      processingLogs.value.push(`[SYSTEM] Dispatching Batch ${batchNum} of ${totalBatches} (${chunk.length} employee(s))...`);

      for (const empId of chunk) {
        const empObj = employees.value.find((e) => e.empid === empId);
        const name = empObj ? empObj.fullname : empId;
        processingLogs.value.push(`[RUNNING] Batch ${batchNum} → Summing special earnings & applying deductions for ${name}...`);
      }

      try {
        const result = await api.processSpecialPay(chunk, {
          ...period.value,
          statutory_enabled: contributionBearing.value,
        });

        for (const empId of chunk) {
          const empObj = employees.value.find((e) => e.empid === empId);
          if (empObj) {
            empObj.payroll_status = 'Processed';
          }
          const name = empObj ? empObj.fullname : empId;
          processingLogs.value.push(
            `[SUCCESS] Batch ${batchNum} → Special pay persisted to payroll_run (cycle='special') for ${name}`
          );
        }

        if (result?.message) {
          processingLogs.value.push(`[SYSTEM] ${result.message}`);
        }
      } catch (err: any) {
        const errMsg = err?.response?.data?.message ?? err?.message ?? 'Unknown error';
        processingLogs.value.push(`[ERROR] Batch ${batchNum} → ${errMsg}`);
      }

      processingProgress.value = Math.round(((offset + chunk.length) / totalToProcess) * 100);

      if (offset + chunk.length < totalToProcess) {
        processingLogs.value.push(`[SYSTEM] Batch ${batchNum} completed successfully.`);
      }
    }

    processingLogs.value.push(`[SYSTEM] Special Pay run completed. Rows written to payroll_run (cycle='special') / payroll_run_detail.`);
    processingSuccess.value = true;
    selectedEmpIds.value = [];
  }

  return {
    employees,
    isLoading,
    period,
    gates,
    periodsList,
    selectedEmpIds,
    searchQuery,
    selectedDepartment,
    selectedStatus,
    selectedEntrySource,
    contributionBearing,
    isProcessingActive,
    processingProgress,
    processingLogs,
    processingSuccess,
    uniqueDepartments,
    uniqueEntrySources,
    filteredEmployees,
    stats,
    isAllSelected,
    fetchRoster,
    resetFilters,
    processSpecialPayroll,
    currentPage,
    perPage,
    paginatedEmployees,
    totalPages,
    paginationData,
  };
}
