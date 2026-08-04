import type { EmployeeReportRow, ReportConfig, ReportPeriod, ColumnGroup, ColumnDef, FlatColumn, FilterOption } from '../types/types.timesheet_reports';
import { onMounted, onUnmounted, ref, watch, computed } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import { useTimesheetReportsApi } from '../api/timesheet_reports.api';
import { debounce } from '@/src/utils/debounce';
import { getColumnValue, exportReportToExcel, toFilterOptions } from '../utils/timesheet_reports.utils';

export function useTimesheetReport(config: ReportConfig) {
  const api = useTimesheetReportsApi();
  const route = useRoute();
  const router = useRouter();

  const employees = ref<EmployeeReportRow[]>([]);
  const isLoading = ref(false);
  const payPeriodOptions = ref<FilterOption[]>([]);
  const period = ref<ReportPeriod>({
    period_start: '',
    period_end: '',
    check_period_flag: false,
  });

  // Filter state
  const searchQuery = ref('');
  const selectedDepartment = ref('');
  const selectedEmployeeType = ref('');
  const toggleFilterValue = ref(false);

  // Pagination state
  const currentPage = ref(1);
  const perPage = ref(10);

  const debouncedResetPage = debounce(() => {
    currentPage.value = 1;
  }, 300);

  watch(searchQuery, () => debouncedResetPage());
  watch([selectedDepartment, selectedEmployeeType, toggleFilterValue, perPage], () => {
    currentPage.value = 1;
  });

  async function fetchSummaries(params: Record<string, any> = {}) {
    isLoading.value = true;
    currentPage.value = 1;
    try {
      // When an explicit idperiod is requested (CSelect period change), send ONLY idperiod —
      // merging in the previous period's stale from/to would make HandlePayPeriodQuery's
      // from/to override branch re-resolve the OLD period instead of the newly selected one.
      const queryParams = params.idperiod
        ? { idperiod: params.idperiod }
        : {
            from: period.value.period_start,
            to: period.value.period_end,
            ...(period.value.id ? { idperiod: period.value.id } : {}),
            ...params,
          };
      const res = await api.getReport(config.type, queryParams);
      employees.value = res.employees || [];

      if (res.period) {
        period.value = res.period;
        router.push({ query: { from: res.period.period_start, to: res.period.period_end } });
      }
    } catch (err) {
      console.error(`Failed to load timesheet report [${config.type}]:`, err);
    } finally {
      isLoading.value = false;
    }
  }

  async function loadPayPeriods() {
    try {
      payPeriodOptions.value = await api.getPayPeriods();
    } catch (err) {
      console.error('Failed to load pay periods:', err);
    }
  }

  function selectPeriod(idperiod: string | number) {
    fetchSummaries({ idperiod });
  }

  onMounted(() => {
    loadPayPeriods();

    const queryParams: Record<string, any> = {};
    if (route.query.from && route.query.to) {
      period.value.period_start = route.query.from as string;
      period.value.period_end = route.query.to as string;
      queryParams.from = route.query.from;
      queryParams.to = route.query.to;
    }
    fetchSummaries(queryParams);
  });

  onUnmounted(() => {
    debouncedResetPage.cancel();
  });

  const uniqueDepartments = computed(() => {
    const set = new Set(employees.value.map((emp) => emp.unit).filter(Boolean));
    return toFilterOptions(Array.from(set).sort());
  });

  const uniqueEmployeeTypes = computed(() => {
    const set = new Set(employees.value.map((emp) => emp.employee_type).filter(Boolean));
    return toFilterOptions(Array.from(set).sort());
  });

  const filteredEmployees = computed(() => {
    let result = employees.value;

    if (searchQuery.value) {
      const s = searchQuery.value.toLowerCase();
      result = result.filter(
        (emp) =>
          emp.fullname.toLowerCase().includes(s) ||
          emp.empid.toLowerCase().includes(s) ||
          (emp.position || '').toLowerCase().includes(s)
      );
    }

    if (selectedDepartment.value) {
      result = result.filter((emp) => emp.unit === selectedDepartment.value);
    }

    if (selectedEmployeeType.value) {
      result = result.filter((emp) => emp.employee_type === selectedEmployeeType.value);
    }

    if (toggleFilterValue.value) {
      result = result.filter(config.toggleFilterPredicate);
    }

    return result;
  });

  const paginatedEmployees = computed(() => {
    const start = (currentPage.value - 1) * perPage.value;
    const end = start + perPage.value;
    return filteredEmployees.value.slice(start, end);
  });

  const totalPages = computed(() => Math.ceil(filteredEmployees.value.length / perPage.value) || 1);

  const paginationData = computed(() => {
    const total = filteredEmployees.value.length;
    const from = total ? (currentPage.value - 1) * perPage.value + 1 : 0;
    const to = Math.min(currentPage.value * perPage.value, total);
    return { from, to, total };
  });

  const stats = computed(() => {
    const rows = filteredEmployees.value;
    return config.metrics.map((metric) => ({
      ...metric,
      total: Math.round(metric.compute(rows) * 100) / 100,
    }));
  });

  function isColumnVisible(column: ColumnDef): boolean {
    if (!column.hideWhenAllZero) return true;
    return filteredEmployees.value.some((row) => getColumnValue(row, column.key, column.value) > 0);
  }

  // Visibility is computed from the whole filtered set (not just the current page)
  // so breakdown columns/groups never flicker in/out as the user pages through the table.
  const visibleLeadingColumns = computed(() => config.columns.filter(isColumnVisible));

  const visibleGroups = computed<ColumnGroup[]>(() => {
    const groups: ColumnGroup[] = [...(config.columnGroups || [])];
    if (config.deriveDynamicColumns) {
      const dynamicGroup = config.deriveDynamicColumns(filteredEmployees.value);
      if (dynamicGroup) groups.push(dynamicGroup);
    }
    return groups
      .map((group) => ({ ...group, columns: group.columns.filter(isColumnVisible) }))
      .filter((group) => group.columns.length > 0);
  });

  const flatColumns = computed<FlatColumn[]>(() => {
    const employeeCols: FlatColumn[] = [
      { key: 'fullname', label: 'Employee Name' },
      { key: 'empid', label: 'Employee ID' },
      { key: 'position', label: 'Position' },
      { key: 'unit', label: 'Department' },
      { key: 'employee_type', label: 'Employment Type' },
    ];
    const leading: FlatColumn[] = visibleLeadingColumns.value.map((c) => ({
      key: c.key,
      label: c.label,
      format: c.format,
    }));
    const grouped: FlatColumn[] = visibleGroups.value.flatMap((g) =>
      g.columns.map((c) => ({ key: c.key, label: `${g.label}: ${c.label}`, format: c.format }))
    );
    return [
      ...employeeCols,
      ...leading,
      ...grouped,
      { key: 'processing_status', label: 'Status' },
    ];
  });

  function resetFilters() {
    searchQuery.value = '';
    selectedDepartment.value = '';
    selectedEmployeeType.value = '';
    toggleFilterValue.value = false;
  }

  async function exportToExcel() {
    await exportReportToExcel(config.exportFileLabel, period.value, flatColumns.value, filteredEmployees.value);
  }

  return {
    config,
    isLoading,
    period,
    payPeriodOptions,
    employees,
    searchQuery,
    selectedDepartment,
    selectedEmployeeType,
    toggleFilterValue,
    uniqueDepartments,
    uniqueEmployeeTypes,
    filteredEmployees,
    paginatedEmployees,
    currentPage,
    perPage,
    totalPages,
    paginationData,
    stats,
    visibleLeadingColumns,
    visibleGroups,
    flatColumns,
    fetchSummaries,
    selectPeriod,
    resetFilters,
    exportToExcel,
  };
}
