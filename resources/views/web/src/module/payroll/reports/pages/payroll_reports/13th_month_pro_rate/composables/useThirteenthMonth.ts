import { onMounted, ref, computed, watch } from 'vue';
import { useDebounce } from '@vueuse/core';
import { useThirteenthMonthApi } from '../api/thirteenth_month.api';
import type { ThirteenthMonthRow, ThirteenthMonthTotals } from '../types/types.thirteenth_month';

const ZERO_TOTALS: ThirteenthMonthTotals = { headcount: 0, total_basic: 0, total_add: 0, total_less: 0, total_net: 0 };

export function useThirteenthMonth() {
  const api = useThirteenthMonthApi();

  // Full year set loaded from the server; filtering + pagination happen client-side.
  const allEmployees = ref<ThirteenthMonthRow[]>([]);
  const isLoading = ref<boolean>(false);

  // Year is the primary axis — changing it re-fetches.
  const year = ref<number>(2026);
  const years = ref<number[]>([]);

  // Client-side filters
  const searchQuery = ref('');
  const debouncedQuery = useDebounce(searchQuery, 300);
  const selectedDepartment = ref('');
  const selectedPaygroup = ref('');

  // Client-side pagination
  const currentPage = ref(1);
  const perPage = ref(10);

  const departments = computed<string[]>(() =>
    [...new Set(allEmployees.value.map((e) => e.unit).filter(Boolean))].sort(),
  );

  const paygroups = computed<string[]>(() =>
    [...new Set(allEmployees.value.map((e) => e.paygroup).filter(Boolean))].sort() as string[],
  );

  const filteredEmployees = computed<ThirteenthMonthRow[]>(() => {
    const q = debouncedQuery.value.trim().toLowerCase();
    const dept = selectedDepartment.value;
    const pg = selectedPaygroup.value;
    return allEmployees.value.filter((e) => {
      const matchesSearch =
        !q || e.fullname.toLowerCase().includes(q) || e.empid.toLowerCase().includes(q);
      const matchesDept = !dept || e.unit === dept;
      const matchesPg = !pg || e.paygroup === pg;
      return matchesSearch && matchesDept && matchesPg;
    });
  });

  const total = computed<number>(() => filteredEmployees.value.length);

  // Totals reflect the filtered set (spec §5).
  const totals = computed<ThirteenthMonthTotals>(() =>
    filteredEmployees.value.reduce(
      (acc, e) => {
        acc.headcount += 1;
        for (let m = 1; m <= 12; m++) {
          acc.total_basic += e.months[m]?.basic_salary ?? 0;
          acc.total_add += e.months[m]?.add ?? 0;
          acc.total_less += e.months[m]?.less ?? 0;
        }
        acc.total_net += e.total_net;
        return acc;
      },
      { ...ZERO_TOTALS },
    ),
  );

  const totalPages = computed(() => Math.ceil(total.value / perPage.value) || 1);

  const employees = computed<ThirteenthMonthRow[]>(() => {
    const start = (currentPage.value - 1) * perPage.value;
    return filteredEmployees.value.slice(start, start + perPage.value);
  });

  const paginationData = computed(() => {
    const t = total.value;
    const from = t ? (currentPage.value - 1) * perPage.value + 1 : 0;
    const to = Math.min(currentPage.value * perPage.value, t);
    return { from, to, total: t };
  });

  async function fetchReport() {
    isLoading.value = true;
    try {
      const res = await api.getThirteenthMonth({ year: year.value });
      allEmployees.value = res.employees || [];
      years.value = res.years || [];
      if (res.year) year.value = res.year;
    } catch (err) {
      console.error('Failed to load 13th month pro-rate report', err);
      allEmployees.value = [];
    } finally {
      isLoading.value = false;
    }
  }

  // Year change re-fetches the whole set and resets to page 1.
  watch(year, () => {
    currentPage.value = 1;
    fetchReport();
  });

  // Client-side filters only reset the page — no re-fetch.
  watch([debouncedQuery, selectedDepartment, selectedPaygroup, perPage], () => {
    currentPage.value = 1;
  });

  function goToPage(page: number) {
    currentPage.value = page;
  }

  function resetFilters() {
    searchQuery.value = '';
    selectedDepartment.value = '';
    selectedPaygroup.value = '';
  }

  onMounted(fetchReport);

  return {
    // data
    employees,
    allEmployees,
    filteredEmployees,
    departments,
    paygroups,
    totals,
    total,
    isLoading,
    // year axis
    year,
    years,
    // filters
    searchQuery,
    selectedDepartment,
    selectedPaygroup,
    // pagination
    currentPage,
    perPage,
    totalPages,
    paginationData,
    // actions
    fetchReport,
    goToPage,
    resetFilters,
  };
}
