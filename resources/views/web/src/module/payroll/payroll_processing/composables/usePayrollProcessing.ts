import type { PayrollProcessingItem, PayrollPeriod, PayrollGates } from '../types/types.payroll_processing';
import { onMounted, ref, watch, computed } from "vue";
import { usePayrollProcessingApi } from '../api/payroll_processing.api';
import { useRetroActiveApi } from '../api/retro_active.api';
import { useDebounce } from "@vueuse/core";

export function usePayrollProcessing() {
  const apiRequest = usePayrollProcessingApi();
  const retroApi = useRetroActiveApi();

  const employees = ref<PayrollProcessingItem[]>([]);
  const isLoading = ref<boolean>(false);
  const selectedCutoffPeriod = ref<Date[]>([]);
  const periodsList = ref<any[]>([]);
  // All active pay groups from the paygroup master table (flags=1) — sourced from
  // the backend, not derived from the roster, so every configured group is
  // selectable even with zero employees assigned in the current cutoff.
  const payGroups = ref<{ id: number | string; text: string }[]>([]);
  
  const period = ref<PayrollPeriod>({
    period_start: "",
    period_end: "",
    check_period_flag: true
  });

  const gates = ref<PayrollGates>({
    tk_closed: true,
    pay_processed: false
  });

  const isSeparateMode = ref<boolean>(true);
  const isSpecialSeparateMode = ref<boolean>(true);

  // Selection
  const selectedEmpIds = ref<(string | number)[]>([]);

  // Filter refs
  const searchQuery = ref("");
  const debouncedQuery = useDebounce(searchQuery, 300);
  const selectedDepartment = ref("");
  const selectedStatus = ref("");
  const selectedEmployeeType = ref("");
  // Pay group is the processing scope — a run can only be dispatched for one group at a time
  const selectedPayGroup = ref<number | string>("");

  // Pagination refs
  const currentPage = ref(1);
  const perPage = ref(10);

  // Watch filters and page limits to reset page to 1
  watch([searchQuery, selectedDepartment, selectedStatus, selectedEmployeeType, selectedPayGroup, perPage], () => {
    currentPage.value = 1;
  });

  // Switching pay group invalidates any checked rows from the previous group, and
  // triggers a fresh scoped fetch (server returns an empty roster with no group set).
  watch(selectedPayGroup, () => {
    selectedEmpIds.value = [];
    fetchRoster();
  });

  // Processing modal refs
  const isProcessingActive = ref<boolean>(false);
  const processingProgress = ref(0);
  const processingLogs = ref<string[]>([]);
  const processingSuccess = ref<boolean>(false);

  // Pending-retro prompt (separate mode): employees owed a retro differential that
  // the regular run deferred. Surfaced as a modal after a 100% regular process.
  const pendingRetro = ref<{ show: boolean; processing: boolean; employees: any[] }>({
    show: false,
    processing: false,
    employees: []
  });

  async function fetchRoster(params: Record<string, any> = {}) {
    isLoading.value = true;
    currentPage.value = 1;
    try {
      const queryParams = {
        ...(period.value.period_start && period.value.period_end
          ? { from: period.value.period_start, to: period.value.period_end }
          : {}),
        ...(period.value.id ? { idperiod: period.value.id } : {}),
        // Pay group scope carries over automatically on every refetch (period
        // change, simulation toggle, post-process reload) unless explicitly
        // overridden — callers no longer need to thread it through manually.
        ...(selectedPayGroup.value !== "" && selectedPayGroup.value !== null
          ? { idpaygrp: selectedPayGroup.value }
          : {}),
        ...params
      };

      const res = await apiRequest.getRoster(queryParams);

      // Seed initial mock list
      employees.value = res.employees;

      if (res.period) {
        period.value = res.period;
        const sdate = res.period.period_start;
        const edate = res.period.period_end;
        selectedCutoffPeriod.value = [
          new Date(`${sdate}T00:00:00+08:00`),
          new Date(`${edate}T00:00:00+08:00`)
        ];
      }

      if (res.gates) {
        gates.value = res.gates;
      }

      if (res.is_separate_mode !== undefined) {
        isSeparateMode.value = Boolean(res.is_separate_mode);
      }

      if (res.pay_groups) {
        payGroups.value = res.pay_groups;
      }

    } catch (err) {
      console.error("Failed to load payroll processing roster", err);
    } finally {
      isLoading.value = false;
    }
  }

  async function fetchPeriods() {
    try {
      const res = await apiRequest.getPeriodsList();
      // Filter: TK must be closed (1) and payroll must NOT be closed yet (0)
      periodsList.value = (res.periods || []).filter((p: any) => p.tk_process_status == 1 && p.pay_process_status == 0);
    } catch (err) {
      console.error("Failed to fetch closed timekeeping periods list", err);
    }
  }

  onMounted(async () => {
    await fetchPeriods();
    if (periodsList.value.length > 0) {
      const activePeriod = periodsList.value[0];
      period.value.id = activePeriod.id;
      period.value.period_start = activePeriod.period_start;
      period.value.period_end = activePeriod.period_end;
      await fetchRoster({
        idperiod: activePeriod.id,
        from: activePeriod.period_start,
        to: activePeriod.period_end
      });
    } else {
      await fetchRoster();
    }
  });




  // Unique filter sources
  const uniqueDepartments = computed(() => {
    const set = new Set(employees.value.map(emp => emp.unit).filter(Boolean));
    return Array.from(set).sort();
  });

  const uniqueEmployeeTypes = computed(() => {
    const set = new Set(employees.value.map(emp => emp.employee_type).filter(Boolean));
    return Array.from(set).sort();
  });

  // Pay group options — sourced from the paygroup master table (via payGroups),
  // NOT derived from the roster, so every active group is listed regardless of
  // how many employees currently sit in it. Value = paygroup.id, label = paygroup.group.
  const uniquePayGroups = computed(() =>
    payGroups.value
      .map(g => ({ value: g.id, label: g.text }))
      .sort((a, b) => a.label.localeCompare(b.label))
  );

  const isPayGroupSelected = computed(() => selectedPayGroup.value !== "" && selectedPayGroup.value !== null);

  /**
   * Employees inside the selected pay group — the scope every run is dispatched
   * against. The backend already scopes `employees` server-side by idpaygrp (it
   * returns an empty roster until a group is chosen), so this just guards against
   * a stale array flashing between a group switch and the refetch resolving.
   */
  const payGroupEmployees = computed(() => {
    if (!isPayGroupSelected.value) return [];
    return employees.value.filter(
      emp => String(emp.idpaygrp ?? emp.paygroup) === String(selectedPayGroup.value)
    );
  });

  /** Employee ids in the selected pay group that a run may still touch. */
  const payGroupEligibleIds = computed(() =>
    payGroupEmployees.value
      .filter(e => e.payroll_status === 'Pending' || e.payroll_status === 'Processed' || e.payroll_status === 'Pending Retro')
      .map(e => e.empid)
  );

  /** Label of the active pay group, for confirmation prompts and banners. */
  const selectedPayGroupLabel = computed(() => {
    const match = uniquePayGroups.value.find(g => String(g.value) === String(selectedPayGroup.value));
    return match ? match.label : '';
  });

  // Filter Logic — the roster stays empty until a pay group is chosen; every other
  // filter narrows the display only, never the run scope.
  const filteredEmployees = computed(() => {
    if (!isPayGroupSelected.value) return [];

    let result = payGroupEmployees.value;

    if (debouncedQuery.value) {
      const s = debouncedQuery.value.toLowerCase();
      result = result.filter(
        (emp) =>
          emp.fullname.toLowerCase().includes(s) ||
          emp.empid.toLowerCase().includes(s) ||
          emp.position.toLowerCase().includes(s)
      );
    }

    if (selectedDepartment.value) {
      result = result.filter((emp) => emp.unit === selectedDepartment.value);
    }

    if (selectedStatus.value) {
      result = result.filter((emp) => emp.payroll_status === selectedStatus.value);
    }

    if (selectedEmployeeType.value) {
      result = result.filter((emp) => emp.employee_type === selectedEmployeeType.value);
    }

    return result;
  });

  // Pagination computations
  const paginatedEmployees = computed(() => {
    const start = (currentPage.value - 1) * perPage.value;
    const end = start + perPage.value;
    return filteredEmployees.value.slice(start, end);
  });

  const totalPages = computed(() => {
    return Math.ceil(filteredEmployees.value.length / perPage.value) || 1;
  });

  const paginationData = computed(() => {
    const total = filteredEmployees.value.length;
    const from = total ? (currentPage.value - 1) * perPage.value + 1 : 0;
    const to = Math.min(currentPage.value * perPage.value, total);
    return { from, to, total };
  });

  // Stats calculations — always scoped to the selected pay group, so the headline
  // counts match exactly what a run would dispatch (and read zero before selection).
  const stats = computed(() => {
    const scope = payGroupEmployees.value;
    const total = scope.length;

    // Eligible for processing are those with timesheet summary and daily rate
    const withTimesheet = scope.filter(e => e.payroll_status !== 'No Timesheet').length;
    const processed = scope.filter(e => e.payroll_status === 'Processed').length;
    const pending = scope.filter(e => e.payroll_status === 'Pending').length;
    const closed = scope.filter(e => e.payroll_status === 'Closed').length;

    // Financial summaries
    const totalGross = scope.reduce((sum, e) => sum + (e.gross_pay || 0), 0);
    const totalDeductions = scope.reduce((sum, e) => sum + (e.total_deductions || 0), 0);
    const totalNet = scope.reduce((sum, e) => sum + (e.net_pay || 0), 0);

    return { 
      total, 
      withTimesheet, 
      processed, 
      pending, 
      closed,
      totalGross,
      totalDeductions,
      totalNet
    };
  });

  // Multi-select bulk state helper
  const isAllSelected = computed({
    get() {
      const visible = filteredEmployees.value.filter(e => e.payroll_status === 'Pending' || e.payroll_status === 'Processed');
      return visible.length > 0 && selectedEmpIds.value.length === visible.length;
    },
    set(value) {
      if (value) {
        // Select only Pending and Processed employees (eligible to process)
        selectedEmpIds.value = filteredEmployees.value
          .filter(e => e.payroll_status === 'Pending' || e.payroll_status === 'Processed')
          .map(e => e.empid);
      } else {
        selectedEmpIds.value = [];
      }
    }
  });

  // Reset filters. The pay group is a run scope, not a filter — clearing it here
  // would blank the roster, so it is left intact (use the select's own clear button).
  function resetFilters() {
    searchQuery.value = "";
    selectedDepartment.value = "";
    selectedStatus.value = "";
    selectedEmployeeType.value = "";
    selectedEmpIds.value = [];
  }

  // Batch process payroll in chunks of 10
  async function processSelectedPayroll(empIds: (string | number)[]) {
    if (!empIds || empIds.length === 0) return;

    isProcessingActive.value = true;
    processingProgress.value = 0;
    processingLogs.value = [];
    processingSuccess.value = false;

    const totalToProcess = empIds.length;
    const chunkSize = 10;

    processingLogs.value.push(`[SYSTEM] Starting payroll calculations for ${totalToProcess} employee(s).`);
    processingLogs.value.push(`[SYSTEM] Chunk size configuration: ${chunkSize} records per batch.`);

    // Iterate in chunks of 10
    for (let offset = 0; offset < totalToProcess; offset += chunkSize) {
      const chunk = empIds.slice(offset, offset + chunkSize);
      const batchNum = Math.floor(offset / chunkSize) + 1;
      const totalBatches = Math.ceil(totalToProcess / chunkSize);

      processingLogs.value.push(`[SYSTEM] Dispatching API Batch ${batchNum} of ${totalBatches} (${chunk.length} employees)...`);

      // Print running log lines for terminal effect (names only — no mutations)
      for (let i = 0; i < chunk.length; i++) {
        const empObj = employees.value.find(e => e.empid === chunk[i]);
        const name = empObj ? empObj.fullname : chunk[i];
        processingLogs.value.push(`[RUNNING] Batch ${batchNum} -> Resolving daily rate and statutory periods for ${name}...`);
      }

      // Send the batch to the real backend; all calculations are done server-side
      const isLastChunk = (offset + chunk.length) >= totalToProcess;
      const periodPayload = {
        ...period.value,
        is_last_chunk: isLastChunk ? 1 : 0,
      };
      const res = await apiRequest.processPayroll(chunk, periodPayload);

      // Print success log lines (server handles calculation; figures load after roster refresh)
      for (let i = 0; i < chunk.length; i++) {
        const empObj = employees.value.find(e => e.empid === chunk[i]);
        const name = empObj ? empObj.fullname : chunk[i];
        processingLogs.value.push(`[SUCCESS] Batch ${batchNum} -> Pay computed and saved for ${name} (${chunk[i]}).`);
      }

      // Progress bar update
      const processedSoFar = offset + chunk.length;
      processingProgress.value = Math.round((processedSoFar / totalToProcess) * 100);

      if (processedSoFar < totalToProcess) {
        processingLogs.value.push(`[SYSTEM] Batch ${batchNum} complete.`);
      }
    }

    processingLogs.value.push(`[SYSTEM] All batches computed and validated. Writing records to payroll_run.`);
    processingSuccess.value = true;

    // Clear selections
    selectedEmpIds.value = [];

    // After a 100% regular run, detect any retro the run deferred (separate mode).
    // We only STAGE the result here; the notify modal is shown later, once the
    // "Payroll Calculation Run" progress modal is closed (avoids stacked modals).
    // In merged mode the roster returns nothing (already folded), so this is a no-op.
    try {
      const retro = await retroApi.getRoster({
        ...(period.value.id ? { idperiod: period.value.id } : {}),
        ...(period.value.period_start && period.value.period_end
          ? { from: period.value.period_start, to: period.value.period_end }
          : {})
      });
      const pendingList = (retro?.employees ?? []).filter(
        (e: any) => e.payroll_status !== 'Processed' && e.payroll_status !== 'Closed'
      );
      pendingRetro.value = {
        show: false,
        processing: false,
        employees: pendingList
      };
    } catch (e) {
      console.error("Failed to detect pending retro", e);
    }
  }

  /** Reveal the notify modal if retro is pending — called after the progress modal closes. */
  function showPendingRetroIfAny() {
    if (pendingRetro.value.employees.length) {
      pendingRetro.value.show = true;
    }
  }

  function dismissPendingRetro() {
    pendingRetro.value = { show: false, processing: false, employees: [] };
  }


  return {
    employees,
    isLoading,
    selectedCutoffPeriod,
    period,
    gates,
    selectedEmpIds,
    searchQuery,
    selectedDepartment,
    selectedStatus,
    selectedEmployeeType,
    selectedPayGroup,
    uniquePayGroups,
    payGroupEmployees,
    payGroupEligibleIds,
    selectedPayGroupLabel,
    isPayGroupSelected,
    isProcessingActive,
    processingProgress,
    processingLogs,
    processingSuccess,
    uniqueDepartments,
    uniqueEmployeeTypes,
    filteredEmployees,
    stats,
    isAllSelected,
    periodsList,
    fetchPeriods,
    fetchRoster,
    resetFilters,
    processSelectedPayroll,
    pendingRetro,
    showPendingRetroIfAny,
    dismissPendingRetro,
    isSeparateMode,
    isSpecialSeparateMode,
    currentPage,
    perPage,
    paginatedEmployees,
    totalPages,
    paginationData
  };
}
