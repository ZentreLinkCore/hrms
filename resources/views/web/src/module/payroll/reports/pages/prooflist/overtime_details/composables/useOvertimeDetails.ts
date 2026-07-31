import { ref, computed, watch, onMounted, onUnmounted } from 'vue';
import { useOvertimeDetailsApi } from '../api/overtime_details.api';
import type { OvertimeItem, OvertimeSummary, OvertimePeriodInfo } from '../types/types.overtime_details';
import { debounce } from '@/src/utils/debounce';

export function useOvertimeDetails() {
  const api = useOvertimeDetailsApi();

  // Primary State
  const isLoading = ref(false);
  const records = ref<OvertimeItem[]>([]);
  const total = ref(0);
  const summary = ref<OvertimeSummary>({
    total_employees: 0,
    total_rendered_hours: 0,
    total_approved_hours: 0,
    total_ot_pay: 0,
  });
  const periodInfo = ref<OvertimePeriodInfo>({
    id: '',
    code: '',
    description: '',
    start_date: '',
    end_date: '',
    payout_date: '',
    pay_process_status: 1,
  });
  const periodsList = ref<{ value: string | number; label: string }[]>([]);

  // Filter States
  const selectedPeriodId = ref<string | number>('');
  const searchQuery = ref<string>('');
  const selectedOtType = ref<string>('');
  const selectedDepartment = ref<string>('');
  const selectedStatus = ref<string>('');

  // Pagination State
  const currentPage = ref(1);
  const perPage = ref(10);

  // Modal States
  const isDetailModalOpen = ref(false);
  const selectedRecordForModal = ref<OvertimeItem | null>(null);
  const isExportModalOpen = ref(false);

  // Dropdown Options
  const otTypeOptions = [
    { value: '', label: 'All Overtime Types' },
    { value: 'Regular Overtime', label: 'Regular Overtime (125%)' },
    { value: 'Rest Day Overtime', label: 'Rest Day Overtime (130%)' },
    { value: 'Special Holiday', label: 'Special Holiday OT (130%)' },
    { value: 'Regular Holiday', label: 'Regular Holiday OT (200%)' },
  ];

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
  ];

  // Active filters check
  const hasActiveFilters = computed(() => {
    return Boolean(
      searchQuery.value ||
      selectedOtType.value ||
      selectedDepartment.value ||
      selectedStatus.value
    );
  });

  // Debounced Search Handler
  const debouncedFetch = debounce(() => {
    fetchData();
  }, 300);

  watch(searchQuery, () => {
    currentPage.value = 1;
    debouncedFetch();
  });

  watch([selectedPeriodId, selectedOtType, selectedDepartment, selectedStatus, currentPage], () => {
    fetchData();
  });

  async function fetchPeriods() {
    try {
      const res = await api.getPeriodsList();
      const rawList = Array.isArray(res) ? res : (res.periods || res.data || []);
      const mapped = rawList.map((p: any) => {
        if (typeof p === 'object' && p !== null) {
          const val = p.value ?? p.id ?? p.period;
          const start = p.period_start || p.start_date || '';
          const end = p.period_end || p.end_date || '';
          const label = p.label || ((start && end) ? `${start} to ${end}` : (p.description || p.period || 'Pay Period'));
          return { label, value: val };
        }
        return { label: String(p), value: String(p) };
      });
      periodsList.value = [
        { label: 'All Pay Periods', value: '' },
        ...mapped
      ];
    } catch (err) {
      console.error('Failed to load pay periods list:', err);
      periodsList.value = [
        { label: 'All Pay Periods', value: '' },
      ];
    }
  }

  async function fetchData() {
    isLoading.value = true;
    try {
      const res = await api.getOvertimeDetails({
        period_id: selectedPeriodId.value,
        search: searchQuery.value,
        ot_type: selectedOtType.value,
        department: selectedDepartment.value,
        status: selectedStatus.value,
        page: currentPage.value,
        per_page: perPage.value,
      });

      periodInfo.value = res.period;
      summary.value = res.summary;
      records.value = res.records || [];
      total.value = res.count || records.value.length;
    } catch (err) {
      console.error('Failed to fetch overtime details:', err);
    } finally {
      isLoading.value = false;
    }
  }

  function resetFilters() {
    searchQuery.value = '';
    selectedOtType.value = '';
    selectedDepartment.value = '';
    selectedStatus.value = '';
    selectedPeriodId.value = '';
    currentPage.value = 1;
  }

  function viewRecordDetail(record: OvertimeItem) {
    selectedRecordForModal.value = record;
    isDetailModalOpen.value = true;
  }

  function openExportModal() {
    isExportModalOpen.value = true;
  }

  onMounted(() => {
    fetchPeriods();
    fetchData();
  });

  onUnmounted(() => {
    debouncedFetch.cancel();
  });

  return {
    isLoading,
    records,
    total,
    summary,
    periodInfo,
    periodsList,
    selectedPeriodId,
    searchQuery,
    selectedOtType,
    selectedDepartment,
    selectedStatus,
    otTypeOptions,
    departmentOptions,
    statusOptions,
    currentPage,
    perPage,
    hasActiveFilters,
    isDetailModalOpen,
    selectedRecordForModal,
    isExportModalOpen,
    resetFilters,
    viewRecordDetail,
    openExportModal,
  };
}
