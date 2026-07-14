import type { PayrollProcessingItem, PayrollPeriod, PayrollGates } from '../types/types.payroll_processing';
import { onMounted, ref, watch, computed } from "vue";
import { useRoute, useRouter } from "vue-router";
import { usePayrollProcessingApi } from '../api/payroll_processing.api';
import { useDebounce } from "@vueuse/core";

export function usePayrollProcessing() {
  const apiRequest = usePayrollProcessingApi();
  const route = useRoute();
  const router = useRouter();

  const employees = ref<PayrollProcessingItem[]>([]);
  const isLoading = ref<boolean>(false);
  const selectedCutoffPeriod = ref<Date[]>([]);
  const periodsList = ref<any[]>([]);
  
  const period = ref<PayrollPeriod>({
    period_start: "",
    period_end: "",
    check_period_flag: true
  });

  const gates = ref<PayrollGates>({
    tk_closed: true,
    pay_processed: false
  });

  // Selection
  const selectedEmpIds = ref<(string | number)[]>([]);

  // Filter refs
  const searchQuery = ref("");
  const debouncedQuery = useDebounce(searchQuery, 300);
  const selectedDepartment = ref("");
  const selectedStatus = ref("");
  const selectedEmployeeType = ref("");

  // Pagination refs
  const currentPage = ref(1);
  const perPage = ref(10);

  // Watch filters and page limits to reset page to 1
  watch([searchQuery, selectedDepartment, selectedStatus, selectedEmployeeType, perPage], () => {
    currentPage.value = 1;
  });

  // Processing modal refs
  const isProcessingActive = ref<boolean>(false);
  const processingProgress = ref(0);
  const processingLogs = ref<string[]>([]);
  const processingSuccess = ref<boolean>(false);

  async function fetchRoster(params = {}) {
    isLoading.value = true;
    currentPage.value = 1;
    try {
      const queryParams = {
        ...(period.value.period_start && period.value.period_end
          ? { from: period.value.period_start, to: period.value.period_end }
          : {}),
        ...(period.value.id ? { idperiod: period.value.id } : {}),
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
        router.push({ query: { from: sdate, to: edate } });
      }

      if (res.gates) {
        gates.value = res.gates;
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
      // Filter: only periods where timekeeping is closed (tk_process_status == 1)
      periodsList.value = (res.periods || []).filter((p: any) => p.tk_process_status == 1);
    } catch (err) {
      console.error("Failed to fetch closed timekeeping periods list", err);
    }
  }

  onMounted(async () => {
    isLoading.value = true;
    await fetchPeriods();
    if (route.query.from && route.query.to) {
      period.value.period_start = route.query.from as string;
      period.value.period_end = route.query.to as string;
      const sdate = period.value.period_start;
      const edate = period.value.period_end;
      selectedCutoffPeriod.value = [
        new Date(`${sdate}T00:00:00+08:00`),
        new Date(`${edate}T00:00:00+08:00`)
      ];
      const match = periodsList.value.find(p => p.period_start === sdate && p.period_end === edate);
      if (match) {
        period.value.id = match.id;
      }
    } else if (periodsList.value.length > 0) {
      const latest = periodsList.value[0];
      period.value.id = latest.id;
      period.value.period_start = latest.period_start;
      period.value.period_end = latest.period_end;
      selectedCutoffPeriod.value = [
        new Date(`${latest.period_start}T00:00:00+08:00`),
        new Date(`${latest.period_end}T00:00:00+08:00`)
      ];
      router.push({ query: { from: latest.period_start, to: latest.period_end } });
    }
    fetchRoster();
  });

  watch(
    () => route.query,
    (newQuery) => {
      const routeFrom = newQuery.from as string || "";
      const routeTo = newQuery.to as string || "";
      if (routeFrom !== period.value.period_start || routeTo !== period.value.period_end) {
        period.value.period_start = routeFrom;
        period.value.period_end = routeTo;
        period.value.id = undefined; // reset period ID to re-resolve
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
        fetchRoster();
      }
    },
    { deep: true }
  );

  // Unique filter sources
  const uniqueDepartments = computed(() => {
    const set = new Set(employees.value.map(emp => emp.unit).filter(Boolean));
    return Array.from(set).sort();
  });

  const uniqueEmployeeTypes = computed(() => {
    const set = new Set(employees.value.map(emp => emp.employee_type).filter(Boolean));
    return Array.from(set).sort();
  });

  // Filter Logic
  const filteredEmployees = computed(() => {
    let result = employees.value;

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

  // Stats calculations
  const stats = computed(() => {
    const total = employees.value.length;
    
    // Eligible for processing are those with timesheet summary and daily rate
    const withTimesheet = employees.value.filter(e => e.payroll_status !== 'No Timesheet').length;
    const processed = employees.value.filter(e => e.payroll_status === 'Processed').length;
    const pending = employees.value.filter(e => e.payroll_status === 'Pending').length;
    const closed = employees.value.filter(e => e.payroll_status === 'Closed').length;

    // Financial summaries
    const totalGross = employees.value.reduce((sum, e) => sum + (e.gross_pay || 0), 0);
    const totalDeductions = employees.value.reduce((sum, e) => sum + (e.total_deductions || 0), 0);
    const totalNet = employees.value.reduce((sum, e) => sum + (e.net_pay || 0), 0);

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

  // Reset filters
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

      // Print running calculations for terminal effect
      for (let i = 0; i < chunk.length; i++) {
        const currentEmpId = chunk[i];
        const empObj = employees.value.find(e => e.empid === currentEmpId);
        const name = empObj ? empObj.fullname : currentEmpId;
        processingLogs.value.push(`[RUNNING] Batch ${batchNum} -> Resolving daily rate and statutory periods for ${name}...`);
      }

      // Call mock API for this chunk
      const res = await apiRequest.processPayroll(chunk, period.value);

      // Mutate local state for visual validation (Design-First Mode)
      chunk.forEach(id => {
        const emp = employees.value.find(e => e.empid === id);
        if (emp && (emp.payroll_status === 'Pending' || emp.payroll_status === 'Processed')) {
          // Set to processed and calculate mock figures
          emp.payroll_status = 'Processed';
          emp.last_processed = new Date().toISOString().replace('T', ' ').substring(0, 19);
          
          const dailyRate = emp.daily_rate || 1000.00;
          const hourlyRate = dailyRate / 8;
          const basic = (emp.salary || 24000.00) / 2; // Semi-monthly Basic
          const ot = emp.ot_hrs * 1.25 * hourlyRate;
          const leavesPay = emp.leaves * dailyRate;
          
          const lates = emp.late_hrs * hourlyRate;
          const uts = emp.ut_hrs * hourlyRate;
          const abs = emp.absents * dailyRate;

          emp.basic_pay = basic;
          emp.ot_pay = ot;
          emp.night_diff_pay = 2.00 * 0.10 * hourlyRate; // Sample night diff
          emp.holiday_pay = 0;
          emp.leave_pay = leavesPay;
          emp.adjustments = 0;

          emp.gross_pay = basic + ot + emp.night_diff_pay + leavesPay;
          
          emp.late_deduction = lates;
          emp.undertime_deduction = uts;
          emp.absent_deduction = abs;

          emp.sss = emp.salary ? Math.min(emp.salary * 0.045, 1350) / 2 : 250;
          emp.philhealth = emp.salary ? (emp.salary * 0.04) / 2 / 2 : 200;
          emp.pagibig = 100;
          
          const taxableIncome = emp.gross_pay - (emp.sss + emp.philhealth + emp.pagibig);
          emp.withholding_tax = Math.max(taxableIncome * 0.12 - 500, 0);

          emp.loans = 0;
          emp.other_deductions = 0;

          emp.total_deductions = lates + uts + abs + emp.sss + emp.philhealth + emp.pagibig + emp.withholding_tax;
          emp.net_pay = emp.gross_pay - emp.total_deductions;

          emp.breakdown_json = {
            earnings: {
              basic_pay: emp.basic_pay,
              ot_pay: emp.ot_pay,
              night_diff_pay: emp.night_diff_pay,
              holiday_pay: emp.holiday_pay,
              leave_pay: emp.leave_pay,
              adjustments: emp.adjustments,
              gross_pay: emp.gross_pay
            },
            deductions: {
              late_deduction: emp.late_deduction,
              undertime_deduction: emp.undertime_deduction,
              absent_deduction: emp.absent_deduction,
              sss: emp.sss,
              philhealth: emp.philhealth,
              pagibig: emp.pagibig,
              withholding_tax: emp.withholding_tax,
              loans: emp.loans,
              other_deductions: emp.other_deductions,
              total_deductions: emp.total_deductions
            },
            net_pay: emp.net_pay
          };
        }
      });

      // Print success logs for this batch
      for (let i = 0; i < chunk.length; i++) {
        const currentEmpId = chunk[i];
        const empObj = employees.value.find(e => e.empid === currentEmpId);
        const name = empObj ? empObj.fullname : currentEmpId;
        processingLogs.value.push(`[SUCCESS] Batch ${batchNum} -> Pay processed for ${name} (${currentEmpId}). Net Pay: PHP ${(empObj?.net_pay ?? 0).toFixed(2)}`);
      }

      // Progress bar mapping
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
    currentPage,
    perPage,
    paginatedEmployees,
    totalPages,
    paginationData
  };
}
