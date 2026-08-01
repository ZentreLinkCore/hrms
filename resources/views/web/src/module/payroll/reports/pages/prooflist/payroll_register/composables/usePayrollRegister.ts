import type { PayrollRegisterRow, PayrollRegisterPeriod, PayrollRegisterLeaveType } from '../types/types.payroll_register';
import { onMounted, ref, watch, computed } from 'vue';
import { usePayrollRegisterApi } from '../api/payroll_register.api';
import { useDebounce } from '@vueuse/core';

interface RegisterTotals { headcount: number; gross: number; deductions: number; net: number; }

export function usePayrollRegister() {
  const api = usePayrollRegisterApi();

  const employees = ref<PayrollRegisterRow[]>([]);       // current page only
  const leaveTypes = ref<PayrollRegisterLeaveType[]>([]);
  const specialItemTypes = ref<Array<{ key: string; label: string; kind: string }>>([]);
  const departments = ref<string[]>([]);
  const employeeTypes = ref<string[]>([]);
  const paygroups = ref<string[]>([]);
  const totals = ref<RegisterTotals>({ headcount: 0, gross: 0, deductions: 0, net: 0 });
  const total = ref<number>(0);                          // filtered row count (server)
  const isLoading = ref<boolean>(false);
  const periodsList = ref<any[]>([]);
  const run = ref<{ id: number; cycle: string; status: string }>({ id: 0, cycle: 'regular', status: 'draft' });
  const period = ref<PayrollRegisterPeriod>({ period_start: '', period_end: '' });

  // Filters
  const searchQuery = ref('');
  const debouncedQuery = useDebounce(searchQuery, 300);
  const selectedDepartment = ref('');
  const selectedEmployeeType = ref('');
  const selectedPaygroup = ref('');

  // Pagination
  const currentPage = ref(1);
  const perPage = ref(20);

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

  async function fetchRegister(extra: Record<string, any> = {}) {
    if (!hasPeriod()) return;
    isLoading.value = true;
    try {
      const res = await api.getPayrollRegister(buildParams(extra));
      employees.value = res.employees || [];
      leaveTypes.value = res.leave_types || [];
      specialItemTypes.value = (res as any).special_item_types || [];
      departments.value = (res as any).departments || [];
      employeeTypes.value = (res as any).employee_types || [];
      paygroups.value = (res as any).paygroups || [];
      totals.value = (res as any).totals || { headcount: 0, gross: 0, deductions: 0, net: 0 };
      total.value = (res as any).total || 0;
      run.value = res.run || { id: 0, cycle: 'regular', status: 'draft' };
      if (res.period) period.value = res.period;
    } catch (err) {
      console.error('Failed to load payroll register', err);
    } finally {
      isLoading.value = false;
    }
  }

  // Fetch every filtered row (ignores pagination) — used only for Excel export.
  async function fetchAllForExport(): Promise<PayrollRegisterRow[]> {
    if (!hasPeriod()) return [];
    const res = await api.getPayrollRegister(buildParams({ page: 1, per_page: 100000 }));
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
          await fetchRegister({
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

  // Filters / page-size changes reset to page 1 and refetch (server-side).
  watch([debouncedQuery, selectedDepartment, selectedEmployeeType, selectedPaygroup, perPage], () => {
    if (!hasPeriod()) return;
    currentPage.value = 1;
    fetchRegister();
  });

  function goToPage(page: number) {
    currentPage.value = page;
    fetchRegister();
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
    leaveTypes,
    specialItemTypes,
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
    fetchRegister,
    fetchAllForExport,
    goToPage,
    resetFilters
  };
}
