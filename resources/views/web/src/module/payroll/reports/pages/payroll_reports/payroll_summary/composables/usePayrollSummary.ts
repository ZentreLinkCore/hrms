import type { PayrollSummaryRow, PayrollSummaryTotals, PayrollSummaryPeriod } from '../types/types.payroll_summary';
import { onMounted, ref, watch, computed } from 'vue';
import { usePayrollSummaryApi } from '../api/payroll_summary.api';
import { useDebounce } from '@vueuse/core';

const ZERO_TOTALS: PayrollSummaryTotals = {
  headcount: 0, basic_pay: 0, misc: 0, ot_pay: 0, total_taxable: 0, non_taxable: 0,
  total_gross: 0, total_deductions: 0, total_net: 0, sss: 0, sss_wisp: 0, philhealth: 0,
  pagibig: 0, withholding_tax: 0, loans: 0, hdmf_loan: 0, sss_loan: 0, other_deductions: 0,
};

export function usePayrollSummary() {
  const api = usePayrollSummaryApi();

  const employees = ref<PayrollSummaryRow[]>([]);   // current page only
  const departments = ref<string[]>([]);
  const employeeTypes = ref<string[]>([]);
  const paygroups = ref<string[]>([]);
  const totals = ref<PayrollSummaryTotals>({ ...ZERO_TOTALS });
  const total = ref<number>(0);                     // filtered row count (server)
  const isLoading = ref<boolean>(false);
  const periodsList = ref<any[]>([]);
  const run = ref<{ id: number; cycle: string; status: string }>({ id: 0, cycle: 'regular', status: 'draft' });
  const period = ref<PayrollSummaryPeriod>({ period_start: '', period_end: '', check_period_flag: false });

  // Filters
  const searchQuery = ref('');
  const debouncedQuery = useDebounce(searchQuery, 300);
  const selectedDepartment = ref('');
  const selectedEmployeeType = ref('');
  const selectedPaygroup = ref('');

  // Pagination
  const currentPage = ref(1);
  const perPage = ref(10);

  const hasPeriod = () => !!(period.value.id || period.value.period_start);

  function buildParams(extra: Record<string, any> = {}) {
    return {
      ...(period.value.period_start ? { from: period.value.period_start } : {}),
      ...(period.value.period_end ? { to: period.value.period_end } : {}),
      ...(period.value.id ? { idperiod: period.value.id } : {}),
      search: debouncedQuery.value || '',
      department: selectedDepartment.value || '',
      employee_type: selectedEmployeeType.value || '',
      paygroup: selectedPaygroup.value || '',
      page: currentPage.value,
      per_page: perPage.value,
      ...extra
    };
  }

  async function fetchSummary(extra: Record<string, any> = {}) {
    if (!hasPeriod() && !extra.idperiod && !extra.from) return;
    isLoading.value = true;
    try {
      const res = await api.getPayrollSummary(buildParams(extra));
      employees.value = res.employees || [];
      departments.value = (res as any).departments || [];
      employeeTypes.value = (res as any).employee_types || [];
      paygroups.value = (res as any).paygroups || [];
      totals.value = res.totals || { ...ZERO_TOTALS };
      total.value = (res as any).total || 0;
      run.value = res.run || { id: 0, cycle: 'regular', status: 'draft' };
      if (res.period) period.value = res.period;
    } catch (err) {
      console.error('Failed to load payroll summary', err);
    } finally {
      isLoading.value = false;
    }
  }

  // Every filtered row (ignores pagination) — used only for Excel export.
  async function fetchAllForExport(): Promise<PayrollSummaryRow[]> {
    if (!hasPeriod()) return [];
    const res = await api.getPayrollSummary(buildParams({ page: 1, per_page: 100000 }));
    return res.employees || [];
  }

  async function fetchPeriods() {
    try {
      const res = await api.getPeriodsList();
      periodsList.value = res.periods || [];
      // Automatically select the latest period if available
      if (periodsList.value.length > 0 && !hasPeriod()) {
        const latest = periodsList.value[0];
        if (latest) {
          period.value.id = latest.id;
          period.value.period_start = latest.period_start;
          period.value.period_end = latest.period_end;
          currentPage.value = 1;
          await fetchSummary({
            idperiod: latest.id,
            from: latest.period_start,
            to: latest.period_end
          });
        }
      }
    } catch (err) {
      console.error('Failed to fetch payroll periods list', err);
    }
  }

  onMounted(fetchPeriods);

  watch([debouncedQuery, selectedDepartment, selectedEmployeeType, selectedPaygroup, perPage], () => {
    if (!hasPeriod()) return;
    currentPage.value = 1;
    fetchSummary();
  });

  function goToPage(page: number) {
    currentPage.value = page;
    fetchSummary();
  }

  const totalPages = computed(() => Math.ceil(total.value / perPage.value) || 1);

  const paginationData = computed(() => {
    const t = total.value;
    const from = t ? (currentPage.value - 1) * perPage.value + 1 : 0;
    const to = Math.min(currentPage.value * perPage.value, t);
    return { from, to, total: t };
  });

  function resetFilters() {
    searchQuery.value = '';
    selectedDepartment.value = '';
    selectedEmployeeType.value = '';
    selectedPaygroup.value = '';
  }

  return {
    employees,
    departments,
    employeeTypes,
    paygroups,
    totals,
    total,
    isLoading,
    run,
    period,
    periodsList,
    searchQuery,
    selectedDepartment,
    selectedEmployeeType,
    selectedPaygroup,
    currentPage,
    perPage,
    totalPages,
    paginationData,
    fetchPeriods,
    fetchSummary,
    fetchAllForExport,
    goToPage,
    resetFilters
  };
}
