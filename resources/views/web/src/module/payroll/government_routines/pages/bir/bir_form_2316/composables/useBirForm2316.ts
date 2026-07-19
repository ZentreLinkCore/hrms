import { ref, computed, watch, onMounted } from 'vue';
import { useDebounce } from '@vueuse/core';
import { useBirForm2316Api } from '../api/bir_form_2316.api';
import type {
  Bir2316Employee,
  AdjustmentType,
} from '../types/types.bir_form_2316';
import { resolveAdjustmentType } from '../types/types.bir_form_2316';

export function useBirForm2316() {
  const api = useBirForm2316Api();

  // ---- Roster state ----
  const employees = ref<Bir2316Employee[]>([]);
  const isLoading = ref(false);
  const selectedYear = ref<number | null>(null);
  const yearsList = ref<number[]>([]);

  // ---- Filters ----
  const searchQuery = ref('');
  const debouncedQuery = useDebounce(searchQuery, 300);
  const selectedDepartment = ref('');
  const selectedAdjustmentType = ref<'' | AdjustmentType>('');

  // ---- Pagination ----
  const currentPage = ref(1);
  const perPage = ref(10);

  // ---- Certificate panel ----
  // The panel itself now just embeds an <iframe> pointed at the server-rendered PDF
  // (GenerateBir2316PdfHandler, via /payroll-reports/bir-2316/pdf), so all that's needed
  // here is which employee/year to view — no client-side certificate fetch/loading state.
  const isCertificateOpen = ref(false);
  const activeEmployee = ref<Bir2316Employee | null>(null);

  // Reset pagination when filters or perPage change
  watch([debouncedQuery, selectedDepartment, selectedAdjustmentType, perPage], () => {
    currentPage.value = 1;
  });

  // Re-fetch when user manually changes the year dropdown
  watch(selectedYear, async (newYear, oldYear) => {
    // Skip initial set — fetchYears() already loads the employees directly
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
    currentPage.value = 1;
    try {
      const res = await api.getRoster({ year: yearToFetch });
      employees.value = res.employees ?? [];
      yearsList.value = res.years ?? [];
    } catch (err) {
      console.error('[BirForm2316] Failed to load roster', err);
    } finally {
      isLoading.value = false;
    }
  }

  async function fetchYears() {
    try {
      // Load roster for the most recent year immediately on mount (design-first: mock data)
      const res = await api.getRoster({});
      yearsList.value = res.years ?? [];
      // Auto-select the first (most recent) year
      if (yearsList.value.length > 0) {
        selectedYear.value = yearsList.value[0];
      }
      // Load employees immediately — don't wait for the watcher
      employees.value = res.employees ?? [];
    } catch (err) {
      console.error('[BirForm2316] Failed to fetch years', err);
    }
  }

  function openCertificate(emp: Bir2316Employee) {
    activeEmployee.value = emp;
    isCertificateOpen.value = true;
  }

  function closeCertificate() {
    isCertificateOpen.value = false;
    activeEmployee.value = null;
  }

  // ---- Computed helpers ----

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
      result = result.filter(
        (e) => resolveAdjustmentType(e) === selectedAdjustmentType.value
      );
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

  // Stats: Headcount / Total Refunds / Total Collectibles (mirrors spec §5 + year_end.md §4 pattern)
  const stats = computed(() => {
    const headcount = employees.value.length;
    const certified = employees.value.filter((e) => e.is_finalized).length;
    const totalRefunds = employees.value.reduce((s, e) => s + e.tax_refund, 0);
    const totalCollectibles = employees.value.reduce((s, e) => s + e.tax_payable, 0);
    return { headcount, certified, totalRefunds, totalCollectibles };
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

  onMounted(async () => {
    await fetchYears();
  });

  return {
    // Roster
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
    stats,
    hasActiveFilters,
    uniqueDepartments,
    fetchRoster,
    resetFilters,
    // Certificate
    isCertificateOpen,
    activeEmployee,
    openCertificate,
    closeCertificate,
  };
}
