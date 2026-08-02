import { ref, computed, watch, onMounted, onUnmounted } from 'vue';
import { useRoute } from 'vue-router';
import { use13thMonthDetailsApi } from '../api/13th_month_details.api';
import type { ThirteenthMonthItem, ThirteenthMonthSummary, ThirteenthMonthPeriodInfo } from '../types/types.13th_month_details';
import { debounce } from '@/src/utils/debounce';

export function use13thMonthDetails() {
  const route = useRoute();
  const api = use13thMonthDetailsApi();

  // Primary State
  const isLoading = ref(false);
  const records = ref<ThirteenthMonthItem[]>([]);
  const total = ref(0);
  const summary = ref<ThirteenthMonthSummary>({
    total_employees: 0,
    processed_count: 0,
    total_gross_13th_month: 0,
    total_net_disbursement: 0,
    total_tax_exempt: 0,
    total_taxable_excess: 0,
    total_withholding_tax: 0,
  });
  const periodInfo = ref<ThirteenthMonthPeriodInfo>({
    year: '2026',
    year_label: '2026 Calendar Year',
    status: 'Finalized',
  });
  const yearsList = ref<{ value: string; label: string }[]>([]);

  // Filter States
  const selectedYear = ref<string>('2026');
  const selectedPayGroup = ref<string>('');
  const searchQuery = ref<string>('');
  const selectedDepartment = ref<string>('');
  const selectedStatus = ref<string>('');
  const payGroups = ref<{ value: string; label: string }[]>([]);

  // Pagination State
  const currentPage = ref(1);
  const perPage = ref(10);

  // Modal States
  const isDetailModalOpen = ref(false);
  const selectedRecordForModal = ref<ThirteenthMonthItem | null>(null);
  const isExportModalOpen = ref(false);

  // Dropdown Options
  const payGroupOptions = computed(() => [
    { value: '', label: 'All Pay Groups' },
    ...payGroups.value
  ]);

  const departmentOptions = [
    { value: '', label: 'All Departments' },
    { value: 'Information Technology', label: 'Information Technology' },
    { value: 'Finance & Accounting', label: 'Finance & Accounting' },
    { value: 'Uniformed Services', label: 'Uniformed Services' },
    { value: 'Operations', label: 'Operations' },
    { value: 'Human Resources', label: 'Human Resources' },
  ];

  const statusOptions = [
    { value: '', label: 'All Statuses' },
    { value: 'Processed', label: 'Processed' },
    { value: 'Pending', label: 'Pending' },
    { value: 'Draft', label: 'Draft' },
    { value: 'Closed', label: 'Closed' },
  ];

  // Active filters check
  const hasActiveFilters = computed(() => {
    return Boolean(
      searchQuery.value ||
      selectedPayGroup.value ||
      selectedDepartment.value ||
      selectedStatus.value
    );
  });

  // Client-side Filtered Records
  const filteredRecords = computed(() => {
    let result = records.value;

    if (searchQuery.value.trim()) {
      const q = searchQuery.value.toLowerCase().trim();
      result = result.filter(
        r => r.fullname.toLowerCase().includes(q) ||
             r.empid.toLowerCase().includes(q) ||
             r.department.toLowerCase().includes(q) ||
             r.position.toLowerCase().includes(q)
      );
    }

    if (selectedDepartment.value) {
      result = result.filter(r => r.department === selectedDepartment.value);
    }

    if (selectedStatus.value) {
      result = result.filter(r => r.status === selectedStatus.value);
    }

    return result;
  });

  // Pagination Computations
  const totalPages = computed(() => Math.max(1, Math.ceil(filteredRecords.value.length / perPage.value)));

  const paginatedRecords = computed(() => {
    const start = (currentPage.value - 1) * perPage.value;
    return filteredRecords.value.slice(start, start + perPage.value);
  });

  const paginationData = computed(() => {
    const count = filteredRecords.value.length;
    const from = count === 0 ? 0 : (currentPage.value - 1) * perPage.value + 1;
    const to = Math.min(currentPage.value * perPage.value, count);
    return {
      from,
      to,
      total: count,
    };
  });

  // Debounced Search Handler
  const debouncedFetch = debounce(() => {
    currentPage.value = 1;
  }, 300);

  watch(searchQuery, () => {
    debouncedFetch();
  });

  watch([selectedYear, selectedPayGroup, selectedDepartment, selectedStatus], () => {
    currentPage.value = 1;
    fetchData();
  });

  async function fetchYears() {
    try {
      const res = await api.getYearsList();
      const raw = Array.isArray(res) ? res : (res.years || []);
      yearsList.value = raw.map((y: any) => {
        if (typeof y === 'object' && y !== null) {
          return { label: y.label || `${y.value} Calendar Year`, value: String(y.value) };
        }
        return { label: `${y} Calendar Year`, value: String(y) };
      });
      if (yearsList.value.length > 0 && !selectedYear.value) {
        selectedYear.value = String(yearsList.value[0].value);
      }
    } catch (err) {
      console.error('Failed to load processing years:', err);
      yearsList.value = [
        { label: '2026 Calendar Year', value: '2026' },
        { label: '2025 Calendar Year', value: '2025' },
      ];
    }
  }

  async function fetchData() {
    isLoading.value = true;
    try {
      const res = await api.get13thMonthDetails({
        year: selectedYear.value,
        idpaygrp: selectedPayGroup.value,
        search: searchQuery.value,
        department: selectedDepartment.value,
        status: selectedStatus.value,
        page: currentPage.value,
        per_page: perPage.value,
      });

      periodInfo.value = res.period;
      summary.value = res.summary;
      records.value = res.records || [];
      total.value = res.count || records.value.length;
      if (res.pay_groups && Array.isArray(res.pay_groups)) {
        payGroups.value = res.pay_groups.map((pg: any) => ({
          value: String(pg.id),
          label: pg.text || pg.group || pg.label || pg.description || `Pay Group ${pg.id}`,
        }));
      }
    } catch (err) {
      console.error('Failed to fetch 13th month details:', err);
    } finally {
      isLoading.value = false;
    }
  }

  function resetFilters() {
    searchQuery.value = '';
    selectedPayGroup.value = '';
    selectedDepartment.value = '';
    selectedStatus.value = '';
    currentPage.value = 1;
  }

  function viewRecordDetail(record: ThirteenthMonthItem) {
    selectedRecordForModal.value = record;
    isDetailModalOpen.value = true;
  }

  function openExportModal() {
    isExportModalOpen.value = true;
  }

  onMounted(() => {
    fetchYears();
    fetchData();

    // Check if deep-linked with empid query
    const empidQuery = route.query.empid;
    if (typeof empidQuery === 'string' && empidQuery) {
      searchQuery.value = empidQuery;
    }
  });

  onUnmounted(() => {
    debouncedFetch.cancel();
  });

  return {
    isLoading,
    records,
    filteredRecords,
    paginatedRecords,
    total,
    summary,
    periodInfo,
    yearsList,
    selectedYear,
    selectedPayGroup,
    payGroupOptions,
    searchQuery,
    selectedDepartment,
    selectedStatus,
    departmentOptions,
    statusOptions,
    currentPage,
    perPage,
    totalPages,
    paginationData,
    hasActiveFilters,
    isDetailModalOpen,
    selectedRecordForModal,
    isExportModalOpen,
    resetFilters,
    viewRecordDetail,
    openExportModal,
  };
}
