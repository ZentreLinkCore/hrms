import { ref, computed, watch, onMounted } from 'vue';
import { useDebounce } from '@vueuse/core';
import { useAlphalistSchedule1Api } from '../api/alphalist_schedule_1.api';
import type { AlphalistSchedule1Employee } from '../types/types.alphalist_schedule_1';

export function useAlphalistSchedule1() {
  const api = useAlphalistSchedule1Api();

  // ---- Roster State ----
  const employees = ref<AlphalistSchedule1Employee[]>([]);
  const totals = ref({
    gross_amount: 0,
    nontaxincome: 0,
    bs250kbelow: 0,
    max90k: 0,
    deminimis: 0,
    nontaxsof: 0,
    gov_contri: 0,
    taxbasicsalary: 0,
    excess90k: 0,
    taxsof: 0,
    totaltaxcompincome: 0,
    prev_gross_amount: 0,
    prev_nontaxincome: 0,
    prev_taxincome: 0,
    prev_wtax: 0,
    total_taxable_combined: 0,
    tax_due: 0,
    wtaxjannov: 0,
    wtaxdec: 0,
    wtax: 0,
    tax_refund: 0,
    tax_payable: 0,
  });
  const isLoading = ref(false);
  const selectedYear = ref<number | null>(null);
  const yearsList = ref<number[]>([]);

  // ---- Filters ----
  const searchQuery = ref('');
  const debouncedQuery = useDebounce(searchQuery, 300);
  const selectedDepartment = ref('');
  const selectedAdjustmentType = ref<'' | 'Refund' | 'Collectible' | 'Exempt'>('');

  // ---- Pagination ----
  const currentPage = ref(1);
  const perPage = ref(10);

  // Reset pagination on filter or perPage changes
  watch([debouncedQuery, selectedDepartment, selectedAdjustmentType, perPage], () => {
    currentPage.value = 1;
  });

  // Re-fetch when the calendar year dropdown changes
  watch(selectedYear, async (newYear, oldYear) => {
    if (newYear && oldYear !== undefined) {
      await fetchRoster({ year: newYear });
    } else if (!newYear) {
      employees.value = [];
    }
  });

  async function fetchRoster(params: Record<string, any> = {}) {
    const yearToFetch = params.year ?? selectedYear.value;
    if (!yearToFetch) {
      employees.value = [];
      return;
    }
    isLoading.value = true;
    try {
      const res = await api.getRoster({ year: yearToFetch });
      employees.value = res.employees ?? [];
      totals.value = res.totals ?? {
        gross_amount: 0,
        nontaxincome: 0,
        bs250kbelow: 0,
        max90k: 0,
        deminimis: 0,
        nontaxsof: 0,
        gov_contri: 0,
        taxbasicsalary: 0,
        excess90k: 0,
        taxsof: 0,
        totaltaxcompincome: 0,
        prev_gross_amount: 0,
        prev_nontaxincome: 0,
        prev_taxincome: 0,
        prev_wtax: 0,
        total_taxable_combined: 0,
        tax_due: 0,
        wtaxjannov: 0,
        wtaxdec: 0,
        wtax: 0,
        tax_refund: 0,
        tax_payable: 0,
      };
      yearsList.value = res.years ?? [];
    } catch (err) {
      console.error('[AlphalistSchedule1] Failed to load roster', err);
    } finally {
      isLoading.value = false;
    }
  }

  async function initModule() {
    isLoading.value = true;
    try {
      const res = await api.getRoster({});
      yearsList.value = res.years ?? [];
      if (yearsList.value.length > 0) {
        selectedYear.value = yearsList.value[0];
      }
      employees.value = res.employees ?? [];
      totals.value = res.totals ?? totals.value;
    } catch (err) {
      console.error('[AlphalistSchedule1] Failed to initialize module', err);
    } finally {
      isLoading.value = false;
    }
  }

  // ---- Computed Helpers ----

  const uniqueDepartments = computed(() => {
    const set = new Set(employees.value.map((e) => e.unit).filter(Boolean));
    return Array.from(set).sort();
  });

  const filteredEmployees = computed(() => {
    let result = employees.value;

    if (debouncedQuery.value) {
      const s = debouncedQuery.value.toLowerCase();
      result = result.filter(
        (e) =>
          e.fullname.toLowerCase().includes(s) ||
          e.empid.toLowerCase().includes(s) ||
          (e.tin_no ?? '').toLowerCase().includes(s)
      );
    }

    if (selectedDepartment.value) {
      result = result.filter((e) => e.unit === selectedDepartment.value);
    }

    if (selectedAdjustmentType.value) {
      result = result.filter((e) => {
        if (selectedAdjustmentType.value === 'Refund') return e.tax_refund > 0;
        if (selectedAdjustmentType.value === 'Collectible') return e.tax_payable > 0;
        return e.tax_refund === 0 && e.tax_payable === 0;
      });
    }

    return result;
  });

  const paginatedEmployees = computed(() => {
    const start = (currentPage.value - 1) * perPage.value;
    return filteredEmployees.value.slice(start, start + perPage.value);
  });

  const totalPages = computed(
    () => Math.ceil(filteredEmployees.value.length / perPage.value) || 1
  );

  const paginationData = computed(() => {
    const total = filteredEmployees.value.length;
    const from = total ? (currentPage.value - 1) * perPage.value + 1 : 0;
    const to = Math.min(currentPage.value * perPage.value, total);
    return { from, to, total };
  });

  // Calculate dynamic totals for the filtered list
  const filteredTotals = computed(() => {
    return filteredEmployees.value.reduce(
      (acc, e) => {
        acc.gross_amount += e.gross_amount;
        acc.nontaxincome += e.nontaxincome;
        acc.bs250kbelow += e.bs250kbelow;
        acc.max90k += e.max90k;
        acc.deminimis += e.deminimis;
        acc.nontaxsof += e.nontaxsof;
        acc.gov_contri += e.gov_contri;
        acc.taxbasicsalary += e.taxbasicsalary;
        acc.excess90k += e.excess90k;
        acc.taxsof += e.taxsof;
        acc.totaltaxcompincome += e.totaltaxcompincome;

        acc.prev_gross_amount += e.prev_gross_amount;
        acc.prev_nontaxincome += e.prev_nontaxincome;
        acc.prev_taxincome += e.prev_taxincome;
        acc.prev_wtax += e.prev_wtax;

        acc.total_taxable_combined += e.total_taxable_combined;

        acc.tax_due += e.tax_due;
        acc.wtaxjannov += e.wtaxjannov;
        acc.wtaxdec += e.wtaxdec;
        acc.wtax += e.wtax;
        acc.tax_refund += e.tax_refund;
        acc.tax_payable += e.tax_payable;
        return acc;
      },
      {
        gross_amount: 0,
        nontaxincome: 0,
        bs250kbelow: 0,
        max90k: 0,
        deminimis: 0,
        nontaxsof: 0,
        gov_contri: 0,
        taxbasicsalary: 0,
        excess90k: 0,
        taxsof: 0,
        totaltaxcompincome: 0,
        prev_gross_amount: 0,
        prev_nontaxincome: 0,
        prev_taxincome: 0,
        prev_wtax: 0,
        total_taxable_combined: 0,
        tax_due: 0,
        wtaxjannov: 0,
        wtaxdec: 0,
        wtax: 0,
        tax_refund: 0,
        tax_payable: 0,
      }
    );
  });

  // Summary statistics for cards
  const stats = computed(() => {
    const headcount = employees.value.length;
    const totalGross = employees.value.reduce((s, e) => s + e.gross_amount, 0);
    const totalTaxDue = employees.value.reduce((s, e) => s + e.tax_due, 0);
    const totalTaxWithheld = employees.value.reduce((s, e) => s + e.wtax, 0);
    return { headcount, totalGross, totalTaxDue, totalTaxWithheld };
  });

  const hasActiveFilters = computed(
    () =>
      searchQuery.value !== '' ||
      selectedDepartment.value !== '' ||
      selectedAdjustmentType.value !== ''
  );

  function resetFilters() {
    searchQuery.value = '';
    selectedDepartment.value = '';
    selectedAdjustmentType.value = '';
  }

  onMounted(() => {
    initModule();
  });

  return {
    employees,
    isLoading,
    selectedYear,
    yearsList,
    searchQuery,
    selectedDepartment,
    selectedAdjustmentType,
    filteredEmployees,
    paginatedEmployees,
    currentPage,
    perPage,
    totalPages,
    paginationData,
    filteredTotals,
    stats,
    hasActiveFilters,
    uniqueDepartments,
    fetchRoster,
    resetFilters,
  };
}
