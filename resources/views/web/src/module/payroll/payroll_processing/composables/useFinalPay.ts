import type { FinalPayItem, FinalPayGates } from '../types/types.final_pay';
import { onMounted, ref, watch, computed } from 'vue';
import { useFinalPayApi } from '../api/final_pay.api';
import { useProcessingCheckpoint } from './useProcessingCheckpoint';
import { useDebounce } from '@vueuse/core';

export function useFinalPay() {
  const apiRequest = useFinalPayApi();
  const checkpointStore = useProcessingCheckpoint();

  const employees = ref<FinalPayItem[]>([]);
  const isLoading = ref<boolean>(false);

  const gates = ref<FinalPayGates>({
    tk_closed: true,
    pay_processed: false,
    clearance_endorsed: true,
  });

  // Selection
  const selectedEmpIds = ref<(string | number)[]>([]);

  // Filter refs
  const searchQuery = ref('');
  const debouncedQuery = useDebounce(searchQuery, 300);
  const selectedDepartment = ref('');
  const selectedStatus = ref('');
  const selectedSeparationReason = ref('');
  const selectedClearanceStatus = ref('');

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
  watch([debouncedQuery, selectedDepartment, selectedStatus, selectedSeparationReason, selectedClearanceStatus, perPage], () => {
    currentPage.value = 1;
  });

  async function fetchRoster(params: Record<string, any> = {}) {
    isLoading.value = true;
    currentPage.value = 1;
    try {
      const res = await apiRequest.getRoster(params);
      employees.value = res.employees ?? [];
      if (res.gates) {
        gates.value = res.gates;
      }
    } catch (err) {
      console.error('Failed to load final pay roster', err);
    } finally {
      isLoading.value = false;
    }
  }

  onMounted(async () => {
    await fetchRoster();
  });

  // Unique filter source helpers
  const uniqueDepartments = computed(() => {
    const set = new Set(employees.value.map((e) => e.unit).filter(Boolean));
    return Array.from(set).sort();
  });

  const uniqueSeparationReasons = computed(() => {
    const set = new Set(employees.value.map((e) => e.separation_reason).filter(Boolean));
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
    if (selectedSeparationReason.value) {
      result = result.filter((e) => e.separation_reason === selectedSeparationReason.value);
    }
    if (selectedClearanceStatus.value) {
      result = result.filter((e) => e.clearance_status === selectedClearanceStatus.value);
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
    const cleared = employees.value.filter((e) => e.clearance_status === 'Cleared').length;
    const withAccountability = employees.value.filter((e) => e.clearance_status === 'With Accountability').length;
    const pending = employees.value.filter((e) => e.payroll_status === 'Pending').length;
    const processed = employees.value.filter((e) => e.payroll_status === 'Processed').length;
    const closed = employees.value.filter((e) => e.payroll_status === 'Closed').length;

    const totalGross = employees.value.reduce((s, e) => s + (e.gross_pay ?? 0), 0);
    const totalNet = employees.value.reduce((s, e) => s + (e.net_pay ?? 0), 0);
    const totalLoanPayoff = employees.value.reduce((s, e) => s + (e.loan_payoff ?? 0), 0);
    const totalAccountability = employees.value.reduce((s, e) => s + (e.accountability_deduction ?? 0), 0);

    return {
      total,
      cleared,
      withAccountability,
      pending,
      processed,
      closed,
      totalGross,
      totalNet,
      totalLoanPayoff,
      totalAccountability,
    };
  });

  // Select-all computed for eligible (Pending) employees with Cleared status
  const isAllSelected = computed({
    get() {
      const eligible = filteredEmployees.value.filter(
        (e) => e.payroll_status === 'Pending' && e.clearance_status === 'Cleared'
      );
      return eligible.length > 0 && selectedEmpIds.value.length === eligible.length;
    },
    set(value: boolean) {
      if (value) {
        selectedEmpIds.value = filteredEmployees.value
          .filter((e) => e.payroll_status === 'Pending' && e.clearance_status === 'Cleared')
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
    selectedSeparationReason.value = '';
    selectedClearanceStatus.value = '';
    selectedEmpIds.value = [];
  }

  const currentScopeKey = computed(() => "cycle:final_pay");

  watch(currentScopeKey, async (scopeKey) => {
    if (scopeKey) {
      await checkpointStore.checkActiveCheckpoint('payroll_final_pay', scopeKey);
    }
  }, { immediate: true });

  // Batch process final pay in chunks of 10 with Checkpoint Resume support
  async function processFinalPayroll(empIds: (string | number)[], isResume: boolean = false) {
    if (!empIds || empIds.length === 0) return;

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
        await checkpointStore.startCheckpoint('payroll_final_pay', scopeKey, targetIds);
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
      processingLogs.value.push(`[CHECKPOINT] Resuming final pay calculations from last saved checkpoint.`);
      processingLogs.value.push(`[CHECKPOINT] Skipped ${checkpointStore.completedCount.value} previously computed records.`);
    }

    processingLogs.value.push(`[SYSTEM] Starting final pay computations for ${targetIds.length} remaining employee(s).`);
    processingLogs.value.push(`[SYSTEM] Chunk size: ${chunkSize} records per batch.`);

    for (let offset = 0; offset < targetIds.length; offset += chunkSize) {
      const chunk = targetIds.slice(offset, offset + chunkSize);
      const batchNum = Math.floor(offset / chunkSize) + 1;
      const totalBatches = Math.ceil(targetIds.length / chunkSize);

      processingLogs.value.push(`[SYSTEM] Dispatching Batch ${batchNum} of ${totalBatches} (${chunk.length} employee(s))...`);

      for (const empId of chunk) {
        const empObj = employees.value.find((e) => e.empid === empId);
        const name = empObj ? empObj.fullname : empId;
        processingLogs.value.push(`[RUNNING] Batch ${batchNum} → Assembling final pay components for ${name}...`);
      }

      await apiRequest.processFinalPay(chunk);

      // Mutate local state for design review
      chunk.forEach((id) => {
        const emp = employees.value.find((e) => e.empid === id);
        if (!emp || emp.payroll_status === 'Closed') return;
        if (emp.clearance_status !== 'Cleared') return;

        emp.payroll_status = 'Processed';
        emp.last_processed = new Date().toISOString().replace('T', ' ').substring(0, 19);

        const dailyRate = emp.daily_rate ?? 909.09;
        const hourlyRate = dailyRate / 8;
        const monthlySalary = emp.salary ?? 20000;

        emp.last_salary = parseFloat((emp.worked_hrs * hourlyRate).toFixed(2));
        emp.thirteenth_month_prorated = parseFloat((monthlySalary * 6 / 12).toFixed(2));
        emp.leave_conversion = parseFloat(((emp.leaves > 0 ? emp.leaves : 3) * dailyRate).toFixed(2));
        emp.separation_pay = 0;

        emp.sss = parseFloat(Math.min(monthlySalary * 0.045, 1350).toFixed(2));
        emp.philhealth = parseFloat((monthlySalary * 0.04 / 2).toFixed(2));
        emp.pagibig = 100;
        emp.loan_payoff = emp.loan_payoff ?? 0;
        emp.accountability_deduction = emp.accountability_deduction ?? 0;

        emp.gross_pay = parseFloat(
          (emp.last_salary + emp.thirteenth_month_prorated + emp.leave_conversion + emp.separation_pay).toFixed(2)
        );

        const taxableBase = emp.gross_pay - emp.sss - emp.philhealth - emp.pagibig;
        emp.withholding_tax = parseFloat(Math.max(taxableBase * 0.12 - 500, 0).toFixed(2));

        emp.total_deductions = parseFloat(
          (emp.sss + emp.philhealth + emp.pagibig + emp.withholding_tax + emp.loan_payoff + emp.accountability_deduction).toFixed(2)
        );
        emp.net_pay = parseFloat((emp.gross_pay - emp.total_deductions).toFixed(2));
      });

      for (const id of chunk) {
        const empObj = employees.value.find((e) => e.empid === id);
        const name = empObj ? empObj.fullname : id;
        processingLogs.value.push(
          `[SUCCESS] Batch ${batchNum} → Final Net Pay for ${name}: PHP ${(empObj?.net_pay ?? 0).toFixed(2)}`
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

    processingLogs.value.push(`[SYSTEM] All batches complete. Writing to payroll_run (cycle='final').`);
    processingSuccess.value = true;
    selectedEmpIds.value = [];

    await fetchRoster();
    isProcessingActive.value = false;
  }

  async function handleResumeCheckpoint() {
    if (!checkpointStore.activeCheckpoint.value) return;
    const eligible = employees.value.filter(
      (e) => e.payroll_status === 'Pending' && e.clearance_status === 'Cleared'
    ).map(e => e.empid);
    if (eligible.length === 0) return;
    await processFinalPayroll(eligible, true);
  }

  async function handleDiscardCheckpoint() {
    await checkpointStore.discardCheckpoint();
  }

  return {
    employees,
    isLoading,
    gates,
    selectedEmpIds,
    searchQuery,
    selectedDepartment,
    selectedStatus,
    selectedSeparationReason,
    selectedClearanceStatus,
    isProcessingActive,
    isProgressModalOpen,
    processingProgress,
    processingLogs,
    processingSuccess,
    uniqueDepartments,
    uniqueSeparationReasons,
    filteredEmployees,
    stats,
    isAllSelected,
    fetchRoster,
    resetFilters,
    processFinalPayroll,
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
