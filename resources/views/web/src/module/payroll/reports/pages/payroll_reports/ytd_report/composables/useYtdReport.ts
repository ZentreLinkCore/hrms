import { ref, onMounted, watch, computed } from 'vue';
import { useYtdReportApi } from '../api/ytd_report.api';
import type { YtdEmployeeRow, YtdReportTotals } from '../types/types.ytd_report';
import { useDebounce } from '@vueuse/core';

export function useYtdReport() {
  const api = useYtdReportApi();

  const employees = ref<YtdEmployeeRow[]>([]);
  const years = ref<number[]>([]);
  const selectedYear = ref<number>(new Date().getFullYear());
  const includeDrafts = ref<boolean>(false);
  const isLoading = ref<boolean>(false);

  // Filters
  const searchQuery = ref('');
  const debouncedQuery = useDebounce(searchQuery, 300);
  const selectedDepartment = ref('');
  const selectedPaygroup = ref('');
  const paygroupsFromApi = ref<string[]>([]);

  // Pagination
  const currentPage = ref(1);
  const perPage = ref(10);

  // Fetch report
  async function loadReport() {
    isLoading.value = true;
    try {
      const res = await api.getYtdReport({
        year: selectedYear.value,
        include_drafts: includeDrafts.value,
        department: selectedDepartment.value,
        paygroup: selectedPaygroup.value,
      });
      employees.value = res.employees || [];
      years.value = res.years || [2026, 2025, 2024];
      if ((res as any).paygroups) {
        paygroupsFromApi.value = (res as any).paygroups || [];
      }
      if (res.year) {
        selectedYear.value = res.year;
      }
    } catch (err) {
      console.error('Failed to load YTD report', err);
    } finally {
      isLoading.value = false;
    }
  }

  // Reload report when year or includeDrafts changes
  watch([selectedYear, includeDrafts], () => {
    currentPage.value = 1;
    loadReport();
  });

  // Watch filters to reset page to 1
  watch([debouncedQuery, selectedDepartment, selectedPaygroup, perPage], () => {
    currentPage.value = 1;
  });

  onMounted(() => {
    loadReport();
  });

  // Extract unique departments & paygroups from list of employees + API metadata
  const uniqueDepartments = computed(() => {
    const set = new Set(employees.value.map(emp => emp.unit).filter(Boolean));
    return Array.from(set).sort();
  });

  const uniquePaygroups = computed(() => {
    const set = new Set([
      ...paygroupsFromApi.value,
      ...employees.value.map(emp => emp.payroll_group).filter(Boolean)
    ]);
    return Array.from(set).sort();
  });

  // Filter logic
  const filteredEmployees = computed(() => {
    let result = employees.value;

    if (debouncedQuery.value) {
      const s = debouncedQuery.value.toLowerCase();
      result = result.filter(
        (emp) =>
          emp.fullname.toLowerCase().includes(s) ||
          emp.empid.toLowerCase().includes(s) ||
          emp.position.toLowerCase().includes(s) ||
          emp.payroll_group.toLowerCase().includes(s)
      );
    }

    if (selectedDepartment.value) {
      result = result.filter((emp) => emp.unit === selectedDepartment.value);
    }

    if (selectedPaygroup.value) {
      result = result.filter((emp) => emp.payroll_group === selectedPaygroup.value);
    }

    return result;
  });

  // Dynamic totals based on the filtered set for all 30 BIR columns
  const filteredTotals = computed<YtdReportTotals>(() => {
    const list = filteredEmployees.value;
    const t = {
      headcount: list.length,
      annual_gross: 0,
      non_tax_13th: 0,
      non_tax_de_minimis: 0,
      non_tax_salaries: 0,
      non_tax_total: 0,
      gov_union_dues: 0,
      taxable_basic: 0,
      taxable_13th: 0,
      taxable_salaries: 0,
      taxable_gross: 0,
      prev_taxable: 0,
      prev_non_taxable: 0,
      prev_add_exclusion: 0,
      prev_13th_exempt: 0,
      prev_de_minimis: 0,
      prev_tax_withheld: 0,
      taxable_net_income: 0,
      bracket_minimum: 0,
      excess_over_minimum: 0,
      tax_on_excess: 0,
      fixed_tax: 0,
      tax_due: 0,
      ytd_tax_withheld: 0,
      tax_refund: 0,
      tax_payable: 0
    };

    list.forEach(emp => {
      t.annual_gross += emp.annual_gross;
      t.non_tax_13th += emp.non_tax_13th;
      t.non_tax_de_minimis += emp.non_tax_de_minimis;
      t.non_tax_salaries += emp.non_tax_salaries;
      t.non_tax_total += emp.non_tax_total;
      t.gov_union_dues += emp.gov_union_dues;
      t.taxable_basic += emp.taxable_basic;
      t.taxable_13th += emp.taxable_13th;
      t.taxable_salaries += emp.taxable_salaries;
      t.taxable_gross += emp.taxable_gross;
      t.prev_taxable += emp.prev_taxable;
      t.prev_non_taxable += emp.prev_non_taxable;
      t.prev_add_exclusion += emp.prev_add_exclusion;
      t.prev_13th_exempt += emp.prev_13th_exempt;
      t.prev_de_minimis += emp.prev_de_minimis;
      t.prev_tax_withheld += emp.prev_tax_withheld;
      t.taxable_net_income += emp.taxable_net_income;
      t.bracket_minimum += emp.bracket_minimum;
      t.excess_over_minimum += emp.excess_over_minimum;
      t.tax_on_excess += emp.tax_on_excess;
      t.fixed_tax += emp.fixed_tax;
      t.tax_due += emp.tax_due;
      t.ytd_tax_withheld += emp.ytd_tax_withheld;
      t.tax_refund += emp.tax_refund;
      t.tax_payable += emp.tax_payable;
    });

    // helper rounding function
    const roundKeys = Object.keys(t) as Array<keyof typeof t>;
    roundKeys.forEach(key => {
      if (key !== 'headcount') {
        t[key] = Math.round(t[key] * 100) / 100;
      }
    });

    return t;
  });

  const isFiltered = computed(() => {
    return !!(searchQuery.value || selectedDepartment.value || selectedPaygroup.value);
  });

  // Client-side pagination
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

  function goToPage(page: number) {
    currentPage.value = page;
  }

  function resetFilters() {
    searchQuery.value = '';
    selectedDepartment.value = '';
    selectedPaygroup.value = '';
  }

  return {
    employees,
    years,
    selectedYear,
    includeDrafts,
    isLoading,
    searchQuery,
    selectedDepartment,
    selectedPaygroup,
    uniqueDepartments,
    uniquePaygroups,
    filteredEmployees,
    filteredTotals,
    isFiltered,
    currentPage,
    perPage,
    paginatedEmployees,
    totalPages,
    paginationData,
    loadReport,
    goToPage,
    resetFilters
  };
}
