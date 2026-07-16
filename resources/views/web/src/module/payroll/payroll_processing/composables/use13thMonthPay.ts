import type { ThirteenthMonthPayItem, ThirteenthMonthGates, ThirteenthMonthPeriod } from '../types/types.13th_month_pay';
import { onMounted, ref, watch, computed } from 'vue';
import { use13thMonthPayApi } from '../api/13th_month_pay.api';
import { useDebounce } from '@vueuse/core';

export function use13thMonthPay() {
  const apiRequest = use13thMonthPayApi();

  const employees = ref<ThirteenthMonthPayItem[]>([]);
  const isLoading = ref<boolean>(false);
  const selectedYear = ref<number | null>(null);
  const yearsList = ref<number[]>([]);

  const period = ref<ThirteenthMonthPeriod | null>(null);

  const gates = ref<ThirteenthMonthGates>({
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
      console.error('Failed to load 13th month pay roster', err);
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

  // Stats
  const stats = computed(() => {
    const total = employees.value.length;
    const pending = employees.value.filter((e) => e.payroll_status === 'Pending').length;
    const processed = employees.value.filter((e) => e.payroll_status === 'Processed').length;
    const closed = employees.value.filter((e) => e.payroll_status === 'Closed').length;

    const total13thMonth = employees.value.reduce((s, e) => {
      const gross = e.thirteenth_month_pay ?? (e.payroll_status === 'Processed' || e.payroll_status === 'Closed' ? (e.total_basic_ytd / 12) : 0);
      return s + gross;
    }, 0);

    const totalNet = employees.value.reduce((s, e) => {
      const gross = e.thirteenth_month_pay ?? (e.payroll_status === 'Processed' || e.payroll_status === 'Closed' ? (e.total_basic_ytd / 12) : 0);
      const tax = e.tax_on_excess ?? (e.payroll_status === 'Processed' || e.payroll_status === 'Closed' ? Math.max(0, gross - 90000) * 0.12 : 0);
      const net = gross - tax;
      return s + (e.net_pay ?? net);
    }, 0);

    return {
      total,
      pending,
      processed,
      closed,
      total13thMonth,
      totalNet,
    };
  });

  // Select-all computed for eligible (Pending) employees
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
    selectedEmpIds.value = [];
  }

  // Batch process 13th month pay in chunks of 10
  async function process13thMonthPayroll(empIds: (string | number)[]) {
    if (!empIds || empIds.length === 0 || !selectedYear.value) return;

    isProcessingActive.value = true;
    processingProgress.value = 0;
    processingLogs.value = [];
    processingSuccess.value = false;

    const totalToProcess = empIds.length;
    const chunkSize = 10;

    processingLogs.value.push(`[SYSTEM] Starting 13th-month calculations for ${totalToProcess} employee(s).`);
    processingLogs.value.push(`[SYSTEM] Exemption threshold: PHP 90,000.00 (BIR Statutory Exempt limit)`);
    processingLogs.value.push(`[SYSTEM] Chunk size: ${chunkSize} records per batch.`);

    for (let offset = 0; offset < totalToProcess; offset += chunkSize) {
      const chunk = empIds.slice(offset, offset + chunkSize);
      const batchNum = Math.floor(offset / chunkSize) + 1;
      const totalBatches = Math.ceil(totalToProcess / chunkSize);

      processingLogs.value.push(`[SYSTEM] Dispatching Batch ${batchNum} of ${totalBatches} (${chunk.length} employee(s))...`);

      for (const empId of chunk) {
        const empObj = employees.value.find((e) => e.empid === empId);
        const name = empObj ? empObj.fullname : empId;
        processingLogs.value.push(`[RUNNING] Batch ${batchNum} → Computing YTD basics & pro-rating for ${name}...`);
      }

      await apiRequest.process13thMonthPay(chunk, selectedYear.value);

      // Mutate local state for design review
      chunk.forEach((id) => {
        const emp = employees.value.find((e) => e.empid === id);
        if (!emp || emp.payroll_status === 'Closed') return;

        emp.payroll_status = 'Processed';
        emp.last_processed = new Date().toISOString().replace('T', ' ').substring(0, 19);

        // Compute 13th Month Pay (Total Basic YTD / 12)
        const gross = parseFloat((emp.total_basic_ytd / 12).toFixed(2));
        emp.thirteenth_month_pay = gross;

        // BIR limit of ₱90,000. Tax standard 12% on excess
        const taxThreshold = 90000;
        const excess = Math.max(0, gross - taxThreshold);
        const tax = parseFloat((excess * 0.12).toFixed(2));
        emp.tax_on_excess = tax;

        emp.net_pay = parseFloat((gross - tax).toFixed(2));
      });

      for (const id of chunk) {
        const empObj = employees.value.find((e) => e.empid === id);
        const name = empObj ? empObj.fullname : id;
        processingLogs.value.push(
          `[SUCCESS] Batch ${batchNum} → Computed Gross: PHP ${(empObj?.thirteenth_month_pay ?? 0).toFixed(2)} | Net: PHP ${(empObj?.net_pay ?? 0).toFixed(2)} for ${name}`
        );
      }

      processingProgress.value = Math.round(((offset + chunk.length) / totalToProcess) * 100);

      if (offset + chunk.length < totalToProcess) {
        processingLogs.value.push(`[SYSTEM] Batch ${batchNum} complete.`);
      }
    }

    processingLogs.value.push(`[SYSTEM] All batches complete. Writing to payroll_run (cycle='13th').`);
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
    isAllSelected,
    fetchRoster,
    resetFilters,
    process13thMonthPayroll,
    currentPage,
    perPage,
    paginatedEmployees,
    totalPages,
    paginationData,
  };
}
