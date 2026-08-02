import type { ThirteenthMonthPayItem, ThirteenthMonthGates, ThirteenthMonthPeriod } from '../types/types.13th_month_pay';
import { onMounted, ref, watch, computed } from 'vue';
import { use13thMonthPayApi } from '../api/13th_month_pay.api';
import { useProcessingCheckpoint } from './useProcessingCheckpoint';
import { useDebounce } from '@vueuse/core';

export function use13thMonthPay(options: { onlyProcessed?: boolean } = {}) {
  const apiRequest = use13thMonthPayApi();
  const checkpointStore = useProcessingCheckpoint();

  const employees = ref<ThirteenthMonthPayItem[]>([]);
  const isLoading = ref<boolean>(false);
  const selectedYear = ref<number | null>(null);
  const yearsList = ref<number[]>([]);

  // Master lists sourced from backend
  const payGroups = ref<{ id: number | string; text: string }[]>([]);
  const departmentOptions = ref<string[]>([]);
  const employeeTypeOptions = ref<string[]>([]);

  const period = ref<ThirteenthMonthPeriod | null>(null);

  const gates = ref<ThirteenthMonthGates>({
    tk_closed: false,
    pay_processed: false,
  });

  // Selection
  const selectedEmpIds = ref<(string | number)[]>([]);

  // HR-entered manual Retro adjustment per employee (empid -> amount), default 0
  const retroInputs = ref<Record<string, number>>({});

  function setRetro(empid: string, amount: number) {
    retroInputs.value[empid] = amount || 0;

    const emp = employees.value.find((e) => e.empid === empid);
    if (emp && (emp.payroll_status === 'Pending' || emp.payroll_status === 'Processed')) {
      applyBreakdown(emp, amount || 0);
    }
  }

  // Shared formula — kept identical to ProcessThirteenthMonthPayHandler::execute
  function applyBreakdown(emp: ThirteenthMonthPayItem, retro: number) {
    const proRate = emp.pro_rate ?? emp.total_basic_ytd;
    const absentAmount = emp.absent_amount ?? 0;
    const undertimeAmount = emp.undertime_amount ?? 0;
    const lateAmount = emp.late_amount ?? 0;
    const totalAnnualSalary = parseFloat(
      (proRate + retro - absentAmount - undertimeAmount - lateAmount).toFixed(2)
    );
    const gross = parseFloat((totalAnnualSalary / 12).toFixed(2));
    const taxThreshold = 90000;
    const taxable = Math.max(0, gross - taxThreshold);
    const tax = parseFloat((taxable * 0.12).toFixed(2));
    const net = parseFloat((gross - tax).toFixed(2));

    emp.retro = retro;
    emp.total_annual_salary = totalAnnualSalary;
    emp.non_taxable = Math.min(gross, taxThreshold);
    emp.taxable = parseFloat(taxable.toFixed(2));
    emp.gross_amount = gross;
    emp.thirteenth_month_pay = gross;
    emp.tax_on_excess = tax;
    emp.net_pay = net;
  }

  // Filter refs
  const searchQuery = ref('');
  const debouncedQuery = useDebounce(searchQuery, 300);
  const selectedDepartment = ref('');
  const selectedStatus = ref('');
  const selectedEmployeeType = ref('');
  const selectedPayGroup = ref<number | string>('');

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
  watch([debouncedQuery, selectedDepartment, selectedStatus, selectedEmployeeType, selectedPayGroup, perPage], () => {
    currentPage.value = 1;
  });

  // Switch pay group invalidates selected rows and refetches roster
  watch(selectedPayGroup, () => {
    selectedEmpIds.value = [];
    fetchRoster();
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
    retroInputs.value = {};
    try {
      const queryParams = {
        year: yearToFetch,
        ...(selectedPayGroup.value !== '' && selectedPayGroup.value !== null
          ? { idpaygrp: selectedPayGroup.value }
          : {}),
        ...params
      };

      const res = await apiRequest.getRoster(queryParams);
      employees.value = res.employees ?? [];
      if (res.period) {
        period.value = res.period;
      }
      if (res.gates) {
        gates.value = res.gates;
      }
      if (res.pay_groups) {
        payGroups.value = res.pay_groups;
      }
      if (res.departments) {
        departmentOptions.value = res.departments;
      }
      if (res.employee_types) {
        employeeTypeOptions.value = res.employee_types;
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

  // ── Pay group scope computeds ──
  const isPayGroupSelected = computed(() => selectedPayGroup.value !== '' && selectedPayGroup.value !== null);

  const payGroupEmployees = computed(() => {
    if (!isPayGroupSelected.value) return [];
    return employees.value;
  });

  const uniquePayGroups = computed(() =>
    payGroups.value
      .map((g) => ({ value: g.id, label: g.text }))
      .sort((a, b) => a.label.localeCompare(b.label))
  );

  const selectedPayGroupLabel = computed(() => {
    const match = uniquePayGroups.value.find((g) => String(g.value) === String(selectedPayGroup.value));
    return match ? match.label : '';
  });

  const canProcess = computed(
    () => isPayGroupSelected.value && gates.value.tk_closed && !gates.value.pay_processed
  );

  const uniqueDepartments = computed(() => {
    if (departmentOptions.value.length > 0) return departmentOptions.value;
    const set = new Set(employees.value.map((e) => e.unit).filter(Boolean));
    return Array.from(set).sort();
  });

  // Filtered employees
  const filteredEmployees = computed(() => {
    let result = payGroupEmployees.value;

    if (options.onlyProcessed) {
      result = result.filter(
        (e) => e.payroll_status === 'Processed' || e.payroll_status === 'Closed'
      );
    }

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
    const baseList = options.onlyProcessed
      ? payGroupEmployees.value.filter((e) => e.payroll_status === 'Processed' || e.payroll_status === 'Closed')
      : payGroupEmployees.value;

    const total = baseList.length;
    const pending = baseList.filter((e) => e.payroll_status === 'Pending').length;
    const processed = baseList.filter((e) => e.payroll_status === 'Processed').length;
    const closed = baseList.filter((e) => e.payroll_status === 'Closed').length;

    const total13thMonth = baseList.reduce((s, e) => {
      return s + (e.thirteenth_month_pay ?? e.gross_amount ?? 0);
    }, 0);

    const totalNet = baseList.reduce((s, e) => {
      return s + (e.net_pay ?? 0);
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

  function resetFilters() {
    searchQuery.value = '';
    selectedDepartment.value = '';
    selectedStatus.value = '';
    selectedEmployeeType.value = '';
    selectedEmpIds.value = [];
  }

  const currentScopeKey = computed(() => {
    if (!selectedYear.value || !isPayGroupSelected.value) return '';
    return `year:${selectedYear.value}_paygroup:${selectedPayGroup.value}_cycle:13th_month`;
  });

  watch(currentScopeKey, async (scopeKey) => {
    if (scopeKey) {
      await checkpointStore.checkActiveCheckpoint('payroll_13th_month', scopeKey);
    }
  });

  // Batch process 13th month pay in chunks of 10 with Checkpoint Resume support
  async function process13thMonthPayroll(empIds: (string | number)[], isResume: boolean = false) {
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
        await checkpointStore.startCheckpoint('payroll_13th_month', scopeKey, targetIds, {
          year: selectedYear.value,
          idpaygrp: selectedPayGroup.value
        });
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
      processingLogs.value.push(`[CHECKPOINT] Resuming 13th-month calculations from last saved checkpoint.`);
      processingLogs.value.push(`[CHECKPOINT] Skipped ${checkpointStore.completedCount.value} previously computed records.`);
    }

    processingLogs.value.push(`[SYSTEM] Starting 13th-month calculations for ${targetIds.length} remaining employee(s).`);
    processingLogs.value.push(`[SYSTEM] Pay Group: ${selectedPayGroupLabel.value}`);
    processingLogs.value.push(`[SYSTEM] Exemption threshold: PHP 90,000.00 (BIR Statutory Exempt limit)`);
    processingLogs.value.push(`[SYSTEM] Chunk size: ${chunkSize} records per batch.`);

    for (let offset = 0; offset < targetIds.length; offset += chunkSize) {
      const chunk = targetIds.slice(offset, offset + chunkSize);
      const batchNum = Math.floor(offset / chunkSize) + 1;
      const totalBatches = Math.ceil(targetIds.length / chunkSize);

      processingLogs.value.push(`[SYSTEM] Dispatching Batch ${batchNum} of ${totalBatches} (${chunk.length} employee(s))...`);

      for (const empId of chunk) {
        const empObj = employees.value.find((e) => e.empid === empId);
        const name = empObj ? empObj.fullname : empId;
        processingLogs.value.push(`[RUNNING] Batch ${batchNum} → Computing YTD basics & pro-rating for ${name}...`);
      }

      const chunkRetro: Record<string, number> = {};
      chunk.forEach((id) => {
        const emp = employees.value.find((e) => e.empid === id);
        const amount = retroInputs.value[id as string] ?? emp?.retro ?? 0;
        if (amount) chunkRetro[id as string] = amount;
      });

      await apiRequest.process13thMonthPay(chunk, selectedYear.value, chunkRetro);

      chunk.forEach((id) => {
        const emp = employees.value.find((e) => e.empid === id);
        if (!emp || emp.payroll_status === 'Closed') return;

        emp.payroll_status = 'Processed';
        emp.last_processed = new Date().toISOString().replace('T', ' ').substring(0, 19);
        applyBreakdown(emp, chunkRetro[id as string] || 0);
      });

      for (const id of chunk) {
        const empObj = employees.value.find((e) => e.empid === id);
        const name = empObj ? empObj.fullname : id;
        processingLogs.value.push(
          `[SUCCESS] Batch ${batchNum} → Computed Gross: PHP ${(empObj?.thirteenth_month_pay ?? 0).toFixed(2)} | Net: PHP ${(empObj?.net_pay ?? 0).toFixed(2)} for ${name}`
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

    processingLogs.value.push(`[SYSTEM] All batches complete. Writing to payroll_run (cycle='13th').`);
    processingSuccess.value = true;
    selectedEmpIds.value = [];

    await fetchRoster();
    isProcessingActive.value = false;
  }

  async function handleResumeCheckpoint() {
    if (!checkpointStore.activeCheckpoint.value) return;
    const eligible = payGroupEmployees.value.filter((e) => e.payroll_status === 'Pending' || e.payroll_status === 'Processed').map((e) => e.empid);
    if (eligible.length === 0) return;
    await process13thMonthPayroll(eligible, true);
  }

  async function handleDiscardCheckpoint() {
    await checkpointStore.discardCheckpoint();
  }

  return {
    employees,
    isLoading,
    selectedYear,
    yearsList,
    payGroups,
    departmentOptions,
    employeeTypeOptions,
    selectedPayGroup,
    selectedEmployeeType,
    isPayGroupSelected,
    payGroupEmployees,
    uniquePayGroups,
    selectedPayGroupLabel,
    canProcess,
    period,
    gates,
    selectedEmpIds,
    retroInputs,
    setRetro,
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
    process13thMonthPayroll,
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
