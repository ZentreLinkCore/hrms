import { ref, onMounted, onUnmounted, watch } from 'vue';
import { useTimesheetAdjustmentApi } from '../api/timesheet_adjustment.api';
import type {
  TimesheetAdjustmentFilterParams,
  TimesheetAdjustmentMetrics,
  TimesheetAdjustmentRecord,
  FilterOption,
  AdjustmentCategory,
} from '../types/types.timesheet_adjustment';
import { debounce } from '@/src/utils/debounce';

export function useTimesheetAdjustment() {
  const api = useTimesheetAdjustmentApi();

  const isLoading = ref(false);
  const records = ref<TimesheetAdjustmentRecord[]>([]);
  const metrics = ref<TimesheetAdjustmentMetrics>({
    total: 0,
    pending: 0,
    approved: 0,
    disapproved: 0,
  });

  const departments = ref<FilterOption[]>([{ value: 'all', label: 'All Departments' }]);
  const payPeriods = ref<FilterOption[]>([{ value: 'all', label: 'All Pay Periods' }]);

  // Active category tab
  const activeCategory = ref<AdjustmentCategory>('logsheet');

  // Filter states
  const searchQuery = ref('');
  const selectedStatus = ref<string>('all');
  const selectedDepartment = ref<string>('all');
  const selectedPayPeriod = ref<string>('all');

  // Pagination states
  const currentPage = ref(1);
  const itemsPerPage = ref(10);
  const totalItems = ref(0);

  // Modal states
  const isDetailsModalOpen = ref(false);
  const selectedRecord = ref<TimesheetAdjustmentRecord | null>(null);

  // Mouse Drag-to-Scroll tracking for wide data table
  let isDragging = false;
  let startX = 0;
  let scrollLeft = 0;
  let activeContainer: HTMLElement | null = null;

  const debouncedFetch = debounce(() => {
    currentPage.value = 1;
    fetchData();
  }, 300);

  watch(searchQuery, () => {
    debouncedFetch();
  });

  watch([selectedStatus, selectedDepartment, selectedPayPeriod], () => {
    currentPage.value = 1;
    fetchData();
  });

  watch(activeCategory, () => {
    currentPage.value = 1;
    searchQuery.value = '';
    selectedStatus.value = 'all';
    selectedDepartment.value = 'all';
    fetchData();
  });

  function setActiveCategory(category: AdjustmentCategory) {
    activeCategory.value = category;
  }

  async function fetchData() {
    isLoading.value = true;
    try {
      const params: TimesheetAdjustmentFilterParams = {
        search: searchQuery.value,
        status: selectedStatus.value,
        department: selectedDepartment.value,
        pay_period: selectedPayPeriod.value,
        category: activeCategory.value,
        page: currentPage.value,
        per_page: itemsPerPage.value,
      };

      const [resList, resMetrics] = await Promise.all([
        api.getList(params),
        api.getStatistics(params),
      ]);

      records.value = resList.data;
      totalItems.value = resList.total;
      if (resList.departments.length) departments.value = resList.departments;
      if (resList.pay_periods.length) payPeriods.value = resList.pay_periods;
      metrics.value = resMetrics;
    } catch (err) {
      console.error('Failed to fetch timesheet adjustment records:', err);
    } finally {
      isLoading.value = false;
    }
  }

  function handlePageChange(page: number) {
    currentPage.value = page;
    fetchData();
  }

  function viewRecordDetails(record: TimesheetAdjustmentRecord) {
    selectedRecord.value = record;
    isDetailsModalOpen.value = true;
  }

  function closeDetailsModal() {
    isDetailsModalOpen.value = false;
    selectedRecord.value = null;
  }

  // Drag-to-scroll implementation
  function startDrag(e: MouseEvent) {
    const target = e.currentTarget as HTMLElement;
    if (!target) return;
    isDragging = true;
    activeContainer = target;
    startX = e.pageX - target.offsetLeft;
    scrollLeft = target.scrollLeft;
    window.addEventListener('mousemove', onMouseMove);
    window.addEventListener('mouseup', onMouseUp);
  }

  function onMouseMove(e: MouseEvent) {
    if (!isDragging || !activeContainer) return;
    e.preventDefault();
    const x = e.pageX - activeContainer.offsetLeft;
    const walk = (x - startX) * 1.5;
    activeContainer.scrollLeft = scrollLeft - walk;
  }

  function onMouseUp() {
    isDragging = false;
    activeContainer = null;
    window.removeEventListener('mousemove', onMouseMove);
    window.removeEventListener('mouseup', onMouseUp);
  }

  onMounted(() => {
    fetchData();
  });

  onUnmounted(() => {
    debouncedFetch.cancel();
    window.removeEventListener('mousemove', onMouseMove);
    window.removeEventListener('mouseup', onMouseUp);
  });

  return {
    isLoading,
    records,
    metrics,
    departments,
    payPeriods,
    activeCategory,
    setActiveCategory,
    searchQuery,
    selectedStatus,
    selectedDepartment,
    selectedPayPeriod,
    currentPage,
    itemsPerPage,
    totalItems,
    isDetailsModalOpen,
    selectedRecord,
    fetchData,
    handlePageChange,
    viewRecordDetails,
    closeDetailsModal,
    startDrag,
  };
}
