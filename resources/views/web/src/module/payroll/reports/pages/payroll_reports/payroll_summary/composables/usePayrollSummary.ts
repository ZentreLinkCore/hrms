import type { PayrollSummaryRow, PayrollSummaryTotals, PayrollSummaryPeriod } from '../types/types.payroll_summary';
import { onMounted, ref, watch, computed, onUnmounted } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import { usePayrollSummaryApi } from '../api/payroll_summary.api';
import { useDebounce } from '@vueuse/core';

export function usePayrollSummary() {
  const api = usePayrollSummaryApi();
  const route = useRoute();
  const router = useRouter();

  const employees = ref<PayrollSummaryRow[]>([]);
  const isLoading = ref<boolean>(false);
  const selectedCutoffPeriod = ref<Date[]>([]);
  const run = ref<{ id: number; cycle: string; status: string }>({ id: 0, cycle: 'regular', status: 'draft' });
  const period = ref<PayrollSummaryPeriod>({
    period_start: '',
    period_end: '',
    check_period_flag: false
  });

  // Filter refs
  const searchQuery = ref('');
  const debouncedQuery = useDebounce(searchQuery, 300);
  const selectedDepartment = ref('');
  const selectedEmployeeType = ref('');

  // Pagination refs
  const currentPage = ref(1);
  const perPage = ref(10);

  // Watch filters and page limits to reset page to 1
  watch([searchQuery, selectedDepartment, selectedEmployeeType, perPage], () => {
    currentPage.value = 1;
  });

  async function fetchSummary(params: Record<string, any> = {}) {
    isLoading.value = true;
    try {
      const queryParams = {
        ...(period.value.period_start ? { from: period.value.period_start } : {}),
        ...(period.value.period_end ? { to: period.value.period_end } : {}),
        ...(period.value.id ? { idperiod: period.value.id } : {}),
        ...params
      };

      const res = await api.getPayrollSummary(queryParams);
      employees.value = res.employees || [];
      run.value = res.run || { id: 0, cycle: 'regular', status: 'draft' };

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
    } catch (err) {
      console.error('Failed to load payroll summary', err);
    } finally {
      isLoading.value = false;
    }
  }

  onMounted(() => {
    const queryParams: Record<string, any> = {};
    if (route.query.from && route.query.to) {
      period.value.period_start = route.query.from as string;
      period.value.period_end = route.query.to as string;
      queryParams.from = route.query.from;
      queryParams.to = route.query.to;

      const sdate = period.value.period_start;
      const edate = period.value.period_end;
      selectedCutoffPeriod.value = [
        new Date(`${sdate}T00:00:00+08:00`),
        new Date(`${edate}T00:00:00+08:00`)
      ];
    }
    fetchSummary(queryParams);
  });

  watch(
    () => route.query,
    (newQuery) => {
      const routeFrom = newQuery.from as string || '';
      const routeTo = newQuery.to as string || '';
      if (routeFrom !== period.value.period_start || routeTo !== period.value.period_end) {
        period.value.period_start = routeFrom;
        period.value.period_end = routeTo;
        period.value.id = undefined;

        if (routeFrom && routeTo) {
          selectedCutoffPeriod.value = [
            new Date(`${routeFrom}T00:00:00+08:00`),
            new Date(`${routeTo}T00:00:00+08:00`)
          ];
        } else {
          selectedCutoffPeriod.value = [];
        }

        fetchSummary();
      }
    }
  );

  // Unique departments from list
  const uniqueDepartments = computed(() => {
    const set = new Set(employees.value.map(emp => emp.unit).filter(Boolean));
    return Array.from(set).sort();
  });

  // Unique employee types from list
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
        emp =>
          emp.fullname.toLowerCase().includes(s) ||
          emp.empid.toLowerCase().includes(s) ||
          emp.position.toLowerCase().includes(s)
      );
    }

    if (selectedDepartment.value) {
      result = result.filter(emp => emp.unit === selectedDepartment.value);
    }

    if (selectedEmployeeType.value) {
      result = result.filter(emp => emp.employee_type === selectedEmployeeType.value);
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

  // Aggregated totals of the filtered entries
  const totals = computed<PayrollSummaryTotals>(() => {
    let headcount = filteredEmployees.value.length;
    let total_gross = 0;
    let total_deductions = 0;
    let total_net = 0;
    let sss = 0;
    let philhealth = 0;
    let pagibig = 0;
    let withholding_tax = 0;
    let loans = 0;

    filteredEmployees.value.forEach(emp => {
      total_gross += emp.gross_pay || 0;
      total_deductions += emp.total_deductions || 0;
      total_net += emp.net_pay || 0;
      sss += emp.sss || 0;
      philhealth += emp.philhealth || 0;
      pagibig += emp.pagibig || 0;
      withholding_tax += emp.withholding_tax || 0;
      loans += emp.loans || 0;
    });

    return {
      headcount,
      total_gross: Math.round(total_gross * 100) / 100,
      total_deductions: Math.round(total_deductions * 100) / 100,
      total_net: Math.round(total_net * 100) / 100,
      sss: Math.round(sss * 100) / 100,
      philhealth: Math.round(philhealth * 100) / 100,
      pagibig: Math.round(pagibig * 100) / 100,
      withholding_tax: Math.round(withholding_tax * 100) / 100,
      loans: Math.round(loans * 100) / 100,
    };
  });

  function resetFilters() {
    searchQuery.value = '';
    selectedDepartment.value = '';
    selectedEmployeeType.value = '';
  }

  return {
    employees,
    rows: employees, // Alias to support rows
    isLoading,
    selectedCutoffPeriod,
    run,
    period,
    searchQuery,
    selectedDepartment,
    selectedEmployeeType,
    uniqueDepartments,
    uniqueEmployeeTypes,
    filteredEmployees,
    filteredRows: filteredEmployees, // Alias to support filteredRows
    paginatedEmployees,
    paginatedRows: paginatedEmployees, // Alias to support paginatedRows
    totals,
    stats: totals, // Alias for stats
    currentPage,
    perPage,
    totalPages,
    paginationData,
    fetchSummary,
    fetchSummaries: fetchSummary, // Alias for fetchSummaries
    resetFilters
  };
}
