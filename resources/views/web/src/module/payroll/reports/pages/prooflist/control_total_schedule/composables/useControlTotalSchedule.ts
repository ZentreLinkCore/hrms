import { ref, computed, onMounted, onUnmounted, watch } from 'vue';
import { useControlTotalScheduleApi } from '../api/control_total_schedule.api';
import { debounce } from '@/src/utils/debounce';
import type {
  ControlTotalScheduleItem,
  ControlTotalSummary,
  DepartmentDetailItem,
  PayrollPeriodOption,
} from '../types/control_total_schedule.types';

export function useControlTotalSchedule() {
  const api = useControlTotalScheduleApi();

  // State
  const isLoading = ref<boolean>(false);
  const currentYear = new Date().getFullYear();
  const selectedYear = ref<number | string>(currentYear);
  const payrollPeriods = ref<PayrollPeriodOption[]>([]);
  const selectedPeriodId = ref<number | null>(null);
  const searchQuery = ref<string>('');
  const selectedStatus = ref<string>('');

  const yearOptions = computed(() => {
    const years: { value: number; label: string }[] = [];
    for (let y = currentYear; y >= currentYear - 5; y--) {
      years.push({ value: y, label: String(y) });
    }
    return years;
  });

  const rawScheduleItems = ref<ControlTotalScheduleItem[]>([]);
  const summaryTotals = ref<ControlTotalSummary>({
    total_headcount: 0,
    total_basic_pay: 0,
    total_ot_pay: 0,
    total_allowances: 0,
    total_gross_pay: 0,
    total_sss_ee: 0,
    total_sss_er: 0,
    total_philhealth_ee: 0,
    total_philhealth_er: 0,
    total_pagibig_ee: 0,
    total_pagibig_er: 0,
    total_tax_wh: 0,
    total_other_deductions: 0,
    total_deductions: 0,
    total_net_pay: 0,
    total_bank_payout: 0,
    total_cash_payout: 0,
  });
  const activePeriod = ref<PayrollPeriodOption | null>(null);

  // Detail Modal State
  const isDetailModalOpen = ref<boolean>(false);
  const selectedDepartmentItem = ref<ControlTotalScheduleItem | null>(null);
  const departmentEmployees = ref<DepartmentDetailItem[]>([]);
  const isEmployeesLoading = ref<boolean>(false);

  // Debounced search
  const debouncedFetch = debounce(() => {
    // Client-side or server-side fetch logic triggers here
  }, 300);

  watch(searchQuery, () => {
    debouncedFetch();
  });

  // Filtered Items (Client side search/filter)
  const filteredScheduleItems = computed(() => {
    let result = [...rawScheduleItems.value];

    if (searchQuery.value.trim()) {
      const q = searchQuery.value.toLowerCase().trim();
      result = result.filter(
        (item) =>
          item.department_name.toLowerCase().includes(q) ||
          item.department_code.toLowerCase().includes(q) ||
          item.department_head.name.toLowerCase().includes(q)
      );
    }

    if (selectedStatus.value) {
      result = result.filter((item) => item.status === selectedStatus.value);
    }

    return result;
  });

  // Has active filters helper
  const hasActiveFilters = computed(() => {
    return searchQuery.value !== '' || selectedStatus.value !== '';
  });

  // Fetch schedule data for a specific period
  const fetchSchedule = async (periodId?: number | null) => {
    const targetId = periodId || selectedPeriodId.value;
    if (!targetId) return;

    isLoading.value = true;
    try {
      const res = await api.getControlTotalSchedule({
        idperiod: targetId,
      });

      rawScheduleItems.value = res.items;
      summaryTotals.value = res.summary;
      activePeriod.value = res.period;
    } catch (err) {
      console.error('Failed to load Control Total Schedule:', err);
    } finally {
      isLoading.value = false;
    }
  };

  // Fetch periods filtered by year
  const fetchPeriodsForYear = async (year: number | string) => {
    isLoading.value = true;
    try {
      const periods = await api.getPayrollPeriods({ year });
      payrollPeriods.value = periods;

      if (periods.length > 0) {
        const firstPeriodId = periods[0].id;
        if (selectedPeriodId.value === firstPeriodId) {
          await fetchSchedule(firstPeriodId);
        } else {
          selectedPeriodId.value = firstPeriodId;
        }
      } else {
        selectedPeriodId.value = null;
        rawScheduleItems.value = [];
        activePeriod.value = null;
      }
    } catch (err) {
      console.error('Failed to load payroll periods:', err);
    } finally {
      isLoading.value = false;
    }
  };

  // Fetch initial data (periods list for selectedYear)
  const initData = async () => {
    await fetchPeriodsForYear(selectedYear.value);
  };

  // On year change
  watch(selectedYear, (newYear) => {
    if (newYear) {
      fetchPeriodsForYear(newYear);
    }
  });

  // On period selection change (triggered by dropdown)
  watch(selectedPeriodId, (newId, oldId) => {
    if (newId && oldId !== undefined && newId !== oldId) {
      fetchSchedule(newId);
    }
  });

  // Reset filters
  const resetFilters = () => {
    searchQuery.value = '';
    selectedStatus.value = '';
  };

  // Detail Modal Actions
  const openDetailModal = async (item: ControlTotalScheduleItem) => {
    selectedDepartmentItem.value = item;
    isDetailModalOpen.value = true;
    isEmployeesLoading.value = true;

    try {
      const employees = await api.getDepartmentEmployees(
        item.department_id,
        { idperiod: selectedPeriodId.value || undefined }
      );
      departmentEmployees.value = employees;
    } catch (err) {
      console.error('Failed to fetch department employees:', err);
    } finally {
      isEmployeesLoading.value = false;
    }
  };

  const closeDetailModal = () => {
    isDetailModalOpen.value = false;
    selectedDepartmentItem.value = null;
    departmentEmployees.value = [];
  };

  // Export to Excel simulation
  const isExporting = ref(false);
  const exportToExcel = async () => {
    isExporting.value = true;
    try {
      await new Promise((resolve) => setTimeout(resolve, 800));
      console.log('Exported Control Total Schedule to Excel');
    } finally {
      isExporting.value = false;
    }
  };

  onMounted(() => {
    initData();
  });

  onUnmounted(() => {
    debouncedFetch.cancel();
  });

  return {
    isLoading,
    selectedYear,
    yearOptions,
    payrollPeriods,
    selectedPeriodId,
    searchQuery,
    selectedStatus,
    rawScheduleItems,
    filteredScheduleItems,
    summaryTotals,
    activePeriod,
    hasActiveFilters,
    // Modal
    isDetailModalOpen,
    selectedDepartmentItem,
    departmentEmployees,
    isEmployeesLoading,
    openDetailModal,
    closeDetailModal,
    // Actions
    fetchData: fetchSchedule,
    resetFilters,
    isExporting,
    exportToExcel,
  };
}
