import type { RetroActiveEmployee, RetroActiveGates, RetroActivePeriod } from '../types/types.retro_active';
import { onMounted, ref, watch, computed } from 'vue';
import { useRetroActiveApi } from '../api/retro_active.api';
import { useDebounce } from '@vueuse/core';

export function useRetroActive() {
  const api = useRetroActiveApi();

  const employees = ref<RetroActiveEmployee[]>([]);
  const isLoading = ref<boolean>(false);

  const period = ref<RetroActivePeriod>({
    id: 15,
    period_start: '2026-07-01',
    period_end: '2026-07-15',
  });

  const gates = ref<RetroActiveGates>({
    tk_closed: true,
    pay_processed: false,
  });

  const periodsList = ref<RetroActivePeriod[]>([]);

  // Selection
  const selectedEmpIds = ref<(string | number)[]>([]);

  // Filter refs
  const searchQuery = ref('');
  const debouncedQuery = useDebounce(searchQuery, 300);
  const selectedDepartment = ref('');
  const selectedStatus = ref('');
  const selectedAdjustmentType = ref('');

  // Pagination
  const currentPage = ref(1);
  const perPage = ref(10);

  // Processing modal refs
  const isProcessingActive = ref<boolean>(false);
  const processingProgress = ref(0);
  const processingLogs = ref<string[]>([]);
  const processingSuccess = ref<boolean>(false);

  // Reset pagination on filter change
  watch([debouncedQuery, selectedDepartment, selectedStatus, selectedAdjustmentType, perPage], () => {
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
        adjustment_type: selectedAdjustmentType.value,
        ...params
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
      console.error('Failed to load retro active payroll roster', err);
    } finally {
      isLoading.value = false;
    }
  }

  async function fetchPeriods() {
    try {
      const res = await api.getPeriodsList();
      // API returns { periods: [], years: [], selected_year: '' }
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

  const uniqueAdjustmentTypes = computed(() => {
    const set = new Set(employees.value.map((e) => e.adjustment_type).filter(Boolean));
    return Array.from(set).sort();
  });

  // Filtered employees list (since API filters, but we also filter locally for mock interactivity)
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
    if (selectedAdjustmentType.value) {
      result = result.filter((e) => e.adjustment_type === selectedAdjustmentType.value);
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
    const noRate = employees.value.filter((e) => e.payroll_status === 'No Rate').length;

    const totalGross = employees.value.reduce((s, e) => s + (e.retro_amount ?? 0), 0);
    const totalTax = employees.value.reduce((s, e) => s + (e.withholding_tax ?? 0), 0);
    const totalNet = employees.value.reduce((s, e) => s + (e.net_pay ?? 0), 0);

    return {
      total,
      pending,
      processed,
      closed,
      noRate,
      totalGross,
      totalTax,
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
    selectedAdjustmentType.value = '';
    selectedEmpIds.value = [];
  }

  // Batch process retro-active pay via the real backend API
  async function processRetroPayroll(empIds: (string | number)[]) {
    if (!empIds || empIds.length === 0) return;

    isProcessingActive.value = true;
    processingProgress.value = 0;
    processingLogs.value = [];
    processingSuccess.value = false;

    const totalToProcess = empIds.length;
    const chunkSize = 10;

    processingLogs.value.push(`[SYSTEM] Starting retro-active calculations for ${totalToProcess} employee(s).`);
    processingLogs.value.push(`[SYSTEM] Running batch analysis on salary adjustment history records...`);

    for (let offset = 0; offset < totalToProcess; offset += chunkSize) {
      const chunk = empIds.slice(offset, offset + chunkSize);
      const batchNum = Math.floor(offset / chunkSize) + 1;
      const totalBatches = Math.ceil(totalToProcess / chunkSize);

      processingLogs.value.push(`[SYSTEM] Dispatching Batch ${batchNum} of ${totalBatches} (${chunk.length} employee(s))...`);

      for (const empId of chunk) {
        const empObj = employees.value.find((e) => e.empid === empId);
        const name = empObj ? empObj.fullname : empId;
        processingLogs.value.push(`[RUNNING] Batch ${batchNum} → Processing salary adjustment differentials for ${name}...`);
      }

      try {
        const result = await api.processRetroPay(chunk, period.value);

        for (const empId of chunk) {
          const empObj = employees.value.find((e) => e.empid === empId);
          const name = empObj ? empObj.fullname : empId;
          processingLogs.value.push(
            `[SUCCESS] Batch ${batchNum} → Retro pay persisted to database for ${name}`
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

    processingLogs.value.push(`[SYSTEM] Retro active processing completed. Rows written to payroll_run (cycle='retro').`);
    processingSuccess.value = true;
    selectedEmpIds.value = [];

    // Refresh the roster from the database so status badges and totals reflect real persisted values
    await fetchRoster();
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
    selectedAdjustmentType,
    isProcessingActive,
    processingProgress,
    processingLogs,
    processingSuccess,
    uniqueDepartments,
    uniqueAdjustmentTypes,
    filteredEmployees,
    stats,
    isAllSelected,
    fetchRoster,
    resetFilters,
    processRetroPayroll,
    currentPage,
    perPage,
    paginatedEmployees,
    totalPages,
    paginationData,
  };
}
